@extends('layouts.app')

@section('title', 'Modifier le pressing')
@section('page-title', 'Modifier : ' . $pressing->nom)
@section('page-subtitle', 'Mettre à jour les coordonnées de l\'établissement')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    {{-- En-tête --}}
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight">Modifier l'établissement</h2>
            <p class="text-xs text-slate-500 mt-0.5">{{ $pressing->nom }} &bull; ID #{{ str_pad($pressing->id, 3, '0', STR_PAD_LEFT) }}</p>
        </div>
        <a href="{{ route('pressings.index') }}"
           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition shadow-xs">
            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Retour
        </a>
    </div>

    {{-- Formulaire --}}
    <form method="POST" action="{{ route('pressings.update', $pressing) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-xl border border-slate-200/80 p-6 shadow-xs space-y-5">
            {{-- Nom --}}
            <div>
                <label for="nom" class="block text-xs font-semibold text-slate-700 mb-1">
                    Nom de l'établissement <span class="text-rose-500">*</span>
                </label>
                <input type="text" id="nom" name="nom" required
                       value="{{ old('nom', $pressing->nom) }}"
                       class="w-full px-3 py-2 rounded-lg border {{ $errors->has('nom') ? 'border-rose-400' : 'border-slate-300' }} text-xs font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                @error('nom')<p class="text-rose-500 text-xs font-medium mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Adresse & Téléphone --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-3 border-t border-slate-100">
                <div>
                    <label for="telephone" class="block text-xs font-semibold text-slate-700 mb-1">Téléphone de l'agence</label>
                    <input type="tel" id="telephone" name="telephone"
                           value="{{ old('telephone', $pressing->telephone) }}"
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                </div>

                <div>
                    <label for="adresse" class="block text-xs font-semibold text-slate-700 mb-1">Adresse / Localisation</label>
                    <input type="text" id="adresse" name="adresse"
                           value="{{ old('adresse', $pressing->adresse) }}"
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('pressings.index') }}"
               class="px-4 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition shadow-xs">
                Annuler
            </a>
            <button type="submit"
                    class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs shadow-xs transition active:scale-[0.99]">
                Enregistrer les modifications
            </button>
        </div>
    </form>
</div>
@endsection
