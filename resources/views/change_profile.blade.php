@extends('layouts.wrapper')
@section('title')
  LSPABI || Dashboard
@endsection
@section('content')
<div class="card card-primary">
    <div class="card-header">
      <h3 class="card-title">Change Profile</h3>
      <div class="card-tools">
        <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
          <i class="fas fa-minus"></i>
        </button>
      </div>
    </div>
    {!! Form::model($model, ['route'  => ['change_name', $model->id],'method' => 'PUT','id' => 'change-profile' ])  !!}
        <div class="card-body">
          <div class="form-group text-center">
            <img src="{{ asset('storage/foto/user.jpeg') }}" alt="User Image">
          </div>
          <div class="form-group">
            {!! Html::decode(Form::label('name', 'Nama <span class="text-danger2">*</span>')) !!}
            {!! Form::text('name', null, ['class' => 'form-control vld', 'id' => 'name', 'placeholder' => 'Nama', 'required' => 'required']) !!}
          </div>
          <div class="form-group">
            {!! Html::decode(Form::label('jabatan', 'Jabatan <span class="text-danger2">*</span>')) !!}
            {!! Form::text('jabatan', null, ['class' => 'form-control vld', 'id' => 'jabatan', 'placeholder' => 'Jabatan']) !!}
          </div>
        </div>
        <div class="card-footer text-center">
          <button type="submit" class="btn btn-primary">Submit</button>
        </div>
      </form>
    </div>
</div>
@endsection
