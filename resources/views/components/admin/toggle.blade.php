@props(['name', 'label', 'checked' => false, 'description' => null])
<label {{ $attributes->merge(['class' => 'flex cursor-pointer items-start gap-4 rounded-xl border border-white/8 bg-forest-950/40 p-4 transition hover:border-gold-500/30']) }}>
    <input type="hidden" name="{{ $name }}" value="0">
    <input type="checkbox" name="{{ $name }}" value="1" class="peer sr-only" @checked(old($name, $checked))>
    <span class="relative mt-0.5 h-6 w-11 shrink-0 rounded-full bg-white/10 transition peer-checked:bg-gold-500 peer-focus-visible:ring-2 peer-focus-visible:ring-gold-400 after:absolute after:top-1 after:left-1 after:size-4 after:rounded-full after:bg-beige-50 after:transition peer-checked:after:translate-x-5"></span>
    <span>
        <span class="block text-sm font-medium text-beige-50">{{ $label }}</span>
        @if ($description)<span class="mt-0.5 block text-xs text-beige-300/60">{{ $description }}</span>@endif
    </span>
</label>
