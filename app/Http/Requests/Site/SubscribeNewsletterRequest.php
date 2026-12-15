<?php

namespace App\Http\Requests\Site;

use Illuminate\Foundation\Http\FormRequest;

class SubscribeNewsletterRequest extends FormRequest
{
    protected $errorBag = 'newsletter';

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['email' => strtolower(trim((string) $this->input('email')))]);
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email:rfc', 'max:150', 'unique:newsletter_subscribers,email'],
        ];
    }

    public function attributes(): array
    {
        return ['email' => 'adresse e-mail'];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'Cette adresse est déjà inscrite à notre newsletter.',
        ];
    }

    protected function getRedirectUrl(): string
    {
        return parent::getRedirectUrl().'#newsletter';
    }
}
