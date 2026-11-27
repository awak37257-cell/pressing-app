<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Connectez-vous à votre espace PressManager — Solution de gestion professionnelle pour pressings.">
    <meta name="theme-color" content="#0f172a">
    <meta name="robots" content="noindex, nofollow">

    <title>Connexion — {{ config('app.name', 'PressManager') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-slate-50 antialiased text-slate-800">

<div class="min-h-full grid lg:grid-cols-12">

    {{-- PANNEAU LATÉRAL GAUCHE --}}
    <aside class="relative hidden lg:flex lg:col-span-5 xl:col-span-4 flex-col justify-between bg-slate-950 p-10 xl:p-12 text-white border-r border-slate-800">
        {{-- En-tête / Logo --}}
        <div>
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-600 flex items-center justify-center text-white shadow-md shadow-blue-900/30">
                    <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20.38 3.46 16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"/>
                    </svg>
                </div>
                <div>
                    <span class="text-base font-bold tracking-tight text-white block">{{ config('app.name', 'PressManager') }}</span>
                    <span class="text-[11px] text-slate-400 font-medium">Gestion de pressing</span>
                </div>
            </div>

            <div class="mt-16">
                <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-blue-400 bg-blue-950/60 border border-blue-800/60 px-2.5 py-1 rounded-md tracking-wider uppercase mb-4">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-400"></span>
                    Gestion professionnelle
                </span>
                <h2 class="text-2xl xl:text-3xl font-extrabold tracking-tight text-white leading-tight">
                    Pilotez votre pressing avec précision et clarté.
                </h2>
                <p class="mt-3 text-sm text-slate-400 leading-relaxed">
                    Dépôts de vêtements, traçabilité de nettoyage, encaissements multi-modes (Espèces, Wave, Orange Money) et arrêté de caisse quotidien.
                </p>

                <div class="mt-8 space-y-4">
                    <div class="flex items-start gap-3">
                        <div class="w-7 h-7 rounded-lg bg-slate-900 border border-slate-800 flex items-center justify-center shrink-0 mt-0.5 text-blue-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-slate-200">Arrêté de caisse & Billetage</p>
                            <p class="text-[11px] text-slate-400">Vérification physique quotidienne et calcul d'écart instantané.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-7 h-7 rounded-lg bg-slate-900 border border-slate-800 flex items-center justify-center shrink-0 mt-0.5 text-blue-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-slate-200">Suivi atelier en temps réel</p>
                            <p class="text-[11px] text-slate-400">Du dépôt au retrait, notifications WhatsApp et tickets imprimables.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bas de page panneau --}}
        <div class="pt-6 border-t border-slate-800/80 flex items-center justify-between text-xs text-slate-500">
            <span>&copy; {{ date('Y') }} PressManager</span>
            <div class="flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                <span class="text-slate-400 text-[11px]">Système actif</span>
            </div>
        </div>
    </aside>

    {{-- PANNEAU FORMULAIRE DE CONNEXION --}}
    <main class="lg:col-span-7 xl:col-span-8 flex items-center justify-center p-6 sm:p-12 lg:p-16">
        <div class="w-full max-w-sm">

            {{-- Logo visible sur mobile uniquement --}}
            <div class="lg:hidden flex items-center gap-3 mb-8">
                <div class="w-9 h-9 rounded-xl bg-blue-600 flex items-center justify-center text-white shadow-xs">
                    <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20.38 3.46 16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"/>
                    </svg>
                </div>
                <span class="text-base font-bold text-slate-900">{{ config('app.name', 'PressManager') }}</span>
            </div>

            <div class="mb-6">
                <h1 class="text-xl font-bold tracking-tight text-slate-900">Connexion à votre compte</h1>
                <p class="text-xs text-slate-500 mt-1">Saisissez vos identifiants pour accéder à l'application.</p>
            </div>

            {{-- Erreurs --}}
            @if ($errors->any())
                <div role="alert" class="mb-5 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs flex items-start gap-3">
                    <svg class="w-4 h-4 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <div class="flex-1">
                        <p class="font-bold">Identifiants incorrects</p>
                        <ul class="mt-1 space-y-0.5 text-rose-700">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" id="login-form" class="space-y-4" novalidate>
                @csrf

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Adresse email</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </span>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               required autofocus autocomplete="username" inputmode="email"
                               placeholder="nom@pressing.ci"
                               class="block w-full rounded-lg border bg-white pl-9 pr-3.5 py-2.5 text-xs text-slate-900 placeholder:text-slate-400 shadow-2xs transition
                                      focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600
                                      {{ $errors->has('email') ? 'border-rose-400' : 'border-slate-300' }}">
                    </div>
                </div>

                {{-- Mot de passe --}}
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-xs font-semibold text-slate-700">Mot de passe</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-[11px] font-medium text-blue-600 hover:text-blue-700 hover:underline">Mot de passe oublié ?</a>
                        @endif
                    </div>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </span>
                        <input type="password" id="password" name="password"
                               required autocomplete="current-password" placeholder="••••••••"
                               class="block w-full rounded-lg border border-slate-300 bg-white pl-9 pr-10 py-2.5 text-xs text-slate-900 placeholder:text-slate-400 shadow-2xs transition
                                      focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600">
                        <button type="button" id="toggle-password" aria-label="Afficher le mot de passe"
                                class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600 transition">
                            <svg id="icon-eye" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg id="icon-eye-off" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Remember me --}}
                <div class="flex items-center">
                    <label for="remember" class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer select-none">
                        <input type="checkbox" id="remember" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}
                               class="w-3.5 h-3.5 rounded border-slate-300 text-blue-600 focus:ring-blue-600 transition">
                        <span>Garder ma session active</span>
                    </label>
                </div>

                {{-- Bouton de soumission --}}
                <button type="submit" id="submit-btn"
                        class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 hover:bg-blue-700 px-4 py-2.5 text-xs font-semibold text-white shadow-xs transition active:scale-[0.99] focus:outline-none focus:ring-2 focus:ring-blue-600/30">
                    <svg id="spinner" class="hidden w-3.5 h-3.5 animate-spin" viewBox="0 0 24 24" fill="none">
                        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" class="opacity-25"/>
                        <path d="M4 12a8 8 0 018-8" stroke="currentColor" stroke-width="4" stroke-linecap="round" class="opacity-90"/>
                    </svg>
                    <span id="submit-label">Se connecter</span>
                </button>
            </form>

            <div class="mt-8 pt-5 border-t border-slate-200/80 text-center">
                <p class="text-[11px] text-slate-400">
                    Système d'exploitation pressing &bull; Accès réservé aux employés autorisés
                </p>
            </div>

        </div>
    </main>

</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const toggleBtn = document.getElementById('toggle-password');
        const passInput = document.getElementById('password');
        const iconEye = document.getElementById('icon-eye');
        const iconEyeOff = document.getElementById('icon-eye-off');

        if (toggleBtn && passInput) {
            toggleBtn.addEventListener('click', () => {
                const isPassword = passInput.type === 'password';
                passInput.type = isPassword ? 'text' : 'password';
                iconEye.classList.toggle('hidden', isPassword);
                iconEyeOff.classList.toggle('hidden', !isPassword);
            });
        }

        const form = document.getElementById('login-form');
        const submitBtn = document.getElementById('submit-btn');
        const spinner = document.getElementById('spinner');
        const submitLabel = document.getElementById('submit-label');

        if (form && submitBtn) {
            form.addEventListener('submit', () => {
                submitBtn.disabled = true;
                if (spinner) spinner.classList.remove('hidden');
                if (submitLabel) submitLabel.textContent = 'Connexion en cours...';
            });
        }
    });
</script>

</body>
</html>
