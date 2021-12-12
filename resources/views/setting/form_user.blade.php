{!! Form::model($model, [
	'route'  => $model->exists ? ['user.update', $model->id] : 'user.store',
	'method' => $model->exists ? 'PUT' : 'POST',
    'id'     => 'change-password'
	])
!!}
<div class="form-group">
  {!! Html::decode(Form::label('name', 'Name <span class="text-danger2">*</span>')) !!}
  {!! Form::text('name', null, ['class' => 'form-control vld', 'id' => 'name', 'placeholder' => 'Name']) !!}
</div>
<div class="form-group">
    {!! Html::decode(Form::label('email', 'Email <span class="text-danger2">*</span>')) !!}
    {!! Form::text('email', null, ['class' => 'form-control vld', 'id' => 'email', 'placeholder' => 'Email']) !!}
</div>
<div class="form-group">
  <div class="vld">
    {!! Html::decode(Form::label('rule', 'Rule <span class="text-danger2">*</span>')) !!}
    {!! Form::select('rule', $value , null, ['placeholder' => 'Pilih Rule...','class' => 'form-control select2bs4', 'id' => 'rule']) !!}
  </div>
</div>
{!! Html::decode(Form::label('status', 'Status<span class="text-danger2">*</span>', ['class' => 'd-block'])) !!}
<div class="custom-control custom-radio custom-control-inline">
  {{ Form::radio('status', 1 , true, ['class' => 'custom-control-input', 'id' => 'status']) }}
  {{ Form::label('status', 'Active', ['class' => 'custom-control-label', 'for' => 'status']) }}
</div>
<div class="custom-control custom-radio custom-control-inline">
  {{ Form::radio('status', 0 , false, ['class' => 'custom-control-input', 'id' => 'status2']) }}
  {{ Form::label('status2', 'Not Active', ['class' => 'custom-control-label']) }}
</div>
<br><br>
<div class="form-group">
  {!! Html::decode(Form::label('jabatan', 'Jabatan')) !!}
  {!! Form::text('jabatan', null, ['class' => 'form-control vld', 'id' => 'jabatan', 'placeholder' => 'Jabatan']) !!}
</div>
<div class="form-group">
    {!! Html::decode(Form::label('password', 'Password <span class="text-danger2">*</span>')) !!}
    {!! Form::password('password', ['class' => 'form-control vld', 'id' => 'password']) !!}
</div>
<div class="form-group">
    {!! Html::decode(Form::label('password_confirmation', 'Password Confirmation <span class="text-danger2">*</span>')) !!}
    {!! Form::password('password_confirmation', ['class' => 'form-control vld', 'id' => 'password_confirmation']) !!}
</div>
{!! Form::close() !!}
<script>
  $(function() {
    //Initialize Select2 Elements
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    })
  });
</script>