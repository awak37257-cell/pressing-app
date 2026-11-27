@extends('layouts.app')

@section('title', 'Gestion des pressings')
@section('page-title', 'Pressings')
@section('page-subtitle', 'Administration de tous les établissements')

@section('content')
<div class="space-y-6">

    {{-- En-tête --}}
    <div class="bg-white rounded-xl border border-slate-200/80 p-5 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight">Réseau d'établissements</h2>
            <p class="text-xs text-slate-500 mt-0.5">Administration des agences et succursales de pressing.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('pressings.create') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs transition shadow-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Nouveau pressing
            </a>
        </div>
    </div>

    {{-- Synthèse --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Établissements</span>
            <div class="text-2xl font-bold text-slate-900 mt-1 tabular-nums">{{ $pressings->count() }}</div>
            <p class="text-xs text-slate-400 mt-1">Pressings dans le réseau</p>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Utilisateurs affiliés</span>
            <div class="text-2xl font-bold text-slate-900 mt-1 tabular-nums">{{ $pressings->sum('users_count') }}</div>
            <p class="text-xs text-slate-400 mt-1">Comptes sur le réseau global</p>
        </div>
    </div>

    {{-- Tableau --}}
    <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
            <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Liste des pressings</h3>
            <span class="text-xs text-slate-500">{{ $pressings->count() }} établissement(s)</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-200 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">
                        <th class="py-3 px-4">Établissement</th>
                        <th class="py-3 px-4">Adresse</th>
                        <th class="py-3 px-4">Téléphone</th>
                        <th class="py-3 px-4 text-center">Employés</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                @forelse($pressings as $pressing)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-3.5 px-4">
                            <span class="font-bold text-slate-900 block">{{ $pressing->nom }}</span>
                            <span class="text-[10px] text-slate-400 font-mono">ID #{{ str_pad($pressing->id, 3, '0', STR_PAD_LEFT) }}</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-600">
                            {{ $pressing->adresse ?: '—' }}
                        </td>
                        <td class="py-3.5 px-4 font-mono text-slate-700">
                            {{ $pressing->telephone ?: '—' }}
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-700">
                                {{ $pressing->users_count }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('pressings.edit', $pressing) }}"
                                   class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition">
                                    Modifier
                                </a>
                                <form method="POST" action="{{ route('pressings.destroy', $pressing) }}" class="inline"
                                      onsubmit="return confirm('Confirmer la suppression de ce pressing ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1 rounded text-slate-400 hover:text-rose-600 transition" title="Supprimer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-slate-400">
                            Aucun établissement enregistré.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
