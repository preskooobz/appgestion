<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCVRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
            'about' => ['nullable', 'string', 'max:2000'],
            'theme' => ['required', 'string', 'in:default,elegant,modern,creative,minimal'],

            'experiences.*.company' => ['nullable', 'string', 'max:255'],
            'experiences.*.position' => ['nullable', 'string', 'max:255'],
            'experiences.*.start_date' => ['nullable', 'date', 'before_or_equal:today'],
            'experiences.*.end_date' => ['nullable', 'date'],
            'experiences.*.description' => ['nullable', 'string', 'max:1000'],

            'education.*.school' => ['nullable', 'string', 'max:255'],
            'education.*.degree' => ['nullable', 'string', 'max:255'],
            'education.*.field' => ['nullable', 'string', 'max:255'],
            'education.*.start_date' => ['nullable', 'date', 'before_or_equal:today'],
            'education.*.end_date' => ['nullable', 'date'],

            'skills.*.name' => ['nullable', 'string', 'max:100'],
            'skills.*.level' => ['nullable', 'integer', 'min:0', 'max:100'],
            'skills.*.category' => ['nullable', 'string', 'max:100'],

            'social_links.*.platform' => ['nullable', 'string', 'in:linkedin,github,twitter,portfolio'],
            'social_links.*.url' => ['nullable', 'url', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'first_name.required' => 'Le prénom est obligatoire.',
            'last_name.required' => 'Le nom est obligatoire.',
            'email.required' => 'L\'email est obligatoire.',
            'email.email' => 'L\'email doit être une adresse valide.',
            'photo.image' => 'Le fichier doit être une image.',
            'photo.max' => 'La photo ne doit pas dépasser 2 Mo.',
            'theme.required' => 'Le thème est obligatoire.',
            'theme.in' => 'Le thème sélectionné n\'est pas valide.',
        ];
    }

    protected function prepareForValidation()
    {
        // Nettoyer les données avant validation si elles existent
        if ($this->has('first_name')) {
            $this->merge(['first_name' => strip_tags($this->first_name)]);
        }
        if ($this->has('last_name')) {
            $this->merge(['last_name' => strip_tags($this->last_name)]);
        }
        if ($this->has('about')) {
            $this->merge(['about' => strip_tags($this->about)]);
        }
    }
}
