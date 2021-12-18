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
