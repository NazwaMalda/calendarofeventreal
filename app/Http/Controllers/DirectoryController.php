<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\folders;
use App\Models\rules;
use App\Models\menus;
use PDF;
use Auth;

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
        $folders = folders::where('path',$directory)->get();
        $nameFolder = array();
        foreach($folders as $itmes){
            array_push($nameFolder,$itmes->name);
        }
        $data = array(
            'menus'=> $menus,
            'menuSelected'=>$menuSelected,
            'directory'=>$directory,
            'addFolder'=>route('directory.create','type=folder&&directory='.$directory),
            'addFile'=>route('directory.create','type=filde&&directory='.$directory),
            'modal_add' => 'modal-show',
        );
        if(realpath($path)){
            if(is_dir($path)){
                $scanFile = array_intersect(scandir($path),$nameFolder);
                $data['scanFile'] = $scanFile;
                return view('directory.directory',$data);
            }else{
                return view('directory.file',$data);
            }
        }else{
            $data['scanFile'] = [];
        }
        return view('directory.directory',$data);
    } 

    public function create(Request $request)
    {
        $model = new folders();
        $type = $request->type;
        $directory = $request->directory;
        $rules = rules::get();
        return view('directory.form_add_folder',compact('model','type','directory','rules'));
    }

    public function store(Request $request)
    {
        $data = $this->validate($request, [
            'name'=> 'required',
            'type'=> 'required',
            'path'=> 'required',
            'rule'=> 'required',
            'descriptions'=>''
        ]);
        $data['user_updated'] = Auth::user()->id;
        $ip = $_SERVER['REMOTE_ADDR'];
        $data['ip_updated'] = $ip;
        if($request->type == 0){
            $destFolder = storage_path('app/'.$request->path.'/'.$request->name);
            if (!file_exists($destFolder)) {
                mkdir($destFolder, 0777, true);
                $isCreate = folders::create($data);
            }
        }
        
        return $isCreate;
    }

    public function edit($id)
    {
        // $model = rules::findOrfail($id);
        // return view('setting.rule.form_rule', compact('model'));
    }

    public function update(Request $request, $id)
    {
        // $data = $this->validate($request, [
        //     'name'     => 'required'
        // ]);
        // $model = rules::findOrfail($id);
        // $model->update($data);
    }

    public function destroy($id)
    {
        // $model = rules::findOrFail($id);
        // $model->delete();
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
