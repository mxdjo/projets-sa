<?php

namespace App\Http\Requests;

use App\Services\Photos;
use App\Support\Categories;
use App\Support\Whatsapp;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Un contributeur saisit photo, nom, catégorie, prix et quantité.
 * L'administrateur peut en plus fixer un numéro WhatsApp propre à l'article.
 */
class ArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function estAdmin(): bool
    {
        return (bool) $this->user()?->estAdmin();
    }

    protected function prepareForValidation(): void
    {
        if ($this->estAdmin()) {
            $this->merge(['whatsapp' => Whatsapp::normaliser($this->input('whatsapp')) ?: null]);
        }
    }

    public function rules(): array
    {
        $creation = $this->route('article') === null;

        return [
            'nom' => ['required', 'string', 'max:120'],
            'categorie' => ['required', Rule::in(Categories::noms())],
            'prix' => ['required', 'integer', 'min:1', 'max:100000000'],
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'photo' => [$creation ? 'required' : 'nullable', 'image', 'max:10240'],
            'rotation' => ['nullable', 'integer', Rule::in(Photos::ROTATIONS)],
        ] + ($this->estAdmin() ? [
            'whatsapp' => ['nullable', 'digits_between:8,15'],
        ] : []);
    }

    public function attributes(): array
    {
        return [
            'nom' => 'nom', 'categorie' => 'catégorie', 'prix' => 'prix',
            'stock' => 'quantité disponible', 'whatsapp' => 'numéro WhatsApp', 'photo' => 'photo',
        ];
    }
}
