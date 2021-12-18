{!! Form::model($model, [
	'route'  => $model->exists ? ['directory.update', $model->id] : 'directory.store',
	'method' => $model->exists ? 'PUT' : 'POST'
	])
!!}
<div class="form-group">
  {!! Html::decode(Form::label('name', 'Name <span class="text-danger2">*</span>')) !!}
  {!! Form::text('name', null, ['class' => 'form-control vld', 'id' => 'name', 'placeholder' => 'Name']) !!}
</div>
<div class="form-group" hidden>
   <input hidden type="text" name="type" value="<?php if($type == 'folder'){ echo '0';}else{ echo '1';} ?>"/>
</div>
<div class="form-group" >
	{!! Html::decode(Form::label('name', 'Rule <span class="text-danger2">*</span>')) !!}
	<input type="text" name="rule2" id="ruleFolder2" disabled class="form-control" />
	<input type="text" name="rule" id="ruleFolder" hidden />
	<input type="text" name="path" value="{{ $directory }}" hidden />
	<select class="form-control" id="selectRule" multiple="multiple">
		@foreach($rules as $items)
		<option onclick="getSelectValues('selectRule')" value="{{$items->id}}">{{$items->name}}</option>
		@endforeach
	</select>
</div>
<div class="form-group" <?php if($type == "folder"){ echo "hidden";} ?> >
  {!! Html::decode(Form::label('name', 'Upload File <span class="text-danger2">*</span>')) !!}
  {!! Form::file('', null, ['class' => 'form-control vld', 'id' => 'file', 'placeholder' => 'File']) !!}
</div>
<div class="form-group">
  {!! Html::decode(Form::label('name', 'Descriptions')) !!}
  {!! Form::text('descriptions', null, ['class' => 'form-control vld', 'id' => 'descriptions', 'placeholder' => 'Descriptions']) !!}
</div>
{!! Form::close() !!}
<script>
	var resultRule = [];
	var resultTextRule = [];
	function getSelectValues(id) {
		var select = document.getElementById(id);
		var options = select && select.options;
		var opt;
		var rule2 = document.getElementById('ruleFolder2');
		var rule = document.getElementById('ruleFolder');
		for (var i=0, iLen=options.length; i<iLen; i++) {
			opt = options[i];

			if (opt.selected && opt.style.backgroundColor != 'rgb(100, 149, 237)' ) {
				opt.style.backgroundColor='rgb(100, 149, 237)';
				resultRule.push(opt.value);
				resultTextRule.push(opt.text);
			}else if(opt.selected && opt.style.backgroundColor == 'rgb(100, 149, 237)'){
				opt.style.backgroundColor='';
				resultRule.splice(opt.value,1);
				resultTextRule.splice(opt.text,1);
			}
		}
		rule2.value= resultTextRule;
		rule.value= resultRule;
	}
</script>