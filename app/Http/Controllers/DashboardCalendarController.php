<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\menus;

class DashboardCalendarController extends Controller
{
    public function index()
    {
        $menus = menus::orderBy('sequence', 'asc')->get();
        $data = array(
            'title'     => 'Dashboard Calendar',
            'table'     => 'setting.calendar.dashboard_calendar',

            'menus'     => $menus,
            'modal_add' => 'modal-show',
            'menuSelected'=> 'dashboardcalendar',
        );
        return view('layouts.index2', $data);
    }
}
