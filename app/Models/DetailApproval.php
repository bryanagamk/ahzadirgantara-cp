<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailApproval extends Model
{
    protected $table = 'tbl_detail_approval';
    protected $primaryKey = 'id_detail_approval';

    protected $fillable = [
        'guid_detail_approval',
        'id_approval',
        'image',
        'index',
    ];
}
