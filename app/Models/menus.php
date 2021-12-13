<?php

namespace App\Models;

use App\Models\Traits\CreateBy;
use Illuminate\Database\Eloquent\Model;

class menus extends Model
{
    use CreateBy;
    protected $table = 'menus';
    protected $fillable = [
        'name',
        'destination',
        'sequence',
        'icon',
        'rule',
        'status',
        'created_by',
        'updated_by'
    ];
}
