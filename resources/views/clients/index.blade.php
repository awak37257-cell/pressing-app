@extends('layouts.app')

@section('title', 'Clients')
@section('page-title', 'Clients')
@section('page-subtitle', 'Répertoire des clients et historique de commandes')

@section('content')

{{-- En-tête --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h2 class="text-xl font-bold text-slate-900 tracking-tight">Répertoire clients</h2>
        <p class="text-xs text-slate-500 mt-0.5">Coordonnées, points de fidélité et historique</p>
    </div>
    <a href="{{ route('clients.create') }}"
       class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg text-sm transition shadow-xs">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
        </svg>
        Nouveau client
    </a>
</div>

{{-- Synthèse rapide --}}
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
    <div class="bg-white rounded-xl border border-slate-200/80 p-4 shadow-xs flex items-center justify-between">
        <div>
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">Total clients enregistrés</span>
            <p class="text-2xl font-bold text-slate-900 tabular-nums mt-1">{{ $clients->total() }}</p>
        </div>
        <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200/80 p-4 shadow-xs flex items-center justify-between">
        <div>
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">Clients avec dépôts actifs</span>
            <p class="text-2xl font-bold text-emerald-600 tabular-nums mt-1">{{ $clients->filter(fn($c) => $c->depots_count > 0)->count() }}</p>
        </div>
        <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
    </div>
</div>

{{-- Conteneur table --}}
<div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
    {{-- Filtre --}}
    <div class="px-5 py-3.5 border-b border-slate-100 bg-white">
        <form method="GET" action="{{ route('clients.index') }}" class="flex flex-col sm:flex-row gap-2.5 items-stretch sm:items-center justify-between">
            <div class="relative flex-1 max-w-sm">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher par nom ou numéro de téléphone…"
                       class="w-full pl-9 pr-3.5 py-1.5 rounded-lg border border-slate-300 text-xs text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition shadow-2xs">
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="px-3.5 py-1.5 bg-slate-900 hover:bg-slate-800 text-white font-medium text-xs rounded-lg transition shadow-xs">
                    Rechercher
                </button>
                @if(request('search'))
                    <a href="{{ route('clients.index') }}" class="px-3 py-1.5 border border-slate-200 hover:bg-slate-50 text-slate-600 text-xs font-medium rounded-lg transition">
                        Réinitialiser
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Tableau --}}
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="bg-slate-50/80 border-b border-slate-100 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                    <th class="py-3 px-5">Client</th>
                    <th class="py-3 px-5">Téléphone / Contact</th>
                    <th class="py-3 px-5 text-center">Historique dépôts</th>
                    <th class="py-3 px-5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            @forelse($clients as $client)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="py-3 px-5">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-700 font-bold text-xs flex items-center justify-center shrink-0">
                                {{ strtoupper(substr($client->nom, 0, 1)) }}{{ strtoupper(substr($client->prenom ?? '', 0, 1)) }}
                            </span>
                            <div>
                                <a href="{{ route('clients.show', $client) }}" class="font-bold text-slate-900 hover:text-blue-600 transition">
                                    {{ $client->nom }} {{ $client->prenom }}
                                </a>
                                @if($client->email)
                                    <p class="text-[11px] text-slate-400 mt-0.5">{{ $client->email }}</p>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="py-3 px-5 text-xs text-slate-700 font-mono">
                        {{ $client->telephone ?? '—' }}
                    </td>
                    <td class="py-3 px-5 text-center">
                        @if($client->depots_count > 0)
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">
                                {{ $client->depots_count }} dépôt(s)
                            </span>
                        @else
                            <span class="text-xs text-slate-400">Aucun dépôt</span>
                        @endif
                    </td>
                    <td class="py-3 px-5 text-right">
                        <div class="flex items-center justify-end gap-1.5">
                            <a href="{{ route('clients.show', $client) }}" title="Voir la fiche"
                               class="p-1.5 rounded-md bg-slate-100 hover:bg-slate-200 text-slate-600 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </a>
                            <a href="{{ route('clients.edit', $client) }}" title="Modifier"
                               class="p-1.5 rounded-md bg-slate-100 hover:bg-slate-200 text-slate-600 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </a>
                            <form method="POST" action="{{ route('clients.destroy', $client) }}" class="inline" onsubmit="return confirm('Supprimer ce client ?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-1.5 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 transition-colors" title="Supprimer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="py-12 text-center text-slate-400 text-xs">
                        Aucun client trouvé.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if($clients->hasPages())
        <div class="px-5 py-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
            <div>{{ $clients->links() }}</div>
        </div>
    @endif
</div>

@endsection
