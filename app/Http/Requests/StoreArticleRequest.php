<?php

namespace App\Http\Requests;

use App\Enums\ArticleStatus;
use App\Models\Article;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Mews\Purifier\Facades\Purifier;

class StoreArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Article::class);
    }

    /**
     * Sanitasi server-side SEBELUM validasi (PRD §7 — jangan percaya editor mentah).
     */
    protected function prepareForValidation(): void
    {
        if ($this->filled('content')) {
            $this->merge(['content' => Purifier::clean($this->input('content'), 'news')]);
        }
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:220', 'alpha_dash', Rule::unique('articles', 'slug')],
            'excerpt' => ['nullable', 'string', 'max:160'],
            'content' => ['required', 'string', 'min:20', function ($attr, $value, $fail) {
                if (trim(strip_tags($value)) === '') {
                    $fail('Isi artikel tidak boleh kosong setelah dibersihkan.');
                }
            }],
            'category_id' => ['required', Rule::exists('categories', 'id')],
            'tags' => ['nullable', 'array'],
            'tags.*' => [Rule::exists('tags', 'id')],
            'featured_image' => [
                Rule::requiredIf(fn () => $this->wantsToPublish()),
                'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:min_width=320',
            ],
            'status' => ['required', Rule::in($this->allowedStatuses())],
            'published_at' => [
                'nullable', 'date',
                Rule::requiredIf(fn () => $this->input('status') === ArticleStatus::Scheduled->value),
                ($this->input('status') === ArticleStatus::Scheduled->value) ? 'after:now' : 'sometimes',
            ],
            'meta_title' => ['nullable', 'string', 'max:60'],
            'meta_description' => ['nullable', 'string', 'max:160'],
        ];
    }

    /**
     * Gerbang anti privilege-escalation (PRD §7): author hanya boleh menyimpan
     * sebagai draft. Status publish/scheduled/approve hanya untuk yang berizin.
     *
     * @return array<int,string>
     */
    protected function allowedStatuses(): array
    {
        if ($this->user()->can('articles.publish')) {
            return [
                ArticleStatus::Draft->value,
                ArticleStatus::Scheduled->value,
                ArticleStatus::Published->value,
                ArticleStatus::PendingReview->value,
            ];
        }

        // Author: hanya draft (submit review lewat aksi terpisah)
        return [ArticleStatus::Draft->value];
    }

    protected function wantsToPublish(): bool
    {
        return in_array($this->input('status'), [
            ArticleStatus::Published->value,
            ArticleStatus::Scheduled->value,
        ], true);
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul artikel wajib diisi.',
            'title.max' => 'Judul maksimal 200 karakter.',
            'slug.unique' => 'Slug sudah dipakai artikel lain, gunakan yang berbeda.',
            'slug.alpha_dash' => 'Slug hanya boleh huruf, angka, dan tanda hubung.',
            'excerpt.max' => 'Ringkasan maksimal 160 karakter.',
            'content.required' => 'Isi artikel wajib diisi.',
            'content.min' => 'Isi artikel terlalu pendek.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'tags.*.exists' => 'Salah satu tag tidak valid.',
            'featured_image.required' => 'Gambar utama wajib diunggah sebelum artikel terbit.',
            'featured_image.image' => 'Berkas harus berupa gambar.',
            'featured_image.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'featured_image.max' => 'Ukuran gambar maksimal 2 MB.',
            'status.in' => 'Anda tidak berhak mengatur status tersebut.',
            'published_at.required' => 'Tanggal tayang wajib diisi untuk artikel terjadwal.',
            'published_at.after' => 'Tanggal tayang harus di masa depan.',
            'meta_title.max' => 'Meta title maksimal 60 karakter.',
            'meta_description.max' => 'Meta description maksimal 160 karakter.',
        ];
    }
}
