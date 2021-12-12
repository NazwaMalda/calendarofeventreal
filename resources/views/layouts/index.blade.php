@extends('layouts.wrapper')
@section('title')
  LSPABI || {{$title}}
@endsection
@section('content')
@php
$route  = route($addroute);
@endphp
<div class="content-wrapper">
  <!-- Main content -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>{{$title}}</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ url('home') }}">Home</a></li>
            <li class="breadcrumb-item active">{{$title}}</li>
          </ol>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
                <a href={{ $route }} class="btn btn-primary btn-sm legitRipple {{$modal_add}}" title="Create {{ $title }}" size="{{ $size_add }}"><i class="nav-icon far fa-plus-square"></i> &nbsp; Create {{ $title }}</button></a>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
              @include($table)              
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </div>
    <!-- /.container-fluid -->
  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->
</div>

@endsection
