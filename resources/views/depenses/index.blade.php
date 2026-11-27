@extends('layouts.app')

@section('title', 'Dépenses')
@section('page-title', 'Dépenses')
@section('page-subtitle', 'Suivi des charges financières et sorties de caisse')

@section('content')
<div class="space-y-6">

    {{-- En-tête --}}
    <div class="bg-white rounded-xl border border-slate-200/80 p-5 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight">Journal des dépenses</h2>
            <p class="text-xs text-slate-500 mt-0.5">Charges opérationnelles, achats et décaissements du pressing.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('depenses.create') }}"
               class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs transition shadow-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Nouvelle dépense
            </a>
        </div>
    </div>

    {{-- Cartes de synthèse --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        {{-- Total mois --}}
        <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Total dépenses ce mois</span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                    {{ now()->translatedFormat('F Y') }}
                </span>
            </div>
            <div class="text-2xl font-bold text-rose-600 mt-2 tabular-nums">
                − {{ number_format($totalMois, 0, ',', ' ') }} <span class="text-xs font-semibold text-rose-400">FCFA</span>
            </div>
            <p class="text-xs text-slate-400 mt-1">Cumul des sorties enregistrées</p>
        </div>

        {{-- Répartition catégories --}}
        <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-xs md:col-span-2">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Répartition par catégorie</span>
                <span class="text-xs text-slate-400">{{ $parCategorie->count() }} catégorie(s)</span>
            </div>
            <div class="flex flex-wrap gap-2">
                @forelse($parCategorie as $p)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium bg-slate-50 border border-slate-200 text-slate-700">
                        <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                        {{ $p->categorie?->nom ?? 'Autre' }}
                        <span class="font-bold text-slate-900 ml-1">{{ number_format($p->total, 0, ',', ' ') }} F</span>
                    </span>
                @empty
                    <span class="text-xs text-slate-400 italic">Aucune dépense ce mois-ci.</span>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Filtres & Tableau --}}
    <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
        {{-- Filtres --}}
        <div class="p-4 border-b border-slate-100 bg-slate-50/50">
            <form method="GET" action="{{ route('depenses.index') }}" class="flex flex-col lg:flex-row gap-3 lg:items-center justify-between">
                <div class="flex flex-wrap gap-2.5 items-center">
                    {{-- Catégorie --}}
                    <select name="categorie"
                            class="px-3 py-1.5 rounded-lg border border-slate-300 text-xs text-slate-700 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                        <option value="">Toutes les catégories</option>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" @selected(request('categorie') == $c->id)>{{ $c->nom }}</option>
                        @endforeach
                    </select>

                    {{-- Dates --}}
                    <div class="flex items-center gap-1.5">
                        <input type="date" name="date_debut" value="{{ request('date_debut') }}"
                               class="px-2.5 py-1.5 rounded-lg border border-slate-300 text-xs text-slate-700 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs"
                               placeholder="Du">
                        <span class="text-slate-400 text-xs">→</span>
                        <input type="date" name="date_fin" value="{{ request('date_fin') }}"
                               class="px-2.5 py-1.5 rounded-lg border border-slate-300 text-xs text-slate-700 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs"
                               placeholder="Au">
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-semibold text-xs transition shadow-xs">
                        Filtrer
                    </button>
                    @if(request()->hasAny(['categorie', 'date_debut', 'date_fin']))
                        <a href="{{ route('depenses.index') }}" class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 text-xs font-medium transition shadow-xs">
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
                        <th class="py-3 px-4">Date</th>
                        <th class="py-3 px-4">Libellé</th>
                        <th class="py-3 px-4">Catégorie</th>
                        <th class="py-3 px-4">Mode</th>
                        <th class="py-3 px-4 text-right">Montant</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                @forelse($depenses as $d)
                    @php
                        $modeLabel = match($d->mode_paiement) {
                            'especes'      => 'Espèces',
                            'orange_money' => 'Orange Money',
                            'mtn_money'    => 'MTN Money',
                            'wave'         => 'Wave',
                            default        => 'Autre',
                        };
                    @endphp
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-3 px-4">
                            <span class="font-semibold text-slate-900">{{ $d->date_depense->format('d/m/Y') }}</span>
                            <span class="block text-[10px] text-slate-400 capitalize">{{ $d->date_depense->translatedFormat('l') }}</span>
                        </td>
                        <td class="py-3 px-4 font-medium text-slate-900">
                            {{ $d->libelle }}
                        </td>
                        <td class="py-3 px-4">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-slate-100 text-slate-700">
                                {{ $d->categorie?->nom ?? '—' }}
                            </span>
                        </td>
                        <td class="py-3 px-4">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium {{ $d->mode_paiement === 'especes' ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-slate-100 text-slate-700' }}">
                                {{ $modeLabel }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right tabular-nums">
                            <span class="font-bold text-rose-600">− {{ number_format($d->montant, 0, ',', ' ') }}</span>
                            <span class="text-[10px] text-slate-400 ml-0.5">FCFA</span>
                        </td>
                        <td class="py-3 px-4 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                @if($d->achat_id)
                                    <a href="{{ route('achats.show', $d->achat_id) }}"
                                       class="px-2 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-medium transition">
                                        Voir achat
                                    </a>
                                @else
                                    <a href="{{ route('depenses.edit', $d) }}"
                                       class="p-1.5 rounded text-slate-500 hover:text-blue-600 hover:bg-blue-50 transition" title="Modifier">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                        </svg>
                                    </a>
                                    <form method="POST" action="{{ route('depenses.destroy', $d) }}" class="inline"
                                          onsubmit="return confirm('Confirmer la suppression de cette dépense ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition" title="Supprimer">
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
                        <td colspan="6" class="py-8 text-center text-slate-400">
                            Aucune dépense trouvée pour les critères sélectionnés.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if($depenses->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $depenses->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
