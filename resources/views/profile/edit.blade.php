@extends('layouts.app')

@section('title', 'Mon profil')
@section('page-title', 'Mon profil')
@section('page-subtitle', 'Gérez vos informations de compte et vos paramètres de sécurité')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    {{-- CARTE IDENTITÉ UTILISATEUR --}}
    <div class="bg-white rounded-xl border border-slate-200/80 p-6 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-xl bg-slate-900 text-white font-bold text-lg flex items-center justify-center shrink-0 uppercase tracking-tight shadow-xs">
                {{ mb_substr(auth()->user()->nom ?? 'U', 0, 2) }}
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="text-base font-bold text-slate-900">{{ auth()->user()->nom }}</h2>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                        {{ ucfirst(auth()->user()->role ?? '') }}
                    </span>
                </div>
                <p class="text-xs text-slate-500 mt-0.5 font-mono">{{ auth()->user()->email }}</p>
                <div class="flex items-center gap-1.5 mt-2 text-[11px] text-emerald-600 font-medium">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    Compte actif
                </div>
            </div>
        </div>
    </div>

    {{-- FORMULAIRE DE MODIFICATION --}}
    <form method="POST" action="{{ route('profile.update') }}" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Section 1 : Email --}}
        <div class="bg-white rounded-xl border border-slate-200/80 p-6 shadow-xs space-y-4">
            <div class="border-b border-slate-100 pb-3">
                <h3 class="font-bold text-slate-900 text-sm">Adresse email</h3>
                <p class="text-xs text-slate-500 mt-0.5">Utilisée pour vous connecter à l'application.</p>
            </div>

            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Email de connexion <span class="text-rose-500">*</span>
                </label>
                <input type="email" id="email" name="email"
                       value="{{ old('email', $user->email) }}" required
                       class="w-full px-3.5 py-2.5 rounded-lg border {{ $errors->has('email') ? 'border-rose-400' : 'border-slate-300' }} text-xs font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                @error('email')<p class="text-rose-500 text-xs font-medium mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        {{-- Section 2 : Changement de mot de passe --}}
        <div class="bg-white rounded-xl border border-slate-200/80 p-6 shadow-xs space-y-4">
            <div class="border-b border-slate-100 pb-3">
                <h3 class="font-bold text-slate-900 text-sm">Changer de mot de passe</h3>
                <p class="text-xs text-slate-500 mt-0.5">Laissez ces champs vides si vous souhaitez conserver votre mot de passe actuel.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                {{-- Nouveau mot de passe --}}
                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Nouveau mot de passe</label>
                    <div class="relative">
                        <input type="password" id="password" name="password" autocomplete="new-password"
                               class="pwd-field w-full px-3.5 pr-10 py-2.5 rounded-lg border {{ $errors->has('password') ? 'border-rose-400' : 'border-slate-300' }} text-xs text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs"
                               placeholder="Min. 8 caractères">
                        <button type="button" class="pwd-toggle absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600">
                            <svg class="w-4 h-4 eye-open" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg class="w-4 h-4 eye-closed hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                        </button>
                    </div>
                    <div id="pwd-strength-wrap" class="hidden mt-2">
                        <div class="h-1 bg-slate-100 rounded-full overflow-hidden">
                            <div id="pwd-strength" class="h-full rounded-full transition-all duration-300" style="width: 0%; background: #cbd5e1;"></div>
                        </div>
                        <p id="pwd-strength-label" class="text-[10px] font-semibold mt-1"></p>
                    </div>
                    @error('password')<p class="text-rose-500 text-xs font-medium mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- Confirmation --}}
                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">Confirmer le nouveau mot de passe</label>
                    <div class="relative">
                        <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password"
                               class="pwd-field w-full px-3.5 pr-10 py-2.5 rounded-lg border border-slate-300 text-xs text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs"
                               placeholder="Répétez le mot de passe">
                        <button type="button" class="pwd-toggle absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600">
                            <svg class="w-4 h-4 eye-open" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg class="w-4 h-4 eye-closed hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Section 3 : Mot de passe actuel --}}
        <div class="bg-white rounded-xl border border-slate-200/80 p-6 shadow-xs space-y-4">
            <div class="border-b border-slate-100 pb-3">
                <h3 class="font-bold text-slate-900 text-sm">Confirmation de sécurité</h3>
                <p class="text-xs text-slate-500 mt-0.5">Saisissez votre mot de passe actuel pour valider les modifications.</p>
            </div>

            <div>
                <label for="current_password" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Mot de passe actuel <span class="text-rose-500">*</span>
                </label>
                <div class="relative max-w-md">
                    <input type="password" id="current_password" name="current_password" required autocomplete="current-password"
                           class="pwd-field w-full px-3.5 pr-10 py-2.5 rounded-lg border {{ $errors->has('current_password') ? 'border-rose-400' : 'border-slate-300' }} text-xs text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs"
                           placeholder="••••••••">
                    <button type="button" class="pwd-toggle absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600">
                        <svg class="w-4 h-4 eye-open" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <svg class="w-4 h-4 eye-closed hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                    </button>
                </div>
                @error('current_password')<p class="text-rose-500 text-xs font-medium mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        {{-- Boutons d'action --}}
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-50 transition shadow-xs">
                Annuler
            </a>
            <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs shadow-xs transition active:scale-[0.99]">
                Enregistrer les modifications
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Toggle passwords
        document.querySelectorAll('.pwd-toggle').forEach(btn => {
            btn.addEventListener('click', () => {
                const input = btn.closest('.relative').querySelector('.pwd-field');
                const open = btn.querySelector('.eye-open');
                const closed = btn.querySelector('.eye-closed');
                if (input.type === 'password') {
                    input.type = 'text';
                    open.classList.add('hidden');
                    closed.classList.remove('hidden');
                } else {
                    input.type = 'password';
                    open.classList.remove('hidden');
                    closed.classList.add('hidden');
                }
            });
        });

        // Password strength meter
        const pwdInput = document.getElementById('password');
        const strengthWrap = document.getElementById('pwd-strength-wrap');
        const strengthBar = document.getElementById('pwd-strength');
        const strengthLabel = document.getElementById('pwd-strength-label');

        if (pwdInput && strengthWrap) {
            pwdInput.addEventListener('input', () => {
                const val = pwdInput.value;
                if (!val) {
                    strengthWrap.classList.add('hidden');
                    return;
                }
                strengthWrap.classList.remove('hidden');
                let score = 0;
                if (val.length >= 8) score++;
                if (/[A-Z]/.test(val)) score++;
                if (/[0-9]/.test(val)) score++;
                if (/[^A-Za-z0-9]/.test(val)) score++;

                const configs = [
                    { width: '25%', bg: '#ef4444', text: 'Très faible', color: 'text-rose-600' },
                    { width: '50%', bg: '#f59e0b', text: 'Moyen', color: 'text-amber-600' },
                    { width: '75%', bg: '#3b82f6', text: 'Bon', color: 'text-blue-600' },
                    { width: '100%', bg: '#10b981', text: 'Très sécurisé', color: 'text-emerald-600' }
                ];

                const cfg = configs[Math.max(0, score - 1)];
                strengthBar.style.width = cfg.width;
                strengthBar.style.backgroundColor = cfg.bg;
                strengthLabel.textContent = cfg.text;
                strengthLabel.className = 'text-[10px] font-semibold mt-1 ' + cfg.color;
            });
        }
    });
</script>
@endsection
