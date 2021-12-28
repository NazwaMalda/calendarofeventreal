<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\menus;

class InputCalendarController extends Controller
{
    public function index()
    {
        $menus = menus::orderBy('sequence', 'asc')->where('status',1)->get();
        $data = array(
            'title'     => 'Input Calendar',
            'table'     => 'setting.calendar.table_calendar',
            'addroute'  => 'input_calendar.create',
            'size_add'  => '',
            'menus'     => $menus,
            'modal_add' => 'modal-show',
            'menuSelected'=> 'inputcalendar',
        );
        return view('layouts.index', $data);
    }
    public function create()
    {
        $value = rules::pluck('name', 'id');
        $model = new menus();
        return view('setting.menu.form_menu', compact('model', 'value'));
    }
}
