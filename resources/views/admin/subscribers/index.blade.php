<x-layouts.admin title="Newsletter" :subtitle="$subscribers->total().' abonné(s) au cercle Royal'">
    <div class="mb-6 flex justify-end">
        <a href="{{ route('admin.subscribers.export') }}" class="btn-gold px-5 py-2.5 text-sm"><x-icon name="download" class="size-4" /> Exporter en CSV</a>
    </div>
    <div class="admin-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="admin-table w-full">
                <thead><tr><th>E-mail</th><th>Inscription</th><th class="text-right">Actions</th></tr></thead>
                <tbody>
                    @forelse ($subscribers as $subscriber)
                        <tr>
                            <td class="font-medium text-beige-50">{{ $subscriber->email }}</td>
                            <td>{{ $subscriber->created_at->translatedFormat('d M Y à H:i') }}</td>
                            <td class="text-right">
                                <form method="POST" action="{{ route('admin.subscribers.destroy', $subscriber) }}" data-confirm="Désinscrire {{ $subscriber->email }} ?" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="grid size-8 place-items-center rounded-lg text-red-300 ring-1 ring-white/10 transition hover:bg-red-500 hover:text-white" title="Désinscrire"><x-icon name="trash" class="size-4" /></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <x-admin.empty title="Aucun abonné" icon="newspaper" colspan="3">Les inscriptions du pied de page apparaîtront ici.</x-admin.empty>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($subscribers->hasPages())<div class="border-t border-white/5 p-4">{{ $subscribers->links() }}</div>@endif
    </div>
</x-layouts.admin>
