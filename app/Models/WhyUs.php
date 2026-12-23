<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class WhyUs extends Model
{
    use HasTranslations;
    protected $fillable = [
        'title',
        'description',
        'image'
    ];

    public array $translatable = [
        'title',
        'description'
    ];
}
