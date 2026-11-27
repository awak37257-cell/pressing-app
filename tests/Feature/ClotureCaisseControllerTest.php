<?php

namespace Tests\Feature;

use App\Models\CategorieDepense;
use App\Models\Client;
use App\Models\ClotureCaisse;
use App\Models\Depense;
use App\Models\Depot;
use App\Models\Paiement;
use App\Models\Pressing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClotureCaisseControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_cashier_can_view_the_daily_cash_report_for_their_pressing(): void
    {
        $cashier = $this->createUser('caissier');
        $depot = $this->createDepot($cashier, 'TK-OWN-001');
        Paiement::create([
            'depot_id' => $depot->id,
            'user_id' => $cashier->id,
            'montant' => 5000,
            'mode' => 'especes',
            'date_paiement' => now(),
        ]);

        $otherPressing = Pressing::create(['nom' => 'Autre pressing']);
        $otherCashier = $this->createUser('caissier', $otherPressing);
        $otherDepot = $this->createDepot($otherCashier, 'TK-OTHER-001');
        Paiement::create([
            'depot_id' => $otherDepot->id,
            'user_id' => $otherCashier->id,
            'montant' => 9000,
            'mode' => 'especes',
            'date_paiement' => now(),
        ]);
        $this->createExpense($cashier, 'Fournitures payées en espèces', 1000, 'especes');
        $this->createExpense($cashier, 'Fournitures payées par mobile money', 600, 'orange_money');

        $response = $this->actingAs($cashier)->get(route('caisse.cloture'));

        $response->assertOk()
            ->assertSee('Journal de Caisse')
            ->assertSee('TK-OWN-001')
            ->assertSee('Fournitures payées en espèces')
            ->assertDontSee('Fournitures payées par mobile money')
            ->assertSee('4 000 FCFA')
            ->assertDontSee('TK-OTHER-001');
    }

    public function test_cashier_can_record_the_physical_cash_count_for_the_day(): void
    {
        $cashier = $this->createUser('caissier');
        $depot = $this->createDepot($cashier, 'TK-CASH-001');
        Paiement::create([
            'depot_id' => $depot->id,
            'user_id' => $cashier->id,
            'montant' => 5000,
            'mode' => 'especes',
            'date_paiement' => now(),
        ]);
        $this->createExpense($cashier, 'Achat de fournitures', 1200, 'especes');
        $this->createExpense($cashier, 'Frais mobile money', 900, 'orange_money');

        $response = $this->actingAs($cashier)->post(route('caisse.cloture.store'), [
            'date_cloture' => today()->toDateString(),
            'fonds_initial' => 10000,
            'montant_physique_declare' => 13700,
            'commentaire' => 'Écart constaté',
        ]);

        $response->assertRedirect(route('caisse.cloture', ['date' => today()->toDateString()]));
        $this->assertDatabaseHas('clotures_caisse', [
            'pressing_id' => $cashier->pressing_id,
            'user_id' => $cashier->id,
            'fonds_initial' => 10000,
            'total_especes' => 5000,
            'total_depenses_especes' => 1200,
            'montant_physique_declare' => 13700,
            'ecart' => -100,
            'commentaire' => 'Écart constaté',
        ]);

        $this->assertSame(today()->toDateString(), ClotureCaisse::firstOrFail()->date_cloture->toDateString());
        $this->get(route('caisse.cloture', ['date' => today()->toDateString()]))
            ->assertOk()
            ->assertSee('13 800 FCFA')
            ->assertSee('-100 FCFA');
    }

    public function test_operator_is_forbidden_from_viewing_the_daily_cash_report(): void
    {
        $operator = $this->createUser('operateur');

        $this->actingAs($operator)
            ->get(route('caisse.cloture'))
            ->assertForbidden();
    }

    public function test_cashier_cannot_close_a_future_day(): void
    {
        $cashier = $this->createUser('caissier');

        $this->actingAs($cashier)
            ->from(route('caisse.cloture'))
            ->post(route('caisse.cloture.store'), [
                'date_cloture' => today()->addDay()->toDateString(),
                'fonds_initial' => 10000,
                'montant_physique_declare' => 10000,
            ])
            ->assertSessionHasErrors('date_cloture');

        $this->assertDatabaseCount('clotures_caisse', 0);
    }

    private function createUser(string $role, ?Pressing $pressing = null): User
    {
        $pressing ??= Pressing::create(['nom' => 'Pressing test']);

        return User::create([
            'pressing_id' => $pressing->id,
            'nom' => 'Utilisateur test',
            'email' => $role.'-'.$pressing->id.'@example.com',
            'password' => 'password',
            'role' => $role,
            'actif' => true,
        ]);
    }

    private function createDepot(User $user, string $ticket): Depot
    {
        $client = Client::create([
            'pressing_id' => $user->pressing_id,
            'nom' => 'Client test',
            'telephone' => '01'.str_pad((string) $user->id, 8, '0', STR_PAD_LEFT),
        ]);

        return Depot::create([
            'pressing_id' => $user->pressing_id,
            'numero_ticket' => $ticket,
            'client_id' => $client->id,
            'user_id' => $user->id,
            'date_depot' => now(),
            'date_retrait_prevue' => today(),
        ]);
    }

    private function createExpense(User $user, string $label, int $amount, string $paymentMethod): Depense
    {
        $category = CategorieDepense::firstOrCreate([
            'pressing_id' => $user->pressing_id,
            'nom' => 'Fournitures',
        ]);

        return Depense::create([
            'pressing_id' => $user->pressing_id,
            'categorie_depense_id' => $category->id,
            'user_id' => $user->id,
            'libelle' => $label,
            'montant' => $amount,
            'date_depense' => now(),
            'mode_paiement' => $paymentMethod,
        ]);
    }
}
