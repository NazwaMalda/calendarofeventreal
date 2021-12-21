{!! Form::model($model, [
	'route'  => $model->exists ? ['directory.update', $model->id] : 'directory.store',
	'method' => $model->exists ? 'PUT' : 'POST'
	])
!!}
<div class="form-group rename-group">
  {!! Html::decode(Form::label('name', 'Name <span class="text-danger2">*</span>')) !!}
  {!! Form::text('name', null, ['class' => 'form-control vld', 'id' => 'name', 'placeholder' => 'Name']) !!}
</div>
<div class="form-group edit-group">
   <input hidden type="text" name="type" value="{{ $type }}"/>
   <input hidden type="text" name="edit" id="edit-folder"/>
</div>
<div class="form-group rule-group" >
	{!! Html::decode(Form::label('name', 'Rule of Open <span class="text-danger2">*</span>')) !!}
	<input type="text" name="rule2" id="ruleFolder2" disabled class="form-control" />
	<input type="text" value="{{$model->rule}}" name="rule" id="ruleFolder" hidden />
	<input type="text" name="path" value="{{ $directory }}" hidden />
	<select class="form-control" id="selectRule" multiple="multiple" required>
		@foreach($rules as $items)
		<option onclick="getSelectValues('selectRule','ruleFolder2','ruleFolder')" 
		value="{{ $items->id}}"
		<?php if(in_array($items->id,explode(",",$model->rule)) === true ){ echo "selected";} ?>>{{$items->name}}</option>
		@endforeach
	</select>
</div>
<div class="form-group rule-group" >
	{!! Html::decode(Form::label('name', 'Rule of Download <span class="text-danger2">*</span>')) !!}
	<input type="text" name="rule_download2" id="rule_download2" disabled class="form-control" />
	<input type="text" value="{{$model->rule_download}}" name="rule_download" id="rule_download" hidden />
	<select class="form-control" id="selectRule2" multiple="multiple" required>
		@foreach($rules as $items)
		<option onclick="getSelectValues('selectRule2','rule_download2','rule_download')" 
		value="{{$items->id}}"
		<?php if(in_array($items->id,explode(",",$model->rule_download)) === true){ echo "selected"; } ?>>{{$items->name}}</option>
		@endforeach
	</select>
</div>
<div class="form-group rule-group" <?php if($type == '0'){ echo "hidden";} ?> >
  {!! Html::decode(Form::label('name', 'Upload File <span class="text-danger2">*</span>')) !!}
  <input type="file" name="fileX" placeholder="Choose file" id="fileX">
</div>
<div class="form-group">
  {!! Html::decode(Form::label('name', 'Descriptions')) !!}
  {!! Form::text('descriptions', null, ['class' => 'form-control vld', 'id' => 'descriptions', 'placeholder' => 'Descriptions']) !!}
</div>
{!! Form::close() !!}
<script>
	var titleForm = document.getElementById('modal-title');
	console.log('test ',titleForm);
	document.getElementById('edit-folder').value = titleForm.innerHTML;
	var ruleGroup =document.getElementsByClassName('rule-group');
	var renameGroup =document.getElementsByClassName('rename-group');
	if(titleForm.innerHTML == 'Rename'){
		ruleGroup.style.display = 'none';
		renameGroup.style.display = 'block';
	}else{
		ruleGroup.style.display = 'block';
		renameGroup.style.display = 'none';
	}
	function getSelectValues(idSelect,idText,idValue) {
		var select = document.getElementById(idSelect);
		var options = select && select.options;
		var opt;
		var rule2 = document.getElementById(idText);
		var rule = document.getElementById(idValue);
		var ruleValue = rule.value.length == 0 ? [] : rule.value.split(',');
		var ruleText = rule2.value.length == 0 ? [] : rule2.value.split(',');
		
		for (var i=0, iLen=options.length; i<iLen; i++) {
			opt = options[i];
			if (opt.selected && opt.style.backgroundColor != 'rgb(100, 149, 237)' ) {
				opt.style.backgroundColor='rgb(100, 149, 237)';
				ruleValue.push(opt.value);
				ruleText.push(opt.text);
			}else if(opt.selected && opt.style.backgroundColor == 'rgb(100, 149, 237)'){
				opt.style.backgroundColor='';
				ruleValue.splice(opt.value,1);
				ruleText.splice(opt.text,1);
			}
		}
		rule2.value= ruleText;
		rule.value= ruleValue;
	}
</script>