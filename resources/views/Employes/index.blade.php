@extends('layouts.app')

@section('title', 'Gestion des collaborateurs')
@section('page-title', 'Comptes employés')
@section('page-subtitle', 'Gérez les accès, les rôles et les comptes de votre équipe')

@section('content')
@php
    $totalEmployes  = $employes->count();
    $nbAdmin        = $employes->where('role', 'admin')->count();
    $nbOperations   = $employes->whereIn('role', ['gerant', 'caissier', 'operateur'])->count();
@endphp

<div class="space-y-6">

    {{-- En-tête --}}
    <div class="bg-white rounded-xl border border-slate-200/80 p-5 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight">Personnel & Accès</h2>
            <p class="text-xs text-slate-500 mt-0.5">Comptes utilisateurs enregistrés sur votre établissement.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('employes.create') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs transition shadow-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Nouveau compte
            </a>
        </div>
    </div>

    {{-- Synthèse --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Total employés</span>
            <div class="text-2xl font-bold text-slate-900 mt-1 tabular-nums">{{ $totalEmployes }}</div>
            <p class="text-xs text-slate-400 mt-1">Comptes actifs</p>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Administrateurs</span>
            <div class="text-2xl font-bold text-slate-900 mt-1 tabular-nums">{{ $nbAdmin }}</div>
            <p class="text-xs text-slate-400 mt-1">Accès complet à la configuration</p>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200/80 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Équipe opérationnelle</span>
            <div class="text-2xl font-bold text-slate-900 mt-1 tabular-nums">{{ $nbOperations }}</div>
            <p class="text-xs text-slate-400 mt-1">Gérants, caissières et opérateurs</p>
        </div>
    </div>

    {{-- Tableau des employés --}}
    <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
            <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Liste des collaborateurs</h3>
            <span class="text-xs text-slate-500">{{ $totalEmployes }} compte(s)</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-200 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">
                        <th class="py-3 px-4">Collaborateur</th>
                        <th class="py-3 px-4">Rôle</th>
                        <th class="py-3 px-4">Téléphone</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                @forelse($employes as $emp)
                    @php
                        $roleConfig = match($emp->role) {
                            'admin'     => ['label' => 'Administrateur', 'badge' => 'bg-purple-50 text-purple-700 border-purple-200'],
                            'gerant'    => ['label' => 'Gérant',         'badge' => 'bg-blue-50 text-blue-700 border-blue-200'],
                            'caissier'  => ['label' => 'Caissière',      'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
                            'operateur' => ['label' => 'Opérateur',      'badge' => 'bg-slate-100 text-slate-700 border-slate-200'],
                            default     => ['label' => ucfirst($emp->role), 'badge' => 'bg-slate-100 text-slate-700 border-slate-200'],
                        };
                        $isMe = $emp->id === auth()->id();
                    @endphp
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-slate-900 text-white font-bold text-xs flex items-center justify-center shrink-0 uppercase">
                                    {{ mb_substr($emp->nom, 0, 2) }}
                                </div>
                                <div>
                                    <div class="flex items-center gap-1.5">
                                        <span class="font-bold text-slate-900">{{ $emp->nom }}</span>
                                        @if($isMe)
                                            <span class="text-[9px] font-bold bg-blue-50 text-blue-700 border border-blue-200 px-1 py-0.2 rounded">
                                                Vous
                                            </span>
                                        @endif
                                    </div>
                                    <span class="block text-[11px] text-slate-400 font-mono">{{ $emp->email }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold border {{ $roleConfig['badge'] }}">
                                {{ $roleConfig['label'] }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 font-mono text-slate-600">
                            {{ $emp->telephone ?: '—' }}
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('employes.edit', $emp) }}"
                                   class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition">
                                    Modifier
                                </a>
                                @if(! $isMe)
                                    <form method="POST" action="{{ route('employes.destroy', $emp) }}" class="inline"
                                          onsubmit="return confirm('Confirmer la suppression du compte de {{ $emp->nom }} ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1 rounded text-slate-400 hover:text-rose-600 transition" title="Supprimer">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-8 text-center text-slate-400">
                            Aucun compte employé enregistré.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
