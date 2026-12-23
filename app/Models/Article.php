<?php

namespace App\Models;

use App\ArticleStatus;
use Attribute;
use Illuminate\Database\Eloquent\Model;
use Spatie\Sluggable\SlugOptions;
use Spatie\Translatable\HasTranslations;
use Spatie\Sluggable\HasTranslatableSlug;
use Illuminate\Support\Str;
class Article extends Model
{
    use HasTranslations;
    use HasTranslatableSlug;

    public array $translatable = [
        'title',
        'description',
        'slug',
        'status',
    ];

    protected $fillable = [
        'title',
        'description',
        'image',
        'slug',
        'status',
    ];

    protected $casts = [
       
    ];

    public function getSlugOptions(): SlugOptions
{

    $titles = array_filter($this->getTranslations('title'));
    $slugs  = array_filter($this->getTranslations('slug'));

    $locales = array_values(array_diff(array_keys($titles), array_keys($slugs)));

         $options = SlugOptions::createWithLocales($locales ?: ['en'])
        ->generateSlugsFrom(function (Article $article, string $locale) {
            $candidates = $locale === 'zh'
                ? [
                    $article->getTranslation('title', 'en', false),
                    $article->getTranslation('title', 'id', false),
                ]
                : [
                    $article->getTranslation('title', $locale, false),
                    $article->getTranslation('title', 'en', false),
                ];

            foreach ($candidates as $title) {
                if (Str::slug((string) $title) !== '') {
                    return $title;
                }
            }

            return 'article-' . Str::lower(Str::random(8));
        })
        ->saveSlugsTo('slug');
       if (empty($locales)) {
        $options->doNotGenerateSlugsOnUpdate();
    }

    return $options;
}
    public function scopePublished($query)
    {
        $locale = app()->getLocale();
        $active = ArticleStatus::ACTIVE->value;

        return $query->where(function ($q) use ($locale, $active) {
            $q->where("status->{$locale}", $active);

            if ($locale !== 'en') {
                $q->orWhere(function ($q) use ($active, $locale) {
                    $q->where("status->en", $active)
                        ->where(function ($q) use ($locale) {
                            $q->whereNull("status->{$locale}")
                                ->orWhere("status->{$locale}", '');
                        });
                });
            }
        });
    }
    public function getImageUrlAttribute(): ?string
{
    $img = $this->image;

    if (! $img) {
        return null;
    }

    if (filter_var($img, FILTER_VALIDATE_URL)) {
        return $img;
    }

    if (str_starts_with($img, 'assets/') || str_starts_with($img, 'images/')) {
        return asset($img);
    }

    return asset('storage/' . $img);
}
}
