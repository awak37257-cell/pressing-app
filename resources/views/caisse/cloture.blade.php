@extends('layouts.app')

@section('title', 'Journal de caisse & Arrêté journalier')
@section('page-title', 'Journal de caisse & Arrêté')
@section('page-subtitle', 'Compte-rendu des ventes, inventaire des espèces et réconciliation de fin de journée')

@php
    $user         = auth()->user();
    $role         = strtolower(trim($user->role ?? ''));
    $gestionnaire = in_array($role, ['admin', 'gerant'], true);
    $f            = fn ($n) => number_format($n, 0, ',', ' ');
@endphp

@section('content')
<div class="space-y-6">

    {{-- Sélecteur de date & En-tête --}}
    <div class="bg-white rounded-xl border border-slate-200/80 p-5 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight">Compte-rendu de caisse du jour</h2>
            <p class="text-xs text-slate-500 mt-0.5">Contrôlez les encaissements, décomptez l'argent physique et clôturez la journée.</p>
        </div>
        <div class="flex items-center gap-2">
            <form method="GET" action="{{ route('caisse.cloture') }}" class="flex items-center gap-2">
                <input type="date" name="date" value="{{ $dateCible }}" max="{{ date('Y-m-d') }}"
                       class="px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-semibold text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-semibold text-xs transition shadow-xs">
                    Consulter
                </button>
            </form>
            <button onclick="window.print()" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-medium text-xs transition shadow-xs">
                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                Imprimer
            </button>
        </div>
    </div>

    {{-- Bannière statut si déjà clôturé --}}
    @if($clotureExistante)
        <div class="p-4 rounded-xl border {{ $clotureExistante->ecart == 0 ? 'bg-emerald-50 border-emerald-200 text-emerald-950' : ($clotureExistante->ecart < 0 ? 'bg-rose-50 border-rose-200 text-rose-950' : 'bg-blue-50 border-blue-200 text-blue-950') }} flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-xs">
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-lg {{ $clotureExistante->ecart == 0 ? 'bg-emerald-600' : ($clotureExistante->ecart < 0 ? 'bg-rose-600' : 'bg-blue-600') }} text-white flex items-center justify-center font-bold text-xs shrink-0">
                    {{ $clotureExistante->ecart == 0 ? '✓' : '!' }}
                </span>
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider">
                        Journée clôturée par {{ $clotureExistante->user?->nom ?? 'la caissière' }}
                    </p>
                    <p class="text-xs mt-0.5">
                        Espèces déclarées : <strong>{{ $f($clotureExistante->montant_physique_declare) }} FCFA</strong> &bull;
                        Écart constaté :
                        <strong class="{{ $clotureExistante->ecart < 0 ? 'text-rose-700 font-bold' : ($clotureExistante->ecart > 0 ? 'text-blue-700 font-bold' : 'text-emerald-700 font-bold') }}">
                            {{ $clotureExistante->ecart > 0 ? '+' : '' }}{{ $f($clotureExistante->ecart) }} FCFA
                            @if($clotureExistante->ecart == 0) (Caisse exacte) @elseif($clotureExistante->ecart < 0) (Manquant) @else (Excédent) @endif
                        </strong>
                    </p>
                </div>
            </div>
            <span class="text-xs font-medium text-slate-500 bg-white/80 px-2.5 py-1 rounded-md border border-slate-200 shrink-0">
                Enregistré le {{ $clotureExistante->updated_at?->format('d/m/Y à H:i') }}
            </span>
        </div>
    @endif

    {{-- Synthèse des recettes & flux --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Espèces perçues</span>
            <div class="text-lg font-bold text-slate-900 mt-1 tabular-nums">{{ $f($totauxParMode['especes']) }} <span class="text-[10px] text-slate-400 font-normal">F</span></div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-xs">
            <span class="text-[11px] font-semibold text-blue-600 uppercase tracking-wider block">Wave</span>
            <div class="text-lg font-bold text-slate-900 mt-1 tabular-nums">{{ $f($totauxParMode['wave']) }} <span class="text-[10px] text-slate-400 font-normal">F</span></div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-xs">
            <span class="text-[11px] font-semibold text-orange-600 uppercase tracking-wider block">Orange Money</span>
            <div class="text-lg font-bold text-slate-900 mt-1 tabular-nums">{{ $f($totauxParMode['orange_money']) }} <span class="text-[10px] text-slate-400 font-normal">F</span></div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-xs">
            <span class="text-[11px] font-semibold text-amber-600 uppercase tracking-wider block">MTN Money</span>
            <div class="text-lg font-bold text-slate-900 mt-1 tabular-nums">{{ $f($totauxParMode['mtn_money']) }} <span class="text-[10px] text-slate-400 font-normal">F</span></div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-rose-200 shadow-xs">
            <span class="text-[11px] font-semibold text-rose-600 uppercase tracking-wider block">Dépenses espèces</span>
            <div class="text-lg font-bold text-rose-600 mt-1 tabular-nums">− {{ $f($totalDepensesEspeces) }} <span class="text-[10px] text-rose-400 font-normal">F</span></div>
        </div>
        <div class="bg-slate-900 text-white p-4 rounded-xl shadow-xs">
            <span class="text-[11px] font-semibold text-slate-300 uppercase tracking-wider block">Total Recettes</span>
            <div class="text-lg font-bold text-white mt-1 tabular-nums">{{ $f($totalGeneral) }} <span class="text-[10px] text-slate-400 font-normal">FCFA</span></div>
        </div>
    </div>

    {{-- Grille principale : Formulaire d'inventaire / Clôture & Transactions --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- FORMULAIRE D'INVENTAIRE / ARRÊTÉ DE CAISSE --}}
        <div class="bg-white rounded-xl border border-slate-200/80 p-5 shadow-xs space-y-4">
            <div class="pb-3 border-b border-slate-100">
                <h3 class="font-bold text-slate-900 text-sm">Arrêté & Inventaire de Caisse</h3>
                <p class="text-xs text-slate-500 mt-0.5">Vérifiez la concordance entre la caisse théorique et l'argent réel.</p>
            </div>

            <form method="POST" action="{{ route('caisse.cloture.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="date_cloture" value="{{ $dateCible }}">

                {{-- Fond initial --}}
                <div>
                    <label for="opening-cash-input" class="block text-xs font-semibold text-slate-700 mb-1">
                        Fond de caisse initial du matin (FCFA) *
                    </label>
                    <input id="opening-cash-input" type="number" step="1" min="0" name="fonds_initial" required
                           value="{{ old('fonds_initial', $fondsInitial) }}"
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs"
                           placeholder="Ex: 10000">
                    <p class="text-[11px] text-slate-400 mt-1">Monnaie présente dans le tiroir à l'ouverture.</p>
                </div>

                {{-- Montant théorique calculé --}}
                <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 space-y-1">
                    <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Espèces théoriques attendues</span>
                    <div id="expected-cash-summary"
                         data-cash-received="{{ $totauxParMode['especes'] }}"
                         data-cash-expenses="{{ $totalDepensesEspeces }}"
                         class="text-xl font-bold text-slate-900 tabular-nums">
                        {{ $f($totalEspecesAttendu) }} <span class="text-xs font-normal text-slate-400">FCFA</span>
                    </div>
                    <input id="expected-cash-input" type="hidden" value="{{ $totalEspecesAttendu }}">
                    <p class="text-[10px] text-slate-400">Calcul : Fond initial + Espèces encaissées − Dépenses espèces</p>
                </div>

                {{-- Calculateur de billetage (Inventaire des espèces) --}}
                <div class="rounded-lg border border-slate-200 bg-slate-50/50 p-3.5 space-y-2.5">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-slate-800 uppercase tracking-wider">Billetage (Inventaire physique)</span>
                        <button type="button" id="btn-toggle-billetage" class="text-[11px] text-blue-600 font-semibold hover:underline">
                            Afficher le décompte
                        </button>
                    </div>

                    <div id="billetage-container" class="hidden space-y-2 pt-2 border-t border-slate-200">
                        <p class="text-[11px] text-slate-500">Saisissez le nombre de billets et pièces comptés :</p>
                        <div class="grid grid-cols-2 gap-2 text-xs">
                            @foreach([10000, 5000, 2000, 1000, 500] as $coupure)
                                <div class="flex items-center justify-between gap-1 p-1.5 rounded bg-white border border-slate-200">
                                    <span class="font-bold text-slate-700">{{ $f($coupure) }} F</span>
                                    <input type="number" min="0" placeholder="0" data-value="{{ $coupure }}"
                                           class="billet-input w-14 px-1.5 py-0.5 text-right font-bold text-xs rounded border border-slate-200 focus:outline-none focus:ring-1 focus:ring-blue-600">
                                </div>
                            @endforeach
                            @foreach([200, 100, 50, 25] as $piece)
                                <div class="flex items-center justify-between gap-1 p-1.5 rounded bg-white border border-slate-200">
                                    <span class="font-medium text-slate-600">{{ $piece }} F (pièce)</span>
                                    <input type="number" min="0" placeholder="0" data-value="{{ $piece }}"
                                           class="billet-input w-14 px-1.5 py-0.5 text-right font-bold text-xs rounded border border-slate-200 focus:outline-none focus:ring-1 focus:ring-blue-600">
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Montant physique déclaré --}}
                <div>
                    <label for="physical-cash-input" class="block text-xs font-semibold text-slate-700 mb-1">
                        Montant physique total compté en caisse (FCFA) *
                    </label>
                    <input id="physical-cash-input" type="number" step="1" min="0" name="montant_physique_declare" required
                           value="{{ old('montant_physique_declare', $clotureExistante?->montant_physique_declare ?? max(0, $totalEspecesAttendu)) }}"
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs"
                           placeholder="Ex: 45000">
                </div>

                {{-- Écart en direct --}}
                <div id="live-ecart-box" class="p-3 rounded-lg border text-xs font-semibold flex items-center justify-between bg-emerald-50 border-emerald-200 text-emerald-900">
                    <span>Vérification d'écart :</span>
                    <span id="live-ecart-text" class="font-bold tabular-nums">0 FCFA (Caisse juste)</span>
                </div>

                {{-- Observations --}}
                <div>
                    <label for="commentaire" class="block text-xs font-semibold text-slate-700 mb-1">Observation ou justification (optionnel)</label>
                    <textarea id="commentaire" name="commentaire" rows="2" placeholder="Ex: Écart de 500 F dû à de la petite monnaie..."
                              class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs text-slate-800 resize-none focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">{{ old('commentaire', $clotureExistante?->commentaire) }}</textarea>
                </div>

                <button type="submit"
                        class="w-full py-2.5 px-4 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs shadow-xs transition active:scale-98">
                    Enregistrer la clôture journalière
                </button>
            </form>
        </div>

        {{-- LISTE DES PAIEMENTS DU JOUR (2/3) --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Encaissements --}}
            <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-slate-900 text-sm">Paiements encaissés le {{ \Carbon\Carbon::parse($dateCible)->format('d/m/Y') }}</h3>
                        <p class="text-xs text-slate-500">{{ $paiementsJour->count() }} transaction(s) enregistrée(s)</p>
                    </div>
                    <span class="text-xs font-bold text-slate-900 bg-slate-100 px-2.5 py-1 rounded-md">
                        {{ $f($totalGeneral) }} FCFA
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-slate-50/80 border-b border-slate-100 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                                <th class="py-3 px-4">Heure</th>
                                <th class="py-3 px-4">Ticket</th>
                                <th class="py-3 px-4">Client</th>
                                <th class="py-3 px-4">Mode</th>
                                <th class="py-3 px-4">Caissier(ère)</th>
                                <th class="py-3 px-4 text-right">Montant</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($paiementsJour as $p)
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="py-3 px-4 text-xs text-slate-500 font-mono">{{ $p->date_paiement?->format('H:i') }}</td>
                                    <td class="py-3 px-4 font-mono text-xs">
                                        <a href="{{ route('depots.show', $p->depot_id) }}" class="font-bold text-blue-600 hover:underline">
                                            {{ $p->depot?->numero_ticket }}
                                        </a>
                                    </td>
                                    <td class="py-3 px-4 text-xs font-medium text-slate-800">
                                        {{ $p->depot?->client?->nom ?? '—' }}
                                    </td>
                                    <td class="py-3 px-4 text-xs font-medium text-slate-700 capitalize">
                                        {{ str_replace('_', ' ', $p->mode) }}
                                    </td>
                                    <td class="py-3 px-4 text-xs text-slate-500">{{ $p->user?->nom ?? '—' }}</td>
                                    <td class="py-3 px-4 text-right font-bold text-slate-900 tabular-nums">{{ $f($p->montant) }} F</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-10 text-center text-slate-400 text-xs">
                                        Aucun encaissement enregistré pour cette date.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Dépenses payées en espèces --}}
            <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-slate-900 text-sm">Sorties de caisse (Dépenses en espèces)</h3>
                        <p class="text-xs text-slate-500">{{ $depensesEspecesJour->count() }} dépense(s) décaissée(s)</p>
                    </div>
                    <span class="text-xs font-bold text-rose-600 bg-rose-50 border border-rose-200 px-2.5 py-1 rounded-md">
                        − {{ $f($totalDepensesEspeces) }} FCFA
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-slate-50/80 border-b border-slate-100 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                                <th class="py-2.5 px-4">Heure</th>
                                <th class="py-2.5 px-4">Motif de la dépense</th>
                                <th class="py-2.5 px-4">Enregistré par</th>
                                <th class="py-2.5 px-4 text-right">Montant</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs">
                            @forelse($depensesEspecesJour as $depense)
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="py-2.5 px-4 text-slate-500 font-mono">{{ $depense->date_depense?->format('H:i') }}</td>
                                    <td class="py-2.5 px-4 font-medium text-slate-800">{{ $depense->libelle }}</td>
                                    <td class="py-2.5 px-4 text-slate-500">{{ $depense->user?->nom ?? '—' }}</td>
                                    <td class="py-2.5 px-4 text-right font-bold text-rose-600 tabular-nums">− {{ $f($depense->montant) }} F</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-6 text-center text-slate-400 text-xs">
                                        Aucune dépense en espèces n'a été prélevée de la caisse à cette date.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </div>

</div>

<script>
    const openingCashInput = document.getElementById('opening-cash-input');
    const expectedCashSummary = document.getElementById('expected-cash-summary');
    const expectedCashInput = document.getElementById('expected-cash-input');
    const physicalCashInput = document.getElementById('physical-cash-input');
    const liveEcartBox = document.getElementById('live-ecart-box');
    const liveEcartText = document.getElementById('live-ecart-text');
    const cashFormatter = new Intl.NumberFormat('fr-FR', { maximumFractionDigits: 0 });

    let expectedCashCalculated = 0;

    const updateExpectedAndDiscrepancy = () => {
        const openingCash = Number.parseInt(openingCashInput.value, 10) || 0;
        const cashReceived = Number(expectedCashSummary.dataset.cashReceived) || 0;
        const cashExpenses = Number(expectedCashSummary.dataset.cashExpenses) || 0;

        expectedCashCalculated = openingCash + cashReceived - cashExpenses;
        const formattedExpectedCash = cashFormatter.format(expectedCashCalculated).replace(/[\u00a0\u202f]/g, ' ');

        expectedCashSummary.innerHTML = `${formattedExpectedCash} <span class="text-xs font-normal text-slate-400">FCFA</span>`;
        expectedCashInput.value = expectedCashCalculated;

        // Calcul de l'écart
        const physicalCash = Number.parseInt(physicalCashInput.value, 10) || 0;
        const ecart = physicalCash - expectedCashCalculated;
        const formattedEcart = cashFormatter.format(Math.abs(ecart)).replace(/[\u00a0\u202f]/g, ' ');

        if (ecart === 0) {
            liveEcartBox.className = 'p-3 rounded-lg border text-xs font-semibold flex items-center justify-between bg-emerald-50 border-emerald-200 text-emerald-900';
            liveEcartText.textContent = '0 FCFA (Caisse juste et conforme ✓)';
        } else if (ecart > 0) {
            liveEcartBox.className = 'p-3 rounded-lg border text-xs font-semibold flex items-center justify-between bg-blue-50 border-blue-200 text-blue-900';
            liveEcartText.textContent = `+${formattedEcart} FCFA (Excédent / Surplus en caisse)`;
        } else {
            liveEcartBox.className = 'p-3 rounded-lg border text-xs font-semibold flex items-center justify-between bg-rose-50 border-rose-200 text-rose-900';
            liveEcartText.textContent = `-${formattedEcart} FCFA (Manquant de caisse !)`;
        }
    };

    openingCashInput.addEventListener('input', updateExpectedAndDiscrepancy);
    physicalCashInput.addEventListener('input', updateExpectedAndDiscrepancy);

    // Calculateur de billetage interactif
    const btnToggleBilletage = document.getElementById('btn-toggle-billetage');
    const billetageContainer = document.getElementById('billetage-container');
    const billetInputs = document.querySelectorAll('.billet-input');

    btnToggleBilletage.addEventListener('click', () => {
        const isHidden = billetageContainer.classList.contains('hidden');
        billetageContainer.classList.toggle('hidden');
        btnToggleBilletage.textContent = isHidden ? 'Masquer le décompte' : 'Afficher le décompte';
    });

    billetInputs.forEach(input => {
        input.addEventListener('input', () => {
            let totalBilletage = 0;
            billetInputs.forEach(i => {
                const count = Number.parseInt(i.value, 10) || 0;
                const val = Number.parseInt(i.dataset.value, 10) || 0;
                totalBilletage += count * val;
            });
            if (totalBilletage > 0) {
                physicalCashInput.value = totalBilletage;
                updateExpectedAndDiscrepancy();
            }
        });
    });

    updateExpectedAndDiscrepancy();
</script>
@endsection
