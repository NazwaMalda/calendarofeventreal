<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\menus;
use App\Models\rules;
use DataTables;

class RuleController extends Controller
{
    public function index()
    {
        $menus = menus::orderBy('sequence', 'asc')->where('status',1)->get();
        $data = array(
            'title'     => 'Rule',
            'table'     => 'setting.rule.table_rule',
            'addroute'  => 'rule.create',
            'size_add'  => '',
            'menus'     => $menus,
            'modal_add' => 'modal-show',
            'menuSelected'=> 'rule',
        );
        return view('layouts.index', $data);
    }

    public function create()
    {
        $model = new rules();
        return view('setting.rule.form_rule', compact('model'));
    }

    public function store(Request $request)
    {
        $data = $this->validate($request, [
            'name'     => 'required'
        ]);
        return rules::create($data);
    }

    public function edit($id)
    {
        $model = rules::findOrfail($id);
        return view('setting.rule.form_rule', compact('model'));
    }

    public function update(Request $request, $id)
    {
        $data = $this->validate($request, [
            'name'     => 'required'
        ]);
        $model = rules::findOrfail($id);
        $model->update($data);
    }

    public function destroy($id)
    {
        $model = rules::findOrFail($id);
        $model->delete();
    }

    public function dataTable()
    {
        $model = rules::query();
        return DataTables::of($model)
            ->addColumn('action', function ($model) {
                if ($model->karyawan_id == 0) {
                    $name = $model->name;
                } else {
                    $name = $model->nama_karyawan;
                }
                return view('layouts._action', [
                    'model'       => $model,
                    'show'        => $name,
                    'modal_size'  => '',
                    'modal_edit'  => 'modal-show',
                    'edit_size'   => '',
                    'url_edit'    => route('rule.edit', $model->id),
                    'url_destroy' => route('rule.destroy', $model->id)
                ]);
            })
            ->addColumn('created_at', function ($model) {
                return date('d M Y H:m', strtotime($model->created_at));
            })
            ->addColumn('updated_at', function ($model) {
                return date('d M Y H:m', strtotime($model->updated_at));
            })
            ->addIndexColumn()
            ->rawColumns(['action', 'created_at', 'updated_at'])
            ->make(true);
    }
}
