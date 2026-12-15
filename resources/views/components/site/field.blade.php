@props(['name', 'label', 'icon' => null, 'type' => 'text', 'required' => false, 'light' => false])

<div {{ $attributes->only('class') }}>
    <label for="{{ $name }}" class="field-label {{ $light ? 'text-forest-800' : '' }}">{{ $label }} @if ($required)<span class="text-gold-500">*</span>@endif</label>
    <div class="relative mt-2">
        @if ($icon)
            <x-icon :name="$icon" class="pointer-events-none absolute top-1/2 left-4 size-4 -translate-y-1/2 text-gold-500/80" />
        @endif
        @if ($type === 'textarea')
            <textarea id="{{ $name }}" name="{{ $name }}" @required($required) {{ $attributes->except('class')->merge(['rows' => 5, 'class' => ($light ? 'field-input-light' : 'field-input').' rounded-2xl px-5 py-3.5 resize-y min-h-32']) }} @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror>{{ old($name, $slot->isEmpty() ? null : (string) $slot) }}</textarea>
        @elseif ($type === 'select')
            <select id="{{ $name }}" name="{{ $name }}" @required($required) {{ $attributes->except('class')->merge(['class' => ($light ? 'field-input-light' : 'field-input').' appearance-none rounded-2xl py-3.5 pr-10 '.($icon ? 'pl-11' : 'pl-5')]) }} @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror>
                {{ $slot }}
            </select>
            <x-icon name="chevron-down" class="pointer-events-none absolute top-1/2 right-4 size-4 -translate-y-1/2 text-beige-300/60" />
        @else
            <input id="{{ $name }}" type="{{ $type }}" name="{{ $name }}" value="{{ old($name) }}" @required($required) {{ $attributes->except('class')->merge(['class' => ($light ? 'field-input-light' : 'field-input').' rounded-2xl py-3.5 pr-5 '.($icon ? 'pl-11' : 'pl-5')]) }} @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror>
        @endif
    </div>
    @error($name)
        <p id="{{ $name }}-error" class="field-error"><x-icon name="alert" class="size-3.5 shrink-0" /> {{ $message }}</p>
    @enderror
</div>
