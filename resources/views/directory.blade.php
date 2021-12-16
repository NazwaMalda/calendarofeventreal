@extends('layouts.wrapper')
@section('title')
  LSPABI || {{$title}}
@endsection
@section('content')
<div class="content-wrapper">
  <div class="content-header">
    <div class="row" style="margin-left:5px">
      <div class="row col-md-10 border">
        <img src="{{ asset('storage/icons/folder.png') }}" class="align-middle" style="width:25px;margin-right:10px" alt="Folder">
        <!-- <div style="width:4px;background-color:#000;margin:5px" class="border"></div> -->
        <h6 class="lead align-middle" style="font-size:14pt"><?php $p = explode("/",$breadcums);
        if(isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on')   
              $url = "https://";   
        else  
              $url = "http://";   
        // Append the host(domain name, ip) to the URL.   
        $url.= $_SERVER['HTTP_HOST'];   
        
        // Append the requested resource location to the URL   
        $url.= $_SERVER['REQUEST_URI']; 
        foreach($p as $bread){ 
          $openUrl = explode($bread,str_replace('%20',' ',$url));
          ?>
          <a href="<?php echo $openUrl[0].$bread ?>"> > <?php echo $bread ?></a>
        <?php } 
        ?></h6> 
      </div>
      <div class="col-md-2" style="text-align:right;margin:auto;">
        <div class="dropdown"">
          <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
            New <i class="nav-icon fas fa-plus-circle" style="color:blue"></i>
          </button>
          <div style="margin-left:-100px" class="dropdown-menu" aria-labelledby="dropdownMenuButton">
            <a class="dropdown-item" href="#">Folder</a>
            <a class="dropdown-item" href="#">File</a>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Main content -->
  <div class="container">
    <div class="row">
      <div class="row col-md-12 m-5">
        <?php
          if(count($scanFile) > 0){
            foreach($scanFile as $items){ ?>
              <div class="item-folder-file m-2" name="<?php echo $items ?>"></div>
            <?php }
          }else{ ?>
            <div class="col-md-12"><h2 style="text-align:center">Dokumen tidak ditemukan</h2></div>
            <?php
          }
        ?>
      </div>
    </div>
  </div>
</div>
@endsection
