{!! Form::model($model, [
	'route'  => $model->exists ? ['user.update', $model->id] : 'user.store',
	'method' => $model->exists ? 'PUT' : 'POST',
    'id'     => 'change-password'
	])
!!}
{{-- <div class="form-group">
  <div class="vld">
    {!! Html::decode(Form::label('karyawan_id', 'Karyawan <span class="text-danger2">*</span>')) !!}
    <select id="karyawan_id" name="karyawan_id" class="form-control opt2">
        <option value="">Pilih Karyawan...</option>
        <option value="0"{{($model->karyawan_id == '0') ? ' selected ="selected"' : ''}}>Bukan Karyawan</option>
        @foreach($karya as $row)
        <option value="{{ $row->id }}"{{($row->id == $model->karyawan_id) ? 'selected ="selected"' : ''}}>{{ $row->nik }} - {{ $row->nama_karyawan }}</option>
        @endforeach
    </select>
  </div>
</div>
<div id="warning" style="{{($model->karyawan_id != '0') ? ' display:none' : ''}}">
  <div class="form-group">
    <div class="form-line">
      {!! Html::decode(Form::label('name', 'Nama <span class="text-danger2">*</span>')) !!}
      {!! Form::text('name', null, ['class' => 'form-control', 'id' => 'name', 'placeholder' => 'Nama']) !!}
    </div>
  </div>
 </div> --}}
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
    {!! Html::decode(Form::label('group_id', 'Group <span class="text-danger2">*</span>')) !!}
    {!! Form::select('group_id', $value , null, ['placeholder' => 'Pilih Group...','class' => 'form-control opt2', 'id' => 'group_id']) !!}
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
      $('#karyawan_id').change(function(){
          if ($(this).val() == "0") {
              $('#warning').show();
          } else {
              $('#warning').hide();
          }
      });
  });
</script>