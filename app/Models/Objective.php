<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Tags\HasTags;

class Objective extends Model
{
    use HasTags;

    protected $table = 'tbl_objective';
    protected $primaryKey = 'id_objective';

    protected $fillable = [
        'guid_objective',
        'content',
    ];
}
