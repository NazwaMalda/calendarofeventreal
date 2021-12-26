@extends('layouts.wrapper')
@section('title')
  LSPABI || Directory
@endsection
@section('content')
<div class="content-wrapper">
  @include('directory.contentHeaderDirectory')
  <!-- Main content -->
  <div class="container">
    <div class="row">
      <div class="row col-md-12 m-5">
        <?php
          if(count($folders) < 1 ){ ?>
            <div class="col-md-12"><h2 style="text-align:center">Dokumen tidak ditemukan</h2></div>
          <?php
          }else{ 
            foreach($folders as $items){ ?>
             <div class="item-folder-file m-2" <?php if(in_array(Auth::user()->rule,explode(",",$items->rule)) == false){echo "hidden"; }?>
              name="<?php echo $items->name; ?>" 
              type="<?php echo $items->type ?>"
              download="<?php if(in_array(Auth::user()->rule,explode(",",$items->rule_download)) === false){ echo "hidden"; } ?>"
              url_download="<?php echo url('/download?slug='.$directory.'/'.$items->name); ?>"
              destroy="{{ route('directory.destroy', $items->id) }}"
              edit="{{ route('directory.edit',$items->id) }}"
              editRule="<?php if(Auth::user()->rule != 1){ echo 'hidden'; } ?>" ></div>
           <?php }
          }
        ?>
      </div>
    </div>
  </div>
</div>
@endsection
