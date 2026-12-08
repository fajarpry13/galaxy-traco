<?php

namespace App\Models;

use App\ArticleStatus;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Spatie\Sluggable\HasTranslatableSlug;
use Spatie\Sluggable\SlugOptions;

class Article extends Model
{
    use HasTranslations;
    use HasTranslatableSlug;

    public array $translatable = [
        'title',
        'description',
        'slug',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug');
    }
    protected $casts = [
        'status' => ArticleStatus::class,
    ];

    protected $fillable = [
        'title',
        'description',
        'image',
        'slug',
        'status',
    ];
}
