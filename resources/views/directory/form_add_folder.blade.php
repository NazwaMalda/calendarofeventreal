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
	<input type="text" name="rule2" value="{{ $ruleText }}" id="ruleFolder2" disabled class="form-control" />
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
	<input type="text" name="rule_download2" value="{{ $ruleDownloadText }}" id="rule_download2" disabled class="form-control" />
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
	console.log('test ',titleForm.innerHTML);
	document.getElementById('edit-folder').value = titleForm.innerHTML;
	var ruleGroup =document.getElementsByClassName('rule-group');
	var renameGroup =document.getElementsByClassName('rename-group');
	if(titleForm.innerHTML == 'Rename'){
		console.log('ok sip');
		for(var i=0;i< ruleGroup.length; i++){
			ruleGroup[i].style.display = 'none';
		}
		for(var i=0; i< renameGroup.length; i++){
			renameGroup[i].style.display = 'block';
		}
	}else if(titleForm.innerHTML == 'Edit Rule'){
		for(var i=0;i< ruleGroup.length; i++){
			ruleGroup[i].style.display = 'block';
		}
		for(var i=0; i< renameGroup.length; i++){
			renameGroup[i].style.display = 'none';
		}
	}else{
		for(var i=0;i< ruleGroup.length; i++){
			ruleGroup[i].style.display = 'block';
		}
		for(var i=0; i< renameGroup.length; i++){
			renameGroup[i].style.display = 'block';
		}
	}
	
</script>