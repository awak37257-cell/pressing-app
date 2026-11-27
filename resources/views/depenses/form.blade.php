@extends('layouts.app')

@php
    $edition = $depense->exists;
    $modes = [
        'especes'      => 'Espèces',
        'orange_money' => 'Orange Money',
        'mtn_money'    => 'MTN Money',
        'wave'         => 'Wave',
        'autre'        => 'Autre moyen',
    ];
@endphp

@section('title', $edition ? 'Modifier la dépense' : 'Nouvelle dépense')
@section('page-title', $edition ? 'Modifier la dépense' : 'Nouvelle dépense')
@section('page-subtitle', 'Gestion des charges et sorties de caisse')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    {{-- En-tête --}}
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight">
                {{ $edition ? 'Modifier la dépense' : 'Enregistrer une dépense' }}
            </h2>
            <p class="text-xs text-slate-500 mt-0.5">
                {{ $edition ? 'Mettez à jour les informations de la sortie de caisse' : 'Saisissez le montant et la justification de la sortie' }}
            </p>
        </div>
        <a href="{{ route('depenses.index') }}"
           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition shadow-xs">
            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Retour
        </a>
    </div>

    {{-- Formulaire --}}
    <form method="POST" action="{{ $edition ? route('depenses.update', $depense) : route('depenses.store') }}" class="space-y-6">
        @csrf
        @if($edition) @method('PUT') @endif

        <div class="bg-white rounded-xl border border-slate-200/80 p-6 shadow-xs space-y-5">
            {{-- Libellé --}}
            <div>
                <label for="libelle" class="block text-xs font-semibold text-slate-700 mb-1">
                    Libellé de la dépense <span class="text-rose-500">*</span>
                </label>
                <input type="text" id="libelle" name="libelle" required
                       value="{{ old('libelle', $depense->libelle) }}"
                       placeholder="Ex: Facture électricité, Achat détergent..."
                       class="w-full px-3 py-2 rounded-lg border {{ $errors->has('libelle') ? 'border-rose-400' : 'border-slate-300' }} text-xs font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                @error('libelle')<p class="text-rose-500 text-xs font-medium mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Montant & Date --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="montant" class="block text-xs font-semibold text-slate-700 mb-1">
                        Montant (FCFA) <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" id="montant" name="montant" min="1" step="1" required
                           value="{{ old('montant', $depense->montant ? (int) $depense->montant : null) }}"
                           placeholder="Ex: 5000"
                           class="w-full px-3 py-2 rounded-lg border {{ $errors->has('montant') ? 'border-rose-400' : 'border-slate-300' }} text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                    @error('montant')<p class="text-rose-500 text-xs font-medium mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="date_depense" class="block text-xs font-semibold text-slate-700 mb-1">
                        Date de la dépense <span class="text-rose-500">*</span>
                    </label>
                    <input type="date" id="date_depense" name="date_depense" required
                           value="{{ old('date_depense', $depense->date_depense?->format('Y-m-d') ?? now()->format('Y-m-d')) }}"
                           class="w-full px-3 py-2 rounded-lg border {{ $errors->has('date_depense') ? 'border-rose-400' : 'border-slate-300' }} text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                    @error('date_depense')<p class="text-rose-500 text-xs font-medium mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Catégorie & Mode paiement --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-slate-100">
                <div>
                    <label for="categorie_depense_id" class="block text-xs font-semibold text-slate-700 mb-1">
                        Catégorie <span class="text-rose-500">*</span>
                    </label>
                    <select id="categorie_depense_id" name="categorie_depense_id" required
                            class="w-full px-3 py-2 rounded-lg border {{ $errors->has('categorie_depense_id') ? 'border-rose-400' : 'border-slate-300' }} text-xs text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                        <option value="">Sélectionner une catégorie</option>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" @selected(old('categorie_depense_id', $depense->categorie_depense_id) == $c->id)>{{ $c->nom }}</option>
                        @endforeach
                    </select>
                    @error('categorie_depense_id')<p class="text-rose-500 text-xs font-medium mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="mode_paiement" class="block text-xs font-semibold text-slate-700 mb-1">
                        Mode de paiement <span class="text-rose-500">*</span>
                    </label>
                    <select id="mode_paiement" name="mode_paiement" required
                            class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                        @foreach($modes as $k => $label)
                            <option value="{{ $k }}" @selected(old('mode_paiement', $depense->mode_paiement ?? 'especes') === $k)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('depenses.index') }}"
               class="px-4 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition shadow-xs">
                Annuler
            </a>
            <button type="submit"
                    class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs shadow-xs transition active:scale-[0.99]">
                {{ $edition ? 'Enregistrer les modifications' : 'Créer la dépense' }}
            </button>
        </div>
    </form>
</div>
@endsection
