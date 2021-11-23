<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use DataTables;

class UserController extends Controller
{
    public function index()
    {
        $data = array('title'     => 'User',
                      'table'     => 'setting.user',
                      'addroute'  => 'user.create',
                      'size_add'  => '',
                      'modal_add' => 'modal-show');
        return view('layouts.index', $data);
    }

    public function create()
    {
        $model = new User();
        return view('setting.form_user', compact('model'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'email'                => 'required|string|email|max:255|unique:users,email',
            'password'             => 'required|min:1',
            'group_id'             => 'required',
            'status'               => 'required',
            'password_confirmation'=> 'required|same:password'
        ]);
        $data = [
            'name'        => $request['name'],
            'email'       => $request['email'],
            'group_id'    => $request['group_id'],
            'status'      => $request['status'],
            'password'    => Hash::make($request['password'])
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
        $model = User::findOrfail($id);
        return view('setting.form_user', compact('model'));
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'group_id'         => 'required',
            'email'            => 'required|string|email|max:255|unique:users,email,' . $id,
            'password'         => '',
            'password_confirmation' => 'same:password'
        ]);
        $pass  = $request['password'];
        $model = User::findOrfail($id);
        if($pass != ''){
        $data = [
            'name'        => $request['name'],
            'group_id'    => $request['group_id'],
            'email'       => $request['email'],
            'status'      => $request['status'],
            'password'    => Hash::make($request['password'])
            ];
        }else{
        $data = [
            'name'        => $request['name'],
            'group_id'    => $request['group_id'],
            'status'      => $request['status'],
            'email'       => $request['email']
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
        $model = User::query()->leftJoin('groups', 'users.group_id', '=', 'groups.id')
                              ->select('users.*','groups.name as name_group')->latest();
        User::latest();
        return DataTables::of($model)
            ->addColumn('action', function ($model){
                if($model->karyawan_id == 0){
                    $name = $model->name;
                }else{
                    $name = $model->nama_karyawan;
                }
                return view('layouts._action', [
                    'model'       => $model,
                    'show'        => $name,
                    'modal_size'  => '',
                    'modal_edit'  => 'modal-show',
                    'edit_size'   => '',
                    'url_show'    => route('user.show', $model->id),
                    'url_edit'    => route('user.edit', $model->id),
                    'url_destroy' => route('user.destroy', $model->id)
                ]);
            })
            ->addColumn('status', function ($model) { 
            if($model->status == 1){ 
                return '<span class="badge bg-green">Active</span>';
            }else{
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
            ->rawColumns(['action','status','name','created_at','updated_at'])
            ->make(true);
    }
}
