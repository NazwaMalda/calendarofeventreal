@extends('layouts.wrapper')
@section('title')
  LSPABI || {{$title}}
@endsection
@section('content')
<div class="content-wrapper">
  <div class="content-header">
      <div class="row col-md-12 border" style="padding:5px;margin-left:5px">
        <img src="{{ asset('storage/icons/folder.png') }}" class="align-middle" style="width:25px;margin-right:10px" alt="Folder">
        <!-- <div style="width:4px;background-color:#000;margin:5px" class="border"></div> -->
        <h6 class="lead align-middle" style="font-size:14pt">> {{ $breadcum }}</h6> 
      </div>
  </div>
  <!-- Main content -->
  <div class="container">
    <div class="row">
      <div class="row col-12-md m-5">
        @foreach($scanFile as $items)
          <div class="item-folder-file m-2" name="{{$items}}"></div>
        @endforeach
      </div>
    </div>
  </div>
</div>
@endsection
