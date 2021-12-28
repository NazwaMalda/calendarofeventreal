<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\menus;

class SettingController extends Controller
{
    public function __construct(){
        $this->middleware('auth');
    }

    public function index(request $request){
        $menus = menus::orderBy('sequence', 'asc')->where('status',1)->get();
        $menuSelected="settings";
        return view('setting')->with(compact('menus','menuSelected'));
    }    
}
