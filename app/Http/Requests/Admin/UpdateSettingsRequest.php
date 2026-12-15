<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('access-admin') ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'tagline' => ['required', 'string', 'max:150'],
            'about' => ['required', 'string', 'max:2000'],
            'phone' => ['required', 'string', 'max:30'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:150'],
            'address' => ['required', 'string', 'max:200'],
            'city' => ['required', 'string', 'max:100'],
            'hours_weekdays' => ['required', 'string', 'max:100'],
            'hours_weekend' => ['required', 'string', 'max:100'],
            'closed_note' => ['nullable', 'string', 'max:100'],
            'map_query' => ['required', 'string', 'max:200'],
            'instagram' => ['nullable', 'url', 'max:255'],
            'facebook' => ['nullable', 'url', 'max:255'],
            'tiktok' => ['nullable', 'url', 'max:255'],
            'tripadvisor' => ['nullable', 'url', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nom du restaurant',
            'tagline' => 'slogan',
            'about' => 'présentation',
            'phone' => 'téléphone',
            'address' => 'adresse',
            'city' => 'ville',
            'hours_weekdays' => 'horaires (lun–jeu)',
            'hours_weekend' => 'horaires (ven–dim)',
            'map_query' => 'adresse Google Maps',
        ];
    }
}
