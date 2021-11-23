@extends('layouts.wrapper')
@section('title')
  LSPABI || Dashboard
@endsection
@section('content')
<div class="content-wrapper">

  <!-- Main content -->
  <div class="container">
    <div class="row">
        <div class="col-10 p-5">
          <div class="text-center">
            <h2 class="text-center">Dokumen LSPABI</h2>
            <img src="{{ asset('storage/icons/orang_tepok.jpeg') }}" alt="lspabi logo kecil">
            <h2 class="text-center" style="color: blue">Welcome!</h2>
          </div>     
        </div>
    </div>
</div>
@endsection
