<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Why extends Model
{
    protected $table = 'tbl_why';
    protected $primaryKey = 'id_why';

    protected $fillable = [
        'guid_why',
        'why',
        'desc',
        'icon'
    ];
}
