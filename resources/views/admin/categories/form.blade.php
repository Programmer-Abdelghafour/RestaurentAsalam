@php $editing = $category->exists; @endphp
<x-layouts.admin :title="$editing ? 'Modifier la catégorie' : 'Nouvelle catégorie'" :subtitle="$editing ? $category->name : 'Ajoutez une rubrique à la carte.'">
    <a href="{{ route('admin.categories.index') }}" class="mb-6 inline-flex items-center gap-2 text-sm text-beige-300/70 hover:text-gold-400"><x-icon name="arrow-left" class="size-4" /> Retour aux catégories</a>

    <form method="POST" action="{{ $editing ? route('admin.categories.update', $category) : route('admin.categories.store') }}" class="admin-card max-w-2xl space-y-5 p-6 sm:p-8" novalidate>
        @csrf
        @if ($editing) @method('PUT') @endif
        <x-admin.field name="name" label="Nom" :value="$category->name" required maxlength="100" placeholder="Ex. Spécialités marocaines" />
        <x-admin.field name="description" label="Description" type="textarea" :value="$category->description" rows="3" maxlength="255" placeholder="Courte description affichée sur le site" />
        <x-admin.field name="position" label="Ordre d'affichage" type="number" :value="$category->position ?? 0" min="0" max="999" hint="Les catégories sont triées par ordre croissant." class="max-w-48" />
        <x-admin.toggle name="is_active" label="Visible sur le site" description="Décochez pour masquer cette catégorie et ses plats du menu public." :checked="$category->is_active" />
        <div class="flex flex-wrap gap-3 border-t border-white/5 pt-5">
            <button type="submit" class="btn-gold px-6 py-2.5 text-sm" data-loading-text="Enregistrement…"><x-icon name="check" class="size-4" /> {{ $editing ? 'Enregistrer' : 'Créer la catégorie' }}</button>
            <a href="{{ route('admin.categories.index') }}" class="btn-ghost px-6 py-2.5 text-sm">Annuler</a>
        </div>
    </form>
</x-layouts.admin>
