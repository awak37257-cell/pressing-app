@extends('layouts.app')

@section('title', 'À traiter — Atelier')
@section('page-title', 'File de traitement')
@section('page-subtitle', 'Dépôts à démarrer ou en cours de lavage et repassage')

@php
    $nbADemarrer = (int) ($compteurs['depose'] ?? 0);
    $nbEnCours   = (int) ($compteurs['en_traitement'] ?? 0);
    $nbPrets     = (int) ($compteurs['pret'] ?? 0);
@endphp

@section('content')

@if ($errors->any())
    <div role="alert" class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs shadow-xs">
        @foreach ($errors->all() as $erreur)<p>&bull; {{ $erreur }}</p>@endforeach
    </div>
@endif

{{-- Compteurs / filtres rapides --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <a href="{{ route('traitement.index', ['statut' => 'depose']) }}"
       class="bg-white rounded-xl border p-4 transition-all shadow-xs hover:border-slate-300 {{ $filtre === 'depose' ? 'border-blue-600 ring-2 ring-blue-600/10' : 'border-slate-200/80' }}">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">À commencer</p>
        <p class="text-2xl font-bold text-slate-900 mt-1 tabular-nums">{{ $nbADemarrer }}</p>
    </a>
    <a href="{{ route('traitement.index', ['statut' => 'en_traitement']) }}"
       class="bg-white rounded-xl border p-4 transition-all shadow-xs hover:border-slate-300 {{ $filtre === 'en_traitement' ? 'border-blue-600 ring-2 ring-blue-600/10' : 'border-slate-200/80' }}">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">En cours</p>
        <p class="text-2xl font-bold text-blue-600 mt-1 tabular-nums">{{ $nbEnCours }}</p>
    </a>
    <div class="bg-white rounded-xl border border-slate-200/80 p-4 shadow-xs">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Prêts à retirer</p>
        <p class="text-2xl font-bold text-emerald-600 mt-1 tabular-nums">{{ $nbPrets }}</p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200/80 p-4 shadow-xs">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">En retard</p>
        <p class="text-2xl font-bold {{ $enRetard > 0 ? 'text-rose-600' : 'text-slate-800' }} mt-1 tabular-nums">{{ $enRetard }}</p>
    </div>
</div>

<div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
        <div>
            <h3 class="font-bold text-slate-900 text-sm">Ordre de priorité atelier</h3>
            <p class="text-xs text-slate-500 mt-0.5">Commandes express traitées en priorité, puis triées par date de livraison prévue.</p>
        </div>
        @if($filtre)
            <a href="{{ route('traitement.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">
                Afficher tous les statuts
            </a>
        @endif
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="bg-slate-50/80 border-b border-slate-100 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                    <th class="py-3 px-4">Ticket</th>
                    <th class="py-3 px-4">Client</th>
                    <th class="py-3 px-4">Articles & Instructions</th>
                    <th class="py-3 px-4">Retrait prévu</th>
                    <th class="py-3 px-4">Statut</th>
                    <th class="py-3 px-4 text-right">Action atelier</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            @forelse($depots as $depot)
                @php $enRetardLigne = $depot->estEnRetard(); @endphp
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="py-3.5 px-4 font-mono text-xs">
                        <a href="{{ route('depots.show', $depot) }}" class="font-bold text-blue-600 hover:underline">
                            {{ $depot->numero_ticket }}
                        </a>
                        @if($depot->express)
                            <span class="inline-flex items-center px-1.5 py-0.2 rounded text-[10px] font-bold bg-rose-50 text-rose-600 border border-rose-200 ml-1">
                                Express
                            </span>
                        @endif
                    </td>
                    <td class="py-3.5 px-4 font-medium text-slate-900 text-xs">
                        {{ $depot->client?->nom }} {{ $depot->client?->prenom }}
                    </td>

                    {{-- Articles & observations --}}
                    <td class="py-3.5 px-4 text-xs">
                        @foreach($depot->articles->where('statut', '!=', 'perdu')->take(3) as $a)
                            <div class="mb-1 last:mb-0">
                                <span class="font-bold text-slate-800">{{ $a->quantite }} &times; {{ $a->typeArticle?->nom }}</span>
                                <span class="text-slate-500">&bull; {{ $a->service?->nom }}</span>

                                @if($a->observation)
                                    <span class="inline-block text-[10px] text-amber-800 bg-amber-50 px-1.5 py-0.2 rounded border border-amber-200 ml-1">
                                        {{ $a->observation }}
                                    </span>
                                @endif
                            </div>
                        @endforeach

                        @if($depot->articles->count() > 3)
                            <span class="text-[11px] text-slate-400 block mt-0.5">+ {{ $depot->articles->count() - 3 }} autre(s)</span>
                        @endif

                        @if($depot->observations)
                            <div class="mt-1.5 text-[11px] text-slate-600 bg-slate-50 px-2 py-0.5 rounded border border-slate-200 max-w-sm truncate" title="{{ $depot->observations }}">
                                <strong>Note :</strong> {{ $depot->observations }}
                            </div>
                        @endif
                    </td>

                    <td class="py-3.5 px-4 text-xs {{ $enRetardLigne ? 'text-rose-600 font-bold' : 'text-slate-600' }}">
                        {{ $depot->date_retrait_prevue?->format('d/m/Y') }}
                        @if($enRetardLigne)
                            <span class="block text-[10px] font-bold text-rose-600">En retard</span>
                        @endif
                    </td>

                    <td class="py-3.5 px-4">
                        @if($depot->statut === 'depose')
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-slate-100 text-slate-700 border border-slate-200">
                                À commencer
                            </span>
                        @else
                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">
                                En cours
                            </span>
                        @endif
                    </td>

                    <td class="py-3.5 px-4 text-right">
                        @php 
                            $roleUser = strtolower(trim(auth()->user()->role ?? ''));
                            $peutTraiterDepot = in_array($roleUser, ['admin', 'gerant', 'operateur'], true);
                        @endphp

                        @if($peutTraiterDepot)
                            @if($depot->statut === 'depose')
                                <form method="POST" action="{{ route('depots.commencer', $depot) }}" class="inline">
                                    @csrf
                                    <button class="px-3 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs shadow-xs transition">
                                        Commencer
                                    </button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('depots.pret', $depot) }}" class="inline">
                                    @csrf
                                    <button class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs shadow-xs transition">
                                        Marquer prêt
                                    </button>
                                </form>
                            @endif
                        @else
                            <span class="text-xs text-slate-400">Consultation</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="py-12 text-center text-slate-400 text-xs">
                        Aucun dépôt en attente de traitement dans la file.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($depots->hasPages())
        <div class="px-5 py-3 border-t border-slate-100">{{ $depots->links() }}</div>
    @endif
</div>
@endsection
