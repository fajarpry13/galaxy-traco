<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Testimonial extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'name',
        'description',
        'rating',
        'job_title'
    ];

}
