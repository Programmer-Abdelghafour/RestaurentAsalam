@props(['icon' => 'inbox', 'title', 'colspan' => null])
@if ($colspan)<tr><td colspan="{{ $colspan }}" class="!whitespace-normal">@endif
<div class="flex flex-col items-center px-6 py-14 text-center">
    <span class="grid size-14 place-items-center rounded-2xl bg-gold-500/10 text-gold-400"><x-icon :name="$icon" class="size-7" /></span>
    <p class="mt-4 font-semibold text-beige-50">{{ $title }}</p>
    @if ($slot->isNotEmpty())<p class="mt-1 text-sm text-beige-300/60">{{ $slot }}</p>@endif
</div>
@if ($colspan)</td></tr>@endif
