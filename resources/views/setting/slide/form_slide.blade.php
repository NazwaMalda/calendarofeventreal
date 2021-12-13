{!! Form::model($model, [
	'route'  => $model->exists ? ['slide.update', $model->id] : 'slide.store',
	'method' => $model->exists ? 'PUT' : 'POST',
	'files'  => true
	])
!!}
<div class="form-group">
	<label for="exampleInputFile">Picture </label>
	  <div class="input-group">
		<input type="file" id="picture" name="picture" class="dropify" required="required"
		@if($model->exists) 
		  value="{{$model->picture}}"
		  data-default-file="{{ asset('storage/picture/'.$model->picture) }}"
		@endif
		/>
	  </div>
  </div>
<div class="form-group">
  {!! Html::decode(Form::label('name', 'Name <span class="text-danger2">*</span>')) !!}
  {!! Form::text('name', null, ['class' => 'form-control vld', 'id' => 'name', 'placeholder' => 'Name']) !!}
</div>
<div class="form-group">
  {!! Html::decode(Form::label('sequence', 'Sequence <span class="text-danger2">*</span>')) !!}
  {!! Form::text('sequence', null, ['class' => 'form-control vld', 'id' => 'sequence', 'placeholder' => 'Sequence']) !!}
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
{!! Form::close() !!}
<script>
	$(document).ready(function(){
            // Basic
            $('.dropify').dropify();

            // Translated
            $('.dropify-fr').dropify({
                messages: {
                    default: 'Glissez-déposez un fichier ici ou cliquez',
                    replace: 'Glissez-déposez un fichier ou cliquez pour remplacer',
                    remove:  'Supprimer',
                    error:   'Désolé, le fichier trop volumineux'
                }
            });

            // Used events
            var drEvent = $('#input-file-events').dropify();

            drEvent.on('dropify.beforeClear', function(event, element){
                return confirm("Do you really want to delete \"" + element.file.name + "\" ?");
            });

            drEvent.on('dropify.afterClear', function(event, element){
                alert('File deleted');
            });

            drEvent.on('dropify.errors', function(event, element){
                console.log('Has Errors');
            });

            var drDestroy = $('#input-file-to-destroy').dropify();
            drDestroy = drDestroy.data('dropify')
            $('#toggleDropify').on('click', function(e){
                e.preventDefault();
                if (drDestroy.isDropified()) {
                    drDestroy.destroy();
                } else {
                    drDestroy.init();
                }
            })
        });
</script>