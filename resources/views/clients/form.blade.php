@extends('layouts.app')

@php $edition = $client->exists; @endphp

@section('title', $edition ? 'Modifier le client' : 'Nouveau client')
@section('page-title', $edition ? 'Modifier le client' : 'Nouveau client')
@section('page-subtitle', 'Gestion des coordonnées et informations client')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    {{-- En-tête --}}
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight">
                {{ $edition ? 'Modifier la fiche client' : 'Créer un nouveau client' }}
            </h2>
            <p class="text-xs text-slate-500 mt-0.5">
                {{ $edition ? 'Mettez à jour les coordonnées du client' : 'Enregistrez un nouveau client dans votre répertoire' }}
            </p>
        </div>
        <a href="{{ route('clients.index') }}"
           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition shadow-xs">
            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Retour
        </a>
    </div>

    {{-- Formulaire --}}
    <form method="POST" action="{{ $edition ? route('clients.update', $client) : route('clients.store') }}" class="space-y-6">
        @csrf
        @if($edition) @method('PUT') @endif

        <div class="bg-white rounded-xl border border-slate-200/80 p-6 shadow-xs space-y-5">
            {{-- Nom et prénom --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="nom" class="block text-xs font-semibold text-slate-700 mb-1">
                        Nom de famille <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="nom" name="nom" required
                           value="{{ old('nom', $client->nom) }}"
                           placeholder="Ex: Kouamé"
                           class="w-full px-3 py-2 rounded-lg border {{ $errors->has('nom') ? 'border-rose-400' : 'border-slate-300' }} text-xs font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                    @error('nom')<p class="text-rose-500 text-xs font-medium mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="prenom" class="block text-xs font-semibold text-slate-700 mb-1">
                        Prénom(s)
                    </label>
                    <input type="text" id="prenom" name="prenom"
                           value="{{ old('prenom', $client->prenom) }}"
                           placeholder="Ex: Jean-Luc"
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                </div>
            </div>

            {{-- Coordonnées --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-3 border-t border-slate-100">
                <div>
                    <label for="telephone" class="block text-xs font-semibold text-slate-700 mb-1">
                        Numéro de téléphone <span class="text-rose-500">*</span>
                    </label>
                    <input type="tel" id="telephone" name="telephone" required
                           value="{{ old('telephone', $client->telephone) }}"
                           placeholder="Ex: 0708091011"
                           class="w-full px-3 py-2 rounded-lg border {{ $errors->has('telephone') ? 'border-rose-400' : 'border-slate-300' }} text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                    @error('telephone')<p class="text-rose-500 text-xs font-medium mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">
                        Adresse email
                    </label>
                    <input type="email" id="email" name="email"
                           value="{{ old('email', $client->email) }}"
                           placeholder="Ex: client@exemple.com"
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                </div>
            </div>

            {{-- Adresse --}}
            <div>
                <label for="adresse" class="block text-xs font-semibold text-slate-700 mb-1">
                    Adresse / Quartier
                </label>
                <input type="text" id="adresse" name="adresse"
                       value="{{ old('adresse', $client->adresse) }}"
                       placeholder="Ex: Cocody Angré, Rue des Jardins"
                       class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
            </div>

            {{-- Observations --}}
            <div class="pt-3 border-t border-slate-100">
                <label for="observations" class="block text-xs font-semibold text-slate-700 mb-1">
                    Observations particulières (optionnel)
                </label>
                <textarea id="observations" name="observations" rows="3"
                          placeholder="Préférences de pliage, allergies, instructions spécifiques..."
                          class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs text-slate-800 resize-none focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">{{ old('observations', $client->observations) }}</textarea>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('clients.index') }}"
               class="px-4 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition shadow-xs">
                Annuler
            </a>
            <button type="submit"
                    class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs shadow-xs transition active:scale-[0.99]">
                {{ $edition ? 'Enregistrer les modifications' : 'Créer le client' }}
            </button>
        </div>
    </form>
</div>
@endsection
