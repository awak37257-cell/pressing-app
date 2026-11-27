@extends('layouts.app')

@php $edition = isset($produit) && $produit->exists; @endphp

@section('title', $edition ? 'Modifier le produit' : 'Nouveau produit')
@section('page-title', $edition ? 'Modifier le produit' : 'Nouveau produit')
@section('page-subtitle', 'Gestion des caractéristiques, unités et seuils de stock')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    {{-- En-tête --}}
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight">
                {{ $edition ? 'Modifier le produit' : 'Ajouter un produit' }}
            </h2>
            <p class="text-xs text-slate-500 mt-0.5">
                {{ $edition ? 'Mettez à jour les caractéristiques de ce consommable' : 'Renseignez les détails du produit et ses unités de mesure' }}
            </p>
        </div>
        <a href="{{ route('produits.index') }}"
           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition shadow-xs">
            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Retour
        </a>
    </div>

    {{-- Formulaire --}}
    <form method="POST" action="{{ $edition ? route('produits.update', $produit) : route('produits.store') }}" class="space-y-6">
        @csrf
        @if($edition) @method('PUT') @endif

        <div class="bg-white rounded-xl border border-slate-200/80 p-6 shadow-xs space-y-5">
            <div class="border-b border-slate-100 pb-3">
                <h3 class="font-bold text-slate-900 text-sm">Caractéristiques générales</h3>
            </div>

            {{-- Nom du produit --}}
            <div>
                <label for="nom" class="block text-xs font-semibold text-slate-700 mb-1">
                    Nom du produit <span class="text-rose-500">*</span>
                </label>
                <input type="text" id="nom" name="nom" required
                       value="{{ old('nom', $edition ? $produit->nom : '') }}"
                       placeholder="Ex: Détergent liquide actif, Cintres métalliques..."
                       class="w-full px-3 py-2 rounded-lg border {{ $errors->has('nom') ? 'border-rose-400' : 'border-slate-300' }} text-xs font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                @error('nom')<p class="text-rose-500 text-xs font-medium mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Catégorie & Unité --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="categorie_produit_id" class="block text-xs font-semibold text-slate-700 mb-1">
                        Catégorie
                    </label>
                    <select id="categorie_produit_id" name="categorie_produit_id"
                            class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                        <option value="">Sélectionner une catégorie</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(old('categorie_produit_id', $edition ? $produit->categorie_produit_id : '') == $cat->id)>
                                {{ $cat->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="unite" class="block text-xs font-semibold text-slate-700 mb-1">
                        Unité de mesure <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="unite" name="unite" required
                           value="{{ old('unite', $edition ? $produit->unite : '') }}"
                           placeholder="Ex: L, kg, unité, rouleau..."
                           class="w-full px-3 py-2 rounded-lg border {{ $errors->has('unite') ? 'border-rose-400' : 'border-slate-300' }} text-xs font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                    @error('unite')<p class="text-rose-500 text-xs font-medium mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Prix moyen --}}
            <div>
                <label for="prix_achat_moyen" class="block text-xs font-semibold text-slate-700 mb-1">
                    Prix d'achat unitaire indicatif (FCFA)
                </label>
                <input type="number" id="prix_achat_moyen" name="prix_achat_moyen" min="0" step="1"
                       value="{{ old('prix_achat_moyen', $edition ? $produit->prix_achat_moyen : '') }}"
                       placeholder="0"
                       class="w-full sm:w-1/2 px-3 py-2 rounded-lg border border-slate-300 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
            </div>

            {{-- Conditionnement --}}
            <div class="border-t border-slate-100 pt-4">
                <h3 class="font-bold text-slate-900 text-xs uppercase tracking-wider mb-3">Conditionnement d'achat (optionnel)</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="contenance" class="block text-xs font-semibold text-slate-700 mb-1">Contenance par emballage</label>
                        <input type="number" id="contenance" name="contenance" min="0" step="0.001"
                               value="{{ old('contenance', $edition ? $produit->contenance : '') }}"
                               placeholder="Ex: 20 (pour 20 litres par bidon)"
                               class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                    </div>
                    <div>
                        <label for="libelle_conditionnement" class="block text-xs font-semibold text-slate-700 mb-1">Nom du conditionnement</label>
                        <input type="text" id="libelle_conditionnement" name="libelle_conditionnement" maxlength="50"
                               value="{{ old('libelle_conditionnement', $edition ? $produit->libelle_conditionnement : '') }}"
                               placeholder="Ex: Bidon, Carton, Sac..."
                               class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                    </div>
                </div>
            </div>

            {{-- Stock & Seuil --}}
            <div class="border-t border-slate-100 pt-4">
                <h3 class="font-bold text-slate-900 text-xs uppercase tracking-wider mb-3">Gestion des stocks & Alertes</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="stock_actuel" class="block text-xs font-semibold text-slate-700 mb-1">
                            {{ $edition ? 'Stock actuel' : 'Stock de départ' }} <span class="text-rose-500">*</span>
                        </label>
                        <input type="number" id="stock_actuel" name="stock_actuel" min="0" step="0.001" required
                               value="{{ old('stock_actuel', $edition ? $produit->stock_actuel : 0) }}"
                               class="w-full px-3 py-2 rounded-lg border {{ $errors->has('stock_actuel') ? 'border-rose-400' : 'border-slate-300' }} text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                        @error('stock_actuel')<p class="text-rose-500 text-xs font-medium mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="seuil_alerte" class="block text-xs font-semibold text-slate-700 mb-1">
                            Seuil d'alerte <span class="text-rose-500">*</span>
                        </label>
                        <input type="number" id="seuil_alerte" name="seuil_alerte" min="0" step="0.001" required
                               value="{{ old('seuil_alerte', $edition ? $produit->seuil_alerte : 5) }}"
                               class="w-full px-3 py-2 rounded-lg border {{ $errors->has('seuil_alerte') ? 'border-rose-400' : 'border-slate-300' }} text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                        <p class="text-[11px] text-slate-400 mt-1">Alerte déclenchée si le stock passe sous ce chiffre.</p>
                        @error('seuil_alerte')<p class="text-rose-500 text-xs font-medium mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('produits.index') }}"
               class="px-4 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition shadow-xs">
                Annuler
            </a>
            <button type="submit"
                    class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs shadow-xs transition active:scale-[0.99]">
                {{ $edition ? 'Mettre à jour le produit' : 'Créer le produit' }}
            </button>
        </div>
    </form>
</div>
@endsection
