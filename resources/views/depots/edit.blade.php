@extends('layouts.app')

@php
    $modes = [
        'especes'      => ['label' => 'Espèces (Cash)'],
        'orange_money' => ['label' => 'Orange Money'],
        'mtn_money'    => ['label' => 'MTN Money'],
        'wave'         => ['label' => 'Wave'],
    ];
    $reste = (int) $depot->reste_a_payer;
@endphp

@section('title', 'Modifier dépôt ' . $depot->numero_ticket)
@section('page-title', 'Modifier le dépôt ' . $depot->numero_ticket)
@section('page-subtitle', 'Encaissement du solde et mise à jour des informations')

@section('content')

<div class="max-w-3xl mx-auto space-y-6">

    {{-- En-tête --}}
    <div class="flex items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-bold text-slate-900 tracking-tight">Modifier le dépôt {{ $depot->numero_ticket }}</h2>
            <p class="text-xs text-slate-500 mt-0.5">Client : {{ $depot->client?->nom }} &bull; Total : {{ number_format($depot->montant_total, 0, ',', ' ') }} FCFA</p>
        </div>
        <a href="{{ route('depots.show', $depot) }}"
           class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-600 hover:text-slate-900 bg-white border border-slate-200 px-3 py-1.5 rounded-lg transition shadow-xs">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Retour à la fiche
        </a>
    </div>

    <form method="POST" action="{{ route('depots.update', $depot) }}" class="space-y-6">
        @csrf @method('PUT')

        @if($errors->any())
            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs shadow-xs">
                <p class="font-bold uppercase tracking-wider mb-1">Veuillez corriger les erreurs :</p>
                <ul class="space-y-0.5">
                    @foreach($errors->all() as $e)<li>&bull; {{ $e }}</li>@endforeach
                </ul>
            </div>
        @endif

        {{-- Section 1 : Date de retrait --}}
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs p-5 space-y-4">
            <h3 class="font-bold text-slate-900 text-sm pb-2 border-b border-slate-100">
                1. Date de retrait prévue
            </h3>
            <div class="max-w-xs">
                <label for="date_retrait_prevue" class="block text-xs font-semibold text-slate-700 mb-1">Retrait prévu</label>
                <input type="date" id="date_retrait_prevue" name="date_retrait_prevue"
                       value="{{ old('date_retrait_prevue', $depot->date_retrait_prevue?->format('Y-m-d')) }}"
                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
            </div>
        </div>

        {{-- Section 2 : Encaissement du solde si restant --}}
        @if($reste > 0 && $depot->statut !== 'annule')
            <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs p-5 space-y-4">
                <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                    <h3 class="font-bold text-slate-900 text-sm">
                        2. Encaisser le solde restant
                    </h3>
                    <div class="text-right">
                        <span class="text-xs text-slate-500 font-medium">Reste à payer :</span>
                        <strong class="text-sm font-bold text-rose-600 tabular-nums ml-1">{{ number_format($reste, 0, ',', ' ') }} FCFA</strong>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="montant_paye_ajout" class="block text-xs font-semibold text-slate-700 mb-1">Montant perçu (FCFA)</label>
                        <input type="number" id="montant_paye_ajout" name="montant_paye_ajout" min="0" max="{{ $reste }}" inputmode="numeric"
                               class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-bold text-emerald-700 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs"
                               placeholder="Ex: {{ $reste }}">
                    </div>

                    <div>
                        <label for="mode_paiement" class="block text-xs font-semibold text-slate-700 mb-1">Mode de règlement</label>
                        <select id="mode_paiement" name="mode_paiement"
                                class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-medium text-slate-900 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                            @foreach($modes as $k => $m)
                                <option value="{{ $k }}" @selected(old('mode_paiement') === $k)>{{ $m['label'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="reference" class="block text-xs font-semibold text-slate-700 mb-1">Réf. transaction (optionnel)</label>
                        <input type="text" id="reference" name="reference" value="{{ old('reference') }}"
                               placeholder="Ex: W-123456"
                               class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-mono text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                    </div>
                </div>
            </div>
        @endif

        {{-- Section 3 : Observations --}}
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs p-5 space-y-2">
            <h3 class="font-bold text-slate-900 text-sm pb-2 border-b border-slate-100">
                3. Observations & notes
            </h3>
            <textarea id="observations" name="observations" rows="2"
                      class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs text-slate-900 resize-none focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs"
                      placeholder="Remarques particulières…">{{ old('observations', $depot->observations) }}</textarea>
        </div>

        {{-- Boutons d'action --}}
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('depots.show', $depot) }}"
               class="px-4 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-xs font-medium text-slate-700 transition shadow-xs">
                Annuler
            </a>
            <button type="submit"
                    class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs transition shadow-xs">
                Enregistrer les modifications
            </button>
        </div>
    </form>
</div>

@endsection
