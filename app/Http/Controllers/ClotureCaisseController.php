<?php

namespace App\Http\Controllers;

use App\Models\ClotureCaisse;
use App\Models\Depense;
use App\Models\Paiement;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ClotureCaisseController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [new Middleware('role:admin,gerant,caissier')];
    }

    // Affirmer la liste des clôtures et le formulaire du jour
    public function index(Request $request)
    {
        $pressingId = auth()->user()->pressing_id;
        $dateCible = $request->input('date', Carbon::today()->toDateString());

        // Récupérer les paiements de la date choisie pour le pressing
        $paiementsJour = Paiement::whereHas('depot', function ($query) use ($pressingId) {
            $query->where('pressing_id', $pressingId);
        })
            ->whereDate('date_paiement', $dateCible)
            ->with(['depot.client', 'user'])
            ->orderBy('date_paiement')
            ->get();

        $depensesEspecesJour = Depense::with('user')
            ->where('pressing_id', $pressingId)
            ->where('mode_paiement', 'especes')
            ->whereDate('date_depense', $dateCible)
            ->orderBy('date_depense')
            ->get();
        $totalDepensesEspeces = $depensesEspecesJour->sum('montant');

        // Calculer les totaux par mode de paiement
        $totauxParMode = [
            'especes' => $paiementsJour->where('mode', 'especes')->sum('montant'),
            'wave' => $paiementsJour->where('mode', 'wave')->sum('montant'),
            'orange_money' => $paiementsJour->where('mode', 'orange_money')->sum('montant'),
            'mtn_money' => $paiementsJour->where('mode', 'mtn_money')->sum('montant'),
            'carte' => $paiementsJour->where('mode', 'carte')->sum('montant'),
        ];

        $totalGeneral = array_sum($totauxParMode);

        // Vérifier si une clôture a déjà été faite pour cette date
        $clotureExistante = ClotureCaisse::where('pressing_id', $pressingId)
            ->whereDate('date_cloture', $dateCible)
            ->first();
        $fondsInitial = $clotureExistante?->fonds_initial ?? 0;
        $totalEspecesAttendu = $fondsInitial + $totauxParMode['especes'] - $totalDepensesEspeces;

        // Historique des clôtures précédentes
        $historique = ClotureCaisse::where('pressing_id', $pressingId)
            ->latest('date_cloture')
            ->paginate(10);

        return view('caisse.cloture', compact(
            'totauxParMode',
            'totalGeneral',
            'totalDepensesEspeces',
            'totalEspecesAttendu',
            'depensesEspecesJour',
            'fondsInitial',
            'dateCible',
            'clotureExistante',
            'historique',
            'paiementsJour'
        ));
    }

    // Enregistrer la clôture de caisse
    public function store(Request $request)
    {
        $data = $request->validate([
            'date_cloture' => 'required|date|before_or_equal:today',
            'fonds_initial' => 'required|integer|min:0',
            'montant_physique_declare' => 'required|integer|min:0',
            'commentaire' => 'nullable|string|max:500',
        ]);

        $pressingId = auth()->user()->pressing_id;
        $dateCible = $data['date_cloture'];

        // Recalculer les totaux par sécurité
        $paiementsJour = Paiement::whereHas('depot', function ($query) use ($pressingId) {
            $query->where('pressing_id', $pressingId);
        })
            ->whereDate('date_paiement', $dateCible)
            ->get();
        $totalDepensesEspeces = Depense::where('pressing_id', $pressingId)
            ->where('mode_paiement', 'especes')
            ->whereDate('date_depense', $dateCible)
            ->sum('montant');

        $totalEspeces = $paiementsJour->where('mode', 'especes')->sum('montant');
        $totalWave = $paiementsJour->where('mode', 'wave')->sum('montant');
        $totalOrange = $paiementsJour->where('mode', 'orange_money')->sum('montant');
        $totalMtn = $paiementsJour->where('mode', 'mtn_money')->sum('montant');
        $totalCarte = $paiementsJour->where('mode', 'carte')->sum('montant');
        $totalGeneral = $totalEspeces + $totalWave + $totalOrange + $totalMtn + $totalCarte;

        $montantPhysique = $data['montant_physique_declare'];
        $totalEspecesAttendu = $data['fonds_initial'] + $totalEspeces - $totalDepensesEspeces;
        $ecart = $montantPhysique - $totalEspecesAttendu;

        ClotureCaisse::updateOrCreate(
            [
                'pressing_id' => $pressingId,
                'date_cloture' => $dateCible,
            ],
            [
                'user_id' => auth()->id(),
                'fonds_initial' => $data['fonds_initial'],
                'total_especes' => $totalEspeces,
                'total_depenses_especes' => $totalDepensesEspeces,
                'total_wave' => $totalWave,
                'total_orange' => $totalOrange,
                'total_mtn' => $totalMtn,
                'total_carte' => $totalCarte,
                'total_general' => $totalGeneral,
                'montant_physique_declare' => $montantPhysique,
                'ecart' => $ecart,
                'commentaire' => $data['commentaire'] ?? null,
            ]
        );

        return redirect()->route('caisse.cloture', ['date' => $dateCible])
            ->with('success', 'La clôture de caisse a été enregistrée avec succès.');
    }
}
