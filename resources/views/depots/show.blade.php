@extends('layouts.app')

@section('title', 'Dépôt ' . $depot->numero_ticket)
@section('page-title', 'Dépôt ' . $depot->numero_ticket)
@section('page-subtitle', 'Détail de la commande, suivi d\'atelier et encaissement')

@php
    $user         = auth()->user();
    $role         = strtolower(trim($user->role ?? ''));
    $gestionnaire = in_array($role, ['admin', 'gerant'], true);
    $caisse       = in_array($role, ['admin', 'gerant', 'caissier', 'caissiere'], true);
    $f            = fn ($n) => number_format($n, 0, ',', ' ');

    $labels = [
        'depose'        => 'Déposé',
        'en_traitement' => 'En traitement',
        'pret'          => 'Prêt à retirer',
        'retire'        => 'Retiré',
        'annule'        => 'Annulé'
    ];

    $badges = [
        'depose'        => 'bg-slate-100 text-slate-700 border-slate-200',
        'en_traitement' => 'bg-blue-50 text-blue-700 border-blue-200',
        'pret'          => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'retire'        => 'bg-slate-50 text-slate-500 border-slate-200',
        'annule'        => 'bg-rose-50 text-rose-700 border-rose-200',
    ];

    $labelsArticle = ['depose' => 'Déposé', 'en_traitement' => 'En traitement', 'pret' => 'Prêt', 'retire' => 'Retiré', 'perdu' => 'Perdu', 'abime' => 'Abîmé'];
    $badgesArticle = [
        'depose'        => 'bg-slate-100 text-slate-700 border border-slate-200',
        'en_traitement' => 'bg-blue-50 text-blue-700 border border-blue-200',
        'pret'          => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
        'retire'        => 'bg-slate-100 text-slate-600 border border-slate-200',
        'perdu'         => 'bg-rose-50 text-rose-700 border border-rose-200',
        'abime'         => 'bg-rose-50 text-rose-700 border border-rose-200'
    ];

    $enRetard  = $depot->estEnRetard();
    $termine   = in_array($depot->statut, ['retire', 'annule'], true);
    $reste     = (int) $depot->reste_a_payer;
    $coutTotal = $depot->consommations->sum(fn ($c) => $c->quantite * $c->cout_unitaire);
@endphp

@section('content')

@if ($errors->any())
    <div role="alert" class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-start gap-3 shadow-xs">
        <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
        </svg>
        <div>
            <p class="font-bold text-xs uppercase tracking-wide">Attention :</p>
            <ul class="mt-1 space-y-0.5 text-rose-700 text-xs">
                @foreach ($errors->all() as $erreur)<li>&bull; {{ $erreur }}</li>@endforeach
            </ul>
        </div>
    </div>
@endif

{{-- ══════ CARTE D'EN-TÊTE DU DÉPÔT ══════ --}}
<div class="bg-white rounded-xl border border-slate-200/80 p-5 mb-6 shadow-xs">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-2">
                <a href="{{ route('depots.index') }}" class="text-xs font-medium text-slate-500 hover:text-slate-800 flex items-center gap-1 transition">
                    &larr; Registre des dépôts
                </a>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <h2 class="text-2xl font-bold font-mono text-slate-900 tracking-tight">{{ $depot->numero_ticket }}</h2>
                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold border {{ $badges[$depot->statut] ?? 'bg-slate-100 text-slate-700' }}">
                    {{ $labels[$depot->statut] ?? $depot->statut }}
                </span>
                @if($depot->express)
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-rose-50 text-rose-600 border border-rose-200">
                        Express
                    </span>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 mt-2 text-xs text-slate-600">
                <span class="font-semibold text-slate-900">{{ $depot->client?->nom }} {{ $depot->client?->prenom }}</span>
                @if($caisse && $depot->client?->telephone)
                    <span class="text-slate-400">&bull;</span>
                    <span class="font-mono text-slate-600">{{ $depot->client->telephone }}</span>
                @endif
                <span class="text-slate-400">&bull;</span>
                <span>Déposé le {{ $depot->date_depot?->format('d/m/Y à H:i') }}</span>
                <span class="text-slate-400">&bull;</span>
                <span class="{{ $enRetard ? 'text-rose-600 font-bold' : 'text-slate-600' }}">
                    Retrait prévu : {{ $depot->date_retrait_prevue?->format('d/m/Y') }}
                    @if($enRetard) (En retard) @endif
                </span>
            </div>
        </div>

        {{-- Actions de workflow --}}
        <div class="flex flex-wrap items-center gap-2 lg:justify-end">
            @php 
                $peutTraiterDepot = in_array($role, ['admin', 'gerant', 'operateur'], true);
            @endphp

            {{-- Commencer --}}
            @if($depot->statut === 'depose' && $peutTraiterDepot)
                <form method="POST" action="{{ route('depots.commencer', $depot) }}">
                    @csrf
                    <button class="inline-flex items-center gap-2 rounded-lg bg-blue-600 hover:bg-blue-700 px-3.5 py-2 text-xs font-semibold text-white shadow-xs transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 3l14 9-14 9V3z"/></svg>
                        Commencer le traitement
                    </button>
                </form>
            @endif

            {{-- Marquer prêt --}}
            @if($depot->statut === 'en_traitement' && $peutTraiterDepot)
                <form method="POST" action="{{ route('depots.pret', $depot) }}">
                    @csrf
                    <button class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 px-3.5 py-2 text-xs font-semibold text-white shadow-xs transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Marquer prêt{{ $consommationRequise ? ' + déclarer' : '' }}
                    </button>
                </form>
            @endif

            {{-- Remettre au client --}}
            @if($depot->statut === 'pret' && $caisse)
                <form method="POST" action="{{ route('depots.retirer', $depot) }}" class="flex items-center gap-2">
                    @csrf
                    @if($reste > 0 && $gestionnaire)
                        <label class="flex items-center gap-1.5 text-xs text-slate-700 bg-slate-100 px-2.5 py-1.5 rounded-lg border border-slate-200 cursor-pointer">
                            <input type="checkbox" name="derogation" value="1" class="rounded border-slate-300 text-blue-600">
                            Dérogation ({{ $f($reste) }} F)
                        </label>
                    @endif
                    <button @disabled($reste > 0 && ! $gestionnaire)
                            class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 px-3.5 py-2 text-xs font-semibold text-white shadow-xs transition disabled:opacity-50 disabled:cursor-not-allowed">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Remettre au client
                    </button>
                </form>
            @endif

            {{-- Ticket thermique imprimable --}}
            @if($caisse)
                <a href="{{ route('depots.ticket', ['depot' => $depot, 'imprimer' => 1]) }}" target="_blank"
                   class="inline-flex items-center gap-1.5 rounded-lg bg-white hover:bg-slate-50 border border-slate-200 px-3 py-2 text-xs font-medium text-slate-700 transition shadow-xs">
                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Imprimer ticket
                </a>

                @php $lienWhatsapp = $depot->statut === 'pret' ? $whatsappPret : $whatsappTicket; @endphp
                @if($lienWhatsapp)
                    <a href="{{ $lienWhatsapp }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 px-3 py-2 text-xs font-semibold text-emerald-800 transition">
                        WhatsApp
                    </a>
                @endif

                @if($depot->statut !== 'annule')
                    <a href="{{ route('depots.edit', $depot) }}"
                       class="inline-flex items-center gap-1.5 rounded-lg bg-white hover:bg-slate-50 border border-slate-200 px-3 py-2 text-xs font-medium text-slate-700 transition shadow-xs">
                        @if($reste > 0)
                            Encaisser le solde
                        @else
                            Modifier
                        @endif
                    </a>
                @endif
            @endif

            {{-- Rouvrir / Annuler (Gestionnaire) --}}
            @if($depot->statut === 'pret' && $gestionnaire)
                <form method="POST" action="{{ route('depots.rouvrir', $depot) }}" onsubmit="return confirm('Remettre ce dépôt « en traitement » ?')">
                    @csrf
                    <button class="inline-flex items-center gap-1.5 rounded-lg bg-white hover:bg-slate-50 border border-slate-200 px-3 py-2 text-xs font-medium text-slate-700 transition">
                        Rouvrir
                    </button>
                </form>
            @endif

            @if($gestionnaire && ! $termine)
                <form method="POST" action="{{ route('depots.destroy', $depot) }}" onsubmit="return confirm('Annuler ce dépôt ?')">
                    @csrf @method('DELETE')
                    <button class="inline-flex items-center gap-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 border border-rose-200 px-3 py-2 text-xs font-medium text-rose-700 transition">
                        Annuler
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Colonne Gauche (2/3) --}}
    <div class="lg:col-span-2 space-y-6">

        {{-- Tableau des articles --}}
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-slate-900 text-sm">Articles déposés</h3>
                    <p class="text-xs text-slate-500">{{ $depot->articles->sum('quantite') }} pièce(s) au total</p>
                </div>
                @if($depot->observations)
                    <span class="text-xs text-slate-600 bg-slate-50 border border-slate-200 px-2.5 py-1 rounded-md max-w-xs truncate" title="{{ $depot->observations }}">
                        Obs: {{ $depot->observations }}
                    </span>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-100 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                            <th class="py-3 px-5">Article</th>
                            <th class="py-3 px-5">Service</th>
                            <th class="py-3 px-5">Quantité</th>
                            @if($caisse)
                                <th class="py-3 px-5 text-right">Prix unitaire</th>
                                <th class="py-3 px-5 text-right">Sous-total</th>
                            @endif
                            <th class="py-3 px-5">État</th>
                            <th class="py-3 px-5"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                    @foreach($depot->articles as $article)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-3.5 px-5 font-semibold text-slate-900">{{ $article->typeArticle?->nom }}</td>
                            <td class="py-3.5 px-5 text-slate-600 text-xs">{{ $article->service?->nom }}</td>
                            <td class="py-3.5 px-5 font-bold text-slate-900">{{ $article->quantite }}</td>
                            @if($caisse)
                                <td class="py-3.5 px-5 text-right text-slate-600 tabular-nums">{{ $f($article->prix_unitaire) }} F</td>
                                <td class="py-3.5 px-5 text-right font-bold text-slate-900 tabular-nums">{{ $f($article->prix_unitaire * $article->quantite) }} F</td>
                            @endif
                            <td class="py-3.5 px-5">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium {{ $badgesArticle[$article->statut] ?? 'bg-slate-100 text-slate-600' }}">
                                    {{ $labelsArticle[$article->statut] ?? $article->statut }}
                                </span>
                                @if($article->observation)
                                    <p class="text-[11px] text-slate-400 mt-0.5">{{ $article->observation }}</p>
                                @endif
                            </td>
                            <td class="py-3.5 px-5 text-right">
                                @if(! $termine && ! in_array($article->statut, ['perdu', 'abime'], true))
                                    <details class="relative inline-block text-left">
                                        <summary class="cursor-pointer list-none text-xs font-medium text-rose-600 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 px-2 py-1 rounded-md transition">
                                            Signaler
                                        </summary>
                                        <form method="POST" action="{{ route('depots.signaler', [$depot, $article]) }}"
                                              class="absolute right-0 z-10 mt-1.5 w-60 space-y-2 rounded-xl border border-slate-200 bg-white p-3.5 shadow-lg">
                                            @csrf
                                            <select name="statut" class="w-full px-2.5 py-1.5 rounded-md border border-slate-300 text-xs" required>
                                                <option value="abime">Article abîmé</option>
                                                <option value="perdu">Article perdu</option>
                                            </select>
                                            <textarea name="note" rows="2" required minlength="3" maxlength="200"
                                                      class="w-full px-2.5 py-1.5 rounded-md border border-slate-300 text-xs resize-none"
                                                      placeholder="Décrivez l'incident..."></textarea>
                                            <button class="w-full bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold py-1.5 rounded-md transition">
                                                Enregistrer le signalement
                                            </button>
                                        </form>
                                    </details>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Consommations atelier --}}
        @if($depot->consommations->isNotEmpty())
            <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100">
                    <h3 class="font-bold text-slate-900 text-sm">Produits utilisés en atelier</h3>
                    <p class="text-xs text-slate-500">Déclarés le {{ $depot->consommation_validee_at?->format('d/m/Y à H:i') }}</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-slate-50/80 border-b border-slate-100 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                                <th class="py-3 px-5">Produit</th>
                                <th class="py-3 px-5">Quantité</th>
                                <th class="py-3 px-5">Opérateur</th>
                                @if($gestionnaire)
                                    <th class="py-3 px-5 text-right">Coût estimé</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs">
                        @foreach($depot->consommations as $c)
                            <tr>
                                <td class="py-3 px-5 font-semibold text-slate-800">{{ $c->produit?->nom }}</td>
                                <td class="py-3 px-5 text-slate-600">{{ $c->quantite + 0 }} {{ $c->produit?->unite }}</td>
                                <td class="py-3 px-5 text-slate-500">{{ $c->user?->nom }}</td>
                                @if($gestionnaire)
                                    <td class="py-3 px-5 text-right font-semibold text-slate-700 tabular-nums">{{ $f($c->quantite * $c->cout_unitaire) }} FCFA</td>
                                @endif
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        {{-- Historique des paiements --}}
        @if($caisse)
            <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-slate-900 text-sm">Règlements & Paiements</h3>
                        <p class="text-xs text-slate-500">{{ $depot->paiements->count() }} transaction(s) enregistrée(s)</p>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-slate-50/80 border-b border-slate-100 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                                <th class="py-3 px-5">Date</th>
                                <th class="py-3 px-5">Mode</th>
                                <th class="py-3 px-5">Référence</th>
                                <th class="py-3 px-5">Caissier</th>
                                <th class="py-3 px-5 text-right">Montant</th>
                                <th class="py-3 px-5"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                        @forelse($depot->paiements as $p)
                            <tr class="hover:bg-slate-50/50">
                                <td class="py-3.5 px-5 text-slate-500 text-xs">{{ $p->date_paiement?->format('d/m/Y H:i') }}</td>
                                <td class="py-3.5 px-5 font-medium text-slate-900 capitalize">{{ str_replace('_', ' ', $p->mode) }}</td>
                                <td class="py-3.5 px-5 text-slate-500 font-mono text-xs">{{ $p->reference ?? '—' }}</td>
                                <td class="py-3.5 px-5 text-slate-500 text-xs">{{ $p->user?->nom }}</td>
                                <td class="py-3.5 px-5 text-right font-bold text-emerald-600 tabular-nums">{{ $f($p->montant) }} FCFA</td>
                                <td class="py-3.5 px-5 text-right">
                                    <a href="{{ route('paiements.recu', ['paiement' => $p, 'imprimer' => 1]) }}" target="_blank"
                                       class="inline-flex items-center gap-1 text-xs font-medium text-slate-600 hover:text-slate-900 bg-slate-100 hover:bg-slate-200 px-2 py-1 rounded transition">
                                        Reçu
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-slate-400 py-8 text-xs">Aucun paiement enregistré pour l'instant.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>

    {{-- Colonne Droite (1/3) --}}
    <div class="space-y-6">

        {{-- Récap financier --}}
        @if($caisse)
            <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs p-5">
                <h3 class="font-bold text-slate-900 text-sm pb-3 border-b border-slate-100 mb-4">
                    Synthèse financière
                </h3>

                <dl class="space-y-2.5 text-xs">
                    <div class="flex justify-between text-slate-600">
                        <span>Total brut articles</span>
                        <span class="font-semibold text-slate-900 tabular-nums">{{ $f($depot->montant_total + $depot->remise) }} FCFA</span>
                    </div>

                    @if($depot->remise > 0)
                        @php
                            $remiseFidelite = $depot->points_fidelite_utilises * 10;
                            $remiseManuelle = $depot->remise - $remiseFidelite;
                        @endphp
                        @if($remiseManuelle > 0)
                            <div class="flex justify-between text-slate-600">
                                <span>Remise commerciale</span>
                                <span class="font-semibold text-rose-600 tabular-nums">− {{ $f($remiseManuelle) }} FCFA</span>
                            </div>
                        @endif
                        @if($depot->points_fidelite_utilises > 0)
                            <div class="flex justify-between text-slate-600">
                                <span>Fidélité ({{ $depot->points_fidelite_utilises }} pts)</span>
                                <span class="font-semibold text-rose-600 tabular-nums">− {{ $f($remiseFidelite) }} FCFA</span>
                            </div>
                        @endif
                    @endif

                    <div class="flex justify-between border-t border-slate-100 pt-2 text-sm font-bold text-slate-900">
                        <span>Net à payer</span>
                        <span class="tabular-nums">{{ $f($depot->montant_total) }} FCFA</span>
                    </div>

                    <div class="flex justify-between text-slate-600">
                        <span>Montant déjà réglé</span>
                        <span class="font-semibold text-emerald-600 tabular-nums">{{ $f($depot->montant_paye) }} FCFA</span>
                    </div>
                </dl>

                <div class="mt-4 p-3.5 rounded-lg flex items-center justify-between {{ $reste > 0 ? 'bg-rose-50 border border-rose-200 text-rose-900' : 'bg-emerald-50 border border-emerald-200 text-emerald-900' }}">
                    <span class="text-xs font-semibold uppercase tracking-wider">Reste à payer</span>
                    <span class="text-base font-bold tabular-nums">{{ $f($reste) }} FCFA</span>
                </div>
            </div>
        @endif

        {{-- Chronologie des statuts --}}
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs p-5">
            <h3 class="font-bold text-slate-900 text-sm pb-3 border-b border-slate-100 mb-4">
                Historique des étapes
            </h3>

            <ol class="space-y-4 border-l-2 border-slate-200 pl-4 ml-1 text-xs">
                @foreach($depot->historique->reverse() as $h)
                    <li class="relative">
                        <span class="absolute -left-[21px] top-1 h-2.5 w-2.5 rounded-full border-2 border-white {{ $loop->first ? 'bg-blue-600 ring-2 ring-blue-100' : 'bg-slate-300' }}"></span>
                        <p class="font-bold text-slate-900">{{ $labels[$h->statut] ?? $h->statut }}</p>
                        @if($h->note)<p class="text-slate-500 mt-0.5">{{ $h->note }}</p>@endif
                        <p class="text-[11px] text-slate-400 mt-0.5">{{ $h->created_at?->format('d/m/Y à H:i') }} &bull; {{ $h->user?->nom ?? 'Système' }}</p>
                    </li>
                @endforeach
            </ol>
        </div>

    </div>

</div>

@endsection
