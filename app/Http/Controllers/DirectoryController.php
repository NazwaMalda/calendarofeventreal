<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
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
        $menuSelected = $request->slug;
        $menus = menus::orderBy('sequence','asc')->get();
        $path = storage_path('app/'.$menuSelected);
        $breadcums = explode("app/",$path)[1];
        $breadcum = str_replace("/"," > ",$breadcums);
        $scanFile = array_diff(scandir($path),array('.','..','.gitignore'));
 
        
        // $mnSelected = menus::where('destination',)
        // $menus = folders::where('menus_id')->orderBy('sequence','asc')->get();
        return view('directory')->with(compact('menus','menuSelected','breadcum','scanFile'));
    }    
}
