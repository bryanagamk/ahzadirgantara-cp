<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Tags\HasTags;

class VisionMission extends Model
{
    use HasTags;

    protected $table = 'tbl_vms';
    protected $primaryKey = 'id_vms';

    protected $fillable = [
        'guid_vms',
        'type',
        'content',
    ];
}
