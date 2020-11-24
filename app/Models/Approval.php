<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Approval extends Model
{
    protected $table = 'tbl_approval';
    protected $primaryKey = 'id_approval';

    protected $fillable = [
        'guid_approval',
        'name',
        'file',
    ];

    public function detail()
    {
        return $this->hasMany('App\Models\DetailApproval', 'id_approval', 'id_approval');
    }
}
