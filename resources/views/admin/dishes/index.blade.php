<x-layouts.admin title="Plats" subtitle="Gérez la carte, les prix et les plats signatures.">
    <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <form method="GET" action="{{ route('admin.dishes.index') }}" class="flex flex-wrap gap-3" data-auto-submit>
            <div class="relative">
                <x-icon name="search" class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-beige-300/50" />
                <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Rechercher un plat…" class="admin-input w-60 pl-10" aria-label="Rechercher un plat">
            </div>
            <select name="categorie" class="admin-input w-auto" aria-label="Catégorie">
                <option value="">Toutes les catégories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(($filters['categorie'] ?? null) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <select name="statut" class="admin-input w-auto" aria-label="Statut">
                <option value="">Tous les statuts</option>
                <option value="disponible" @selected(($filters['statut'] ?? null) === 'disponible')>Disponibles</option>
                <option value="indisponible" @selected(($filters['statut'] ?? null) === 'indisponible')>Indisponibles</option>
                <option value="signature" @selected(($filters['statut'] ?? null) === 'signature')>Signatures</option>
            </select>
            <button type="submit" class="btn-ghost px-4 py-2 text-sm"><x-icon name="filter" class="size-4" /> Filtrer</button>
            @if (array_filter($filters))
                <a href="{{ route('admin.dishes.index') }}" class="inline-flex items-center gap-1 px-2 text-sm text-beige-300/70 hover:text-gold-400"><x-icon name="x" class="size-4" /> Réinitialiser</a>
            @endif
        </form>
        <a href="{{ route('admin.dishes.create') }}" class="btn-gold shrink-0 px-5 py-2.5 text-sm"><x-icon name="plus" class="size-4" /> Ajouter un plat</a>
    </div>

    <div class="admin-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="admin-table w-full">
                <thead><tr><th>Plat</th><th>Catégorie</th><th>Prix</th><th>Disponible</th><th>Signature</th><th class="text-right">Actions</th></tr></thead>
                <tbody>
                    @forelse ($dishes as $dish)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <img src="{{ $dish->image_url }}" alt="" class="size-12 rounded-xl object-cover" loading="lazy">
                                    <div class="min-w-0">
                                        <p class="font-semibold text-beige-50">{{ $dish->name }}</p>
                                        <p class="max-w-xs truncate text-xs text-beige-300/50">{{ $dish->description }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $dish->category?->name }}</td>
                            <td class="font-semibold text-gold-400">{{ $dish->formatted_price }}</td>
                            @foreach (['is_available' => 'disponibilité', 'is_featured' => 'signature'] as $field => $label)
                                <td>
                                    <form method="POST" action="{{ route('admin.dishes.toggle', $dish) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="field" value="{{ $field }}">
                                        <button type="submit" role="switch" aria-checked="{{ $dish->$field ? 'true' : 'false' }}" aria-label="Basculer {{ $label }} de {{ $dish->name }}" @class(['relative h-6 w-11 rounded-full transition', 'bg-gold-500' => $dish->$field, 'bg-white/10' => ! $dish->$field])>
                                            <span @class(['absolute top-1 left-1 size-4 rounded-full bg-beige-50 transition', 'translate-x-5' => $dish->$field])></span>
                                        </button>
                                    </form>
                                </td>
                            @endforeach
                            <td class="text-right">
                                <div class="inline-flex gap-1.5">
                                    <a href="{{ route('admin.dishes.edit', $dish) }}" class="grid size-8 place-items-center rounded-lg text-beige-300 ring-1 ring-white/10 transition hover:text-gold-400" title="Modifier"><x-icon name="pencil" class="size-4" /></a>
                                    <form method="POST" action="{{ route('admin.dishes.destroy', $dish) }}" data-confirm="Supprimer « {{ $dish->name }} » du menu ?">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="grid size-8 place-items-center rounded-lg text-red-300 ring-1 ring-white/10 transition hover:bg-red-500 hover:text-white" title="Supprimer"><x-icon name="trash" class="size-4" /></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <x-admin.empty title="Aucun plat trouvé" icon="utensils" colspan="6">Modifiez les filtres ou ajoutez un nouveau plat.</x-admin.empty>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($dishes->hasPages())<div class="border-t border-white/5 p-4">{{ $dishes->links() }}</div>@endif
    </div>
</x-layouts.admin>
