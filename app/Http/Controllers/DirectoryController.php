<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\folders;
use App\Models\files;
use App\Models\menus;
use PDF;

class DirectoryController extends Controller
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

    public function index(request $request){
        $directory = $request->slug;
        $menuSelected = strtolower(explode("/",substr($directory,0,15))[0]);
        $menus = menus::orderBy('sequence','asc')->get();
        $path = storage_path('app/'.$directory);
        $breadcums = explode("app/",$path)[1];
        if(realpath($path)){
            if(is_dir($path)){
                $scanFile = array_diff(scandir($path),array('.','..','.gitignore'));
                return view('directory')->with(compact('menus','menuSelected','breadcums','scanFile'));
            }else{
                return view('file')->with(compact('menus','menuSelected','breadcums'));
            }
        }else{
            $scanFile = [];
        }
        return view('directory')->with(compact('menus','menuSelected','breadcums','scanFile'));
    } 

    public function showfile(request $request){
        $directory = $request->slug;
        $format = explode('.',$directory);
        $filename = storage_path('app/'.$directory);
        if(realpath($filename)){
            switch($format[1]){
                case 'pdf':
                case 'txt':
                    header('Content-type: application/pdf');
                    break;
                case 'doc':
                case 'docx':
                    header('Content-type: application/doc');
                    break;
                case 'ppt':
                case 'pptx':
                    header('Content-type: application/ppt');
                    break;
                case 'xls':
                case 'xlsx':
                    header('Content-type: application/xls');
                    break;
                case 'jpg':
                case 'jpeg':
                case 'png':
                    header('Content-type: application/jpg');
                    break;
            }
            header('Content-Disposition: inline; filename="' . $filename . '"');
                    
                    header('Content-Transfer-Encoding: binary');
                    
                    header('Accept-Ranges: bytes');
                    
                    readfile($filename);
        }
    }

}
