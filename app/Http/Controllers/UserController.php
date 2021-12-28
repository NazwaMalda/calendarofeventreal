<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\menus;
use App\Models\rules;
use DataTables;

class UserController extends Controller
{
    public function index()
    {
        $menus = menus::orderBy('sequence', 'asc')->where('status',1)->get();
        $data = array(
            'title'     => 'User',
            'table'     => 'setting.user.table_user',
            'addroute'  => 'user.create',
            'size_add'  => '',
            'menus'     => $menus,
            'modal_add' => 'modal-show',
            'menuSelected'=> 'settinguser',
        );
        return view('layouts.index', $data);
    }

    public function create()
    {
        $value = rules::pluck('name', 'id');
        $model = new User();
        return view('setting.user.form_user', compact('model', 'value'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'rule'                  => 'required',
            'name'                  => 'required',
            'email'                 => 'required|string|email|max:255|unique:users,email',
            'password'              => 'required|min:1',
            'status'                => 'required',
            'jabatan'               => '',
            'password_confirmation' => 'required|same:password'
        ]);
        $data = [
            'name'     => $request['name'],
            'email'    => $request['email'],
            'rule'     => $request['rule'],
            'status'   => $request['status'],
            'password' => Hash::make($request['password'])
        ];
        return User::create($data);
    }

    public function show($id)
    {
        $model = User::findOrFail($id);
        return view('setting.show_user', compact('model'));
    }

    public function edit($id)
    {
        $value = rules::pluck('name', 'id');
        $model = User::findOrfail($id);
        return view('setting.user.form_user', compact('model', 'value'));
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'rule'                  => 'required',
            'name'                  => 'required',
            'jabatan'               => '',
            'email'                 => 'required|string|email|max:255|unique:users,email,' . $id,
            'password'              => '',
            'password_confirmation' => 'same:password'
        ]);
        $pass  = $request['password'];
        $model = User::findOrfail($id);
        if ($pass != '') {
            $data = [
                'name'     => $request['name'],
                'rule'     => $request['rule'],
                'email'    => $request['email'],
                'status'   => $request['status'],
                'jabatan'  => $request['jabatan'],
                'password' => Hash::make($request['password'])
            ];
        } else {
            $data = [
                'name'   => $request['name'],
                'rule'   => $request['rule'],
                'status' => $request['status'],
                'jabatan'  => $request['jabatan'],
                'email'  => $request['email']
            ];
        }
        $model->update($data);
    }

    public function destroy($id)
    {
        $id = 0;
        $model = User::findOrFail($id);
        $model->delete();
    }

    public function dataTable()
    {
        $model = User::query()->leftJoin('rules', 'users.rule', '=', 'rules.id')
            ->select('users.*', 'rules.name as name_rule')->latest();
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
                    'url_edit'    => route('user.edit', $model->id),
                    'url_destroy' => route('user.destroy', $model->id)
                ]);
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
            ->rawColumns(['action', 'status', 'created_at', 'updated_at'])
            ->make(true);
    }
}
