<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;
class Service extends Model
{
    use SoftDeletes;
    use HasTranslations;
    protected $fillable = [
        'name',
        'description',
        'image',
        'image_icon'
    ];

    public array $translatable = [
        'name',
        'description'
    ];

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }

    public function getImageIconUrlAttribute(): ?string
    {
        return $this->image_icon ? asset('storage/' . $this->image_icon) : null;
    }

}
