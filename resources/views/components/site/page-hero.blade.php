@props(['title', 'highlight' => null, 'eyebrow' => null, 'image' => 'images/site/interior.jpg'])

<section class="relative isolate overflow-hidden pt-36 pb-20 sm:pt-44 sm:pb-28">
    <img src="{{ asset($image) }}" alt="" class="absolute inset-0 -z-20 size-full animate-ken-burns object-cover">
    <div class="absolute inset-0 -z-10 bg-linear-to-r from-forest-950 via-forest-950/85 to-forest-950/40"></div>
    <div class="absolute inset-x-0 bottom-0 -z-10 h-32 bg-linear-to-t from-forest-950 to-transparent"></div>

    <div class="container-royal">
        @if ($eyebrow)
            <p class="eyebrow animate-fade-up">{{ $eyebrow }}</p>
        @endif
        <h1 class="mt-5 max-w-3xl animate-fade-up font-display text-4xl leading-[1.05] font-bold text-beige-50 [animation-delay:120ms] sm:text-6xl">
            {{ $title }} @if ($highlight)<span class="text-gold-400 italic">{{ $highlight }}</span>@endif
        </h1>
        @if ($slot->isNotEmpty())
            <p class="mt-6 max-w-xl animate-fade-up text-base leading-relaxed text-beige-200/80 [animation-delay:240ms] sm:text-lg">{{ $slot }}</p>
        @endif
        <nav class="mt-8 flex animate-fade-up items-center gap-2 text-xs font-medium tracking-wider text-beige-300/70 uppercase [animation-delay:320ms]" aria-label="Fil d'Ariane">
            <a href="{{ route('home') }}" class="transition hover:text-gold-400">Accueil</a>
            <x-icon name="chevron-right" class="size-3.5" />
            <span class="text-gold-400">{{ trim($title.' '.$highlight) }}</span>
        </nav>
    </div>
</section>
