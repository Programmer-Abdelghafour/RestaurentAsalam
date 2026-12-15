@props(['compact' => false])

<a href="{{ route('home') }}" {{ $attributes->merge(['class' => 'group flex items-center gap-3']) }} aria-label="{{ $settings['name'] }} — Accueil">
    <span class="relative grid size-12 shrink-0 place-items-center rounded-full border border-gold-500/60 bg-forest-900 shadow-gold transition-transform duration-500 group-hover:rotate-[8deg]">
        <svg viewBox="0 0 48 48" class="size-8 text-gold-400" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M14 18l4 3.5L24 13l6 8.5 4-3.5-2.2 9H16.2z" fill="currentColor" fill-opacity=".15"/>
            <path d="M12 33h24"/>
            <path d="M15 33a9 9 0 0 1 18 0"/>
            <circle cx="24" cy="23" r="1.2" fill="currentColor"/>
        </svg>
    </span>
    @unless ($compact)
        <span class="leading-none whitespace-nowrap">
            <span class="block font-display text-base font-bold tracking-[0.1em] text-beige-50 sm:text-xl sm:tracking-[0.12em]">LE GOÛT <span class="text-gold-400">ROYAL</span></span>
            <span class="mt-1 hidden text-[10px] font-medium tracking-[0.32em] min-[400px]:block text-beige-300/80 uppercase">Marrakech · Depuis 2009</span>
        </span>
    @endunless
</a>
