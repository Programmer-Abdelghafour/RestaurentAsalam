@props(['size' => 'size-10'])

@php
    $networks = collect([
        'instagram' => 'Instagram',
        'facebook' => 'Facebook',
        'tiktok' => 'TikTok',
        'tripadvisor' => 'Tripadvisor',
    ])->filter(fn ($label, $key) => filled($settings[$key] ?? null));
@endphp

<div {{ $attributes->merge(['class' => 'flex items-center gap-3']) }}>
    @foreach ($networks as $key => $label)
        <a href="{{ $settings[$key] }}" target="_blank" rel="noopener noreferrer" class="{{ $size }} grid place-items-center rounded-full border border-gold-500/30 text-gold-400 transition-all duration-300 hover:-translate-y-1 hover:border-gold-400 hover:bg-gold-500 hover:text-forest-950" aria-label="{{ $label }}">
            <x-icon :name="$key === 'tripadvisor' ? 'compass' : $key" class="size-4" />
        </a>
    @endforeach
</div>
