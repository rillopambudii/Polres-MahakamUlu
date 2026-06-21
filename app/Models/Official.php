<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Official extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'position', 'photo', 'sort_order'];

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
