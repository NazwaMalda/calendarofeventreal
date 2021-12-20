<?php

namespace App\Models;

use App\Models\Traits\CreateBy;
use Illuminate\Database\Eloquent\Model;

class rules extends Model
{
    use CreateBy;
    protected $table = 'rules';
    protected $fillable = [
        'name',
        'created_by',
        'updated_by'
    ];
}
