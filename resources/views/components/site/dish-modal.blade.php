<div data-dish-modal class="pointer-events-none fixed inset-0 z-[60] flex items-end justify-center p-0 opacity-0 transition-opacity duration-300 sm:items-center sm:p-6" role="dialog" aria-modal="true" aria-labelledby="dish-modal-title" aria-hidden="true">
    <div data-dish-modal-close class="absolute inset-0 bg-forest-950/85 backdrop-blur-sm"></div>
    <div data-dish-modal-panel class="relative w-full max-w-3xl translate-y-8 overflow-hidden rounded-t-[2rem] border border-gold-500/25 bg-forest-900 shadow-2xl transition-transform duration-500 sm:rounded-[2rem]">
        <button type="button" data-dish-modal-close class="absolute top-4 right-4 z-10 grid size-10 place-items-center rounded-full bg-forest-950/70 text-beige-50 backdrop-blur transition hover:bg-gold-500 hover:text-forest-950" aria-label="Fermer">
            <x-icon name="x" class="size-5" />
        </button>
        <div class="grid sm:grid-cols-2">
            <div class="relative aspect-[4/3] sm:aspect-auto sm:h-full">
                <img data-dish-modal-image src="" alt="" class="absolute inset-0 size-full object-cover">
            </div>
            <div class="flex flex-col p-7 sm:p-9">
                <p data-dish-modal-category class="eyebrow"></p>
                <h3 id="dish-modal-title" data-dish-modal-name class="mt-4 font-display text-3xl font-bold text-beige-50"></h3>
                <p data-dish-modal-badge hidden class="mt-3 inline-flex w-fit items-center gap-1.5 rounded-full bg-gold-500/15 px-3 py-1 text-xs font-semibold text-gold-400"><x-icon name="star" class="size-3 fill-current" stroke="0" /> Signature du chef</p>
                <p data-dish-modal-description class="mt-4 leading-relaxed text-beige-200/75"></p>
                <p data-dish-modal-price class="mt-6 font-display text-3xl font-bold text-gold-400"></p>
                <div class="mt-auto flex flex-col gap-3 pt-8 sm:flex-row">
                    <a href="{{ route('reservation.create') }}" class="btn-gold flex-1"><x-icon name="calendar" class="size-4" /> Réserver une table</a>
                    <a href="{{ route('menu') }}" class="btn-outline flex-1">Voir le menu</a>
                </div>
            </div>
        </div>
    </div>
</div>
