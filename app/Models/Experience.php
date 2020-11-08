<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Tags\HasTags;

class Experience extends Model
{
    use HasTags;

    protected $table = 'tbl_experience';
    protected $primaryKey = 'id_experience';

    protected $fillable = [
        'guid_experience',
        'title',
        'subtitle',
        'content',
        'thumbnail',
        'image',
        'slug',
    ];
}
