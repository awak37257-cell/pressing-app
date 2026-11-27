@extends('layouts.app')

@section('title', 'Achats fournisseurs')
@section('page-title', 'Achats fournisseurs')
@section('page-subtitle', 'Suivi des approvisionnements et gestion des stocks')

@section('content')
<div class="space-y-6">

    {{-- En-tête --}}
    <div class="bg-white rounded-xl border border-slate-200/80 p-5 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight">Historique des approvisionnements</h2>
            <p class="text-xs text-slate-500 mt-0.5">Bons de commande, réceptions de stock et factures fournisseurs.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('achats.create') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs transition shadow-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Nouvel achat
            </a>
        </div>
    </div>

    {{-- Cartes synthèse --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Dépenses approvisionnements ce mois</span>
            <div class="text-2xl font-bold text-slate-900 mt-1 tabular-nums">
                {{ number_format($totalMois, 0, ',', ' ') }} <span class="text-xs font-normal text-slate-400">FCFA</span>
            </div>
            <p class="text-xs text-slate-400 mt-1">Cumul des achats du mois en cours</p>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Bons de commande enregistrés</span>
            <div class="text-2xl font-bold text-slate-900 mt-1 tabular-nums">{{ $achats->total() }}</div>
            <p class="text-xs text-slate-400 mt-1">Commandes passées aux fournisseurs</p>
        </div>
    </div>

    {{-- Filtres & Tableau --}}
    <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
        {{-- Filtres --}}
        <div class="p-4 border-b border-slate-100 bg-slate-50/50">
            <form method="GET" class="flex flex-col lg:flex-row gap-3 lg:items-center justify-between">
                <div class="flex flex-wrap gap-2.5 items-center">
                    {{-- Fournisseur --}}
                    <select name="fournisseur"
                            class="px-3 py-1.5 rounded-lg border border-slate-300 text-xs text-slate-700 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                        <option value="">Tous les fournisseurs</option>
                        @foreach($fournisseurs as $f)
                            <option value="{{ $f->id }}" @selected(request('fournisseur') == $f->id)>{{ $f->nom }}</option>
                        @endforeach
                    </select>

                    {{-- Dates --}}
                    <div class="flex items-center gap-1.5">
                        <input type="date" name="date_debut" value="{{ request('date_debut') }}"
                               class="px-2.5 py-1.5 rounded-lg border border-slate-300 text-xs text-slate-700 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                        <span class="text-slate-400 text-xs">→</span>
                        <input type="date" name="date_fin" value="{{ request('date_fin') }}"
                               class="px-2.5 py-1.5 rounded-lg border border-slate-300 text-xs text-slate-700 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-semibold text-xs transition shadow-xs">
                        Filtrer
                    </button>
                    @if(request()->hasAny(['fournisseur', 'date_debut', 'date_fin']))
                        <a href="{{ route('achats.index') }}" class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 text-xs font-medium transition shadow-xs">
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
                        <th class="py-3 px-4">Date commande</th>
                        <th class="py-3 px-4">Fournisseur</th>
                        <th class="py-3 px-4 text-right">Montant total</th>
                        <th class="py-3 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                @forelse($achats as $a)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-3.5 px-4">
                            <span class="font-semibold text-slate-900">{{ $a->date_achat->format('d/m/Y') }}</span>
                            <span class="block text-[10px] text-slate-400 capitalize">{{ $a->date_achat->translatedFormat('l') }}</span>
                        </td>
                        <td class="py-3.5 px-4 font-medium text-slate-900">
                            {{ $a->fournisseur?->nom ?? '—' }}
                        </td>
                        <td class="py-3.5 px-4 text-right tabular-nums font-bold text-slate-900">
                            {{ number_format($a->montant_total, 0, ',', ' ') }} <span class="text-[10px] text-slate-400 font-normal">FCFA</span>
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <a href="{{ route('achats.show', $a) }}"
                               class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition">
                                Détails
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-8 text-center text-slate-400">
                            Aucun achat enregistré.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if($achats->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $achats->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
