<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Workflow extends Model
{
    protected $fillable = [
        'image'
    ];

    protected $casts = [
        'image' => 'array',
    ];

    public function imageUrl(): string
    {
        $locale = app()->getLocale();
        $path = ($this->image[$locale] ?? null) ?: ($this->image['en'] ?? null);

        return $path
            ? Storage::disk('public')->url($path)
            : asset("assets/images/{$locale}/workflow.png");
    }
}
