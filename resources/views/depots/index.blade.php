@extends('layouts.app')

@section('title', 'Dépôts & Retraits')
@section('page-title', 'Dépôts & Retraits')
@section('page-subtitle', 'Registre complet des réceptions, suivi du traitement et remise du linge')

@section('content')

{{-- ══════ HEADER PRINCIPAL ══════ --}}
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
    <div>
        <h2 class="text-xl font-bold text-slate-900 tracking-tight">Registre des dépôts</h2>
        <p class="text-xs text-slate-500 mt-0.5">Suivi des tickets, paiements et historique des remises</p>
    </div>

    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
        {{-- Scanner / Recherche directe de ticket --}}
        <form method="GET" action="{{ route('depots.index') }}" class="flex items-center gap-2 rounded-lg border border-slate-200 bg-white p-1 shadow-xs">
            <label for="scan-ticket" class="sr-only">Scanner ou saisir un numéro de ticket</label>
            <input id="scan-ticket" type="text" name="scan_ticket" value="{{ old('scan_ticket') }}"
                   placeholder="Scanner un ticket (ex: TK-001)" autocomplete="off" autofocus required maxlength="50"
                   class="min-w-0 flex-1 border-0 bg-transparent px-3 py-1.5 text-xs text-slate-900 placeholder:text-slate-400 focus:ring-0 sm:w-52">
            <button type="submit" aria-label="Rechercher le ticket"
                    class="inline-flex shrink-0 items-center gap-1.5 rounded-md bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-slate-800">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                Scanner
            </button>
        </form>

        <a href="{{ route('depots.create') }}" id="btn-nouveau-depot"
           class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-blue-700 active:scale-98">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Nouveau dépôt
        </a>
    </div>
</div>

{{-- ══════ BANNIÈRE LINGE PRÊT ══════ --}}
@if($estPersonnelCaisse && $depotsPretsALivrer->isNotEmpty())
    <div class="mb-6 p-4 rounded-xl border border-emerald-200 bg-emerald-50/70 text-emerald-950 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-start gap-3">
            <span class="shrink-0 w-8 h-8 rounded-lg bg-emerald-600 text-white flex items-center justify-center font-bold text-xs">
                ✓
            </span>
            <div>
                <h4 class="font-bold text-sm text-emerald-950">Linge traité prêt à être remis aux clients</h4>
                <p class="text-xs text-emerald-800 mt-0.5">Ces commandes sont repassées et attendent le retrait ou l'encaissement au comptoir.</p>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @foreach($depotsPretsALivrer as $dPret)
                <div class="flex flex-wrap items-center gap-2 rounded-lg border border-emerald-300 bg-white px-3 py-1.5 shadow-2xs">
                    <a href="{{ route('depots.prets', ['scan_ticket' => $dPret->numero_ticket]) }}" class="text-xs font-bold text-emerald-900 hover:underline">
                        Ticket {{ $dPret->numero_ticket }} <span class="font-normal text-slate-500">({{ $dPret->client?->nom }})</span>
                    </a>
                    @php
                        $messagePret = "Bonjour {$dPret->client?->nom}, votre linge (ticket {$dPret->numero_ticket}) est prêt chez " . ($dPret->pressing?->nom ?? 'notre pressing') . '. '
                            . ((int) $dPret->reste_a_payer > 0
                                ? 'Il vous reste à payer : ' . number_format((int) $dPret->reste_a_payer, 0, ',', ' ') . ' FCFA. '
                                : 'Votre solde est réglé. ')
                            . 'Merci de passer le récupérer.'
                            . \App\Support\Whatsapp::articleIncidentNotice($dPret->articles);
                        $whatsappPret = \App\Support\Whatsapp::url($dPret->client?->telephone, $messagePret);
                    @endphp
                    @if($whatsappPret)
                        <a href="{{ $whatsappPret }}" target="_blank" rel="noopener"
                           class="inline-flex items-center gap-1 rounded-md bg-emerald-600 px-2 py-1 text-[11px] font-semibold text-white transition hover:bg-emerald-700">
                            WhatsApp
                        </a>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
@endif

{{-- ══════ STATUS CARDS / SEGMENTED FILTER ══════ --}}
@php
    $statutsConfig = [
        'depose'        => ['label' => 'Déposés',   'badge' => 'bg-slate-100 text-slate-700 border-slate-200', 'color' => 'text-slate-700'],
        'en_traitement' => ['label' => 'En cours',  'badge' => 'bg-blue-50 text-blue-700 border-blue-200',     'color' => 'text-blue-600'],
        'pret'          => ['label' => 'Prêts',     'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'color' => 'text-emerald-600'],
        'retire'        => ['label' => 'Retirés',   'badge' => 'bg-slate-50 text-slate-600 border-slate-200',   'color' => 'text-slate-600'],
        'annule'        => ['label' => 'Annulés',   'badge' => 'bg-rose-50 text-rose-700 border-rose-200',      'color' => 'text-rose-600'],
    ];
    $activeStatut = request('statut');
@endphp

<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 mb-6">
    @foreach($statutsConfig as $key => $cfg)
        @php
            $isActive = $activeStatut === $key;
            $count    = $statutsCount->get($key)?->count ?? 0;
        @endphp
        <a href="{{ route('depots.index', ['statut' => $key]) }}"
           class="bg-white rounded-xl border p-4 transition-all shadow-xs hover:border-slate-300 {{ $isActive ? 'border-blue-600 ring-2 ring-blue-600/10' : 'border-slate-200/80' }}">
            <div class="flex items-center justify-between gap-1 mb-1">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">{{ $cfg['label'] }}</span>
                @if($isActive)
                    <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                @endif
            </div>
            <p class="text-2xl font-bold {{ $cfg['color'] }} tabular-nums">{{ $count }}</p>
        </a>
    @endforeach
</div>

{{-- ══════ CONTENEUR PRINCIPAL ══════ --}}
<div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">

    {{-- Barre de filtres et recherche --}}
    <div class="px-5 py-4 border-b border-slate-100 bg-white">
        <form method="GET" action="{{ route('depots.index') }}" class="flex flex-col lg:flex-row gap-3 lg:items-center justify-between">
            <div class="flex flex-wrap gap-2.5 items-center flex-1">
                {{-- Recherche textuelle --}}
                <div class="relative flex-1 min-w-[200px] max-w-sm">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="N° ticket ou nom client…"
                           class="w-full pl-9 pr-3.5 py-2 rounded-lg border border-slate-300 text-xs text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition shadow-xs">
                </div>

                {{-- Sélecteur de statut --}}
                <div class="relative">
                    <select name="statut" class="px-3 py-2 rounded-lg border border-slate-300 text-xs text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition shadow-xs">
                        <option value="">Tous les statuts</option>
                        @foreach($statutsConfig as $key => $cfg)
                            <option value="{{ $key }}" @selected(request('statut') === $key)>{{ $cfg['label'] }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Dates --}}
                <div class="flex items-center gap-1.5 bg-slate-50 border border-slate-300 rounded-lg px-2.5 py-1 text-xs text-slate-700 shadow-xs">
                    <input type="date" name="date_debut" value="{{ request('date_debut') }}" class="bg-transparent border-0 text-xs p-0 focus:ring-0">
                    <span class="text-slate-400">&rarr;</span>
                    <input type="date" name="date_fin" value="{{ request('date_fin') }}" class="bg-transparent border-0 text-xs p-0 focus:ring-0">
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <button type="submit" class="inline-flex items-center gap-1.5 bg-slate-900 hover:bg-slate-800 text-white font-semibold px-3.5 py-2 rounded-lg text-xs transition shadow-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                    Filtrer
                </button>
                @if(request()->hasAny(['search', 'statut', 'date_debut', 'date_fin']))
                    <a href="{{ route('depots.index') }}" class="inline-flex items-center gap-1 px-3 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 text-xs font-medium transition">
                        Réinitialiser
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Tableau des données --}}
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="bg-slate-50/80 border-b border-slate-200/80 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                    <th class="py-3 px-4">Ticket</th>
                    <th class="py-3 px-4">Client</th>
                    <th class="py-3 px-4">Dépôt / Retrait prévu</th>
                    <th class="py-3 px-4">Statut</th>
                    <th class="py-3 px-4 text-right">Total</th>
                    <th class="py-3 px-4 text-right">Reste</th>
                    <th class="py-3 px-4 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($depots as $depot)
                @php
                    $badgeClass = match($depot->statut) {
                        'depose'        => 'bg-slate-100 text-slate-700 border-slate-200',
                        'en_traitement' => 'bg-blue-50 text-blue-700 border-blue-200',
                        'pret'          => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        'retire'        => 'bg-slate-50 text-slate-500 border-slate-200',
                        'annule'        => 'bg-rose-50 text-rose-700 border-rose-200',
                        default         => 'bg-slate-100 text-slate-600 border-slate-200',
                    };
                    $labelStatut = match($depot->statut) {
                        'depose'        => 'Déposé',
                        'en_traitement' => 'En cours',
                        'pret'          => 'Prêt',
                        'retire'        => 'Retiré',
                        'annule'        => 'Annulé',
                        default         => $depot->statut,
                    };
                    $enRetard = $depot->estEnRetard();
                @endphp
                <tr class="hover:bg-slate-50/60 transition-colors">
                    {{-- Ticket --}}
                    <td class="py-3.5 px-4 font-mono text-xs">
                        <a href="{{ route('depots.show', $depot) }}" class="font-bold text-blue-600 hover:underline">
                            {{ $depot->numero_ticket }}
                        </a>
                        @if($depot->express)
                            <span class="inline-flex items-center px-1.5 py-0.2 rounded text-[10px] font-bold bg-rose-50 text-rose-600 border border-rose-200 ml-1">
                                Express
                            </span>
                        @endif
                    </td>

                    {{-- Client --}}
                    <td class="py-3.5 px-4">
                        <div class="font-medium text-slate-900">{{ $depot->client?->nom ?? '—' }}</div>
                        <div class="text-xs text-slate-400">{{ $depot->client?->telephone ?? '' }}</div>
                    </td>

                    {{-- Dates --}}
                    <td class="py-3.5 px-4 text-xs">
                        <div class="text-slate-800 font-medium">{{ $depot->date_depot->format('d/m/Y') }}</div>
                        <div class="text-[11px] {{ $enRetard ? 'text-rose-600 font-bold' : 'text-slate-400' }}">
                            &rarr; {{ $depot->date_retrait_prevue?->format('d/m/Y') ?? '—' }}
                            @if($enRetard)
                                <span class="text-rose-600 font-bold ml-1">(En retard)</span>
                            @endif
                        </div>
                    </td>

                    {{-- Statut --}}
                    <td class="py-3.5 px-4">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium border {{ $badgeClass }}">
                            {{ $labelStatut }}
                        </span>
                    </td>

                    {{-- Montant total & payé --}}
                    <td class="py-3.5 px-4 text-right tabular-nums">
                        <div class="font-bold text-slate-900">{{ number_format($depot->montant_total, 0, ',', ' ') }} F</div>
                        <div class="text-[11px] text-emerald-600 font-medium">Payé : {{ number_format($depot->montant_paye, 0, ',', ' ') }} F</div>
                    </td>

                    {{-- Reste à payer --}}
                    <td class="py-3.5 px-4 text-right tabular-nums">
                        @if($depot->reste_a_payer > 0)
                            <span class="font-bold text-rose-600">{{ number_format($depot->reste_a_payer, 0, ',', ' ') }} F</span>
                        @else
                            <span class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-600">
                                Soldé
                            </span>
                        @endif
                    </td>

                    {{-- Actions --}}
                    <td class="py-3.5 px-4">
                        <div class="flex items-center justify-center gap-1">
                            <a href="{{ route('depots.show', $depot) }}" title="Consulter le détail"
                               class="p-1.5 rounded-md bg-slate-100 hover:bg-slate-900 text-slate-600 hover:text-white transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </a>

                            @php
                                $roleCurrent = strtolower(trim(auth()->user()->role ?? ''));
                                $isManager = in_array($roleCurrent, ['admin', 'gerant'], true);
                            @endphp

                            @if($depot->statut !== 'annule')
                                @php
                                    $dernierPaiement = $depot->paiements->last();
                                    $urlModification = ($isManager && $dernierPaiement) 
                                        ? route('paiements.edit', $dernierPaiement) 
                                        : route('depots.edit', $depot);
                                    $titreAction = ($isManager && $dernierPaiement) ? 'Modifier le dernier paiement' : 'Modifier le dépôt';
                                @endphp
                                <a href="{{ $urlModification }}" title="{{ $titreAction }}"
                                   class="p-1.5 rounded-md bg-slate-100 hover:bg-slate-200 text-slate-600 hover:text-slate-900 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </a>
                            @endif

                            @if($depot->statut === 'pret' && $depot->client?->telephone)
                                @php
                                    $msgWhatsapp = "Bonjour {$depot->client->nom}, votre linge (ticket {$depot->numero_ticket}) est prêt."
                                        . ((int) $depot->reste_a_payer > 0 ? " Reste à payer : " . number_format($depot->reste_a_payer, 0, ',', ' ') . " FCFA." : "")
                                        . " Merci de passer le récupérer."
                                        . \App\Support\Whatsapp::articleIncidentNotice($depot->articles);
                                    $urlWhatsapp = \App\Support\Whatsapp::url($depot->client->telephone, $msgWhatsapp);
                                @endphp
                                <a href="{{ $urlWhatsapp }}" target="_blank" rel="noopener" title="Contacter par WhatsApp"
                                   class="p-1.5 rounded-md bg-emerald-50 hover:bg-emerald-600 text-emerald-600 hover:text-white transition-colors">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                                </a>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="py-16 text-center text-slate-400 text-xs">
                        Aucun dépôt trouvé correspondant à vos critères de recherche.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($depots->hasPages())
        <div class="px-5 py-3.5 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
            <p>
                Affichage de <span class="font-semibold text-slate-700">{{ $depots->firstItem() }}</span>
                à <span class="font-semibold text-slate-700">{{ $depots->lastItem() }}</span>
                sur <span class="font-semibold text-slate-700">{{ $depots->total() }}</span> dépôts
            </p>
            <div>{{ $depots->links() }}</div>
        </div>
    @endif
</div>

@endsection
