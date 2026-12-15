<?php

namespace App\Http\Requests\Site;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'full_name' => trim((string) $this->input('full_name')),
            'email' => strtolower(trim((string) $this->input('email'))),
            'phone' => trim((string) $this->input('phone')),
        ]);
    }

    public function rules(): array
    {
        $config = config('restaurant.reservation');

        return [
            'reservation_date' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:today',
                'before_or_equal:'.today()->addDays($config['max_days_ahead'])->toDateString(),
            ],
            'reservation_time' => ['required', Rule::in(Arr::flatten($config['time_slots']))],
            'guests' => ['required', 'integer', 'min:'.$config['min_guests'], 'max:'.$config['max_guests']],
            'full_name' => ['required', 'string', 'min:3', 'max:120'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9\s\-().]{8,30}$/'],
            'email' => ['required', 'string', 'email:rfc', 'max:150'],
            'special_requests' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->hasAny(['reservation_date', 'reservation_time'])) {
                    return;
                }

                $slot = Carbon::createFromFormat('Y-m-d H:i', $this->input('reservation_date').' '.$this->input('reservation_time'));

                if ($slot->lessThan(now()->addHour())) {
                    $validator->errors()->add('reservation_time', 'Ce créneau est déjà passé ou trop proche. Merci de choisir un horaire au moins une heure à l\'avance.');
                }
            },
        ];
    }

    public function attributes(): array
    {
        return [
            'reservation_date' => 'date',
            'reservation_time' => 'heure',
            'guests' => 'nombre de convives',
            'full_name' => 'nom complet',
            'phone' => 'téléphone',
            'email' => 'adresse e-mail',
            'special_requests' => 'demandes spéciales',
        ];
    }

    public function messages(): array
    {
        return [
            'reservation_date.after_or_equal' => 'La date de réservation ne peut pas être dans le passé.',
            'reservation_date.before_or_equal' => 'Les réservations sont ouvertes jusqu\'à :date.',
            'reservation_time.in' => 'Merci de sélectionner un créneau proposé.',
            'phone.regex' => 'Le numéro de téléphone n\'est pas valide.',
        ];
    }
}
