<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class folders extends Model
{
    // use HasFactory;
    protected $table = 'folders';
    protected $fillable = [
        'name',
        'path',
        'descriptions',
        'type',
        'rule',
        'user_updated',
        'ip_updated',
        'created_by',
        'updated_by'
    ];
}
