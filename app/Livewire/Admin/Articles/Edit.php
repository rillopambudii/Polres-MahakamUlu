<?php

namespace App\Livewire\Admin\Articles;

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Services\ArticleService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Mews\Purifier\Facades\Purifier;

#[Layout('layouts.admin')]
#[Title('Editor Artikel')]
class Edit extends Component
{
    use WithFileUploads;

    public ?Article $article = null;

    // Field form
    public string $title = '';
    public ?string $slug = null;
    public ?string $excerpt = null;
    public string $content = '';
    public ?int $category_id = null;
    /** @var array<int,int> */
    public array $tagIds = [];
    public string $newTags = '';
    public string $status = 'draft';
    public ?string $published_at = null;
    public ?string $meta_title = null;
    public ?string $meta_description = null;

    public $image;            // upload baru (sementara)
    public ?string $existingImage = null;

    /** @var array<int,mixed> Foto tambahan (galeri artikel) yang akan diunggah */
    public array $newPhotos = [];

    public function mount(?Article $article = null): void
    {
        if ($article && $article->exists) {
            $this->authorize('update', $article);
            $this->article = $article;
            $this->fillFromArticle($article);
        } else {
            $this->authorize('create', Article::class);
        }
    }

    protected function fillFromArticle(Article $a): void
    {
        $this->title = $a->title;
        $this->slug = $a->slug;
        $this->excerpt = $a->excerpt;
        $this->content = $a->content;
        $this->category_id = $a->category_id;
        $this->tagIds = $a->tags->pluck('id')->all();
        $this->status = $a->status->value;
        $this->published_at = $a->published_at?->format('Y-m-d\TH:i');
        $this->meta_title = $a->meta_title;
        $this->meta_description = $a->meta_description;
        $this->existingImage = $a->featured_image;
    }

    /** Aturan validasi — sumber kebenaran server-side (PRD §8). */
    protected function rules(): array
    {
        $user = auth()->user();
        $allowed = $user->can('articles.publish')
            ? ['draft', 'pending_review', 'scheduled', 'published']
            : ['draft']; // anti privilege-escalation

        return [
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:220', 'alpha_dash',
                Rule::unique('articles', 'slug')->ignore($this->article?->id)],
            'excerpt' => ['nullable', 'string', 'max:160'],
            'content' => ['required', 'string', 'min:20'],
            'category_id' => ['required', Rule::exists('categories', 'id')],
            'tagIds' => ['array'],
            'tagIds.*' => [Rule::exists('tags', 'id')],
            'status' => ['required', Rule::in($allowed)],
            'published_at' => ['nullable', 'date',
                Rule::requiredIf(fn () => $this->status === 'scheduled'),
                $this->status === 'scheduled' ? 'after:now' : 'sometimes'],
            'image' => [$this->needsImage() ? 'required' : 'nullable',
                'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'meta_title' => ['nullable', 'string', 'max:60'],
            'meta_description' => ['nullable', 'string', 'max:160'],
        ];
    }

    protected function messages(): array
    {
        return [
            'title.required' => 'Judul artikel wajib diisi.',
            'content.required' => 'Isi artikel wajib diisi.',
            'content.min' => 'Isi artikel terlalu pendek.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'status.in' => 'Anda tidak berhak mengatur status tersebut.',
            'published_at.required' => 'Tanggal tayang wajib diisi untuk artikel terjadwal.',
            'published_at.after' => 'Tanggal tayang harus di masa depan.',
            'image.required' => 'Gambar utama wajib diunggah sebelum artikel terbit.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }

    protected function needsImage(): bool
    {
        return in_array($this->status, ['published', 'scheduled'], true)
            && ! $this->existingImage && ! $this->image;
    }

    public function updatedTitle(): void
    {
        if (! $this->article) {
            $this->slug = Str::slug($this->title);
        }
    }

    /** Tambah tag baru dari input teks; dedupe via slug (PRD §6.2). */
    public function addNewTags(): void
    {
        foreach (array_filter(array_map('trim', explode(',', $this->newTags))) as $name) {
            $tag = Tag::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name]);
            if (! in_array($tag->id, $this->tagIds, true)) {
                $this->tagIds[] = $tag->id;
            }
        }
        $this->newTags = '';
    }

    public function save(ArticleService $service)
    {
        $data = $this->validate();

        // Sanitasi konten server-side (PRD §7).
        $data['content'] = Purifier::clean($data['content'], 'news');
        $data['tags'] = $this->tagIds;

        if ($this->image) {
            $data['featured_image'] = $this->processImage();
        }

        if ($this->article) {
            $service->update($this->article, $data, auth()->user());
            session()->flash('status', 'Artikel diperbarui.');
        } else {
            $this->article = $service->store($data, auth()->user());
            session()->flash('status', 'Artikel dibuat.');
        }

        return redirect()->route('admin.articles.index');
    }

    /** Crop 16:9 + konversi WebP + nama UUID (PRD §6.1 / §7). */
    protected function processImage(): string
    {
        $manager = new ImageManager(new GdDriver);
        $img = $manager->read($this->image->getRealPath());
        $img->cover(1280, 720); // rasio 16:9

        $filename = 'articles/'.Str::uuid().'.webp';
        \Illuminate\Support\Facades\Storage::disk('public')
            ->put($filename, (string) $img->toWebp(82));

        return $filename;
    }

    /** Unggah foto tambahan (galeri) ke artikel — hanya setelah artikel tersimpan. */
    public function uploadPhotos(\App\Services\ImageUploadService $images): void
    {
        if (! $this->article) {
            $this->addError('newPhotos', 'Simpan artikel dulu sebelum menambah foto.');

            return;
        }

        $this->authorize('update', $this->article);
        $this->validate(
            ['newPhotos' => ['array'], 'newPhotos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096']],
            ['newPhotos.*.image' => 'Setiap berkas harus gambar.', 'newPhotos.*.max' => 'Maksimal 4 MB per foto.']
        );

        foreach ($this->newPhotos as $file) {
            $path = $images->store($file, 'articles/photos', 1200, 675);
            $this->article->photos()->create(['path' => $path]);
        }

        $this->newPhotos = [];
        session()->flash('status', 'Foto ditambahkan.');
    }

    public function saveCaption(int $id, string $caption): void
    {
        $this->authorize('update', $this->article);
        $this->article->photos()->whereKey($id)->update(['caption' => $caption]);
    }

    public function removePhoto(int $id, \App\Services\ImageUploadService $images): void
    {
        $this->authorize('update', $this->article);
        $photo = $this->article->photos()->findOrFail($id);
        $images->delete($photo->path);
        $photo->delete();
        session()->flash('status', 'Foto dihapus.');
    }

    public function render(): View
    {
        return view('livewire.admin.articles.edit', [
            'categories' => Category::orderBy('name')->get(),
            'allTags' => Tag::orderBy('name')->get(),
            'canPublish' => auth()->user()->can('articles.publish'),
            'photos' => $this->article?->photos()->get() ?? collect(),
        ]);
    }
}
