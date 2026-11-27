@extends('layouts.app')

@section('title', 'Nouvel achat')
@section('page-title', 'Nouvel achat')
@section('page-subtitle', 'Approvisionnement et mise à jour automatique des stocks')

@section('content')
<form method="POST" action="{{ route('achats.store') }}" class="max-w-5xl mx-auto space-y-6 pb-24">
    @csrf

    {{-- En-tête --}}
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight">Créer un bon de commande</h2>
            <p class="text-xs text-slate-500 mt-0.5">Renseignez le fournisseur, les articles approvisionnés et validez l'achat.</p>
        </div>
        <a href="{{ route('achats.index') }}"
           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition shadow-xs">
            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Retour
        </a>
    </div>

    {{-- Section 1 : Infos générales --}}
    <div class="bg-white rounded-xl border border-slate-200/80 p-6 shadow-xs space-y-4">
        <div class="border-b border-slate-100 pb-3">
            <h3 class="font-bold text-slate-900 text-sm">Informations générales</h3>
            <p class="text-xs text-slate-500 mt-0.5">Fournisseur, date et moyen de règlement</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            {{-- Fournisseur --}}
            <div>
                <label for="fournisseur_id" class="block text-xs font-semibold text-slate-700 mb-1">
                    Fournisseur <span class="text-rose-500">*</span>
                </label>
                <select id="fournisseur_id" name="fournisseur_id" required
                        class="w-full px-3 py-2 rounded-lg border {{ $errors->has('fournisseur_id') ? 'border-rose-400' : 'border-slate-300' }} text-xs text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                    <option value="">Sélectionner un fournisseur</option>
                    @foreach($fournisseurs as $f)
                        <option value="{{ $f->id }}" @selected(old('fournisseur_id') == $f->id)>{{ $f->nom }}</option>
                    @endforeach
                </select>
                @error('fournisseur_id')<p class="text-rose-500 text-xs font-medium mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Date --}}
            <div>
                <label for="date_achat" class="block text-xs font-semibold text-slate-700 mb-1">
                    Date de commande <span class="text-rose-500">*</span>
                </label>
                <input type="date" id="date_achat" name="date_achat" required
                       value="{{ old('date_achat', now()->format('Y-m-d')) }}" max="{{ now()->format('Y-m-d') }}"
                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
            </div>

            {{-- Mode de paiement --}}
            <div>
                <label for="mode_paiement" class="block text-xs font-semibold text-slate-700 mb-1">
                    Mode de règlement <span class="text-rose-500">*</span>
                </label>
                <select id="mode_paiement" name="mode_paiement" required
                        class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                    <option value="especes">Espèces</option>
                    <option value="wave">Wave</option>
                    <option value="orange_money">Orange Money</option>
                    <option value="mtn_money">MTN Money</option>
                    <option value="autre">Virement / Autre</option>
                </select>
            </div>
        </div>
    </div>

    {{-- Section 2 : Lignes de produits --}}
    <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-slate-900 text-xs uppercase tracking-wider">Articles commandés</h3>
                <p class="text-[11px] text-slate-500 mt-0.5">Ajoutez les produits et leurs prix unitaires d'achat.</p>
            </div>
            <button type="button" id="ajouter"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs transition shadow-xs">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Ajouter une ligne
            </button>
        </div>

        <div class="p-4 sm:p-6 space-y-3" id="lignes"></div>

        @error('lignes')<p class="text-rose-500 text-xs px-6 pb-3">{{ $message }}</p>@enderror
        @foreach($errors->get('lignes.*') as $messages)
            @foreach($messages as $m)<p class="text-rose-500 text-xs px-6 pb-1">{{ $m }}</p>@endforeach
        @endforeach
    </div>

    {{-- Barre fixe inférieure : Total & Validation --}}
    <div class="fixed bottom-0 left-0 right-0 lg:left-64 bg-white/95 backdrop-blur-md border-t border-slate-200 p-4 shadow-lg z-20">
        <div class="max-w-5xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total de l'approvisionnement :</span>
                <span class="text-xl sm:text-2xl font-bold text-slate-900 tabular-nums">
                    <span id="total">0</span> <span class="text-xs font-normal text-slate-400">FCFA</span>
                </span>
            </div>

            <div class="flex items-center gap-3 w-full sm:w-auto">
                <a href="{{ route('achats.index') }}"
                   class="flex-1 sm:flex-none px-4 py-2 text-center rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition shadow-xs">
                    Annuler
                </a>
                <button type="submit"
                        class="flex-1 sm:flex-none px-5 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs shadow-xs transition active:scale-[0.99]">
                    Valider le bon d'achat
                </button>
            </div>
        </div>
    </div>
</form>

<script>
const produits = {{ Illuminate\Support\Js::from($produits->map(fn ($produit) => [
    'id' => $produit->id,
    'nom' => $produit->nom,
    'categorie_id' => $produit->categorie_produit_id,
    'unite' => $produit->unite,
    'contenance' => $produit->contenance,
    'libelle' => $produit->libelle_conditionnement ?? '',
])->values()) }};
const categoriesFournisseurs = {{ Illuminate\Support\Js::from($fournisseurs->mapWithKeys(fn ($fournisseur) => [
    $fournisseur->id => $fournisseur->categories->modelKeys(),
])->all()) }};
const anciennesLignes = {{ Illuminate\Support\Js::from(old('lignes', [])) }};
let index = 0;

function mettreAJourProduits(select, valeurSelectionnee = select.value) {
    const fournisseurId = document.getElementById('fournisseur_id').value;
    const categories = categoriesFournisseurs[fournisseurId] || [];
    const produitsDisponibles = produits.filter(produit =>
        categories.some(categorieId => String(categorieId) === String(produit.categorie_id))
    );
    const selectionValide = produitsDisponibles.some(produit => String(produit.id) === String(valeurSelectionnee));

    select.replaceChildren(new Option(
        fournisseurId ? (produitsDisponibles.length ? '— Sélectionner un produit —' : 'Aucun produit pour ce fournisseur') : '— Choisir un fournisseur d’abord —',
        ''
    ));

    produitsDisponibles.forEach(produit => select.add(new Option(`${produit.nom} (${produit.unite})`, produit.id)));
    select.value = selectionValide ? valeurSelectionnee : '';
}

function ajouterLigne() {
    const num = index + 1;
    const ancienneLigne = anciennesLignes[index] || {};
    const div = document.createElement('div');
    div.className = 'line-item rounded-xl border border-slate-200/80 bg-slate-50/50 p-4 transition hover:bg-white hover:shadow-xs';

    div.innerHTML = `
        <div class="grid grid-cols-12 gap-3 items-end">
            <div class="col-span-12 md:col-span-5">
                <label class="text-[11px] font-semibold text-slate-600 block mb-1">Produit *</label>
                <select name="lignes[${index}][produit_id]" class="produit w-full px-3 py-2 rounded-lg border border-slate-300 text-xs text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600" required>
                    <option value="">— Sélectionner —</option>
                </select>
            </div>
            <div class="col-span-6 md:col-span-3">
                <label class="qte-label text-[11px] font-semibold text-slate-600 block mb-1">Quantité *</label>
                <input type="number" name="lignes[${index}][quantite]" min="0.001" step="0.001"
                       class="qte w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600" required>
            </div>
            <div class="col-span-5 md:col-span-3">
                <label class="pu-label text-[11px] font-semibold text-slate-600 block mb-1">Prix unitaire (FCFA) *</label>
                <input type="number" name="lignes[${index}][prix_unitaire]" min="0" step="1"
                       class="pu w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600" required>
            </div>
            <div class="col-span-1 md:col-span-1 text-right">
                <button type="button" class="sup p-2 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition" title="Supprimer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <div class="mt-2.5 pt-2.5 border-t border-slate-200/60 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 text-xs">
            <label class="cond-wrap hidden inline-flex items-center gap-1.5 text-slate-600 cursor-pointer">
                <input type="checkbox" name="lignes[${index}][conditionnement]" value="1" class="cond rounded border-slate-300 text-blue-600 focus:ring-blue-600">
                <span class="cond-texte text-blue-700 font-medium"></span>
            </label>
            <div class="ml-auto text-slate-500">
                Sous-total : <strong class="st text-slate-900 font-bold">0</strong> <span class="text-[10px] text-slate-400">FCFA</span>
            </div>
        </div>`;

    const select = div.querySelector('.produit');
    mettreAJourProduits(select, ancienneLigne.produit_id || '');
    div.querySelector('.qte').value = ancienneLigne.quantite ?? '';
    div.querySelector('.pu').value = ancienneLigne.prix_unitaire ?? '';
    div.querySelector('.cond').checked = Boolean(ancienneLigne.conditionnement);

    const majConditionnement = () => {
        const p = produits.find(x => String(x.id) === select.value);
        const wrap = div.querySelector('.cond-wrap');
        const coche = div.querySelector('.cond');

        if (p && p.contenance) {
            wrap.classList.remove('hidden');
            div.querySelector('.cond-texte').textContent =
                `Saisir en ${(p.libelle || 'emballage').toLowerCase()}s de ${p.contenance} ${p.unite}`;
        } else {
            wrap.classList.add('hidden');
            coche.checked = false;
        }

        const enCond = coche.checked && p && p.contenance;
        div.querySelector('.qte-label').innerHTML = enCond ? `Nombre d'emballages *` : 'Quantité *';
        div.querySelector('.pu-label').innerHTML  = enCond ? `Prix du conditionnement *` : 'Prix unitaire (FCFA) *';
        calculer();
    };

    select.addEventListener('change', majConditionnement);
    div.querySelector('.cond').addEventListener('change', majConditionnement);
    div.addEventListener('input', calculer);
    div.querySelector('.sup').addEventListener('click', () => {
        div.remove();
        calculer();
    });
    document.getElementById('lignes').appendChild(div);
    select.dispatchEvent(new Event('change'));
    index++;
}

function calculer() {
    let total = 0;
    document.querySelectorAll('.line-item').forEach(l => {
        const s = (parseFloat(l.querySelector('.qte').value) || 0) * (parseFloat(l.querySelector('.pu').value) || 0);
        l.querySelector('.st').textContent = Math.round(s).toLocaleString('fr-FR');
        total += s;
    });
    document.getElementById('total').textContent = Math.round(total).toLocaleString('fr-FR');
}

document.getElementById('ajouter').addEventListener('click', ajouterLigne);
document.getElementById('fournisseur_id').addEventListener('change', () => {
    document.querySelectorAll('.line-item .produit').forEach(select => {
        mettreAJourProduits(select, select.value);
        select.dispatchEvent(new Event('change'));
    });
});
ajouterLigne();
</script>
@endsection
