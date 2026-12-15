@props(['name', 'label', 'type' => 'text', 'value' => null, 'required' => false, 'hint' => null])
@php $id = 'f-'.str_replace(['[', ']'], '-', $name); @endphp
<div {{ $attributes->only('class') }}>
    <label for="{{ $id }}" class="mb-1.5 block text-sm font-medium text-beige-100">{{ $label }} @if ($required)<span class="text-gold-500">*</span>@endif</label>
    @if ($type === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" @required($required) {{ $attributes->except('class')->merge(['rows' => 4, 'class' => 'admin-input resize-y']) }}>{{ old($name, $value) }}</textarea>
    @elseif ($type === 'select')
        <select id="{{ $id }}" name="{{ $name }}" @required($required) {{ $attributes->except('class')->merge(['class' => 'admin-input']) }}>{{ $slot }}</select>
    @else
        <input id="{{ $id }}" type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $value) }}" @required($required) {{ $attributes->except('class')->merge(['class' => 'admin-input']) }}>
    @endif
    @if ($hint)<p class="mt-1.5 text-xs text-beige-300/50">{{ $hint }}</p>@endif
    @error($name)<p class="mt-1.5 flex items-center gap-1 text-xs text-red-300"><x-icon name="alert" class="size-3.5" /> {{ $message }}</p>@enderror
</div>
