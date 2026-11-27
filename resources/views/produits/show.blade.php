@extends('layouts.app')

@section('title', $produit->nom . ' — Fiche Stock')
@section('page-title', $produit->nom)
@section('page-subtitle', 'Fiche détaillée, indicateurs et historique des mouvements')

@php
    $enAlerte = $produit->stock_actuel <= $produit->seuil_alerte;
    $stockVal = (float) $produit->stock_actuel;
    $seuil    = (float) $produit->seuil_alerte;
@endphp

@section('content')
<div class="space-y-6">

    {{-- En-tête --}}
    <div class="bg-white rounded-xl border border-slate-200/80 p-5 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-slate-900 text-white font-bold text-sm flex items-center justify-center shrink-0 uppercase shadow-xs">
                {{ strtoupper(substr($produit->nom, 0, 2)) }}
            </div>
            <div>
                <h1 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight">{{ $produit->nom }}</h1>
                <div class="flex flex-wrap items-center gap-2 mt-1 text-xs text-slate-500">
                    <span class="inline-flex items-center px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-medium">
                        {{ $produit->categorie?->nom ?? 'Sans catégorie' }}
                    </span>
                    <span>&bull;</span>
                    <span>Unité : <strong>{{ $produit->unite }}</strong></span>
                    @if($produit->contenance)
                        <span>&bull;</span>
                        <span>{{ $produit->contenance }} {{ $produit->unite }}/{{ strtolower($produit->libelle_conditionnement ?? 'conditionnement') }}</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('produits.edit', $produit) }}"
               class="px-3.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition shadow-xs">
                Modifier
            </a>
            <a href="{{ route('produits.index') }}"
               class="px-3.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 text-xs font-medium transition shadow-xs">
                Retour
            </a>
        </div>
    </div>

    {{-- Cartes indicateurs --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-xl border {{ $enAlerte ? 'border-rose-200 bg-rose-50/20' : 'border-slate-200/80' }} shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold {{ $enAlerte ? 'text-rose-600' : 'text-slate-500' }} uppercase tracking-wider">Stock actuel</span>
                @if($enAlerte)
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800 border border-rose-200">
                        Sous le seuil
                    </span>
                @else
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Disponible
                    </span>
                @endif
            </div>
            <div class="text-2xl font-bold {{ $enAlerte ? 'text-rose-600' : 'text-slate-900' }} mt-2 tabular-nums">
                {{ $stockVal }} <span class="text-xs font-normal text-slate-400">{{ $produit->unite }}</span>
            </div>
            <p class="text-xs text-slate-400 mt-1">Quantité présente en réserve</p>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Seuil d'alerte</span>
            <div class="text-2xl font-bold text-slate-900 mt-2 tabular-nums">
                {{ $seuil }} <span class="text-xs font-normal text-slate-400">{{ $produit->unite }}</span>
            </div>
            <p class="text-xs text-slate-400 mt-1">Avertissement automatique</p>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Prix d'achat moyen</span>
            <div class="text-2xl font-bold text-slate-900 mt-2 tabular-nums">
                {{ number_format($produit->prix_achat_moyen, 0, ',', ' ') }} <span class="text-xs font-normal text-slate-400">FCFA</span>
            </div>
            <p class="text-xs text-slate-400 mt-1">Par {{ strtolower($produit->unite) }}</p>
        </div>
    </div>

    {{-- Grille principale : Ajustement & Historique --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Formulaire d'ajustement --}}
        <div class="bg-white rounded-xl border border-slate-200/80 p-5 shadow-xs space-y-4">
            <div class="pb-3 border-b border-slate-100">
                <h3 class="font-bold text-slate-900 text-sm">Ajuster le stock</h3>
                <p class="text-xs text-slate-500 mt-0.5">Enregistrer une entrée, sortie ou perte manuelle.</p>
            </div>

            <form method="POST" action="{{ route('produits.ajuster-stock', $produit) }}" class="space-y-4">
                @csrf
                <div>
                    <label for="type" class="block text-xs font-semibold text-slate-700 mb-1">
                        Type de mouvement <span class="text-rose-500">*</span>
                    </label>
                    <select id="type" name="type" required
                            class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                        <option value="entree">Entrée de stock (+)</option>
                        <option value="sortie">Sortie manuelle (-)</option>
                        <option value="perte">Perte / Avarie (-)</option>
                        <option value="ajustement">Ajustement inventaire (valeur exacte)</option>
                    </select>
                </div>

                <div>
                    <label for="quantite" class="block text-xs font-semibold text-slate-700 mb-1">
                        Quantité ({{ $produit->unite }}) <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" id="quantite" name="quantite" min="0" step="0.001" required placeholder="0"
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                </div>

                <div>
                    <label for="motif" class="block text-xs font-semibold text-slate-700 mb-1">
                        Motif de l'ajustement <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="motif" name="motif" required placeholder="Ex: Inventaire mensuel, Casse bidon..."
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                </div>

                <button type="submit"
                        class="w-full py-2.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs shadow-xs transition active:scale-[0.99]">
                    Enregistrer le mouvement
                </button>
            </form>
        </div>

        {{-- Tableau des mouvements --}}
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="p-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                <div>
                    <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Mouvements récents</h3>
                    <p class="text-[11px] text-slate-500 mt-0.5">Traçabilité complète des entrées et consommations</p>
                </div>
                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-slate-100 text-slate-700">
                    {{ $mouvements->total() }} mouvement(s)
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/70 border-b border-slate-200 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">
                            <th class="py-3 px-4">Date</th>
                            <th class="py-3 px-4">Type</th>
                            <th class="py-3 px-4">Quantité</th>
                            <th class="py-3 px-4">Stock après</th>
                            <th class="py-3 px-4">Motif</th>
                            <th class="py-3 px-4">Opérateur</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($mouvements as $mouvement)
                        @php
                            $badgeClass = match($mouvement->type) {
                                'entree'     => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'sortie'     => 'bg-amber-50 text-amber-700 border-amber-200',
                                'perte'      => 'bg-rose-50 text-rose-700 border-rose-200',
                                'ajustement' => 'bg-blue-50 text-blue-700 border-blue-200',
                                default      => 'bg-slate-100 text-slate-600 border-slate-200',
                            };
                            $labelType = match($mouvement->type) {
                                'entree'     => 'Entrée',
                                'sortie'     => 'Sortie',
                                'perte'      => 'Perte',
                                'ajustement' => 'Ajustement',
                                default      => ucfirst($mouvement->type),
                            };
                            $isPositif = in_array($mouvement->type, ['entree', 'ajustement'], true) && $mouvement->quantite > 0;
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3 px-4">
                                <span class="font-semibold text-slate-900">{{ $mouvement->date_mouvement->format('d/m/Y') }}</span>
                                <span class="block text-[10px] text-slate-400 font-mono">{{ $mouvement->date_mouvement->format('H:i') }}</span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold border {{ $badgeClass }}">
                                    {{ $labelType }}
                                </span>
                            </td>
                            <td class="py-3 px-4 tabular-nums font-bold {{ $isPositif ? 'text-emerald-600' : 'text-slate-900' }}">
                                {{ $isPositif ? '+' : '' }}{{ (float) $mouvement->quantite }} <span class="text-[10px] text-slate-400 font-normal">{{ $produit->unite }}</span>
                            </td>
                            <td class="py-3 px-4 tabular-nums font-semibold text-slate-800">
                                {{ (float) $mouvement->stock_apres }} <span class="text-[10px] text-slate-400 font-normal">{{ $produit->unite }}</span>
                            </td>
                            <td class="py-3 px-4 text-slate-600">
                                {{ $mouvement->motif ?? '—' }}
                            </td>
                            <td class="py-3 px-4 text-slate-600">
                                {{ $mouvement->user?->nom ?? 'Système' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">
                                Aucun mouvement de stock enregistré pour ce produit.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            @if($mouvements->hasPages())
                <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $mouvements->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
