@props(['eyebrow' => null, 'title', 'highlight' => null, 'align' => 'left', 'light' => false])

<div {{ $attributes->class(['max-w-2xl', 'mx-auto text-center' => $align === 'center']) }}>
    @if ($eyebrow)
        <p @class(['eyebrow reveal', 'justify-center' => $align === 'center'])>{{ $eyebrow }}</p>
    @endif
    <h2 @class([
        'reveal mt-4 font-display text-3xl leading-tight font-bold sm:text-4xl lg:text-5xl',
        'text-forest-900' => $light,
        'text-beige-50' => ! $light,
    ]) style="--reveal-delay: 80ms">
        {{ $title }}
        @if ($highlight)
            <span class="text-gold-500 italic">{{ $highlight }}</span>
        @endif
    </h2>
    @if ($slot->isNotEmpty())
        <p @class([
            'reveal mt-5 text-base leading-relaxed',
            'text-forest-800/75' => $light,
            'text-beige-200/75' => ! $light,
        ]) style="--reveal-delay: 160ms">{{ $slot }}</p>
    @endif
</div>
