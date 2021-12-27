<?php

namespace App\Http\Controllers;

use App\Models\DashboardCalendar;
use Illuminate\Http\Request;
use App\Models\menus;
use DataTables;
use DB;

class DashboardCalendarController extends Controller
{
    public function index()
    {
        $menus = menus::orderBy('sequence', 'asc')->get();
        $data = array(
            'title'     => 'Dashboard Calendar',
            'table'     => 'setting.calendar.table_calendar',
            'addroute'  => 'calendar.create',
            'size_add'  => '',
            'menus'     => $menus,
            'modal_add' => 'modal-show',
            'menuSelected' => 'dashboardcalendar'
        );
        return view('layouts.index', $data);
    }

    public function create()
    {
        $model = new DashboardCalendar();
        return view('setting.calendar.form_calendar', compact('model'));
    }

    public function store(Request $request)
    {
        $data = $this->validate($request, [
            'customer'   => 'required',
            'status'     => 'required',
            'skema'      => 'required',
            'asesor'     => 'required',
            'tuk'        => 'required',
            'start_date' => 'required',
            'end_date'   => 'required',
            'plan'       => 'required|numeric',
            'actual'     => 'required|numeric'
        ]);
        $data['start_date'] = date('Y-m-d', strtotime($request->start_date));
        $data['end_date'] = date('Y-m-d', strtotime($request->end_date));
        return DashboardCalendar::create($data);
    }

    public function show($id)
    {
        $model = DashboardCalendar::findOrFail($id);
        return view('setting.show_user', compact('model'));
    }

    public function edit($id)
    {
        $model = DashboardCalendar::findOrfail($id);
        return view('setting.calendar.form_calendar', compact('model'));
    }

    public function update(Request $request, $id)
    {
        $data = $this->validate($request, [
            'customer'   => 'required',
            'status'     => 'required',
            'skema'      => 'required',
            'asesor'     => 'required',
            'tuk'        => 'required',
            'start_date' => 'required',
            'end_date'   => 'required',
            'plan'       => 'required|numeric',
            'actual'     => 'required|numeric'
        ]);
        $model = DashboardCalendar::findOrfail($id);
        $model->update($data);
    }

    public function destroy($id)
    {
        $model1 = DashboardCalendar::findOrFail($id);
        if ($model1->status != 1) {
            $id = $id;
        } else {
            $id = 0;
        }
        $model = DashboardCalendar::findOrFail($id);
        $model->delete();
    }

    public function dataTable()
    {
        $model = DB::table('dashboard_calendars')
            ->whereMonth('start_date', date('m'))
            ->whereYear('start_date', date('Y'))
            ->orderBy('start_date')
            ->get();
        return DataTables::of($model)
            ->addColumn('action', function ($model) {
                return view('layouts._action', [
                    'model'       => $model,
                    'show'        => $model->customer,
                    'modal_size'  => '',
                    'modal_edit'  => 'modal-show',
                    'edit_size'   => '',
                    'url_edit'    => route('calendar.edit', $model->id),
                    'url_destroy' => route('calendar.destroy', $model->id)
                ]);
            })
            ->addColumn('bln', function ($model) {
                return date('m', strtotime($model->start_date));
            })
            ->addColumn('asesor', function ($model) {
                return $model->asesor;
            })
            ->addColumn('date', function ($model) {
                return date('d', strtotime($model->start_date)) . ' - ' . date('d M Y', strtotime($model->end_date));
            })
            ->addColumn('status', function ($model) {
                if ($model->status == '1') {
                    return '<span class="badge bg-green">Done</span>';
                } elseif ($model->status == '2') {
                    return '<span class="badge bg-warning">On Progress</span>';
                } elseif ($model->status == '3') {
                    return '<span class="badge bg-primary">Reschedule</span>';
                } else {
                    return '<span class="badge bg-danger">Cancel</span>';
                }
            })
            ->addIndexColumn()
            ->rawColumns(['action', 'status', 'bln', 'date', 'asesor'])
            ->make(true);
    }
}
