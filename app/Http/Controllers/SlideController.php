<?php

namespace App\Http\Controllers;

use App\Models\menus;
use App\Models\Slide;
use Illuminate\Http\Request;
use DataTables;
use Illuminate\Support\Facades\Storage;

class SlideController extends Controller
{
    public function index()
    {
        $menus = menus::orderBy('sequence', 'asc')->where('status',1)->get();
        $data = array(
            'title'     => 'Slide Home',
            'table'     => 'setting.slide.table_slide',
            'addroute'  => 'slide.create',
            'size_add'  => 'modal-lg',
            'menus'     => $menus,
            'modal_add' => 'modal-show',
            'menuSelected'=> 'slidehome',
        );
        return view('layouts.index', $data);
    }

    public function create()
    {
        $model = new Slide();
        return view('setting.slide.form_slide', compact('model'));
    }

    public function store(Request $request)
    {
        $data = $this->validate($request, [
            'name'     => 'required',
            'status'   => 'required',
            'sequence' => 'required|numeric',
            'picture'  => 'required'
        ]);
        $path     = $request->file('picture')->store('public/picture');
        $data['picture'] = str_replace('public/picture/', '', $path);
        return Slide::create($data);
    }

    public function edit($id)
    {
        $model = Slide::findOrfail($id);
        return view('setting.slide.form_slide', compact('model'));
    }

    public function update(Request $request, $id)
    {
        $data = $this->validate($request, [
            'name'     => 'required',
            'status'   => 'required',
            'sequence' => 'required|numeric',
            'picture'  => ''
        ]);
        $image = $request->file('picture');
        $model = Slide::findOrfail($id);
        if ($request->hasFile('picture')) {
            if ($image != $model->picture) {
                Storage::disk('public')->delete('picture/' . $model->picture);
                $file = $request->file('picture')->store('public/picture');
                $namaFile = str_replace('public/picture/', '', $file);
            } else {
                $namaFile = $model->picture;
            }
        } else {
            $namaFile = $model->picture;
        }
        $data['picture'] = $namaFile;
        $model->update($data);
    }

    public function destroy($id)
    {
        $model = Slide::findOrFail($id);
        $model->delete();
    }

    public function dataTable()
    {
        $model = Slide::query();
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
                    'url_edit'    => route('slide.edit', $model->id),
                    'url_destroy' => route('slide.destroy', $model->id)
                ]);
            })
            ->addColumn('picture', function ($model) {
                return '<img src="' . asset('storage/picture/' . $model->picture) . '" align="center" height="60px" width="80px" />';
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
            ->rawColumns(['action', 'created_at', 'updated_at', 'status', 'picture'])
            ->make(true);
    }
}
