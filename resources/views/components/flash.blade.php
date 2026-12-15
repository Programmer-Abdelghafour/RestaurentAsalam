@props(['variant' => 'dark'])

@foreach (['success' => 'check-circle', 'error' => 'alert'] as $type => $icon)
    @if (session($type))
        <div data-toast class="fixed top-24 right-4 left-4 z-[80] sm:left-auto flex max-w-sm translate-y-0 items-start gap-3 rounded-2xl border p-4 pr-12 shadow-2xl backdrop-blur transition-all duration-500 {{ $type === 'success' ? 'border-forest-400/40 bg-forest-800/95 text-forest-50' : 'border-red-400/40 bg-red-950/95 text-red-50' }}" role="status">
            <x-icon :name="$icon" class="mt-0.5 size-5 shrink-0 {{ $type === 'success' ? 'text-gold-400' : 'text-red-300' }}" />
            <p class="text-sm leading-relaxed">{{ session($type) }}</p>
            <button type="button" data-toast-close class="absolute top-3 right-3 grid size-7 place-items-center rounded-full text-current/70 transition hover:bg-white/10" aria-label="Fermer la notification">
                <x-icon name="x" class="size-4" />
            </button>
        </div>
    @endif
@endforeach
