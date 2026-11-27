@extends('layouts.app')

@section('title', 'Nouveau dépôt')
@section('page-title', 'Nouveau dépôt')
@section('page-subtitle', 'Enregistrement de commande et encaissement au comptoir')

@php
    $initial = old('articles') ?: [['type_article_id' => '', 'service_id' => '', 'quantite' => 1]];
    $catalogueVide = $typesArticles->isEmpty() || $services->isEmpty();
@endphp

@section('content')

{{-- ══════ HEADER PAGE ══════ --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div class="flex items-center gap-3">
        <span class="w-10 h-10 rounded-lg bg-blue-600 text-white flex items-center justify-center font-bold text-sm shadow-xs shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
        </span>
        <div>
            <div class="flex items-center gap-2">
                <h2 class="text-xl font-bold text-slate-900 tracking-tight">Nouveau dépôt client</h2>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-mono font-bold bg-blue-50 text-blue-700 border border-blue-200">
                    Ticket : {{ $numeroTicket }}
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-0.5">Saisissez les articles et configurez le paiement d'acompte</p>
        </div>
    </div>
    <a href="{{ route('depots.index') }}"
       class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-600 bg-white hover:bg-slate-50 border border-slate-200 px-3.5 py-2 rounded-lg transition shadow-xs">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Retour au registre
    </a>
</div>

{{-- ══════ ERREURS ══════ --}}
@if ($errors->any())
    <div role="alert" class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-start gap-3 shadow-xs">
        <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
        </svg>
        <div>
            <p class="font-bold text-xs uppercase tracking-wide">Des erreurs empêchent l'enregistrement :</p>
            <ul class="mt-1 space-y-0.5 text-rose-700 text-xs">
                @foreach ($errors->all() as $erreur)<li>&bull; {{ $erreur }}</li>@endforeach
            </ul>
        </div>
    </div>
@endif

@if ($catalogueVide)
    <div class="mb-6 p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-sm shadow-xs">
        <p class="font-bold text-xs uppercase tracking-wide">Catalogue vide</p>
        <p class="mt-0.5 text-amber-700 text-xs">Ajoutez des types d'articles, des services et des tarifs avant de créer un dépôt.</p>
    </div>
@endif

<form method="POST" action="{{ route('depots.store') }}" id="form-depot" class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
    @csrf

    {{-- ══════ COLONNE PRINCIPALE (2/3) ══════ --}}
    <div class="lg:col-span-2 space-y-6">

        {{-- Section 1 : Client & retrait --}}
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-slate-900 text-sm">1. Client et date de retrait</h3>
                    <p class="text-xs text-slate-500">Coordonnées du client et délai d'exécution</p>
                </div>
                <button type="button" id="ouvrir-modal-client"
                        class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-600 hover:text-blue-700 hover:underline">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    Nouveau client
                </button>
            </div>

            <div class="p-5 space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    {{-- Client --}}
                    <div>
                        <label for="client_id" class="text-xs font-semibold text-slate-700 mb-1.5 block">Client <span class="text-rose-500">*</span></label>
                        <select id="client_id" name="client_id" required
                                class="w-full px-3 py-2 rounded-lg border {{ $errors->has('client_id') ? 'border-rose-400' : 'border-slate-300' }} bg-white text-xs font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition shadow-2xs">
                            <option value="">— Sélectionner un client existant —</option>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}" data-points="{{ $client->points_fidelite }}" data-reste-fidelite="{{ $client->reste_fidelite_fcfa }}" @selected(old('client_id') == $client->id)>
                                    {{ $client->nom }} {{ $client->prenom }}{{ $client->telephone ? ' — ' . $client->telephone : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('client_id')<p class="text-rose-600 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    {{-- Date retrait --}}
                    <div>
                        <label for="date_retrait_prevue" class="text-xs font-semibold text-slate-700 mb-1.5 block">Date de retrait prévue <span class="text-rose-500">*</span></label>
                        <input type="date" id="date_retrait_prevue" name="date_retrait_prevue" required
                               value="{{ old('date_retrait_prevue', now()->addDays(2)->format('Y-m-d')) }}"
                               min="{{ now()->format('Y-m-d') }}"
                               class="w-full px-3 py-2 rounded-lg border {{ $errors->has('date_retrait_prevue') ? 'border-rose-400' : 'border-slate-300' }} bg-white text-xs font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition shadow-2xs">
                        @error('date_retrait_prevue')<p class="text-rose-600 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                {{-- Option express --}}
                <label for="express"
                       class="flex items-center gap-3 p-3.5 rounded-lg border border-slate-200 bg-slate-50/60 cursor-pointer hover:bg-slate-50 transition-colors has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50/50">
                    <input type="checkbox" id="express" name="express" value="1" @checked(old('express'))
                           class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                    <div>
                        <span class="text-xs font-bold text-slate-900 block">Commande Express (Traitement prioritaire)</span>
                        <span class="text-[11px] text-slate-500 block mt-0.5">Applique le supplément express configuré sur les tarifs des articles.</span>
                    </div>
                </label>
            </div>
        </div>

        {{-- Section 2 : Articles --}}
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-slate-900 text-sm">2. Articles déposés</h3>
                    <p class="text-xs text-slate-500">Sélectionnez le vêtement/linge et le service demandé</p>
                </div>
                <button type="button" id="btn-ajouter-article"
                        class="inline-flex items-center gap-1.5 bg-slate-900 hover:bg-slate-800 text-white font-medium px-3 py-1.5 rounded-lg text-xs transition shadow-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    Ajouter une ligne
                </button>
            </div>

            <div class="p-5">
                <div id="articles-container" class="space-y-3">
                    @foreach($initial as $index => $data)
                        @include('depots.partials.article-row', [
                            'index' => $index,
                            'data' => $data,
                            'errorTypeArticle' => $errors->first("articles.$index.type_article_id"),
                            'errorService' => $errors->first("articles.$index.service_id"),
                            'errorQuantite' => $errors->first("articles.$index.quantite"),
                        ])
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Section 3 : Observations --}}
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs p-5">
            <h3 class="font-bold text-slate-900 text-sm mb-1">3. Observations & remarques particulières</h3>
            <p class="text-xs text-slate-500 mb-3">Taches préexistantes, boutons manquants, instructions de lavage (optionnel)</p>
            <textarea id="observations" name="observations" rows="2"
                      class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs text-slate-900 resize-none focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition shadow-2xs"
                      placeholder="Ex: Tache de vin au bas du pantalon, lavage doux demandé…">{{ old('observations') }}</textarea>
        </div>
    </div>

    {{-- ══════ COLONNE RÉCAPITULATIF STICKY (1/3) ══════ --}}
    <aside class="sticky top-20 space-y-4">
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs p-5">
            <h3 class="font-bold text-slate-900 text-sm pb-3 border-b border-slate-100 mb-4">
                Récapitulatif & Encaissement
            </h3>

            {{-- Décompte --}}
            <div class="space-y-2.5 text-xs mb-4">
                <div class="flex items-center justify-between text-slate-600">
                    <span>Total articles</span>
                    <span class="font-semibold text-slate-900 tabular-nums"><span id="sum-total">0</span> FCFA</span>
                </div>
                <div class="flex items-center justify-between text-slate-600">
                    <span>Remise commerciale</span>
                    <span class="font-semibold text-rose-600 tabular-nums"><span id="sum-remise">0</span></span>
                </div>
                <div class="flex items-center justify-between pt-2 border-t border-slate-100 text-sm">
                    <span class="font-bold text-slate-900">Total net</span>
                    <span class="font-bold text-slate-900 tabular-nums"><span id="sum-net">0</span> FCFA</span>
                </div>
            </div>

            {{-- Champs d'encaissement --}}
            <div class="space-y-3 pt-3 border-t border-slate-100">
                <div>
                    <label for="remise" class="text-xs font-semibold text-slate-700 mb-1 block">Remise manuelle (FCFA)</label>
                    <input type="number" id="remise" name="remise" min="0" step="1" inputmode="numeric"
                           value="{{ old('remise', 0) }}"
                           class="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition shadow-2xs">
                    @error('remise')<p class="text-rose-600 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- Fidélité --}}
                <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200/80">
                    <label for="points_fidelite_utilises" class="text-xs font-semibold text-slate-700 mb-1 block">Points fidélité</label>
                    <input type="number" id="points_fidelite_utilises" name="points_fidelite_utilises" min="0" step="100" inputmode="numeric"
                           value="{{ old('points_fidelite_utilises', 0) }}"
                           class="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition shadow-2xs">
                    <p id="points-disponibles" class="mt-1 text-[11px] text-slate-500">100 points = 1 000 FCFA de remise.</p>
                    <p id="warn-points" class="hidden text-xs text-rose-600 font-semibold mt-1">Vérifiez les points saisis.</p>
                </div>
                <p id="warn-remise" class="hidden text-xs text-rose-600 font-semibold">La remise dépasse le total.</p>

                {{-- Acompte --}}
                <div>
                    <label for="montant_paye" class="text-xs font-semibold text-slate-700 mb-1 block">Acompte perçu (FCFA)</label>
                    <input type="number" id="montant_paye" name="montant_paye" min="0" step="1" inputmode="numeric"
                           value="{{ old('montant_paye', 0) }}"
                           class="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-xs font-bold text-emerald-700 focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition shadow-2xs">
                    <p id="warn-acompte" class="hidden text-xs text-rose-600 font-semibold mt-1">L'acompte dépasse le total.</p>
                </div>

                {{-- Mode de paiement --}}
                <div>
                    <label for="mode_paiement" class="text-xs font-semibold text-slate-700 mb-1 block">Mode de paiement</label>
                    <select id="mode_paiement" name="mode_paiement"
                            class="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-xs font-medium text-slate-900 focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition shadow-2xs">
                        <option value="especes" @selected(old('mode_paiement', 'especes') === 'especes')>Espèces (Cash)</option>
                        <option value="wave" @selected(old('mode_paiement') === 'wave')>Wave</option>
                        <option value="orange_money" @selected(old('mode_paiement') === 'orange_money')>Orange Money</option>
                        <option value="mtn_money" @selected(old('mode_paiement') === 'mtn_money')>MTN Money</option>
                    </select>
                </div>

                {{-- Référence --}}
                <div id="ref-wrap" class="hidden">
                    <label for="reference" class="text-xs font-semibold text-slate-700 mb-1 block">Référence transaction <span class="text-rose-500">*</span></label>
                    <input type="text" id="reference" name="reference" maxlength="100" value="{{ old('reference') }}"
                           placeholder="Ex: W-12345678"
                           class="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-xs font-mono text-slate-900 focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition shadow-2xs">
                    @error('reference')<p class="text-rose-600 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Reste à payer --}}
            <div class="mt-4 p-3 rounded-lg bg-slate-900 text-white flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-300 uppercase tracking-wider">Reste à payer</span>
                <span class="text-base font-bold tabular-nums text-emerald-400"><span id="sum-reste">0</span> FCFA</span>
            </div>

            {{-- Boutons d'action --}}
            <div class="mt-4 space-y-2">
                <button type="submit" id="btn-submit"
                        class="w-full inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-4 rounded-lg text-sm transition shadow-xs disabled:opacity-60 disabled:cursor-not-allowed"
                        @disabled($catalogueVide)>
                    <svg id="spinner" class="hidden w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" class="opacity-25"/><path d="M4 12a8 8 0 018-8" stroke="currentColor" stroke-width="4" stroke-linecap="round" class="opacity-90"/></svg>
                    <svg id="check-icon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span id="btn-submit-label">Enregistrer le dépôt</span>
                </button>
                <a href="{{ route('depots.index') }}"
                   class="w-full inline-flex items-center justify-center bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 font-medium py-2 px-4 rounded-lg text-xs transition shadow-xs">
                    Annuler
                </a>
            </div>
        </div>
    </aside>
</form>

{{-- MODAL NOUVEAU CLIENT --}}
<div id="modal-client" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/40 backdrop-blur-xs p-4" role="dialog" aria-modal="true" aria-labelledby="titre-modal-client">
    <div class="w-full max-w-lg rounded-xl bg-white shadow-xl border border-slate-200">
        <div class="flex items-start justify-between gap-4 border-b border-slate-100 px-5 py-4">
            <div>
                <h2 id="titre-modal-client" class="font-bold text-slate-900 text-sm">Nouveau client</h2>
                <p class="text-xs text-slate-500 mt-0.5">Le client sera automatiquement sélectionné sur le dépôt.</p>
            </div>
            <button type="button" id="fermer-modal-client" class="rounded-lg p-1 text-slate-400 hover:text-slate-700 hover:bg-slate-100" aria-label="Fermer">✕</button>
        </div>
        <form id="form-nouveau-client" method="POST" action="{{ route('clients.store') }}" class="p-5 space-y-3.5">
            @csrf
            <div id="erreur-client" class="hidden rounded-lg border border-rose-200 bg-rose-50 p-3 text-xs text-rose-700" role="alert"></div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="nouveau-client-nom" class="block text-xs font-semibold text-slate-700 mb-1">Nom *</label>
                    <input id="nouveau-client-nom" name="nom" required maxlength="100" autocomplete="family-name"
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
                <div>
                    <label for="nouveau-client-prenom" class="block text-xs font-semibold text-slate-700 mb-1">Prénom</label>
                    <input id="nouveau-client-prenom" name="prenom" maxlength="100" autocomplete="given-name"
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
                <div>
                    <label for="nouveau-client-telephone" class="block text-xs font-semibold text-slate-700 mb-1">Téléphone *</label>
                    <input id="nouveau-client-telephone" name="telephone" required maxlength="30" autocomplete="tel"
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
                <div>
                    <label for="nouveau-client-email" class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                    <input id="nouveau-client-email" name="email" type="email" maxlength="150" autocomplete="email"
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
                <div class="sm:col-span-2">
                    <label for="nouveau-client-adresse" class="block text-xs font-semibold text-slate-700 mb-1">Adresse</label>
                    <input id="nouveau-client-adresse" name="adresse" maxlength="500" autocomplete="street-address"
                           class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" id="annuler-modal-client" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-600 hover:bg-slate-50">Annuler</button>
                <button type="submit" id="enregistrer-client" class="rounded-lg bg-blue-600 px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-blue-700 transition">Créer et continuer</button>
            </div>
        </form>
    </div>
</div>

{{-- GABARIT LIGNE ARTICLE --}}
<template id="tpl-ligne">
    @include('depots.partials.article-row', [
        'index' => '__I__',
        'data' => [],
        'errorTypeArticle' => null,
        'errorService' => null,
        'errorQuantite' => null,
    ])
</template>

<script>
(() => {
    const tarifs   = @json($tarifs);
    const form      = document.getElementById('form-depot');
    const container = document.getElementById('articles-container');
    const gabarit   = document.getElementById('tpl-ligne').innerHTML;
    const fmt       = n => Math.round(n).toLocaleString('fr-FR');
    const $         = id => document.getElementById(id);
    let prochain    = 0;

    const modalClient = $('modal-client');
    const formClient = $('form-nouveau-client');
    const erreurClient = $('erreur-client');
    const boutonEnregistrerClient = $('enregistrer-client');

    function fermerModalClient() {
        modalClient.classList.add('hidden');
        modalClient.classList.remove('flex');
        $('ouvrir-modal-client').focus();
    }

    $('ouvrir-modal-client').addEventListener('click', () => {
        modalClient.classList.remove('hidden');
        modalClient.classList.add('flex');
        $('nouveau-client-nom').focus();
    });
    $('fermer-modal-client').addEventListener('click', fermerModalClient);
    $('annuler-modal-client').addEventListener('click', fermerModalClient);
    modalClient.addEventListener('click', event => {
        if (event.target === modalClient) fermerModalClient();
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !modalClient.classList.contains('hidden')) fermerModalClient();
    });

    formClient.addEventListener('submit', async event => {
        event.preventDefault();
        erreurClient.classList.add('hidden');
        boutonEnregistrerClient.disabled = true;
        boutonEnregistrerClient.textContent = 'Création…';

        try {
            const response = await fetch(formClient.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: new FormData(formClient),
            });
            const resultat = await response.json();

            if (!response.ok) {
                const messages = Object.values(resultat.errors ?? {}).flat();
                erreurClient.textContent = messages.join(' ') || 'Impossible de créer le client.';
                erreurClient.classList.remove('hidden');
                return;
            }

            const client = resultat.client;
            const option = document.createElement('option');
            option.value = client.id;
            option.dataset.points = client.points_fidelite ?? 0;
            option.dataset.resteFidelite = client.reste_fidelite_fcfa ?? 0;
            option.textContent = `${client.nom} ${client.prenom ?? ''}${client.telephone ? ' — ' + client.telephone : ''}`.trim();
            $('client_id').append(option);
            $('client_id').value = client.id;
            $('client_id').dispatchEvent(new Event('change', { bubbles: true }));
            formClient.reset();
            fermerModalClient();
        } catch (error) {
            erreurClient.textContent = 'Une erreur est survenue pendant la création du client.';
            erreurClient.classList.remove('hidden');
        } finally {
            boutonEnregistrerClient.disabled = false;
            boutonEnregistrerClient.textContent = 'Créer et continuer';
        }
    });

    function majNumero() {
        container.querySelectorAll('.line-item').forEach((l, i) => {
            l.querySelector('.line-number').textContent = i + 1;
        });
    }

    function majBoutonsSupprimer() {
        const lignes = container.querySelectorAll('.line-item');
        lignes.forEach(l => l.querySelector('.sup').classList.toggle('hidden', lignes.length <= 1));
    }

    function ajouterLigne(index, data = {}) {
        const div = document.createElement('div');
        div.innerHTML = gabarit.replaceAll('__I__', index);
        const ligne = div.firstElementChild;

        ligne.querySelector('[name$="[type_article_id]"]').value = data.type_article_id ?? '';
        ligne.querySelector('[name$="[service_id]"]').value      = data.service_id ?? '';
        ligne.querySelector('[name$="[quantite]"]').value        = data.quantite ?? 1;

        configurerLigne(ligne);
        container.appendChild(ligne);
    }

    function configurerLigne(ligne) {
        ligne.querySelector('.sup').addEventListener('click', () => {
            ligne.style.opacity = '0';
            setTimeout(() => { ligne.remove(); majNumero(); majBoutonsSupprimer(); calculer(); }, 150);
        });
    }

    function calculer() {
        const express = $('express').checked;
        let total = 0;

        container.querySelectorAll('.line-item').forEach(ligne => {
            const type    = ligne.querySelector('[name$="[type_article_id]"]').value;
            const service = ligne.querySelector('[name$="[service_id]"]').value;
            const qte     = parseInt(ligne.querySelector('[name$="[quantite]"]').value, 10) || 0;
            const tarif   = tarifs[type + '-' + service];
            const prix    = tarif ? tarif.prix + (express ? tarif.express : 0) : null;

            ligne.querySelector('.prix').textContent = prix === null ? '—' : fmt(prix);
            ligne.querySelector('.ligne-hint').classList.toggle('hidden', !(type && service && !tarif));

            const sousTotal = (prix || 0) * qte;
            ligne.querySelector('.st').textContent = fmt(sousTotal);
            total += sousTotal;
        });

        const remise  = Math.max(0, parseInt($('remise').value, 10) || 0);
        const pointsInput = $('points_fidelite_utilises');
        const points = Math.max(0, parseInt(pointsInput.value, 10) || 0);
        const optionClient = $('client_id').selectedOptions[0];
        const pointsDisponibles = Math.max(0, parseInt(optionClient?.dataset.points, 10) || 0);
        const pointsMax = pointsDisponibles - (pointsDisponibles % 100);
        const remiseFidelite = points * 10;
        const remiseTotale = remise + remiseFidelite;
        const acompte = Math.max(0, parseInt($('montant_paye').value, 10) || 0);
        const net     = Math.max(0, total - remiseTotale);
        const reste   = net - acompte;

        pointsInput.max = pointsMax;
        $('points-disponibles').textContent = optionClient?.value
            ? pointsDisponibles + ' point(s) disponible(s) · 100 pts = 1 000 FCFA.'
            : '100 points = 1 000 FCFA de remise.';
        $('sum-total').textContent  = fmt(total);
        $('sum-remise').textContent = remiseTotale > 0 ? '− ' + fmt(remiseTotale) + ' FCFA' : '0 FCFA';
        $('sum-net').textContent    = fmt(net);
        $('sum-reste').textContent  = fmt(Math.max(0, reste));

        $('warn-points').classList.toggle('hidden',
            points === 0 || (points % 100 === 0 && points <= pointsMax && remiseTotale <= total));
        $('warn-remise').classList.toggle('hidden', remiseTotale <= total);
        $('warn-acompte').classList.toggle('hidden', acompte <= net);
        $('ref-wrap').classList.toggle('hidden', $('mode_paiement').value === 'especes');
    }

    container.querySelectorAll('.line-item').forEach(ligne => {
        configurerLigne(ligne);
        prochain = Math.max(prochain, Number(ligne.dataset.index) + 1);
    });

    $('btn-ajouter-article').addEventListener('click', () => {
        ajouterLigne(prochain++);
        majNumero();
        majBoutonsSupprimer();
        calculer();
    });

    form.addEventListener('input', calculer);
    form.addEventListener('change', calculer);

    form.addEventListener('submit', () => {
        const btn = $('btn-submit');
        btn.disabled = true;
        $('spinner').classList.remove('hidden');
        $('check-icon').classList.add('hidden');
        $('btn-submit-label').textContent = 'Enregistrement en cours…';
    });
    window.addEventListener('pageshow', e => { if (e.persisted) location.reload(); });

    majBoutonsSupprimer();
    calculer();
})();
</script>
@endsection
