@extends('layouts.app')

@section('title', 'Modifier l\'employé')
@section('page-title', 'Modifier le compte')
@section('page-subtitle', $employe->nom . ' · ' . ucfirst($employe->role))

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    {{-- En-tête --}}
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight">Modifier le compte</h2>
            <p class="text-xs text-slate-500 mt-0.5">{{ $employe->nom }} &bull; {{ $employe->email }}</p>
        </div>
        <a href="{{ route('employes.index') }}"
           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition shadow-xs">
            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Retour
        </a>
    </div>

    {{-- Formulaire --}}
    <form method="POST" action="{{ route('employes.update', $employe) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-xl border border-slate-200/80 p-6 shadow-xs space-y-5">
            <div class="border-b border-slate-100 pb-3">
                <h3 class="font-bold text-slate-900 text-sm">Informations personnelles</h3>
            </div>

            {{-- Nom complet --}}
            <div>
                <label for="nom" class="block text-xs font-semibold text-slate-700 mb-1">
                    Nom complet <span class="text-rose-500">*</span>
                </label>
                <input type="text" id="nom" name="nom" required
                       value="{{ old('nom', $employe->nom) }}"
                       class="w-full px-3 py-2 rounded-lg border {{ $errors->has('nom') ? 'border-rose-400' : 'border-slate-300' }} text-xs font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                @error('nom')<p class="text-rose-500 text-xs font-medium mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Email & Téléphone --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">
                        Adresse email <span class="text-rose-500">*</span>
                    </label>
                    <input type="email" id="email" name="email" required
                           value="{{ old('email', $employe->email) }}"
                           class="w-full px-3 py-2 rounded-lg border {{ $errors->has('email') ? 'border-rose-400' : 'border-slate-300' }} text-xs font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                    @error('email')<p class="text-rose-500 text-xs font-medium mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="telephone" class="block text-xs font-semibold text-slate-700 mb-1">
                        Numéro de téléphone
                    </label>
                    <input type="tel" id="telephone" name="telephone"
                           value="{{ old('telephone', $employe->telephone) }}"
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                </div>
            </div>

            {{-- Rôle --}}
            <div class="border-t border-slate-100 pt-4">
                <label for="role" class="block text-xs font-semibold text-slate-700 mb-1">
                    Rôle & permissions <span class="text-rose-500">*</span>
                </label>
                <select id="role" name="role" required
                        class="w-full sm:w-1/2 px-3 py-2 rounded-lg border {{ $errors->has('role') ? 'border-rose-400' : 'border-slate-300' }} text-xs text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                    <option value="gerant" @selected(old('role', $employe->role) === 'gerant')>Gérant</option>
                    <option value="caissier" @selected(old('role', $employe->role) === 'caissier')>Caissière</option>
                    <option value="operateur" @selected(old('role', $employe->role) === 'operateur')>Opérateur atelier</option>
                </select>
                @error('role')<p class="text-rose-500 text-xs font-medium mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Mot de passe (optionnel) --}}
            <div class="border-t border-slate-100 pt-4">
                <h3 class="font-bold text-slate-900 text-xs uppercase tracking-wider mb-1">Changer le mot de passe</h3>
                <p class="text-[11px] text-slate-500 mb-3">Laissez ces champs vides si vous ne souhaitez pas modifier le mot de passe actuel.</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">Nouveau mot de passe</label>
                        <input type="password" id="password" name="password" minlength="8" autocomplete="new-password"
                               class="w-full px-3 py-2 rounded-lg border {{ $errors->has('password') ? 'border-rose-400' : 'border-slate-300' }} text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs"
                               placeholder="Laisser vide pour conserver">
                        @error('password')<p class="text-rose-500 text-xs font-medium mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1">Confirmer le nouveau mot de passe</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" minlength="8" autocomplete="new-password"
                               class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs"
                               placeholder="Répétez le mot de passe">
                    </div>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('employes.index') }}"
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
