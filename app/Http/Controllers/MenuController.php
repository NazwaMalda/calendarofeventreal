<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\menus;
use App\Models\rules;
use DataTables;

class MenuController extends Controller
{
    public function index()
    {
        $menus = menus::orderBy('sequence', 'asc')->where('status',1)->get();
        $data = array(
            'title'     => 'Menu',
            'table'     => 'setting.menu.table_menu',
            'addroute'  => 'menu.create',
            'size_add'  => '',
            'menus'     => $menus,
            'modal_add' => 'modal-show',
            'menuSelected'=> 'menu',
        );
        return view('layouts.index', $data);
    }

    public function create()
    {
        $rules = rules::get();
        $model = new menus();
        $ruleText = "";
        return view('setting.menu.form_menu', compact('model', 'rules','ruleText'));
    }

    public function store(Request $request)
    {
        $data = $this->validate($request, [
            'name'     => 'required',
            'sequence' => 'required|numeric',
            'icon'     => 'required',
            'rule'     => 'required',
            'status'   => 'required'
        ]);
        $name = 'directory' . '?slug=' . $request['name'];
        $data['destination'] = strtolower($name);
        $path = storage_path('app/'.$request['name']);
        if (!file_exists($path)) {
            mkdir($path, 0777, true);
        }
        return menus::create($data);
    }

    public function show($id)
    {
        $model = menus::findOrFail($id);
        return view('setting.show_user', compact('model'));
    }

    public function edit($id)
    {
        $rules = rules::get();
        $model = menus::where('id',$id)->first();
        $ruleOfMenu = explode(",",$model->rule);
        $ruleModel = array();
        for($i = 0; $i < count($ruleOfMenu); $i++){
            $ruleItem = rules::select('name','id')->where('id',$ruleOfMenu[$i])->first();
            array_push($ruleModel,$ruleItem->name);
        }
        $ruleText = implode(",",$ruleModel);
        return view('setting.menu.form_menu', compact('model', 'rules','ruleText'));
    }

    public function update(Request $request, $id)
    {
        $data = $this->validate($request, [
            'name'     => 'required',
            'sequence' => 'required|numeric',
            'icon'     => 'required',
            'rule'     => 'required',
            'status'   => 'required'
        ]);
        $model = menus::findOrfail($id);
        $model->update($data);
    }

    public function destroy($id)
    {
        $model1 = menus::findOrFail($id);
        if ($model1->status != 1) {
            $id = $id;
        } else {
            $id = 0;
        }
        $model = menus::findOrFail($id);
        $model->delete();
    }

    public function dataTable()
    {
        $model = menus::query()->leftJoin('rules', 'menus.rule', '=', 'rules.id')
            ->select('menus.*', 'rules.name as name_rule')->orderBy('sequence');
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
                    'url_edit'    => route('menu.edit', $model->id),
                    'url_destroy' => route('menu.destroy', $model->id)
                ]);
            })
            ->addColumn('icon', function ($model) {
                return '<i class="fas ' . $model->icon . '"></i>';
            })
            ->addColumn('status', function ($model) {
                if ($model->status == 1) {
                    return '<span class="badge bg-green">Active</span>';
                } else {
                    return '<span class="badge bg-danger">Not Active</span>';
                }
            })
            ->addColumn('created_at', function ($model) {
                return date('d M Y H:m', strtotime($model->created_at));
            })
            ->addColumn('updated_at', function ($model) {
                return date('d M Y H:m', strtotime($model->updated_at));
            })
            ->addIndexColumn()
            ->rawColumns(['action', 'status', 'icon', 'created_at', 'updated_at'])
            ->make(true);
    }
}
