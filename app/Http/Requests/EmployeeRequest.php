<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'department_id' => ['required', 'integer', 'exists:departments,id'],
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('employees')->ignore($this->route('employee'))],
            'fonction' => ['required', 'string', 'max:255'],
            'salaire' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'date_embauche' => ['required', 'date', 'before_or_equal:today'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'department_id.required' => 'Le département est obligatoire.',
            'department_id.integer' => 'Le département sélectionné est invalide.',
            'department_id.exists' => 'Le département sélectionné est invalide.',
            'nom.required' => 'Le nom est obligatoire.',
            'nom.string' => 'Le nom doit être un texte.',
            'nom.max' => 'Le nom ne doit pas dépasser 255 caractères.',
            'prenom.required' => 'Le prénom est obligatoire.',
            'prenom.string' => 'Le prénom doit être un texte.',
            'prenom.max' => 'Le prénom ne doit pas dépasser 255 caractères.',
            'email.required' => 'L’adresse e-mail est obligatoire.',
            'email.email' => 'L’adresse e-mail doit être valide.',
            'email.max' => 'L’adresse e-mail ne doit pas dépasser 255 caractères.',
            'email.unique' => 'Cette adresse e-mail est déjà utilisée.',
            'fonction.required' => 'La fonction est obligatoire.',
            'fonction.string' => 'La fonction doit être un texte.',
            'fonction.max' => 'La fonction ne doit pas dépasser 255 caractères.',
            'salaire.required' => 'Le salaire est obligatoire.',
            'salaire.numeric' => 'Le salaire doit être un nombre.',
            'salaire.min' => 'Le salaire ne peut pas être négatif.',
            'salaire.max' => 'Le salaire indiqué est trop élevé.',
            'date_embauche.required' => 'La date d’embauche est obligatoire.',
            'date_embauche.date' => 'La date d’embauche doit être une date valide.',
            'date_embauche.before_or_equal' => 'La date d’embauche ne peut pas être future.',
            'photo.image' => 'Le fichier doit être une image.',
            'photo.mimes' => 'La photo doit être au format JPG, PNG ou WEBP.',
            'photo.max' => 'La photo ne doit pas dépasser 2 Mo.',
        ];
    }
}
