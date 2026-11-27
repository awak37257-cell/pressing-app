@extends('layouts.app')

@section('title', 'Achat #' . $achat->id)
@section('page-title', 'Détails achat #' . $achat->id)
@section('page-subtitle', ($achat->fournisseur?->nom ?? 'Fournisseur') . ' — ' . $achat->date_achat->format('d/m/Y'))

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    {{-- En-tête --}}
    <div class="bg-white rounded-xl border border-slate-200/80 p-5 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <h1 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight">Bon de commande #{{ $achat->id }}</h1>
                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-slate-100 text-slate-700">
                    Enregistré par {{ $achat->user?->nom ?? 'Système' }}
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-1">
                Fournisseur : <strong class="text-slate-800">{{ $achat->fournisseur?->nom ?? '—' }}</strong> &bull;
                Date : <strong class="text-slate-800">{{ $achat->date_achat->format('d/m/Y') }}</strong>
            </p>
        </div>

        <a href="{{ route('achats.index') }}"
           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition shadow-xs">
            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Retour aux achats
        </a>
    </div>

    {{-- Synthèse --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Fournisseur</span>
            <div class="text-base font-bold text-slate-900 mt-1 truncate">{{ $achat->fournisseur?->nom ?? '—' }}</div>
            <p class="text-[11px] text-slate-400 mt-1">{{ $achat->fournisseur?->telephone ?: 'Sans contact téléphonique' }}</p>
        </div>

        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Date d'approvisionnement</span>
            <div class="text-base font-bold text-slate-900 mt-1">{{ $achat->date_achat->format('d/m/Y') }}</div>
            <p class="text-[11px] text-slate-400 mt-1 capitalize">{{ $achat->date_achat->translatedFormat('l') }}</p>
        </div>

        <div class="bg-slate-900 text-white p-4 rounded-xl shadow-xs">
            <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider block">Montant total</span>
            <div class="text-xl font-bold text-white mt-1 tabular-nums">
                {{ number_format($achat->montant_total, 0, ',', ' ') }} <span class="text-xs font-normal text-slate-400">FCFA</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-1">{{ $achat->lignes->count() }} article(s) facturé(s)</p>
        </div>
    </div>

    {{-- Détail des lignes --}}
    <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-4 border-b border-slate-100 bg-slate-50/50">
            <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Articles approvisionnés</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-200 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">
                        <th class="py-3 px-4">Produit</th>
                        <th class="py-3 px-4">Quantité reçue</th>
                        <th class="py-3 px-4 text-right">Prix unitaire</th>
                        <th class="py-3 px-4 text-right">Sous-total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                @foreach($achat->lignes as $l)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-3.5 px-4 font-semibold text-slate-900">
                            {{ $l->produit?->nom ?? '—' }}
                        </td>
                        <td class="py-3.5 px-4 font-bold text-slate-800 tabular-nums">
                            {{ (float) $l->quantite }} <span class="text-[10px] text-slate-400 font-normal">{{ $l->produit?->unite }}</span>
                        </td>
                        <td class="py-3.5 px-4 text-right font-medium text-slate-700 tabular-nums">
                            {{ number_format($l->prix_unitaire, 0, ',', ' ') }} <span class="text-[10px] text-slate-400">F</span>
                        </td>
                        <td class="py-3.5 px-4 text-right font-bold text-slate-900 tabular-nums">
                            {{ number_format($l->quantite * $l->prix_unitaire, 0, ',', ' ') }} <span class="text-[10px] text-slate-400 font-normal">FCFA</span>
                        </td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot class="bg-slate-50/80 border-t border-slate-200">
                    <tr>
                        <td colspan="3" class="px-4 py-3.5 text-right font-bold text-slate-700 text-xs">
                            Montant total de la facture :
                        </td>
                        <td class="px-4 py-3.5 text-right font-bold text-sm text-slate-900 tabular-nums">
                            {{ number_format($achat->montant_total, 0, ',', ' ') }} <span class="text-xs font-normal text-slate-400">FCFA</span>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
