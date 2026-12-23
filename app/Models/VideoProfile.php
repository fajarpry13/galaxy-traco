<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoProfile extends Model
{
 
    protected $fillable = [
        'url_video',
        'video_file',
    ];
}
