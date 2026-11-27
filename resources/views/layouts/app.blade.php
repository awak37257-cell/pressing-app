<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Tableau de bord') — PressManager</title>
    <meta name="description" content="Solution professionnelle de gestion d'opérations et de caisse pour pressing.">
    <meta name="theme-color" content="#0f172a">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.25); border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(148, 163, 184, 0.45); }
    </style>
</head>
<body class="min-h-full bg-slate-50 font-sans antialiased text-slate-900 selection:bg-blue-600 selection:text-white">

@php
    $user = auth()->user();
    $roleUtilisateur = strtolower(trim($user->role ?? ''));
    $estGestionnaire = in_array($roleUtilisateur, ['admin', 'gerant'], true);
    $peutVoirDepotsPrets = in_array($roleUtilisateur, ['admin', 'gerant', 'caissier', 'caissiere'], true);
    $peutGererCaisse = in_array($roleUtilisateur, ['admin', 'gerant', 'caissier', 'caissiere'], true);

    $nbDepotsPrets = $peutVoirDepotsPrets
        ? \App\Models\Depot::where('pressing_id', $user->pressing_id)->where('statut', 'pret')->count()
        : 0;

    $nbAlertesStock = $estGestionnaire
        ? \App\Models\Produit::whereColumn('stock_actuel', '<=', 'seuil_alerte')->count()
        : 0;

    $nbATraiter = \App\Models\Depot::whereIn('statut', ['depose', 'en_traitement'])->count();
@endphp

<div class="min-h-screen flex flex-col">

    {{-- ═══════════════════════════════════════════════════════════════
         SIDEBAR
         ═══════════════════════════════════════════════════════════════ --}}
    <aside id="sidebar"
           aria-hidden="true"
           class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col bg-slate-900 border-r border-slate-800 transition-transform duration-200 ease-in-out lg:w-64 lg:translate-x-0 motion-reduce:transition-none">

        {{-- Logo & Brand --}}
        <div class="flex items-center gap-3 px-5 py-5 border-b border-slate-800/80 shrink-0">
            <div class="w-9 h-9 rounded-lg bg-blue-600 flex items-center justify-center text-white shadow-xs shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-white font-bold text-sm tracking-tight leading-tight">PressManager</p>
                <p class="text-slate-400 text-[11px] font-medium truncate">{{ $user->pressing?->nom ?? 'Pressing & Blanchisserie' }}</p>
            </div>
        </div>

        {{-- Navigation Menu --}}
        <nav class="flex-1 px-3 py-3.5 space-y-4 overflow-y-auto custom-scrollbar">

            {{-- SECTION: PRINCIPAL --}}
            <div>
                <p class="px-3 pb-1 text-[11px] font-semibold text-slate-400 uppercase tracking-wider">
                    Principal
                </p>
                <div class="space-y-0.5">
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        <span>Tableau de bord</span>
                    </a>
                </div>
            </div>

            {{-- SECTION: OPÉRATIONS --}}
            <div>
                <p class="px-3 pb-1 text-[11px] font-semibold text-slate-400 uppercase tracking-wider">
                    Opérations
                </p>
                <div class="space-y-0.5">
                    @if($roleUtilisateur !== 'operateur')
                        <a href="{{ route('depots.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('depots.*') && !request()->routeIs('depots.prets') ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('depots.*') && !request()->routeIs('depots.prets') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                            <span class="truncate">Dépôts & Retraits</span>
                        </a>

                        <a href="{{ route('depots.prets') }}"
                           class="flex items-center justify-between px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('depots.prets') ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                            <div class="flex items-center gap-3 truncate">
                                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('depots.prets') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7M4 4h16v16H4z"/>
                                </svg>
                                <span class="truncate">Articles prêts</span>
                            </div>
                            <span id="sidebar-depots-prets-count"
                                  class="ml-2 inline-flex items-center justify-center min-w-5 h-5 rounded-full px-1.5 text-[11px] font-bold bg-emerald-500/20 text-emerald-300 {{ $nbDepotsPrets === 0 ? 'hidden' : '' }}">
                                {{ $nbDepotsPrets }}
                            </span>
                        </a>
                    @endif

                    <a href="{{ route('traitement.index') }}"
                       class="flex items-center justify-between px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('traitement.*') ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                        <div class="flex items-center gap-3 truncate">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('traitement.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                            </svg>
                            <span class="truncate">À traiter</span>
                        </div>
                        @if($nbATraiter > 0)
                            <span class="ml-2 inline-flex items-center justify-center min-w-5 h-5 rounded-full px-1.5 text-[11px] font-bold bg-rose-500/20 text-rose-300">
                                {{ $nbATraiter }}
                            </span>
                        @endif
                    </a>

                    @if($roleUtilisateur !== 'operateur')
                        <a href="{{ route('clients.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('clients.*') ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('clients.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span class="truncate">Clients</span>
                        </a>
                    @endif
                </div>
            </div>

            {{-- SECTION: CAISSE & FINANCES --}}
            @if($peutGererCaisse)
            <div>
                <p class="px-3 pb-1 text-[11px] font-semibold text-slate-400 uppercase tracking-wider">
                    Caisse & Finances
                </p>
                <div class="space-y-0.5">
                    <a href="{{ route('caisse.cloture') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('caisse.*') ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('caisse.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                        <span class="truncate">Journal & Arrêté Caisse</span>
                    </a>

                    @if($estGestionnaire)
                        <a href="{{ route('depenses.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('depenses.*') ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('depenses.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            <span class="truncate">Dépenses</span>
                        </a>

                        <a href="{{ route('rapports.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('rapports.*') ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('rapports.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                            <span class="truncate">Rapports & Stats</span>
                        </a>
                    @endif
                </div>
            </div>
            @endif

            {{-- SECTION: STOCKS & MATIÈRES --}}
            @if($estGestionnaire || $roleUtilisateur === 'operateur')
            <div>
                <p class="px-3 pb-1 text-[11px] font-semibold text-slate-400 uppercase tracking-wider">
                    Stocks & Produits
                </p>
                <div class="space-y-0.5">
                    <a href="{{ route('produits.index') }}"
                       class="flex items-center justify-between px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('produits.*') ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                        <div class="flex items-center gap-3 truncate">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('produits.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                            </svg>
                            <span class="truncate">Produits & Stock</span>
                        </div>
                        @if($nbAlertesStock > 0)
                            <span class="ml-2 inline-flex items-center justify-center min-w-5 h-5 rounded-full px-1.5 text-[11px] font-bold bg-amber-500/20 text-amber-300">
                                {{ $nbAlertesStock }}
                            </span>
                        @endif
                    </a>

                    @if($estGestionnaire)
                        <a href="{{ route('achats.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('achats.*') ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('achats.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            <span class="truncate">Achats fournisseurs</span>
                        </a>

                        <a href="{{ route('mouvements.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('mouvements.*') ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('mouvements.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>
                            </svg>
                            <span class="truncate">Mouvements stock</span>
                        </a>
                    @endif
                </div>
            </div>
            @endif

            {{-- SECTION: PARAMÈTRES --}}
            @if($estGestionnaire)
            <div>
                <p class="px-3 pb-1 text-[11px] font-semibold text-slate-400 uppercase tracking-wider">
                    Paramètres
                </p>
                <div class="space-y-0.5">
                    @if($roleUtilisateur === 'admin')
                        <a href="{{ route('employes.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('employes.*') ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('employes.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                            <span class="truncate">Employés</span>
                        </a>
                    @endif

                    <a href="{{ route('services.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('services.*') || request()->routeIs('tarifs.*') ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('services.*') || request()->routeIs('tarifs.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                        <span class="truncate">Services & Tarifs</span>
                    </a>

                    <a href="{{ route('fournisseurs.index') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('fournisseurs.*') ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('fournisseurs.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <span class="truncate">Fournisseurs</span>
                    </a>

                    @if($roleUtilisateur === 'admin')
                        <a href="{{ route('pressings.index') }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('pressings.*') ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('pressings.*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            <span class="truncate">Agences Pressings</span>
                        </a>
                    @endif
                </div>
            </div>
            @endif

        </nav>

        {{-- Footer : User profile --}}
        <div class="p-3 border-t border-slate-800 shrink-0 bg-slate-900/60">
            <div class="flex items-center justify-between gap-3 p-2 rounded-lg bg-slate-800/50 border border-slate-800">
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 min-w-0 flex-1 hover:opacity-80 transition-opacity">
                    <div class="w-8 h-8 rounded-lg bg-blue-600 text-white font-semibold text-xs flex items-center justify-center shrink-0">
                        {{ mb_strtoupper(mb_substr($user->nom ?? 'U', 0, 2)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-white text-xs font-semibold truncate leading-tight">{{ $user->nom }}</p>
                        <p class="text-slate-400 text-[11px] capitalize truncate">{{ $user->role ?? 'Personnel' }}</p>
                    </div>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                    @csrf
                    <button type="submit"
                            class="p-1.5 rounded-md text-slate-400 hover:text-rose-400 hover:bg-rose-500/10 transition-colors"
                            title="Se déconnecter" aria-label="Se déconnecter">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <button id="sidebar-backdrop" type="button" aria-label="Fermer le menu" hidden
            class="fixed inset-0 z-40 bg-slate-900/40 backdrop-blur-xs lg:hidden"></button>

    {{-- ═══════════════════════════════════════════════════════════════
         MAIN AREA
         ═══════════════════════════════════════════════════════════════ --}}
    <div class="flex-1 flex flex-col lg:pl-64">

        {{-- Top Header --}}
        <header class="sticky top-0 z-30 flex items-center justify-between gap-4 border-b border-slate-200/80 bg-white/95 px-4 py-3 sm:px-6 lg:px-8 backdrop-blur-sm">
            <div class="flex items-center gap-3 min-w-0">
                <button id="sidebar-toggle" type="button" aria-controls="sidebar" aria-expanded="false"
                        aria-label="Ouvrir le menu de navigation"
                        class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition lg:hidden">
                    <svg id="sidebar-open-icon" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg id="sidebar-close-icon" class="hidden h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18"/>
                    </svg>
                </button>
                <div class="min-w-0">
                    <h1 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight truncate leading-tight">
                        @yield('page-title', 'Tableau de bord')
                    </h1>
                    @hasSection('page-subtitle')
                        <p class="text-xs text-slate-500 font-normal truncate mt-0.5">@yield('page-subtitle')</p>
                    @endif
                </div>
            </div>

            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                {{-- Date pill --}}
                <span class="hidden md:inline-flex items-center gap-2 text-xs font-medium text-slate-600 bg-slate-100/70 border border-slate-200/70 px-3 py-1.5 rounded-lg">
                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    {{ now()->locale('fr')->isoFormat('D MMMM YYYY') }}
                </span>

                {{-- Alertes retraits prêts --}}
                @if($peutVoirDepotsPrets)
                    <a id="alertes-depots-prets"
                       href="{{ route('depots.prets') }}"
                       data-count="{{ $nbDepotsPrets }}"
                       class="inline-flex items-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50 px-2.5 py-1.5 text-xs font-semibold text-emerald-800 transition hover:bg-emerald-100"
                       aria-live="polite" aria-label="{{ $nbDepotsPrets }} dépôt(s) prêt(s) à retirer">
                        <svg class="h-3.5 w-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="hidden sm:inline">Prêts</span>
                        <span id="alertes-depots-prets-count"
                              class="inline-flex min-w-4 items-center justify-center rounded-full bg-emerald-600 px-1 text-[10px] font-bold text-white {{ $nbDepotsPrets === 0 ? 'hidden' : '' }}">
                            {{ $nbDepotsPrets }}
                        </span>
                    </a>
                @endif

                {{-- Alertes stock --}}
                @if($estGestionnaire && $nbAlertesStock > 0)
                    <a href="{{ route('produits.index', ['alerte' => 1]) }}"
                       class="inline-flex items-center gap-1.5 rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-1.5 text-xs font-semibold text-amber-800 hover:bg-amber-100 transition"
                       title="Produits en alerte de stock">
                        <svg class="w-3.5 h-3.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        <span class="hidden sm:inline">Stock</span>
                        <span class="inline-flex min-w-4 items-center justify-center rounded-full bg-amber-600 px-1 text-[10px] font-bold text-white">
                            {{ $nbAlertesStock }}
                        </span>
                    </a>
                @endif

                {{-- User profile quick link --}}
                <a href="{{ route('profile.edit') }}"
                   class="flex items-center gap-2 p-1 pl-1.5 pr-2 rounded-lg hover:bg-slate-100 border border-transparent hover:border-slate-200 transition text-slate-700 text-xs font-semibold">
                    <span class="w-7 h-7 rounded-md bg-blue-600 text-white flex items-center justify-center text-[11px] font-bold">
                        {{ mb_strtoupper(mb_substr($user->nom ?? 'U', 0, 2)) }}
                    </span>
                    <span class="hidden md:inline max-w-[110px] truncate">{{ $user->nom }}</span>
                </a>
            </div>
        </header>

        {{-- Flash alerts --}}
        @if(session('success'))
            <div id="flash-success"
                 class="mx-4 mt-4 sm:mx-6 sm:mt-6 lg:mx-8 flex items-start gap-3 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900 shadow-xs">
                <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div class="flex-1">
                    <p class="font-semibold text-xs text-emerald-950 uppercase tracking-wide">Succès</p>
                    <p class="text-xs text-emerald-800 mt-0.5">{{ session('success') }}</p>
                </div>
                <button onclick="document.getElementById('flash-success').remove()" class="text-emerald-500 hover:text-emerald-800 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div id="flash-error"
                 class="mx-4 mt-4 sm:mx-6 sm:mt-6 lg:mx-8 flex items-start gap-3 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-900 shadow-xs">
                <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <div class="flex-1">
                    <p class="font-semibold text-xs text-rose-950 uppercase tracking-wide">Erreur</p>
                    <p class="text-xs text-rose-800 mt-0.5">{{ session('error') }}</p>
                </div>
                <button onclick="document.getElementById('flash-error').remove()" class="text-rose-500 hover:text-rose-800 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endif

        {{-- Main Page Content --}}
        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl mx-auto w-full">
            @yield('content')
        </main>

        {{-- Footer --}}
        <footer class="border-t border-slate-200/80 bg-white px-4 py-3.5 text-xs text-slate-500 sm:px-6 lg:px-8 mt-auto">
            <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2">
                <p>
                    <span class="font-semibold text-slate-700">PressManager</span> — Solution de gestion pour pressing professionnel
                </p>
                <p class="text-slate-400 text-[11px]">
                    v2.0 · Pressing SaaS
                </p>
            </div>
        </footer>
    </div>
</div>

<script>
    (() => {
        const sidebar = document.getElementById('sidebar');
        const toggle = document.getElementById('sidebar-toggle');
        const backdrop = document.getElementById('sidebar-backdrop');
        const openIcon = document.getElementById('sidebar-open-icon');
        const closeIcon = document.getElementById('sidebar-close-icon');
        const firstNavLink = sidebar ? sidebar.querySelector('a') : null;
        const desktopViewport = window.matchMedia('(min-width: 1024px)');

        function setSidebarOpen(isOpen) {
            if (!sidebar) return;
            sidebar.classList.toggle('-translate-x-full', !isOpen);
            sidebar.setAttribute('aria-hidden', String(!isOpen));
            if (toggle) {
                toggle.setAttribute('aria-expanded', String(isOpen));
                toggle.setAttribute('aria-label', isOpen ? 'Fermer le menu de navigation' : 'Ouvrir le menu de navigation');
            }
            if (backdrop) backdrop.hidden = !isOpen;
            if (openIcon) openIcon.classList.toggle('hidden', isOpen);
            if (closeIcon) closeIcon.classList.toggle('hidden', !isOpen);
            document.body.classList.toggle('overflow-hidden', isOpen && !desktopViewport.matches);

            if (isOpen && !desktopViewport.matches && firstNavLink) {
                firstNavLink.focus();
            }
        }

        if (toggle) {
            toggle.addEventListener('click', () => {
                setSidebarOpen(toggle.getAttribute('aria-expanded') !== 'true');
            });
        }
        if (backdrop) {
            backdrop.addEventListener('click', () => {
                setSidebarOpen(false);
                if (toggle) toggle.focus();
            });
        }
        if (sidebar) {
            sidebar.querySelectorAll('a').forEach((link) => {
                link.addEventListener('click', () => {
                    if (!desktopViewport.matches) {
                        setSidebarOpen(false);
                    }
                });
            });
        }
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && toggle && toggle.getAttribute('aria-expanded') === 'true') {
                setSidebarOpen(false);
                toggle.focus();
            }
        });
        desktopViewport.addEventListener('change', (event) => {
            setSidebarOpen(event.matches);
        });

        if (desktopViewport.matches) {
            setSidebarOpen(true);
        }
    })();

    @if($peutVoirDepotsPrets)
        const alertesDepotsPrets = document.getElementById('alertes-depots-prets');
        const compteurAlertesDepotsPrets = document.getElementById('alertes-depots-prets-count');
        const compteurSidebarDepotsPrets = document.getElementById('sidebar-depots-prets-count');
        const cleCurseurAlertes = @json('ready-depot-history-cursor:'.auth()->user()->pressing_id.':'.auth()->id());
        let dernierIdHistoriquePret = 0;
        let verificationAlertesEnCours = false;

        try {
            const curseurEnregistre = Number(localStorage.getItem(cleCurseurAlertes) ?? 0);
            if (Number.isSafeInteger(curseurEnregistre) && curseurEnregistre >= 0) {
                dernierIdHistoriquePret = curseurEnregistre;
            }
        } catch (error) {
            console.error('Impossible de lire le curseur des alertes de dépôts prêts.', error);
        }

        async function actualiserAlertesDepotsPrets() {
            if (document.hidden || verificationAlertesEnCours) {
                return;
            }
            verificationAlertesEnCours = true;

            try {
                const url = new URL(@json(route('depots.alertes-prets')), window.location.origin);
                url.searchParams.set('since_id', String(dernierIdHistoriquePret));
                const response = await fetch(url, {
                    headers: { Accept: 'application/json' },
                    credentials: 'same-origin',
                });

                if (!response.ok) {
                    throw new Error(`Impossible de vérifier les dépôts prêts (${response.status}).`);
                }

                const data = await response.json();
                const nouveauNombre = Number(data.count);
                const evenements = Array.isArray(data.events) ? data.events : [];
                const dernierIdRecu = Number(data.last_id);

                if (!Number.isInteger(nouveauNombre) || nouveauNombre < 0 || !Number.isInteger(dernierIdRecu)) {
                    throw new Error('La réponse des alertes de dépôts prêts est invalide.');
                }

                for (const evenement of evenements) {
                    const toast = document.createElement('a');
                    toast.href = evenement.url;
                    toast.className = 'fixed right-6 top-20 z-[60] max-w-sm rounded-xl border border-emerald-200 bg-white px-4 py-3 text-xs font-semibold text-emerald-900 shadow-lg';
                    toast.setAttribute('role', 'status');
                    const reste = Number(evenement.reste);
                    toast.textContent = `Ticket ${evenement.ticket} (${evenement.client ?? 'client'}) prêt. Reste à payer : ${new Intl.NumberFormat('fr-FR').format(reste)} FCFA. Cliquez pour prévenir le client.`;
                    document.body.append(toast);
                    window.setTimeout(() => toast.remove(), 8000);
                }

                dernierIdHistoriquePret = Math.max(dernierIdHistoriquePret, dernierIdRecu);
                try {
                    localStorage.setItem(cleCurseurAlertes, String(dernierIdHistoriquePret));
                } catch (error) {
                    console.error('Impossible d’enregistrer le curseur des alertes de dépôts prêts.', error);
                }
                if (alertesDepotsPrets) {
                    alertesDepotsPrets.dataset.count = String(nouveauNombre);
                    alertesDepotsPrets.setAttribute('aria-label', `${nouveauNombre} dépôt(s) prêt(s) à retirer`);
                }
                if (compteurAlertesDepotsPrets) {
                    compteurAlertesDepotsPrets.textContent = String(nouveauNombre);
                    compteurAlertesDepotsPrets.classList.toggle('hidden', nouveauNombre === 0);
                }
                if (compteurSidebarDepotsPrets) {
                    compteurSidebarDepotsPrets.textContent = String(nouveauNombre);
                    compteurSidebarDepotsPrets.classList.toggle('hidden', nouveauNombre === 0);
                    compteurSidebarDepotsPrets.setAttribute('aria-label', `${nouveauNombre} dépôt(s) prêt(s) à notifier`);
                }
            } catch (error) {
                console.error(error);
            } finally {
                verificationAlertesEnCours = false;
            }
        }

        actualiserAlertesDepotsPrets();
        window.setInterval(actualiserAlertesDepotsPrets, 30000);
    @endif

    // Auto-dismiss flash messages after 5 seconds
    setTimeout(() => {
        ['flash-success', 'flash-error'].forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                el.style.opacity = '0';
                el.style.transform = 'translateY(-6px)';
                el.style.transition = 'all 0.3s ease';
                setTimeout(() => el.remove(), 300);
            }
        });
    }, 5000);

    // Position scroll
    document.addEventListener("DOMContentLoaded", () => {
        const scrollPosition = sessionStorage.getItem("scrollPosition");
        if (scrollPosition !== null) {
            window.scrollTo(0, parseInt(scrollPosition, 10));
            sessionStorage.removeItem("scrollPosition");
        }
    });

    document.addEventListener("click", (event) => {
        const link = event.target.closest('a');
        if (link && link.href && !link.getAttribute('href').startsWith('#') && link.hostname === window.location.hostname) {
            sessionStorage.setItem("scrollPosition", window.scrollY);
        }
    });
</script>

</body>
</html>
