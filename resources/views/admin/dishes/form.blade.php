@php $editing = $dish->exists; @endphp
<x-layouts.admin :title="$editing ? 'Modifier le plat' : 'Nouveau plat'" :subtitle="$editing ? $dish->name : 'Ajoutez une création à la carte.'">
    <a href="{{ route('admin.dishes.index') }}" class="mb-6 inline-flex items-center gap-2 text-sm text-beige-300/70 hover:text-gold-400"><x-icon name="arrow-left" class="size-4" /> Retour aux plats</a>

    <form method="POST" action="{{ $editing ? route('admin.dishes.update', $dish) : route('admin.dishes.store') }}" enctype="multipart/form-data" class="grid gap-6 xl:grid-cols-3" novalidate>
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="admin-card space-y-5 p-6 sm:p-8 xl:col-span-2">
            <div class="grid gap-5 sm:grid-cols-2">
                <x-admin.field name="name" label="Nom du plat" :value="$dish->name" required maxlength="150" class="sm:col-span-2" placeholder="Ex. Tajine d'agneau aux pruneaux" />
                <x-admin.field name="category_id" label="Catégorie" type="select" required>
                    <option value="" disabled @selected(! old('category_id', $dish->category_id))>Choisir…</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $dish->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </x-admin.field>
                <x-admin.field name="price" label="Prix (MAD)" type="number" :value="$dish->price" required min="0" max="99999" step="0.01" placeholder="185" />
                <x-admin.field name="description" label="Description" type="textarea" :value="$dish->description" required rows="5" maxlength="1000" class="sm:col-span-2" />
                <x-admin.field name="position" label="Ordre d'affichage" type="number" :value="$dish->position ?? 0" min="0" max="999" />
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-admin.toggle name="is_available" label="Disponible" description="Affiché sur le menu public." :checked="$dish->is_available" />
                <x-admin.toggle name="is_featured" label="Plat signature" description="Mis en avant sur l'accueil avec un badge." :checked="$dish->is_featured" />
            </div>
        </div>

        <div class="space-y-6">
            <div class="admin-card p-6">
                <p class="text-sm font-medium text-beige-100">Photo du plat</p>
                <div class="relative mt-3 aspect-[4/3] overflow-hidden rounded-xl border border-dashed border-white/15 bg-forest-950/60">
                    <img id="dish-preview" src="{{ $editing ? $dish->image_url : '' }}" alt="Aperçu" @class(['absolute inset-0 size-full object-cover', 'hidden' => ! $editing])>
                    @unless ($editing)
                        <div data-image-placeholder class="absolute inset-0 grid place-items-center text-center text-beige-300/50"><div><x-icon name="image" class="mx-auto size-10" /><p class="mt-2 text-xs">Aucune image</p></div></div>
                    @endunless
                </div>
                <label class="mt-4 flex cursor-pointer items-center justify-center gap-2 rounded-xl border border-gold-500/40 px-4 py-2.5 text-sm font-semibold text-gold-400 transition hover:bg-gold-500 hover:text-forest-950">
                    <x-icon name="upload" class="size-4" /> {{ $editing ? 'Remplacer l\'image' : 'Choisir une image' }}
                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="sr-only" data-image-input="#dish-preview">
                </label>
                <p data-image-name class="mt-2 text-center text-xs text-beige-300/50">JPG, PNG ou WebP · 4 Mo max</p>
                @error('image')<p class="mt-2 flex items-center justify-center gap-1 text-xs text-red-300"><x-icon name="alert" class="size-3.5" /> {{ $message }}</p>@enderror
            </div>
            <div class="admin-card flex flex-col gap-3 p-6">
                <button type="submit" class="btn-gold w-full py-3 text-sm" data-loading-text="Enregistrement…"><x-icon name="check" class="size-4" /> {{ $editing ? 'Enregistrer les modifications' : 'Ajouter au menu' }}</button>
                <a href="{{ route('admin.dishes.index') }}" class="btn-ghost w-full py-3 text-sm">Annuler</a>
            </div>
        </div>
    </form>
</x-layouts.admin>
