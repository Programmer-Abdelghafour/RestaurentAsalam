<x-layouts.admin title="Paramètres" subtitle="Informations affichées sur l'ensemble du site public.">
    <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6" novalidate>
        @csrf @method('PUT')
        @if ($errors->any())
            <div class="flex items-center gap-3 rounded-xl border border-red-400/30 bg-red-500/10 p-4 text-sm text-red-100" role="alert"><x-icon name="alert" class="size-5 text-red-300" /> Merci de corriger les champs indiqués.</div>
        @endif
        <section class="admin-card p-6 sm:p-8">
            <h2 class="flex items-center gap-2 font-display text-lg font-semibold text-beige-50"><x-icon name="crown" class="size-5 text-gold-400" /> Identité</h2>
            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <x-admin.field name="name" label="Nom du restaurant" :value="$values['name']" required maxlength="100" />
                <x-admin.field name="tagline" label="Slogan" :value="$values['tagline']" required maxlength="150" />
                <x-admin.field name="about" label="Présentation (section « Notre histoire »)" type="textarea" :value="$values['about']" required rows="4" maxlength="2000" class="sm:col-span-2" />
            </div>
        </section>
        <section class="admin-card p-6 sm:p-8">
            <h2 class="flex items-center gap-2 font-display text-lg font-semibold text-beige-50"><x-icon name="phone" class="size-5 text-gold-400" /> Coordonnées</h2>
            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <x-admin.field name="phone" label="Téléphone" :value="$values['phone']" required maxlength="30" />
                <x-admin.field name="whatsapp" label="WhatsApp" :value="$values['whatsapp']" maxlength="30" />
                <x-admin.field name="email" label="E-mail" type="email" :value="$values['email']" required maxlength="150" />
                <x-admin.field name="address" label="Adresse" :value="$values['address']" required maxlength="200" />
                <x-admin.field name="city" label="Ville" :value="$values['city']" required maxlength="100" />
                <x-admin.field name="map_query" label="Recherche Google Maps" :value="$values['map_query']" required maxlength="200" hint="Texte utilisé pour la carte de la page contact." />
            </div>
        </section>
        <section class="admin-card p-6 sm:p-8">
            <h2 class="flex items-center gap-2 font-display text-lg font-semibold text-beige-50"><x-icon name="clock" class="size-5 text-gold-400" /> Horaires</h2>
            <div class="mt-5 grid gap-5 sm:grid-cols-3">
                <x-admin.field name="hours_weekdays" label="Lundi – Jeudi" :value="$values['hours_weekdays']" required maxlength="100" />
                <x-admin.field name="hours_weekend" label="Vendredi – Dimanche" :value="$values['hours_weekend']" required maxlength="100" />
                <x-admin.field name="closed_note" label="Mention" :value="$values['closed_note']" maxlength="100" />
            </div>
        </section>
        <section class="admin-card p-6 sm:p-8">
            <h2 class="flex items-center gap-2 font-display text-lg font-semibold text-beige-50"><x-icon name="instagram" class="size-5 text-gold-400" /> Réseaux sociaux</h2>
            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                @foreach (['instagram' => 'Instagram', 'facebook' => 'Facebook', 'tiktok' => 'TikTok', 'tripadvisor' => 'Tripadvisor'] as $key => $label)
                    <x-admin.field :name="$key" :label="$label" type="url" :value="$values[$key]" maxlength="255" placeholder="https://" />
                @endforeach
            </div>
        </section>
        <div class="sticky bottom-4 flex justify-end">
            <button type="submit" class="btn-gold px-8 py-3 text-sm shadow-2xl" data-loading-text="Enregistrement…"><x-icon name="check" class="size-4" /> Enregistrer les paramètres</button>
        </div>
    </form>
</x-layouts.admin>
