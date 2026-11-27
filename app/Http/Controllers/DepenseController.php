<?php

namespace App\Http\Controllers;

use App\Models\CategorieDepense;
use App\Models\Depense;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DepenseController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [new Middleware('role:admin,gerant')];
    }

    public function index(Request $request): View
    {
        $query = Depense::with('categorie')->orderByDesc('date_depense');

        if ($request->filled('categorie')) {
            $query->where('categorie_depense_id', $request->categorie);
        }
        if ($request->filled('date_debut')) {
            $query->whereDate('date_depense', '>=', $request->date_debut);
        }
        if ($request->filled('date_fin')) {
            $query->whereDate('date_depense', '<=', $request->date_fin);
        }

        $depenses     = $query->paginate(15)->withQueryString();
        // On affiche toutes les catégories dans l'index pour pouvoir filtrer si besoin
        $categories   = CategorieDepense::orderBy('nom')->get();
        $totalMois    = Depense::where('date_depense', '>=', now()->startOfMonth())->sum('montant');
        $parCategorie = Depense::where('date_depense', '>=', now()->startOfMonth())
            ->with('categorie')
            ->selectRaw('categorie_depense_id, SUM(montant) as total')
            ->groupBy('categorie_depense_id')
            ->get();

        return view('depenses.index', compact('depenses', 'categories', 'totalMois', 'parCategorie'));
    }

    public function create(): View
    {
        // On exclut la catégorie d'achat de produits pour l'empêcher dans le formulaire de caisse
        $categories = CategorieDepense::where('nom', '!=', 'Achats de produits')
            ->orderBy('nom')
            ->get();

        return view('depenses.form', ['depense' => new Depense, 'categories' => $categories]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        
        // Double sécurité : Empêcher l'utilisateur de soumettre manuellement la catégorie interdite
        $categorieInterdite = CategorieDepense::where('id', $data['categorie_depense_id'])
            ->where('nom', 'Achats de produits')
            ->exists();
            
        abort_if($categorieInterdite, 403, "Les achats de produits doivent être enregistrés via le module Achats Fournisseurs.");

        $data['user_id'] = $request->user()->id;
        Depense::create($data);

        return redirect()->route('depenses.index')->with('success', 'Dépense enregistrée.');
    }
   
    public function edit(Depense $depense): View
    {
        $this->verifierModifiable($depense);

        // Pour l'édition, on exclut la catégorie interdite SAUF si la dépense actuelle l'utilise déjà (pour ne pas bloquer l'affichage)
        $categories = CategorieDepense::where('nom', '!=', 'Achats de produits')
            ->orWhere('id', $depense->categorie_depense_id)
            ->orderBy('nom')
            ->get();

        return view('depenses.form', ['depense' => $depense, 'categories' => $categories]);
    }

    public function update(Request $request, Depense $depense): RedirectResponse
    {
        $this->verifierModifiable($depense);
        
        $data = $request->validate($this->rules());

        $categorieInterdite = CategorieDepense::where('id', $data['categorie_depense_id'])
            ->where('nom', 'Achats de produits')
            ->exists();
            
        abort_if($categorieInterdite, 403, "Les achats de produits doivent être enregistrés via le module Achats Fournisseurs.");

        $depense->update($data);

        return redirect()->route('depenses.index')->with('success', 'Dépense modifiée.');
    }

    public function destroy(Depense $depense): RedirectResponse
    {
        $this->verifierModifiable($depense);
        $depense->delete();

        return redirect()->route('depenses.index')->with('success', 'Dépense supprimée.');
    }

    private function verifierModifiable(Depense $depense): void
    {
        abort_if($depense->achat_id, 403, "Cette dépense provient d'un achat et ne peut pas être modifiée.");
    }

    private function rules(): array
    {
        return [
            'libelle'              => 'required|string|max:150',
            'montant'              => 'required|integer|min:1',
            'categorie_depense_id' => ['required', Rule::exists('categories_depenses', 'id')->where('pressing_id', $this->pressingId())],
            'date_depense'         => 'required|date',
            'mode_paiement'        => 'required|in:especes,orange_money,mtn_money,wave,autre',
        ];
    }
}