@extends('layouts.app')

@section('title', 'Produits & Consommables')
@section('page-title', 'Produits & Stock')
@section('page-subtitle', 'Gestion des consommables, détergents et réapprovisionnements')

@section('content')
<div class="space-y-6">

    {{-- En-tête --}}
    <div class="bg-white rounded-xl border border-slate-200/80 p-5 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight">Catalogue des consommables</h2>
            <p class="text-xs text-slate-500 mt-0.5">Suivi des stocks de détergents, housses, cintres et produits de nettoyage.</p>
        </div>
        <div class="flex items-center gap-2">
            @if(in_array(strtolower(trim(auth()->user()->role ?? '')), ['admin', 'gerant'], true))
                <a href="{{ route('services.index') }}#categories-produits"
                   class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition shadow-xs">
                    Catégories
                </a>
                <a href="{{ route('produits.create') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs transition shadow-xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    Nouveau produit
                </a>
            @endif
        </div>
    </div>

    {{-- Statistiques Stock --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Références actives</span>
            <div class="text-2xl font-bold text-slate-900 mt-1 tabular-nums">{{ $produits->total() }}</div>
            <p class="text-xs text-slate-400 mt-1">Articles suivis en stock</p>
        </div>

        <div class="bg-white p-5 rounded-xl border {{ $totalAlerte > 0 ? 'border-rose-200 bg-rose-50/20' : 'border-slate-200/80' }} shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold {{ $totalAlerte > 0 ? 'text-rose-600' : 'text-slate-500' }} uppercase tracking-wider">Alertes de stock</span>
                @if($totalAlerte > 0)
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800 border border-rose-200">
                        Réapprovisionner
                    </span>
                @else
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Niveau normal
                    </span>
                @endif
            </div>
            <div class="text-2xl font-bold {{ $totalAlerte > 0 ? 'text-rose-600' : 'text-slate-900' }} mt-1 tabular-nums">{{ $totalAlerte }}</div>
            <p class="text-xs text-slate-400 mt-1">Sous le seuil d'alerte défini</p>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Familles de produits</span>
            <div class="text-2xl font-bold text-slate-900 mt-1 tabular-nums">{{ $categories->count() }}</div>
            <p class="text-xs text-slate-400 mt-1">Catégories de consommables</p>
        </div>
    </div>

    {{-- Filtres & Tableau --}}
    <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
        {{-- Filtres --}}
        <div class="p-4 border-b border-slate-100 bg-slate-50/50">
            <form method="GET" action="{{ route('produits.index') }}" class="flex flex-col lg:flex-row gap-3 lg:items-center justify-between">
                <div class="flex flex-wrap gap-2.5 items-center flex-1">
                    {{-- Recherche --}}
                    <div class="relative flex-1 min-w-[200px] max-w-sm">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher un produit..."
                               class="w-full pl-8 pr-3 py-1.5 rounded-lg border border-slate-300 text-xs text-slate-800 bg-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                        <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>

                    {{-- Catégorie --}}
                    <select name="categorie"
                            class="px-3 py-1.5 rounded-lg border border-slate-300 text-xs text-slate-700 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                        <option value="">Toutes les catégories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(request('categorie') == $cat->id)>{{ $cat->nom }}</option>
                        @endforeach
                    </select>

                    {{-- Alertes seules --}}
                    <label class="flex items-center gap-1.5 text-xs text-slate-700 cursor-pointer bg-white px-2.5 py-1.5 rounded-lg border border-slate-300 shadow-2xs">
                        <input type="checkbox" name="alerte" value="1" @checked(request()->boolean('alerte'))
                               class="rounded border-slate-300 text-blue-600 focus:ring-blue-600">
                        <span>Alertes de stock uniquement</span>
                    </label>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-semibold text-xs transition shadow-xs">
                        Filtrer
                    </button>
                    @if(request()->hasAny(['search', 'categorie', 'alerte']))
                        <a href="{{ route('produits.index') }}" class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 text-xs font-medium transition shadow-xs">
                            Réinitialiser
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Tableau --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-200 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">
                        <th class="py-3 px-4">Produit</th>
                        <th class="py-3 px-4">Catégorie</th>
                        <th class="py-3 px-4">Unité</th>
                        <th class="py-3 px-4">Stock disponible</th>
                        <th class="py-3 px-4">Seuil alerte</th>
                        <th class="py-3 px-4">Prix moyen</th>
                        <th class="py-3 px-4">Statut</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                @forelse($produits as $produit)
                    @php
                        $enAlerte = $produit->stock_actuel <= $produit->seuil_alerte;
                    @endphp
                    <tr class="hover:bg-slate-50/80 transition-colors {{ $enAlerte ? 'bg-rose-50/20' : '' }}">
                        <td class="py-3 px-4">
                            <a href="{{ route('produits.show', $produit) }}" class="font-bold text-slate-900 hover:text-blue-600 transition">
                                {{ $produit->nom }}
                            </a>
                            <span class="block text-[10px] text-slate-400 font-mono mt-0.5">Réf. #{{ str_pad($produit->id, 4, '0', STR_PAD_LEFT) }}</span>
                        </td>
                        <td class="py-3 px-4">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-slate-100 text-slate-700">
                                {{ $produit->categorie?->nom ?? '—' }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-slate-600 font-medium">
                            {{ $produit->unite }}
                        </td>
                        <td class="py-3 px-4 tabular-nums">
                            <span class="font-bold text-sm {{ $enAlerte ? 'text-rose-600' : 'text-slate-900' }}">
                                {{ (float) $produit->stock_actuel }}
                            </span>
                            <span class="text-[10px] text-slate-400 font-normal ml-0.5">{{ $produit->unite }}</span>
                        </td>
                        <td class="py-3 px-4 text-slate-500 tabular-nums">
                            {{ (float) $produit->seuil_alerte }} {{ $produit->unite }}
                        </td>
                        <td class="py-3 px-4 font-medium text-slate-900 tabular-nums">
                            {{ number_format($produit->prix_achat_moyen, 0, ',', ' ') }} <span class="text-[10px] text-slate-400 font-normal">F</span>
                        </td>
                        <td class="py-3 px-4">
                            @if($enAlerte)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                    Stock bas
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Conforme
                                </span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('produits.show', $produit) }}"
                                   class="px-2 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition">
                                    Fiche
                                </a>
                                @if(in_array(strtolower(trim(auth()->user()->role ?? '')), ['admin', 'gerant'], true))
                                    <a href="{{ route('produits.edit', $produit) }}"
                                       class="p-1 rounded text-slate-400 hover:text-blue-600 transition" title="Modifier">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                        </svg>
                                    </a>
                                    <form method="POST" action="{{ route('produits.destroy', $produit) }}" class="inline"
                                          onsubmit="return confirm('Confirmer la suppression de ce produit ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1 rounded text-slate-400 hover:text-rose-600 transition" title="Supprimer">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="py-8 text-center text-slate-400">
                            Aucun produit correspondant trouvé.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if($produits->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $produits->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
