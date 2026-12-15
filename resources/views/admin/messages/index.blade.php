<x-layouts.admin title="Messages" :subtitle="$unreadCount.' message(s) non lu(s)'">
    <form method="GET" action="{{ route('admin.messages.index') }}" class="mb-6 flex flex-wrap gap-3" data-auto-submit>
        <div class="relative">
            <x-icon name="search" class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-beige-300/50" />
            <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Nom, e-mail, sujet…" class="admin-input w-72 pl-10" aria-label="Rechercher">
        </div>
        <select name="filtre" class="admin-input w-auto" aria-label="Filtre">
            <option value="">Tous les messages</option>
            <option value="non-lus" @selected(($filters['filtre'] ?? null) === 'non-lus')>Non lus</option>
            <option value="lus" @selected(($filters['filtre'] ?? null) === 'lus')>Lus</option>
        </select>
        <button type="submit" class="btn-ghost px-4 py-2 text-sm"><x-icon name="filter" class="size-4" /> Filtrer</button>
    </form>

    <div class="admin-card divide-y divide-white/5 overflow-hidden">
        @forelse ($messages as $message)
            <div @class(['flex flex-col gap-3 p-5 transition hover:bg-white/2 sm:flex-row sm:items-center', 'bg-gold-500/[0.03]' => ! $message->isRead()])>
                <a href="{{ route('admin.messages.show', $message) }}" class="flex min-w-0 flex-1 items-start gap-4">
                    <span class="relative grid size-11 shrink-0 place-items-center rounded-full bg-forest-800 font-bold text-gold-400">
                        {{ mb_strtoupper(mb_substr($message->name, 0, 1)) }}
                        @unless ($message->isRead())<span class="absolute -top-0.5 -right-0.5 size-3 rounded-full border-2 border-forest-900 bg-gold-500"></span>@endunless
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="flex flex-wrap items-center gap-x-3"><span @class(['text-sm', 'font-bold text-beige-50' => ! $message->isRead(), 'font-medium text-beige-200' => $message->isRead()])>{{ $message->name }}</span><span class="text-xs text-beige-300/50">{{ $message->email }}</span></span>
                        <span class="mt-0.5 block truncate text-sm font-semibold text-beige-100">{{ $message->subject }}</span>
                        <span class="block truncate text-xs text-beige-300/60">{{ Str::limit($message->message, 140) }}</span>
                    </span>
                </a>
                <div class="flex shrink-0 items-center gap-2 pl-15 sm:pl-0">
                    <span class="mr-2 text-xs text-beige-300/50">{{ $message->created_at->diffForHumans() }}</span>
                    <form method="POST" action="{{ route('admin.messages.toggle-read', $message) }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="grid size-8 place-items-center rounded-lg text-beige-300 ring-1 ring-white/10 transition hover:text-gold-400" title="{{ $message->isRead() ? 'Marquer comme non lu' : 'Marquer comme lu' }}"><x-icon :name="$message->isRead() ? 'mail' : 'check'" class="size-4" /></button>
                    </form>
                    <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" data-confirm="Supprimer ce message ?">
                        @csrf @method('DELETE')
                        <button type="submit" class="grid size-8 place-items-center rounded-lg text-red-300 ring-1 ring-white/10 transition hover:bg-red-500 hover:text-white" title="Supprimer"><x-icon name="trash" class="size-4" /></button>
                    </form>
                </div>
            </div>
        @empty
            <x-admin.empty title="Aucun message" icon="inbox">Les messages envoyés depuis la page contact apparaîtront ici.</x-admin.empty>
        @endforelse
        @if ($messages->hasPages())<div class="p-4">{{ $messages->links() }}</div>@endif
    </div>
</x-layouts.admin>
