<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'photo', 'taken_at', 'sort_order'];

    protected $casts = ['taken_at' => 'date'];

    public function photoUrl(): ?string
    {
        if (! $this->photo) {
            return null;
        }

        return \Illuminate\Support\Str::startsWith($this->photo, ['http://', 'https://'])
            ? $this->photo
            : Storage::url($this->photo);
    }
}
