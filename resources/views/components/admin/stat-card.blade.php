@props(['label', 'value', 'icon', 'trend' => null, 'href' => null])
<{{ $href ? 'a href='.$href : 'div' }} {{ $attributes->merge(['class' => 'admin-card group relative block overflow-hidden p-5 transition-all duration-300 hover:-translate-y-0.5 hover:border-gold-500/30']) }}>
    <div class="absolute -top-10 -right-10 size-32 rounded-full bg-gold-500/5 transition group-hover:bg-gold-500/10"></div>
    <div class="relative flex items-start justify-between">
        <div>
            <p class="text-sm text-beige-300/70">{{ $label }}</p>
            <p class="mt-2 font-display text-3xl font-bold text-beige-50">{{ $value }}</p>
        </div>
        <span class="grid size-12 place-items-center rounded-xl bg-gold-500/10 text-gold-400"><x-icon :name="$icon" class="size-6" /></span>
    </div>
    @if ($trend)
        <p class="relative mt-3 flex items-center gap-1.5 text-xs {{ str_starts_with($trend, '-') ? 'text-red-300' : 'text-emerald-400' }}">
            <x-icon name="trending-up" class="size-3.5" /> {{ $trend }}
        </p>
    @endif
</{{ $href ? 'a' : 'div' }}>
