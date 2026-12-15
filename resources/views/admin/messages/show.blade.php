<x-layouts.admin :title="$message->subject" :subtitle="'De '.$message->name.' · '.$message->created_at->translatedFormat('d F Y à H:i')">
    <a href="{{ route('admin.messages.index') }}" class="mb-6 inline-flex items-center gap-2 text-sm text-beige-300/70 hover:text-gold-400"><x-icon name="arrow-left" class="size-4" /> Retour aux messages</a>
    <div class="grid gap-6 xl:grid-cols-3">
        <article class="admin-card p-6 sm:p-8 xl:col-span-2">
            <div class="flex items-center gap-4 border-b border-white/5 pb-6">
                <span class="grid size-14 place-items-center rounded-full bg-gold-500 font-display text-xl font-bold text-forest-950">{{ mb_strtoupper(mb_substr($message->name, 0, 1)) }}</span>
                <div>
                    <p class="font-semibold text-beige-50">{{ $message->name }}</p>
                    <p class="text-sm text-beige-300/60">{{ $message->email }} @if ($message->phone) · {{ $message->phone }} @endif</p>
                </div>
            </div>
            <h2 class="mt-6 font-display text-2xl font-bold text-beige-50">{{ $message->subject }}</h2>
            <div class="mt-4 text-sm leading-relaxed whitespace-pre-line text-beige-200">{{ $message->message }}</div>
        </article>
        <div class="admin-card h-fit space-y-3 p-6">
            <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: '.$message->subject) }}" class="btn-gold w-full py-2.5 text-sm"><x-icon name="send" class="size-4" /> Répondre par e-mail</a>
            @if ($message->phone)
                <a href="tel:{{ preg_replace('/\s+/', '', $message->phone) }}" class="btn-ghost w-full py-2.5 text-sm"><x-icon name="phone" class="size-4" /> Appeler</a>
            @endif
            <form method="POST" action="{{ route('admin.messages.toggle-read', $message) }}">
                @csrf @method('PATCH')
                <button type="submit" class="btn-ghost w-full py-2.5 text-sm"><x-icon name="mail" class="size-4" /> Marquer comme non lu</button>
            </form>
            <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" data-confirm="Supprimer ce message ?">
                @csrf @method('DELETE')
                <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-full py-2.5 text-sm font-semibold text-red-300 transition hover:bg-red-500/10"><x-icon name="trash" class="size-4" /> Supprimer</button>
            </form>
        </div>
    </div>
</x-layouts.admin>
