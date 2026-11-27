@extends('layouts.app')

@section('title', 'Tableau de bord')
@section('page-title', 'Tableau de bord')
@section('page-subtitle', 'Vue d\'ensemble des opérations et de la performance financière')

@php
    $user         = auth()->user();
    $operateur    = $user->role === 'operateur';
    $gestionnaire = in_array($user->role, ['admin', 'gerant'], true);
    $caisse       = ! $operateur;
    $salutation   = now()->hour < 18 ? 'Bonjour' : 'Bonsoir';
    $prenom       = \Illuminate\Support\Str::of($user->nom)->before(' ');
    $f            = fn ($n) => number_format($n, 0, ',', ' ');

    if ($operateur) {
        $kpis = [
            [
                'label' => 'À démarrer',
                'value' => $nbADemarrer,
                'sub' => 'dépôts en attente de lavage',
                'badge' => 'En attente',
                'badgeClass' => 'bg-slate-100 text-slate-700 border-slate-200',
                'iconBg' => 'bg-blue-50 text-blue-600',
                'icon' => 'M5 3l14 9-14 9V3z'
            ],
            [
                'label' => 'En traitement',
                'value' => $nbEnCours,
                'sub' => 'en cours de lavage / repassage',
                'badge' => 'En cours',
                'badgeClass' => 'bg-blue-50 text-blue-700 border-blue-200',
                'iconBg' => 'bg-blue-50 text-blue-600',
                'icon' => 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15'
            ],
            [
                'label' => 'Prêts à retirer',
                'value' => $nbPrets,
                'sub' => 'traitement terminé',
                'badge' => 'Prêt',
                'badgeClass' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                'iconBg' => 'bg-emerald-50 text-emerald-600',
                'icon' => 'M5 13l4 4L19 7'
            ],
            [
                'label' => 'En retard',
                'value' => $nbEnRetard,
                'sub' => 'délai de retrait dépassé',
                'badge' => 'Urgent',
                'badgeClass' => 'bg-rose-50 text-rose-700 border-rose-200',
                'iconBg' => 'bg-rose-50 text-rose-600',
                'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'
            ],
        ];
    } else {
        $kpis = [
            [
                'label' => "Dépôts aujourd'hui",
                'value' => $depotsDuJour,
                'sub' => $depotsMois . ' dépôts ce mois',
                'badge' => 'Aujourd\'hui',
                'badgeClass' => 'bg-slate-100 text-slate-700 border-slate-200',
                'iconBg' => 'bg-slate-100 text-slate-700',
                'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'
            ],
            [
                'label' => 'Recette du jour',
                'value' => $f($chiffreAffaireJour) . ' F',
                'sub' => 'FCFA encaissés aujourd\'hui',
                'badge' => 'Encaissé',
                'badgeClass' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                'iconBg' => 'bg-emerald-50 text-emerald-600',
                'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'
            ],
            [
                'label' => 'Reste à percevoir',
                'value' => $f($resteAPayer) . ' F',
                'sub' => 'solde en attente clients',
                'badge' => 'Créances',
                'badgeClass' => 'bg-amber-50 text-amber-800 border-amber-200',
                'iconBg' => 'bg-amber-50 text-amber-600',
                'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'
            ],
            $gestionnaire
                ? [
                    'label' => 'Dépenses du jour',
                    'value' => $f($depensesJour) . ' F',
                    'sub' => $f($depensesMois) . ' F ce mois',
                    'badge' => 'Sorties',
                    'badgeClass' => 'bg-rose-50 text-rose-700 border-rose-200',
                    'iconBg' => 'bg-rose-50 text-rose-600',
                    'icon' => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z'
                ]
                : [
                    'label' => 'Articles prêts',
                    'value' => $nbPrets,
                    'sub' => 'à remettre au comptoir',
                    'badge' => 'À remettre',
                    'badgeClass' => 'bg-blue-50 text-blue-700 border-blue-200',
                    'iconBg' => 'bg-blue-50 text-blue-600',
                    'icon' => 'M5 13l4 4L19 7'
                ],
        ];
    }

    $maxRecette = max(1, (float) $derniers7Jours->max('recette'));
    $dernierIdx = $derniers7Jours->count() - 1;

    $statutsConfig = [
        'depose'        => ['label' => 'Déposé',   'class' => 'bg-slate-400', 'badge' => 'bg-slate-100 text-slate-700'],
        'en_traitement' => ['label' => 'En cours', 'class' => 'bg-blue-600',  'badge' => 'bg-blue-50 text-blue-700'],
        'pret'          => ['label' => 'Prêt',     'class' => 'bg-emerald-500', 'badge' => 'bg-emerald-50 text-emerald-700'],
        'retire'        => ['label' => 'Retiré',   'class' => 'bg-slate-300', 'badge' => 'bg-slate-50 text-slate-600'],
        'annule'        => ['label' => 'Annulé',   'class' => 'bg-rose-500',  'badge' => 'bg-rose-50 text-rose-700'],
    ];
    $totalDepots = (int) $statsByStatut->sum('count');
@endphp

@section('content')

{{-- ═══════════════════════════════════════════════════════════════
     HEADER D'ACCUEIL & ACTIONS RAPIDES
     ═══════════════════════════════════════════════════════════════ --}}
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
    <div>
        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">
            {{ $salutation }}, {{ $prenom }}
        </h2>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">
            @if($operateur)
                <span class="font-semibold text-slate-800">{{ $nbADemarrer }}</span> commande(s) à démarrer et
                <span class="font-semibold text-slate-800">{{ $nbEnCours }}</span> en cours de traitement.
            @else
                <span class="font-semibold text-slate-800">{{ $depotsDuJour }}</span> dépôt(s) enregistré(s) aujourd'hui.
                @if($nbPrets > 0)
                    · <span class="font-semibold text-emerald-600">{{ $nbPrets }}</span> commande(s) prête(s) à être retirée(s).
                @endif
            @endif
        </p>
    </div>

    <div class="flex flex-wrap items-center gap-2.5">
        @if($operateur)
            <a href="{{ route('traitement.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition shadow-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 3l14 9-14 9V3z"/>
                </svg>
                Ouvrir la liste « À traiter »
            </a>
        @else
            <a href="{{ route('depots.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition shadow-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Nouveau dépôt
            </a>
            <a href="{{ route('caisse.cloture') }}"
               class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-sm font-medium transition shadow-xs">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
                Journal de caisse
            </a>
            <a href="{{ route('clients.create') }}"
               class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-sm font-medium transition shadow-xs">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                </svg>
                Nouveau client
            </a>
        @endif
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════════
     KPI CARDS (CLEAN ENTERPRISE STRIP)
     ═══════════════════════════════════════════════════════════════ --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    @foreach($kpis as $k)
        <div class="bg-white rounded-xl border border-slate-200/80 p-5 shadow-xs hover:border-slate-300 transition-colors">
            <div class="flex items-center justify-between gap-2 mb-3">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">{{ $k['label'] }}</span>
                <span class="w-8 h-8 rounded-lg {{ $k['iconBg'] }} flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $k['icon'] }}"/>
                    </svg>
                </span>
            </div>
            <div class="flex items-baseline justify-between gap-2">
                <p class="text-2xl font-bold text-slate-900 tabular-nums tracking-tight">{{ $k['value'] }}</p>
                <span class="text-[11px] font-medium px-2 py-0.5 rounded-md border {{ $k['badgeClass'] }}">
                    {{ $k['badge'] }}
                </span>
            </div>
            <p class="text-xs text-slate-400 mt-2 font-normal">{{ $k['sub'] }}</p>
        </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- ═══════════════ COLONNE PRINCIPALE (2/3) ═══════════════ --}}
    <div class="lg:col-span-2 space-y-6">

        {{-- Activité 7 jours --}}
        @if($caisse)
            <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="font-bold text-slate-900 text-sm">Activité des 7 derniers jours</h3>
                        <p class="text-xs text-slate-500">Recettes quotidiennes et volume des dépôts enregistrés</p>
                    </div>
                    <div class="flex items-center gap-4 text-xs font-medium">
                        <div class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                            <span class="text-slate-600">Recette : <strong class="text-slate-900">{{ $f($derniers7Jours->sum('recette')) }} FCFA</strong></span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-slate-300"></span>
                            <span class="text-slate-600">Dépôts : <strong class="text-slate-900">{{ $derniers7Jours->sum('depots') }}</strong></span>
                        </div>
                    </div>
                </div>

                <div class="p-5">
                    <div class="flex items-end gap-3 h-48 border-b border-slate-100 pb-2">
                        @foreach($derniers7Jours as $i => $jour)
                            @php
                                $h = max(10, (int) round($jour['recette'] / $maxRecette * 140));
                                $aujourdhui = $i === $dernierIdx;
                            @endphp
                            <div class="flex-1 flex flex-col items-center justify-end gap-1.5 h-full group">
                                <span class="text-[11px] font-semibold {{ $aujourdhui ? 'text-blue-600 font-bold' : 'text-slate-500' }}">
                                    {{ $jour['depots'] }}
                                </span>
                                <div class="w-full rounded-t-md transition-colors duration-150 {{ $aujourdhui ? 'bg-blue-600' : 'bg-slate-200 group-hover:bg-blue-400' }}"
                                     style="height: {{ $h }}px;"
                                     title="{{ $jour['date'] }} : {{ $f($jour['recette']) }} FCFA ({{ $jour['depots'] }} dépôts)"></div>
                            </div>
                        @endforeach
                    </div>
                    <div class="flex gap-3 mt-2.5">
                        @foreach($derniers7Jours as $i => $jour)
                            <span class="flex-1 text-center text-xs {{ $i === $dernierIdx ? 'font-bold text-blue-600' : 'text-slate-400' }}">
                                {{ $jour['date'] }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        {{-- Derniers dépôts --}}
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-slate-900 text-sm">Derniers dépôts</h3>
                    <p class="text-xs text-slate-500">Commandes récentes prises en charge</p>
                </div>
                <a href="{{ $operateur ? route('traitement.index') : route('depots.index') }}"
                   class="text-xs font-semibold text-blue-600 hover:text-blue-700 hover:underline">
                    Voir le registre complet &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-100 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                            <th class="py-3 px-5">Ticket</th>
                            <th class="py-3 px-5">Client</th>
                            <th class="py-3 px-5">Statut</th>
                            <th class="py-3 px-5">Retrait prévu</th>
                            @if($caisse)
                                <th class="py-3 px-5 text-right">Total</th>
                                <th class="py-3 px-5 text-right">Reste</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($depotsRecents as $depot)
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
                                <td class="py-3.5 px-5 font-mono text-xs">
                                    <a href="{{ route('depots.show', $depot) }}" class="font-bold text-blue-600 hover:underline">
                                        {{ $depot->numero_ticket }}
                                    </a>
                                    @if($depot->express)
                                        <span class="inline-flex items-center px-1.5 py-0.2 rounded text-[10px] font-bold bg-rose-50 text-rose-600 border border-rose-200 ml-1">
                                            Express
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-5">
                                    <div class="font-medium text-slate-900">{{ $depot->client->nom ?? '—' }}</div>
                                    <div class="text-xs text-slate-400">{{ $depot->client->telephone ?? '' }}</div>
                                </td>
                                <td class="py-3.5 px-5">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium border {{ $badgeClass }}">
                                        {{ $labelStatut }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-5 text-xs">
                                    <span class="{{ $enRetard ? 'font-bold text-rose-600' : 'text-slate-600' }}">
                                        {{ $depot->date_retrait_prevue?->format('d/m/Y') ?? '—' }}
                                    </span>
                                    @if($enRetard)
                                        <span class="block text-[10px] font-bold text-rose-500">En retard</span>
                                    @endif
                                </td>
                                @if($caisse)
                                    <td class="py-3.5 px-5 text-right font-medium text-slate-900 tabular-nums">
                                        {{ $f($depot->montant_total) }} F
                                    </td>
                                    <td class="py-3.5 px-5 text-right tabular-nums">
                                        @if($depot->reste_a_payer > 0)
                                            <span class="font-bold text-rose-600">{{ $f($depot->reste_a_payer) }} F</span>
                                        @else
                                            <span class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-600">
                                                Soldé
                                            </span>
                                        @endif
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $caisse ? 6 : 4 }}" class="py-12 text-center text-slate-400 text-xs">
                                    Aucun dépôt enregistré récemment.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    {{-- ═══════════════ COLONNE LATÉRALE (1/3) ═══════════════ --}}
    <div class="space-y-6">

        {{-- Répartition des statuts --}}
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs p-5">
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                <div>
                    <h3 class="font-bold text-slate-900 text-sm">Répartition du mois</h3>
                    <p class="text-xs text-slate-500">Vue d'ensemble par statut</p>
                </div>
                <span class="text-xs font-semibold text-slate-600 bg-slate-100 px-2 py-0.5 rounded">
                    Total : {{ $totalDepots }}
                </span>
            </div>

            <div class="flex h-2.5 rounded-full overflow-hidden bg-slate-100 mb-4">
                @foreach($statutsConfig as $statut => $cfg)
                    @php $n = (int) ($statsByStatut->get($statut)?->count ?? 0); @endphp
                    @if($n > 0 && $totalDepots > 0)
                        <div class="{{ $cfg['class'] }} h-full" style="width: {{ $n / $totalDepots * 100 }}%"></div>
                    @endif
                @endforeach
            </div>

            <ul class="space-y-2.5">
                @foreach($statutsConfig as $statut => $cfg)
                    @php
                        $n   = (int) ($statsByStatut->get($statut)?->count ?? 0);
                        $pct = $totalDepots > 0 ? round($n / $totalDepots * 100) : 0;
                    @endphp
                    <li class="flex items-center justify-between text-xs">
                        <span class="flex items-center gap-2 text-slate-700 font-medium">
                            <span class="w-2 h-2 rounded-full {{ $cfg['class'] }}"></span>
                            {{ $cfg['label'] }}
                        </span>
                        <span class="font-semibold text-slate-900">
                            {{ $n }} <span class="text-slate-400 font-normal">({{ $pct }}%)</span>
                        </span>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Alertes Stock --}}
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs p-5">
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                <div>
                    <h3 class="font-bold text-slate-900 text-sm">Niveaux de stock</h3>
                    <p class="text-xs text-slate-500">Produits en seuil d'alerte</p>
                </div>
                <a href="{{ route('produits.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">
                    Gérer
                </a>
            </div>

            <div class="space-y-3.5">
                @forelse($produitsEnAlerte as $produit)
                    @php
                        $stock  = (float) $produit->stock_actuel;
                        $seuil  = (float) $produit->seuil_alerte;
                        $niveau = $seuil > 0 ? min(100, round($stock / $seuil * 100)) : 0;
                    @endphp
                    <div>
                        <div class="flex items-center justify-between text-xs mb-1">
                            <span class="font-medium text-slate-800 truncate">{{ $produit->nom }}</span>
                            <span class="font-bold text-rose-600 tabular-nums">
                                {{ $stock + 0 }} {{ $produit->unite }} <span class="text-slate-400 font-normal">(seuil : {{ $seuil + 0 }})</span>
                            </span>
                        </div>
                        <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full rounded-full {{ $stock <= 0 ? 'bg-rose-600' : 'bg-amber-500' }}" style="width: {{ max(6, $niveau) }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 py-3 text-center">Tous les stocks sont au-dessus du seuil.</p>
                @endforelse
            </div>
        </div>

        {{-- Achats récents (gérants) --}}
        @if($gestionnaire)
            <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs p-5">
                <div class="flex items-center justify-between mb-3 pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="font-bold text-slate-900 text-sm">Achats récents</h3>
                        <p class="text-xs text-slate-500">Approvisionnements atelier</p>
                    </div>
                    <a href="{{ route('achats.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">
                        Tout voir
                    </a>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse($achatsRecents as $achat)
                        <div class="py-2.5 flex items-center justify-between text-xs">
                            <div>
                                <p class="font-semibold text-slate-800">{{ $achat->fournisseur?->nom ?? 'Fournisseur' }}</p>
                                <p class="text-[11px] text-slate-400">{{ $achat->date_achat->format('d/m/Y') }}</p>
                            </div>
                            <span class="font-bold text-slate-900 tabular-nums">{{ $f($achat->montant_total) }} FCFA</span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 py-3 text-center">Aucun achat récent.</p>
                    @endforelse
                </div>
            </div>
        @endif

    </div>

</div>

@endsection
