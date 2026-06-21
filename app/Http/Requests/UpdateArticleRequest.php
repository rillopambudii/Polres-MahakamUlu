<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateArticleRequest extends StoreArticleRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('article'));
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $rules = parent::rules();

        // Slug unik kecuali milik artikel ini sendiri.
        $articleId = $this->route('article')?->id;
        $rules['slug'] = ['nullable', 'string', 'max:220', 'alpha_dash',
            Rule::unique('articles', 'slug')->ignore($articleId)];

        // Saat update, gambar utama opsional (kecuali mau publish & belum ada).
        $rules['featured_image'][0] = 'nullable';

        return $rules;
    }
}
