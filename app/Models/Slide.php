<?php

namespace App\Models;

use App\Models\Traits\CreateBy;
use Illuminate\Database\Eloquent\Model;

class Slide extends Model
{
    use CreateBy;
    protected $fillable = [
        'name',
        'picture',
        'status',
        'sequence',
        'created_by',
        'updated_by'
    ];
}
