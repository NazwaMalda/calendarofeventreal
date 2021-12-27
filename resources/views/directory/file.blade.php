@extends('layouts.wrapper')
@section('title')
  LSPABI || Dashboard
@endsection
@section('content')
<div class="content-wrapper">
  @include('directory.contentHeaderDirectory')
  <!-- Main content -->
  <div class="container">
    <div class="row">
      <div class="row col-md-12" style="padding:auto">
        <iframe src="{{ env('APP_URL').'file?slug='.$directory }}" class="col-md-12" style="border:0px;height:1000px"></iframe>
      </div>
    </div>
  </div>
</div>
@endsection
