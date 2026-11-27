<div class="line-item group relative rounded-lg border border-slate-200 bg-white p-3.5 hover:border-slate-300 transition-colors shadow-2xs" data-index="{{ $index }}">
    <div class="flex items-center justify-between mb-2.5">
        <div class="flex items-center gap-2">
            <span class="line-number w-6 h-6 rounded-md bg-slate-100 flex items-center justify-center text-xs font-bold text-slate-700">1</span>
            <span class="text-xs font-semibold text-slate-700">Ligne d'article</span>
        </div>
        <button type="button" class="sup inline-flex items-center justify-center w-6 h-6 rounded-md text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors" aria-label="Supprimer cet article" title="Supprimer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
        <div class="md:col-span-5">
            <label class="text-[11px] font-semibold text-slate-600 uppercase tracking-wider mb-1 block">Type d'article <span class="text-rose-500">*</span></label>
            <div class="relative">
                <select name="articles[{{ $index }}][type_article_id]" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition shadow-2xs" required>
                    <option value="">— Sélectionner —</option>
                    @foreach($typesArticles as $type)
                        <option value="{{ $type->id }}" @selected(($data['type_article_id'] ?? '') == $type->id)>{{ $type->nom }}</option>
                    @endforeach
                </select>
            </div>
            @if($errorTypeArticle)
                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $errorTypeArticle }}</p>
            @endif
        </div>

        <div class="md:col-span-4">
            <label class="text-[11px] font-semibold text-slate-600 uppercase tracking-wider mb-1 block">Service <span class="text-rose-500">*</span></label>
            <div class="relative">
                <select name="articles[{{ $index }}][service_id]" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition shadow-2xs" required>
                    <option value="">— Sélectionner —</option>
                    @foreach($services as $service)
                        <option value="{{ $service->id }}" @selected(($data['service_id'] ?? '') == $service->id)>{{ $service->nom }}</option>
                    @endforeach
                </select>
            </div>
            @if($errorService)
                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $errorService }}</p>
            @endif
        </div>

        <div class="md:col-span-3">
            <label class="text-[11px] font-semibold text-slate-600 uppercase tracking-wider mb-1 block">Quantité <span class="text-rose-500">*</span></label>
            <input type="number" name="articles[{{ $index }}][quantite]" min="1" max="999" value="{{ $data['quantite'] ?? 1 }}" inputmode="numeric"
                   class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition shadow-2xs" required>
            @if($errorQuantite)
                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $errorQuantite }}</p>
            @endif
        </div>
    </div>

    <div class="mt-2.5 pt-2.5 flex items-center justify-between gap-3 text-xs border-t border-slate-100">
        <p class="text-slate-500">Tarif unitaire : <span class="prix font-bold text-slate-800">—</span> <span class="text-slate-400">FCFA</span></p>
        <p class="text-slate-500">Sous-total : <span class="st font-bold text-slate-900 text-sm">0</span> <span class="text-slate-400">FCFA</span></p>
    </div>

    <p class="ligne-hint hidden mt-2 text-xs font-medium text-amber-700 bg-amber-50 border border-amber-200/60 p-2 rounded-md">
        Aucun tarif n'est défini pour cette combinaison article / service.
    </p>
    <p class="ligne-erreur hidden mt-2 text-xs font-medium text-rose-700 bg-rose-50 border border-rose-200/60 p-2 rounded-md"></p>
</div>
