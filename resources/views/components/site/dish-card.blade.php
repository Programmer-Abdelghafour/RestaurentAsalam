@props(['dish', 'showDescription' => false])

<article
    {{ $attributes->merge(['class' => 'group relative flex flex-col overflow-hidden rounded-3xl border border-white/8 bg-forest-900/80 shadow-card transition-all duration-500 hover:-translate-y-1.5 hover:border-gold-500/40']) }}
    data-dish
    data-category="{{ $dish->category?->slug }}"
    data-featured="{{ $dish->is_featured ? '1' : '0' }}"
    data-name="{{ $dish->name }}"
    data-description="{{ $dish->description }}"
    data-price="{{ $dish->formatted_price }}"
    data-image="{{ $dish->image_url }}"
    data-category-name="{{ $dish->category?->name }}"
>
    <div class="relative aspect-[4/3] overflow-hidden">
        <img src="{{ $dish->image_url }}" alt="{{ $dish->name }}" loading="lazy" class="size-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
        <div class="absolute inset-0 bg-linear-to-t from-forest-950/70 via-transparent to-transparent"></div>
        @if ($dish->is_featured)
            <span class="absolute top-3 left-3 inline-flex items-center gap-1.5 rounded-full bg-gold-500 px-3 py-1 text-[11px] font-bold text-forest-950 shadow-gold">
                <x-icon name="star" class="size-3 fill-current" stroke="0" /> Signature
            </span>
        @endif
        @if ($dish->category)
            <span class="absolute right-3 bottom-3 rounded-full bg-forest-950/70 px-3 py-1 text-[10px] font-semibold tracking-wider text-beige-200 uppercase backdrop-blur">{{ $dish->category->name }}</span>
        @endif
    </div>

    <div class="flex flex-1 flex-col p-5">
        <h3 class="font-display text-lg font-semibold text-beige-50 transition group-hover:text-gold-300">{{ $dish->name }}</h3>
        @if ($showDescription)
            <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-beige-200/65">{{ $dish->description }}</p>
        @endif
        <div class="mt-auto flex items-end justify-between pt-4">
            <p class="text-lg font-bold text-gold-400">{{ $dish->formatted_price }}</p>
            <button type="button" data-dish-open class="grid size-10 place-items-center rounded-full bg-gold-500 text-forest-950 shadow-gold transition-all duration-300 hover:scale-110 hover:bg-gold-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gold-400" aria-label="Voir le détail de {{ $dish->name }}">
                <x-icon name="plus" class="size-5" stroke="2.5" />
            </button>
        </div>
    </div>
</article>
