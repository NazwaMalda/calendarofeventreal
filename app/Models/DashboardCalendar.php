<?php

namespace App\Models;

use App\Models\Traits\CreateBy;
use Illuminate\Database\Eloquent\Model;

class DashboardCalendar extends Model
{
    use CreateBy;
    protected $fillable = [
        'customer',
        'status',
        'skema',
        'asesor',
        'tuk',
        'start_date',
        'end_date',
        'plan',
        'actual',
        'created_by',
        'updated_by'
    ];
}
