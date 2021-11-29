<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\folders;
use App\Models\files;
use App\Models\menus;

class DirectoryController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */

    public function __construct(){
        $this->middleware('auth');
    }

    public function index(request $request){
        $menuSelected = $request->derectory;
        
        $menus = menus::orderBy('sequence','asc')->get();
        // $mnSelected = menus::where('destination',)
        // $menus = folders::where('menus_id')->orderBy('sequence','asc')->get();
        return view('home')->with(compact('menus'));
    }    
}
