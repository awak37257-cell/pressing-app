@extends('layouts.app')

@section('title', 'Articles prêts au retrait')
@section('page-title', 'Articles prêts')
@section('page-subtitle', 'Retrait des vêtements terminés, encaissement du solde et confirmation')

@section('content')
@php
    $modes = [
        'especes'      => 'Espèces',
        'wave'         => 'Wave',
        'orange_money' => 'Orange Money',
        'mtn_money'    => 'MTN Money',
    ];
    $f = fn ($n) => number_format((int) $n, 0, ',', ' ');
@endphp

<div class="space-y-6">

    {{-- ZONE DE RECHERCHE / SCAN DE TICKET --}}
    <div class="bg-white rounded-xl border border-slate-200/80 p-5 shadow-xs flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h2 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight">Retrait client & Remise</h2>
            <p class="text-xs text-slate-500 mt-0.5">Scannez le code-barres ou saisissez le numéro de ticket pour retrouver les articles prêts.</p>
        </div>

        <form method="GET" action="{{ route('depots.prets') }}" class="flex items-center gap-2 w-full lg:max-w-md">
            <div class="relative flex-1">
                <input type="text" name="scan_ticket" value="{{ $numeroTicket }}"
                       placeholder="Ex: TK-20261104-0010" autocomplete="off" autofocus required maxlength="50"
                       class="w-full pl-8 pr-3 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/>
                </svg>
            </div>
            <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs transition shadow-xs shrink-0">
                Rechercher
            </button>
            @if($numeroTicket !== null)
                <a href="{{ route('depots.prets') }}" class="px-3 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 text-xs font-medium transition shadow-xs shrink-0">
                    Effacer
                </a>
            @endif
        </form>
    </div>

    {{-- Erreurs --}}
    @if($errors->any())
        <div role="alert" class="p-4 rounded-xl border border-rose-200 bg-rose-50 text-xs text-rose-800">
            <p class="font-bold">Erreur de saisie :</p>
            <ul class="mt-1 list-inside list-disc space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($numeroTicket !== null && $depots->isEmpty())
        <div class="bg-white rounded-xl border border-slate-200/80 p-10 text-center shadow-xs">
            <div class="w-10 h-10 rounded-full bg-amber-50 text-amber-600 flex items-center justify-center mx-auto mb-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <h3 class="text-sm font-bold text-slate-900">Aucun dépôt prêt pour ce ticket</h3>
            <p class="text-xs text-slate-500 mt-1">Vérifiez le numéro de ticket ou assurez-vous que le traitement du linge est terminé.</p>
            <a href="{{ route('depots.prets') }}" class="inline-block mt-4 text-xs font-semibold text-blue-600 hover:underline">
                Afficher tous les dépôts prêts &rarr;
            </a>
        </div>
    @else

        {{-- LISTE DES DÉPÔTS PRÊTS --}}
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="p-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                <div>
                    <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">
                        {{ $numeroTicket !== null ? 'Résultat de la recherche' : 'Linge en attente de retrait' }}
                    </h3>
                    <p class="text-[11px] text-slate-500 mt-0.5">Vérifiez le solde, encaissez si nécessaire, puis confirmez la remise physique.</p>
                </div>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    {{ $depots->total() }} dépôt(s) prêt(s)
                </span>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($depots as $depot)
                    @php
                        $reste  = (int) $depot->reste_a_payer;
                        $solde  = $reste <= 0;
                    @endphp
                    <div class="p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-5 hover:bg-slate-50/60 transition">
                        {{-- Client & Ticket --}}
                        <div class="flex items-start gap-3.5 lg:w-1/3">
                            <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center font-bold text-sm shrink-0 border border-slate-200">
                                {{ mb_substr($depot->client?->nom ?? 'C', 0, 1) }}
                            </div>
                            <div class="min-w-0">
                                <a href="{{ route('depots.show', $depot) }}" class="font-mono text-xs font-bold text-blue-600 hover:underline">
                                    {{ $depot->numero_ticket }}
                                </a>
                                <h4 class="text-sm font-bold text-slate-900 truncate mt-0.5">{{ $depot->client?->nom ?? 'Client de passage' }}</h4>
                                @if($depot->client?->telephone)
                                    <p class="text-xs text-slate-500 mt-0.5 font-mono">{{ $depot->client->telephone }}</p>
                                    @php
                                        $messagePret = "Bonjour {$depot->client->nom}, votre linge (ticket {$depot->numero_ticket}) est prêt à être retiré chez "
                                            .($depot->pressing?->nom ?? 'notre pressing').'. '
                                            .($reste > 0
                                                ? 'Il vous reste à payer : '.number_format($reste, 0, ',', ' ').' FCFA. '
                                                : 'Votre solde est réglé. ')
                                            .'Merci de passer le récupérer.'
                                            .\App\Support\Whatsapp::articleIncidentNotice($depot->articles);
                                        $whatsappPret = \App\Support\Whatsapp::url($depot->client->telephone, $messagePret);
                                    @endphp
                                    @if($whatsappPret)
                                        <a href="{{ $whatsappPret }}" target="_blank" rel="noopener"
                                           class="inline-flex items-center gap-1.5 mt-2 px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100 transition">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.86 9.86 0 01-4-.8L3 20l1.3-3.9A7.5 7.5 0 013 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                            </svg>
                                            Informer par WhatsApp
                                        </a>
                                    @endif
                                @endif
                            </div>
                        </div>

                        {{-- Solde --}}
                        <div class="p-3 rounded-lg border {{ $solde ? 'bg-emerald-50/50 border-emerald-200' : 'bg-slate-50 border-slate-200' }} lg:min-w-44 text-left lg:text-right">
                            <span class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider block">Solde à régler</span>
                            <div class="text-base font-bold tabular-nums mt-0.5 {{ $solde ? 'text-emerald-700' : 'text-slate-900' }}">
                                {{ $f($reste) }} <span class="text-xs font-normal text-slate-400">FCFA</span>
                            </div>
                            @if($solde)
                                <span class="inline-block mt-0.5 text-[11px] font-bold text-emerald-700">✓ Entièrement réglé</span>
                            @else
                                <span class="inline-block mt-0.5 text-[11px] font-semibold text-rose-600">Reste dû</span>
                            @endif
                        </div>

                        {{-- Action : Paiement du solde OU Remise --}}
                        <div class="lg:w-auto">
                            @if(! $solde)
                                <form method="POST" action="{{ route('depots.prets.encaisser', $depot) }}"
                                      class="form-encaisser flex flex-wrap sm:flex-nowrap items-center gap-2">
                                    @csrf
                                    <div>
                                        <input type="number" name="montant_paye_ajout" min="1" max="{{ $reste }}" value="{{ $reste }}" required
                                               class="w-28 px-2.5 py-1.5 rounded-lg border border-slate-300 text-xs font-bold text-slate-800 tabular-nums focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                                    </div>
                                    <div>
                                        <select name="mode_paiement" required data-mode-select
                                                class="px-2.5 py-1.5 rounded-lg border border-slate-300 text-xs text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 shadow-2xs">
                                            @foreach($modes as $mode => $label)
                                                <option value="{{ $mode }}">{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <button type="submit"
                                            class="px-3.5 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs transition shadow-xs shrink-0">
                                        Encaisser
                                    </button>

                                    <div data-reference-wrap hidden class="w-full mt-1.5">
                                        <input type="text" name="reference" maxlength="100" placeholder="Réf. transaction mobile..." disabled
                                               class="w-full px-2.5 py-1 rounded-lg border border-slate-300 text-xs focus:outline-none focus:ring-2 focus:ring-blue-600/20">
                                    </div>
                                </form>
                            @else
                                <form method="POST" action="{{ route('depots.retirer', $depot) }}" class="form-remise"
                                      data-confirm="Confirmer la remise physique du linge pour le ticket {{ $depot->numero_ticket }} ?">
                                    @csrf
                                    <button type="submit"
                                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-semibold text-xs transition shadow-xs">
                                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        Confirmer la remise
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-12 text-center text-slate-400">
                        <svg class="w-8 h-8 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        <p class="text-xs font-semibold text-slate-600">Aucun linge prêt en attente de retrait.</p>
                        <p class="text-[11px] text-slate-400 mt-0.5">Les vêtements marqués « Prêt » dans l'atelier apparaîtront ici.</p>
                    </div>
                @endforelse
            </div>

            @if($depots->hasPages())
                <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $depots->withQueryString()->links() }}
                </div>
            @endif
        </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.form-encaisser').forEach(form => {
        const select = form.querySelector('[data-mode-select]');
        const wrap   = form.querySelector('[data-reference-wrap]');
        if (select && wrap) {
            const input = wrap.querySelector('input');
            const maj = () => {
                const mobile = select.value !== 'especes';
                wrap.hidden = !mobile;
                if (input) input.disabled = !mobile;
            };
            select.addEventListener('change', maj);
            maj();
        }
    });

    document.querySelectorAll('.form-remise').forEach(form => {
        form.addEventListener('submit', e => {
            const message = form.dataset.confirm;
            if (message && !confirm(message)) {
                e.preventDefault();
            }
        });
    });
});
</script>
@endsection
