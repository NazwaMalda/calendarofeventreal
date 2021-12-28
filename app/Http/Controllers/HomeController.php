<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManagerStatic as Image;
use App\Models\menus;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $menus = menus::orderBy('sequence', 'asc')->where('status',1)->get();
        $menuSelected = "";
        return view('home')->with(compact('menus','menuSelected'));
    }

    public function store_change_password(Request $request)
    {
        $this->validate($request, [
            'old_password' => [
                'required', function ($attribute, $value, $fail) {
                    if (!Hash::check($value, \Auth::user()->password)) {
                        $fail('Password Lama tidak sama!');
                    }
                },
            ],
            'new_password'     => 'required|min:3',
            'confirm_password' => 'required|min:1|required_with:new_password|same:new_password'
        ]);
        $data = ['password' => Hash::make($request['confirm_password'])];
        $save_paswd = User::where('email', \Auth::user()->email);
        $save_paswd->update($data);
        \Auth::logout();
    }

    public function store_change_profile(Request $request)
    {
        $this->validate($request, [
            'name'    => 'required',
            'jabatan' => 'required',
        ]);
        $foto = \Auth::user()->foto;
        $cek  = $request->file('foto');

        if ($cek) {
            if ($foto != "") {
                Storage::disk('public')->delete('foto/' . $foto);
            }
            $extensi  = $request->file('foto')->getClientOriginalExtension();
            $namafile = \Auth::user()->name . time() . '.' . $extensi;
            $image_resize = Image::make($cek->getRealPath());
            $image_resize->resize(300, 300);
            $image_resize->save(public_path('storage/foto/' . $namafile));

            // * Membuat resize image sesuai aspec ratio
            // $image_resize = Image::make($cek)->resize(300, 300, function($constraint) {
            //     $constraint->aspectRatio();
            // });
            // $image_resize->save(public_path('storage/foto/' .$namafile));

            // * Membuat upload spesifik disk
            // Storage::disk('foto')->put($namafile,  File::get($cek));

        } else {
            $namafile = $foto;
        }
        $data = [
            'name'    => $request['name'],
            'jabatan' => $request['jabatan'],
            'foto'    => $namafile
        ];
        $save_paswd = User::where('email', \Auth::user()->email);
        $save_paswd->update($data);
    }
}
