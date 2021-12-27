{!! Form::model($model, [
	'route'  => $model->exists ? ['calendar.update', $model->id] : 'calendar.store',
	'method' => $model->exists ? 'PUT' : 'POST'
	])
!!}
<div class="form-group">
  {!! Html::decode(Form::label('customer', 'Customer <span class="text-danger2">*</span>')) !!}
  {!! Form::text('customer', null, ['class' => 'form-control vld', 'id' => 'customer', 'placeholder' => 'Customer']) !!}
</div>
<div class="form-group">
    <div class="vld">
      {!! Html::decode(Form::label('status', 'Status Pelaksanaan <span class="text-danger2">*</span>')) !!}
      {!! Form::select('status', ['1'=>'Done', '2'=>'On Progress', '3'=>'Reschedule', '4'=>'Cancel'] , null, ['placeholder' => 'Pilih Status...', 'class' => 'form-control select2bs4', 'id' => 'status']) !!}
    </div>
  </div>
  <div class="form-group">
    {!! Html::decode(Form::label('date', 'Date <span class="text-danger2">*</span>')) !!}
    <div class="row">
      <div class="col-6">
        {!! Form::text('start_date', null, ['class' => 'form-control vld datepicker', 'id' => 'start_date', 'placeholder' => 'Start Date']) !!}
      </div>
      <div class="col-6">
        {!! Form::text('end_date', null, ['class' => 'form-control vld datepicker', 'id' => 'end_date', 'placeholder' => 'End Date']) !!}
      </div>
    </div>    
  </div>    
<div class="form-group">
  {!! Html::decode(Form::label('skema', 'Skema <span class="text-danger2">*</span>')) !!}
  {!! Form::text('skema', null, ['class' => 'form-control vld', 'id' => 'skema', 'placeholder' => 'Skema']) !!}
</div>
<div class="form-group">
  {!! Html::decode(Form::label('asesor', 'Asesor <span class="text-danger2">*</span>')) !!}
  {!! Form::textarea('asesor', null, ['class' => 'form-control vld', 'id' => 'asesor', 'placeholder' => 'Asesor', 'cols' => 2, 'rows' =>2]) !!}
</div>
<div class="form-group">
  {!! Html::decode(Form::label('tuk', 'TUK <span class="text-danger2">*</span>')) !!}
  {!! Form::text('tuk', null, ['class' => 'form-control vld', 'id' => 'tuk', 'placeholder' => 'TUK']) !!}
</div>
<div class="form-group">
  {!! Html::decode(Form::label('plan', 'Plan <span class="text-danger2">*</span>')) !!}
  {!! Form::text('plan', null, ['class' => 'form-control vld', 'id' => 'plan', 'placeholder' => 'Plan']) !!}
</div>
<div class="form-group">
  {!! Html::decode(Form::label('actual', 'Actual <span class="text-danger2">*</span>')) !!}
  {!! Form::text('actual', null, ['class' => 'form-control vld', 'id' => 'actual', 'placeholder' => 'Actual']) !!}
</div>
{!! Form::close() !!}
<script>
    $(function() {
      //Initialize Select2 Elements
      $('.select2bs4').select2({
        theme: 'bootstrap4'
      })
      $( ".datepicker" ).datepicker({
			changeMonth: true,
			changeYear: true,
      dateFormat: "dd-mm-yy"
		});
    });    
  </script>