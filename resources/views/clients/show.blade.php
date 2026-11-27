@extends('layouts.app')

@section('title', $client->nom . ' ' . $client->prenom)
@section('page-title', $client->nom . ' ' . $client->prenom)
@section('page-subtitle', 'Fiche client & historique des commandes')

@section('content')
<div class="space-y-6">

    {{-- En-tête Client --}}
    <div class="bg-white rounded-xl border border-slate-200/80 p-5 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-slate-900 text-white font-bold text-base flex items-center justify-center shrink-0 uppercase shadow-xs">
                {{ strtoupper(substr($client->nom, 0, 1)) }}{{ strtoupper(substr($client->prenom ?? '', 0, 1)) }}
            </div>
            <div>
                <h1 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight">{{ $client->nom }} {{ $client->prenom }}</h1>
                <div class="flex flex-wrap items-center gap-3 mt-1 text-xs text-slate-500">
                    <span class="inline-flex items-center gap-1 font-mono font-medium text-slate-700">
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        {{ $client->telephone }}
                    </span>
                    @if($client->email)
                        <span class="inline-flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            {{ $client->email }}
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('depots.create', ['client_id' => $client->id]) }}"
               class="px-3.5 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs transition shadow-xs">
                + Nouveau dépôt
            </a>
            <a href="{{ route('clients.edit', $client) }}"
               class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition shadow-xs">
                Modifier
            </a>
            <a href="{{ route('clients.index') }}"
               class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 text-xs font-medium transition shadow-xs">
                Retour
            </a>
        </div>
    </div>

    {{-- Statistiques Client --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Total dépôts</span>
            <div class="text-xl font-bold text-slate-900 mt-1 tabular-nums">{{ $client->depots_count }}</div>
            <p class="text-[11px] text-slate-400 mt-1">Commandes enregistrées</p>
        </div>

        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-xs">
            <span class="text-[11px] font-semibold text-emerald-600 uppercase tracking-wider block">Total payé</span>
            <div class="text-xl font-bold text-slate-900 mt-1 tabular-nums">{{ number_format($totalPaye, 0, ',', ' ') }} <span class="text-xs font-normal text-slate-400">F</span></div>
            <p class="text-[11px] text-slate-400 mt-1">Règlements cumulés</p>
        </div>

        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-xs">
            <span class="text-[11px] font-semibold text-blue-600 uppercase tracking-wider block">Points fidélité</span>
            <div class="text-xl font-bold text-blue-600 mt-1 tabular-nums">{{ number_format($client->points_fidelite, 0, ',', ' ') }} <span class="text-xs font-normal text-blue-400">pts</span></div>
            <p class="text-[11px] text-slate-400 mt-1">100 pts = 1 000 FCFA</p>
        </div>

        <div class="bg-white p-4 rounded-xl border {{ $resteTotal > 0 ? 'border-rose-200 bg-rose-50/20' : 'border-slate-200/80' }} shadow-xs">
            <span class="text-[11px] font-semibold {{ $resteTotal > 0 ? 'text-rose-600' : 'text-slate-500' }} uppercase tracking-wider block">Reste à payer</span>
            <div class="text-xl font-bold {{ $resteTotal > 0 ? 'text-rose-600' : 'text-slate-900' }} mt-1 tabular-nums">
                {{ number_format($resteTotal, 0, ',', ' ') }} <span class="text-xs font-normal text-slate-400">F</span>
            </div>
            <p class="text-[11px] {{ $resteTotal > 0 ? 'text-rose-500' : 'text-emerald-600' }} mt-1">
                {{ $resteTotal > 0 ? 'Solde à recouvrer' : 'Compte soldé' }}
            </p>
        </div>
    </div>

    {{-- Historique des Dépôts --}}
    <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
            <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Historique des commandes ({{ $depots->total() }})</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-200 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">
                        <th class="py-3 px-4">Ticket</th>
                        <th class="py-3 px-4">Date dépôt</th>
                        <th class="py-3 px-4">Statut</th>
                        <th class="py-3 px-4 text-right">Total</th>
                        <th class="py-3 px-4 text-right">Reste</th>
                        <th class="py-3 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                @forelse($depots as $depot)
                    @php
                        $badgeClass = match($depot->statut) {
                            'depose'        => 'bg-blue-50 text-blue-700 border-blue-200',
                            'en_traitement' => 'bg-amber-50 text-amber-700 border-amber-200',
                            'pret'          => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'retire'        => 'bg-slate-100 text-slate-600 border-slate-200',
                            'annule'        => 'bg-rose-50 text-rose-700 border-rose-200',
                            default         => 'bg-slate-100 text-slate-600 border-slate-200',
                        };
                        $labelStatut = match($depot->statut) {
                            'depose'        => 'Déposé',
                            'en_traitement' => 'En cours',
                            'pret'          => 'Prêt',
                            'retire'        => 'Retiré',
                            'annule'        => 'Annulé',
                            default         => ucfirst(str_replace('_', ' ', $depot->statut)),
                        };
                    @endphp
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-3 px-4">
                            <a href="{{ route('depots.show', $depot) }}" class="font-mono font-bold text-blue-600 hover:underline">
                                {{ $depot->numero_ticket }}
                            </a>
                        </td>
                        <td class="py-3 px-4 text-slate-600">
                            {{ $depot->date_depot?->format('d/m/Y') ?? '—' }}
                        </td>
                        <td class="py-3 px-4">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold border {{ $badgeClass }}">
                                {{ $labelStatut }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right font-medium text-slate-900 tabular-nums">
                            {{ number_format($depot->total, 0, ',', ' ') }} F
                        </td>
                        <td class="py-3 px-4 text-right tabular-nums">
                            @if($depot->reste_a_payer > 0)
                                <span class="font-bold text-rose-600">{{ number_format($depot->reste_a_payer, 0, ',', ' ') }} F</span>
                            @else
                                <span class="text-emerald-600 font-semibold">Soldé</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-right">
                            <a href="{{ route('depots.show', $depot) }}" class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition">
                                Détails
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-slate-400">
                            Aucun dépôt enregistré pour ce client.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if($depots->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $depots->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
