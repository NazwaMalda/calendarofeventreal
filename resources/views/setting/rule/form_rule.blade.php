{!! Form::model($model, [
	'route'  => $model->exists ? ['rule.update', $model->id] : 'rule.store',
	'method' => $model->exists ? 'PUT' : 'POST'
	])
!!}
<div class="form-group">
  {!! Html::decode(Form::label('name', 'Name <span class="text-danger2">*</span>')) !!}
  {!! Form::text('name', null, ['class' => 'form-control vld', 'id' => 'name', 'placeholder' => 'Name']) !!}
</div>

{!! Form::close() !!}