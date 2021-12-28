<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\folders;
use App\Models\rules;
use App\Models\menus;
use PDF;
use DB;
use Validator;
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
        $menus = menus::orderBy('sequence', 'asc')->where('status',1)->get();
        $path = storage_path('app/'.$directory);
        $folders = folders::where('path',$directory)->where('status',1)->orderBy('name','asc')->get();
        $data = array(
            'menus'=> $menus,
            'menuSelected'=>$menuSelected,
            'directory'=>$directory,
            'addFolder'=>route('directory.create','type=0&&directory='.$directory),
            'addFile'=>route('directory.create','type=1&&directory='.$directory),
            'modal_add' => 'modal-show',
            'folders'=>$folders,
        );
        if(realpath($path)){
            if(is_dir($path)){
                $data['isFile'] = false;
                return view('directory.directory',$data);
            }else{
                $data['isFile'] = true;
                return view('directory.file',$data);
            }
        }
        $data['isFile'] = false;
        return view('directory.directory',$data);
    } 

    public function create(Request $request)
    {
        $model = new folders();
        $type = $request->type;
        $directory = $request->directory;
        $rules = rules::get();
        $ruleText = "";
        $ruleDownloadText = "";
        return view('directory.form_add_folder',compact('model','type','directory','rules','ruleText','ruleDownloadText'));
    }

    public function store(Request $request)
    {
        $rules = array(
            'name'=> 'required',
            'type'=> 'required',
            'path'=> 'required',
            'rule'=> 'required',
            'rule_download'=> 'required',
            'descriptions'=>''
        );
        if($request->type == 1){
            $rules['fileX'] = 'required|max:2048';
        }
        $validation = Validator::make($request->all(),$rules);
        if($validation->passes()){
            if($request->hasFile('fileX') && $request->type == 1){
                $fileX = $request->file('fileX');
                $name = $request->name.'.'.$fileX->getClientOriginalExtension();
            }else{
                $name = $request->name;
            }
            $folders = new folders();
            $folders->name = $name;
            $folders->type = $request->type;
            $folders->path = $request->path;
            $folders->rule = $request->rule;
            $folders->rule_download = $request->rule_download;
            $folders->descriptions = $request->descriptions;
            $folders->user_updated = Auth::user()->id;
            $folders->ip_updated = $_SERVER['REMOTE_ADDR'];
            $folders->status = 1;
            $destFolder = storage_path('app/'.$request->path.'/'.$name);
            if (!file_exists($destFolder)) {
                if($request->type == 0){
                    mkdir($destFolder, 0777, true);
                }else{
                    $fileX->storeAS($request->path,$name);
                }
                $isCreate = $folders->save();
            }
            return $isCreate;
        }
    }

    public function edit($id)
    {
        $model = folders::where('id',$id)->first();
        $type = $model->type;
        $directory = $model->path;
        $rules = rules::get();
        $ruleOpen = explode(",",$model->rule);
        $ruleModel = array();
        for($i = 0; $i < count($ruleOpen); $i++){
            $ruleItem = rules::select('name','id')->where('id',$ruleOpen[$i])->first();
            array_push($ruleModel,$ruleItem->name);
        }
        $ruleText = implode(",",$ruleModel);

        $ruleDownload = explode(",",$model->rule_download);
        $ruleDownloadModel = array();
        if($model->rule_download != null){
            for($i = 0; $i < count($ruleDownload); $i++){
                $ruleItem2 = rules::select('name','id')->where('id',$ruleDownload[$i])->first();
                array_push($ruleDownloadModel,$ruleItem2->name);
            }
        }
        $ruleDownloadText = implode(",",$ruleDownloadModel);
        return view('directory.form_add_folder',compact('model','type','directory','rules','ruleText','ruleDownloadText'));
    }

    public function update(Request $request, $id)
    {
        if($request->edit == 'Rename'){
            $rules = array(
                'name'=>'required',
            );
            $data = [
                'name'=>$request->name,
                'descriptions'=>$request->descriptions,
            ];
        }else if($request->edit == 'Edit Rule'){
            $rules = array(
                'rule'=>'required',
                'rule_download'=>'required'
            );
            $data = [
                'rule'=>$request->rule,
                'rule_download'=>$request->rule_download,
                'descriptions'=>$request->descriptions,
            ];
        }
        $valid = Validator::make($request->all(),$rules);
        if($valid->passes()){
            $model = folders::findOrFail($id);
            if($request->edit == 'Rename'){
                Storage::move($model->path."/".$model->name,$model->path."/".$request->name);
            }
            folders::where('id',$id)->update($data);
        }
    }

    public function destroy($id)
    {
        $folders = folders::findOrFail($id);
        $data = [
            'status'=>0,
            'user_updated' => Auth::user()->id,
            'ip_updated' => $_SERVER['REMOTE_ADDR']
        ];
        
        if(!realpath(storage_path('app/deleted') )){
            Storage::makeDirectory('deleted');
        }
        $move = Storage::move($folders->path.'/'.$folders->name,'deleted/'.$folders->path.'/'.$folders->name);
        if($move){
            folders::where('id',$folders->id)->update($data);
            $turunan = folders::where('path','like','%'.$folders->path.'/'.$folders->name.'%')->update($data);
        }
        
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

    public function getDownload(Request $request)
    {
        $directory = $request->slug;
        $format = explode('.',$directory);
        $filename = storage_path('app/'.$directory);
        // if(realpath($filename)){
        //     switch($format[1]){
        //         case 'pdf':
        //         case 'txt':
        //             $headers = array('Content-type: application/pdf');
        //             break;
        //         case 'doc':
        //         case 'docx':
        //             $header = array('Content-type: application/doc');
        //             break;
        //         case 'ppt':
        //         case 'pptx':
        //            $headers = array('Content-type: application/ppt');
        //             break;
        //         case 'xls':
        //         case 'xlsx':
        //             $headers = array('Content-type: application/xls');
        //             break;
        //         case 'jpg':
        //         case 'jpeg':
        //         case 'png':
        //             $headers = array('Content-type: application/jpg');
        //             break;
        //     };
        //     return Storage::download($filename);
        // };
        return Storage::download($directory);
    }

}
