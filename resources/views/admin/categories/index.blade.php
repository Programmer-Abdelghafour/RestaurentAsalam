<x-layouts.admin title="Catégories" subtitle="Organisez les rubriques de votre carte.">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-beige-300/70">{{ $categories->count() }} catégorie(s) · {{ $categories->sum('dishes_count') }} plat(s)</p>
        <a href="{{ route('admin.categories.create') }}" class="btn-gold px-5 py-2.5 text-sm"><x-icon name="plus" class="size-4" /> Nouvelle catégorie</a>
    </div>

    <div class="admin-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="admin-table w-full">
                <thead><tr><th class="w-16">Ordre</th><th>Catégorie</th><th>Plats</th><th>Statut</th><th class="text-right">Actions</th></tr></thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td class="font-mono text-beige-300/60">{{ $category->position }}</td>
                            <td>
                                <div class="flex items-center gap-3">
                                    <span class="grid size-10 place-items-center rounded-xl bg-gold-500/10 text-gold-400"><x-icon :name="config('restaurant.category_icons.'.$category->slug, 'utensils')" class="size-5" /></span>
                                    <div class="!whitespace-normal">
                                        <p class="font-semibold text-beige-50">{{ $category->name }}</p>
                                        <p class="max-w-md truncate text-xs text-beige-300/50">{{ $category->description ?: '—' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td><a href="{{ route('admin.dishes.index', ['categorie' => $category->id]) }}" class="font-semibold text-gold-400 hover:underline">{{ $category->dishes_count }}</a></td>
                            <td>
                                @if ($category->is_active)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/10 px-2.5 py-1 text-xs font-semibold text-emerald-400 ring-1 ring-emerald-500/30">Visible</span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-zinc-500/10 px-2.5 py-1 text-xs font-semibold text-zinc-400 ring-1 ring-zinc-500/30">Masquée</span>
                                @endif
                            </td>
                            <td class="text-right">
                                <div class="inline-flex gap-1.5">
                                    <a href="{{ route('admin.dishes.create', ['categorie' => $category->id]) }}" class="grid size-8 place-items-center rounded-lg text-beige-300 ring-1 ring-white/10 transition hover:text-gold-400" title="Ajouter un plat"><x-icon name="plus" class="size-4" /></a>
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="grid size-8 place-items-center rounded-lg text-beige-300 ring-1 ring-white/10 transition hover:text-gold-400" title="Modifier"><x-icon name="pencil" class="size-4" /></a>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" data-confirm="Supprimer la catégorie « {{ $category->name }} » ?">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="grid size-8 place-items-center rounded-lg text-red-300 ring-1 ring-white/10 transition hover:bg-red-500 hover:text-white" title="Supprimer"><x-icon name="trash" class="size-4" /></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <x-admin.empty title="Aucune catégorie" icon="layers" colspan="5">Créez votre première catégorie pour commencer.</x-admin.empty>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.admin>
