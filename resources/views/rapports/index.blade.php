@extends('layouts.app')

@section('title', 'Rapports financiers')
@section('page-title', 'Rapports financiers')
@section('page-subtitle', 'Bilan d\'activité et analyse pour ' . \Carbon\Carbon::parse($mois . '-01')->locale('fr')->isoFormat('MMMM YYYY'))

@php
    $f = fn ($n) => number_format($n, 0, ',', ' ');
    $max = max(1, $evolutionJournaliere->max('recette'));
    $labels = [
        'depose'        => ['Déposés', 'bg-blue-50 text-blue-700 border-blue-200'],
        'en_traitement' => ['En traitement', 'bg-amber-50 text-amber-700 border-amber-200'],
        'pret'          => ['Prêts', 'bg-emerald-50 text-emerald-700 border-emerald-200'],
        'retire'        => ['Retirés', 'bg-slate-100 text-slate-600 border-slate-200'],
        'annule'        => ['Annulés', 'bg-rose-50 text-rose-700 border-rose-200'],
    ];
@endphp

@section('content')
<div class="space-y-6">

    {{-- En-tête + Sélecteur de mois --}}
    <div class="bg-white rounded-xl border border-slate-200/80 p-5 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight">Tableau de bord financier</h2>
            <p class="text-xs text-slate-500 mt-0.5">
                Bilan mensuel : <strong class="text-slate-800 capitalize">{{ \Carbon\Carbon::parse($mois . '-01')->locale('fr')->isoFormat('MMMM YYYY') }}</strong>
            </p>
        </div>

        <form method="GET" action="{{ route('rapports.index') }}" class="flex items-center gap-2">
            <input type="month" name="mois" value="{{ $mois }}"
                   class="px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-semibold text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
            <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-semibold text-xs transition shadow-xs">
                Actualiser
            </button>
        </form>
    </div>

    {{-- Bandeau des 5 KPIs financiers --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4">
        {{-- Chiffre d'affaires --}}
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Chiffre d'affaires</span>
            <div class="text-lg sm:text-xl font-bold text-slate-900 mt-1 tabular-nums">
                {{ $f($chiffreAffaire) }} <span class="text-[10px] text-slate-400 font-normal">F</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Total dépôts passés</p>
        </div>

        {{-- Encaissé --}}
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-xs">
            <span class="text-[11px] font-semibold text-emerald-600 uppercase tracking-wider block">Encaissé</span>
            <div class="text-lg sm:text-xl font-bold text-emerald-700 mt-1 tabular-nums">
                {{ $f($encaisse) }} <span class="text-[10px] text-emerald-500 font-normal">F</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Perceptions effectives</p>
        </div>

        {{-- Reste à encaisser --}}
        <div class="bg-white p-4 rounded-xl border {{ $nonEncaisse > 0 ? 'border-rose-200 bg-rose-50/20' : 'border-slate-200/80' }} shadow-xs">
            <span class="text-[11px] font-semibold {{ $nonEncaisse > 0 ? 'text-rose-600' : 'text-slate-500' }} uppercase tracking-wider block">Créances clients</span>
            <div class="text-lg sm:text-xl font-bold {{ $nonEncaisse > 0 ? 'text-rose-600' : 'text-slate-900' }} mt-1 tabular-nums">
                {{ $f($nonEncaisse) }} <span class="text-[10px] text-slate-400 font-normal">F</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Soldes dus non réglés</p>
        </div>

        {{-- Dépenses --}}
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-xs">
            <span class="text-[11px] font-semibold text-rose-600 uppercase tracking-wider block">Dépenses totales</span>
            <div class="text-lg sm:text-xl font-bold text-rose-600 mt-1 tabular-nums">
                − {{ $f($totalDepenses) }} <span class="text-[10px] text-rose-400 font-normal">F</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Charges + Achats stock</p>
        </div>

        {{-- Bénéfice Net --}}
        <div class="bg-slate-900 text-white p-4 rounded-xl shadow-xs col-span-2 sm:col-span-1">
            <span class="text-[11px] font-semibold {{ $beneficeNet >= 0 ? 'text-emerald-400' : 'text-rose-400' }} uppercase tracking-wider block">
                {{ $beneficeNet >= 0 ? 'Résultat net (+)' : 'Résultat net (-)' }}
            </span>
            <div class="text-lg sm:text-xl font-bold text-white mt-1 tabular-nums">
                {{ $f($beneficeNet) }} <span class="text-[10px] text-slate-400 font-normal">FCFA</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Encaissements − Dépenses</p>
        </div>
    </div>

    {{-- Grille 1 : Statuts & Meilleurs Clients --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Dépôts par statut --}}
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="p-4 border-b border-slate-100 bg-slate-50/50">
                <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Répartition des commandes</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/70 border-b border-slate-200 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">
                            <th class="py-3 px-4">Statut</th>
                            <th class="py-3 px-4 text-center">Quantité</th>
                            <th class="py-3 px-4 text-right">Valeur totale</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                    @foreach($labels as $k => $l)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3 px-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold border {{ $l[1] }}">
                                    {{ $l[0] }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center font-bold text-slate-900 tabular-nums">
                                {{ $depotsParStatut->get($k)?->count ?? 0 }}
                            </td>
                            <td class="py-3 px-4 text-right font-bold text-slate-900 tabular-nums">
                                {{ $f($depotsParStatut->get($k)?->total ?? 0) }} <span class="text-[10px] text-slate-400 font-normal">F</span>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Top Clients --}}
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="p-4 border-b border-slate-100 bg-slate-50/50">
                <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Meilleurs clients du mois</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/70 border-b border-slate-200 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">
                            <th class="py-3 px-4">Client</th>
                            <th class="py-3 px-4 text-right">Montant réglé</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($topClients as $i => $c)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-2">
                                    <span class="w-5 h-5 rounded-md bg-slate-100 text-slate-600 font-bold text-[10px] flex items-center justify-center">
                                        {{ $i + 1 }}
                                    </span>
                                    <span class="font-bold text-slate-900">{{ $c->nom }} {{ $c->prenom }}</span>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-right font-bold text-emerald-700 tabular-nums">
                                {{ $f($c->total_paye) }} <span class="text-[10px] text-slate-400 font-normal">FCFA</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="py-8 text-center text-slate-400">
                                Aucun client n'a passé commande sur cette période.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Grille 2 : Évolution quotidienne & Alertes stock --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Encaissements quotidiens --}}
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs p-5">
            <div class="border-b border-slate-100 pb-3 mb-4">
                <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Encaissements journaliers</h3>
                <p class="text-[11px] text-slate-500 mt-0.5">Courbe des rentrées d'argent jour par jour</p>
            </div>

            <div class="space-y-2 max-h-80 overflow-y-auto pr-1">
                @foreach($evolutionJournaliere as $j)
                    @php $pct = max(4, (int) round(($j['recette'] / $max) * 100)); @endphp
                    <div class="flex items-center gap-2 text-xs">
                        <span class="w-7 font-mono font-bold text-slate-500 text-right shrink-0">{{ $j['jour'] }}</span>
                        <div class="flex-1 bg-slate-100 rounded-md h-3 overflow-hidden">
                            <div class="bg-blue-600 h-3 rounded-md transition-all duration-300" style="width: {{ $pct }}%;"></div>
                        </div>
                        <span class="w-24 text-right font-bold text-slate-800 tabular-nums shrink-0">
                            {{ $f($j['recette']) }} <span class="text-[10px] text-slate-400 font-normal">F</span>
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Produits en alerte --}}
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="p-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                <div>
                    <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Stock critique & Ruptures</h3>
                    <p class="text-[11px] text-slate-500 mt-0.5">{{ $produitsEnAlerte->count() }} référence(s) sous le seuil d'alerte</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/70 border-b border-slate-200 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">
                            <th class="py-3 px-4">Produit</th>
                            <th class="py-3 px-4">Stock actuel</th>
                            <th class="py-3 px-4 text-right">Seuil alerte</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($produitsEnAlerte as $p)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3 px-4">
                                <a href="{{ route('produits.show', $p) }}" class="font-bold text-blue-600 hover:underline">
                                    {{ $p->nom }}
                                </a>
                            </td>
                            <td class="py-3 px-4 font-bold text-rose-600 tabular-nums">
                                {{ (float) $p->stock_actuel }} <span class="text-[10px] text-slate-400 font-normal">{{ $p->unite }}</span>
                            </td>
                            <td class="py-3 px-4 text-right font-medium text-slate-600 tabular-nums">
                                {{ (float) $p->seuil_alerte }} <span class="text-[10px] text-slate-400 font-normal">{{ $p->unite }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-8 text-center text-slate-400">
                                Aucun produit n'est actuellement en situation d'alerte.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
