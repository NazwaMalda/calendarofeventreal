{!! Form::model($model, [
	'route'  => $model->exists ? ['menu.update', $model->id] : 'menu.store',
	'method' => $model->exists ? 'PUT' : 'POST'
	])
!!}
<div class="form-group">
  {!! Html::decode(Form::label('name', 'Name <span class="text-danger2">*</span>')) !!}
  {!! Form::text('name', null, ['class' => 'form-control vld', 'id' => 'name', 'placeholder' => 'Name']) !!}
</div>
<div class="form-group">
    {!! Html::decode(Form::label('sequence', 'Sequence <span class="text-danger2">*</span>')) !!}
    {!! Form::text('sequence', null, ['class' => 'form-control vld', 'id' => 'sequence', 'placeholder' => 'Sequence']) !!}
  </div>
<!-- <div class="form-group">
  <div class="vld">
    {!! Html::decode(Form::label('rule', 'Rule <span class="text-danger2">*</span>')) !!}
    {!! Form::select('rule', $value , null, ['placeholder' => 'Pilih Rule...','class' => 'form-control select2bs4', 'id' => 'rule']) !!}
  </div>
</div> -->
<div class="form-group">
  <div class="vld">
    {!! Html::decode(Form::label('rule', 'Rule <span class="text-danger2">*</span>')) !!}
    {!! Form::select('rule[]', array('L' => 'Large', 'S' => 'Small') , null, ['placeholder' => 'Pilih Rule...','class' => 'form-control select2bs4', 'id' => 'rule', 'multiple'=>'true']) !!}
  </div>
</div>
{!! Html::decode(Form::label('icon', 'Icon <span class="text-danger2">*</span>', ['class' => 'd-block'])) !!}
<div class="vld">
  <div class="custom-control custom-radio custom-control-inline">
    {{ Form::radio('icon', 'fa-file' , false, ['class' => 'custom-control-input', 'id' => 'icon']) }}
    {!! Html::decode(Form::label('icon', '<i class="fas fa-file"></i>', ['class' => 'custom-control-label'])) !!}
  </div>
  <div class="custom-control custom-radio custom-control-inline">
    {{ Form::radio('icon', 'fa-file-archive' , false, ['class' => 'custom-control-input', 'id' => 'icon2']) }}
    {!! Html::decode(Form::label('icon2', '<i class="fas fa-file-archive"></i>', ['class' => 'custom-control-label'])) !!}
  </div>
  <div class="custom-control custom-radio custom-control-inline">
    {{ Form::radio('icon', 'fa-copy' , false, ['class' => 'custom-control-input', 'id' => 'icon3']) }}
    {!! Html::decode(Form::label('icon3', '<i class="fas fa-copy"></i>', ['class' => 'custom-control-label'])) !!}
  </div>
  <div class="custom-control custom-radio custom-control-inline">
    {{ Form::radio('icon', 'fa-file-image' , false, ['class' => 'custom-control-input', 'id' => 'icon4']) }}
    {!! Html::decode(Form::label('icon4', '<i class="fas fa-file-image"></i>', ['class' => 'custom-control-label'])) !!}
  </div>
  <div class="custom-control custom-radio custom-control-inline">
    {{ Form::radio('icon', 'fa-file-excel' , false, ['class' => 'custom-control-input', 'id' => 'icon5']) }}
    {!! Html::decode(Form::label('icon5', '<i class="fas fa-file-excel"></i>', ['class' => 'custom-control-label'])) !!}
  </div>
  <div class="custom-control custom-radio custom-control-inline">
    {{ Form::radio('icon', 'fa-file-powerpoint' , false, ['class' => 'custom-control-input', 'id' => 'icon6']) }}
    {!! Html::decode(Form::label('icon6', '<i class="fas fa-file-powerpoint"></i>', ['class' => 'custom-control-label'])) !!}
  </div>
  <div class="custom-control custom-radio custom-control-inline">
    {{ Form::radio('icon', 'fa-file-alt' , false, ['class' => 'custom-control-input', 'id' => 'icon7']) }}
    {!! Html::decode(Form::label('icon7', '<i class="fas fa-file-alt"></i>', ['class' => 'custom-control-label'])) !!}
  </div>
  <div class="custom-control custom-radio custom-control-inline">
    {{ Form::radio('icon', 'fa-file-upload' , false, ['class' => 'custom-control-input', 'id' => 'icon8']) }}
    {!! Html::decode(Form::label('icon8', '<i class="fas fa-file-upload"></i>', ['class' => 'custom-control-label'])) !!}
  </div>
  <div class="custom-control custom-radio custom-control-inline">
    {{ Form::radio('icon', 'fa-file-download' , false, ['class' => 'custom-control-input', 'id' => 'icon9']) }}
    {!! Html::decode(Form::label('icon9', '<i class="fas fa-file-download"></i>', ['class' => 'custom-control-label'])) !!}
  </div>
  <div class="custom-control custom-radio custom-control-inline">
    {{ Form::radio('icon', 'fa-file-contract' , false, ['class' => 'custom-control-input', 'id' => 'icon10']) }}
    {!! Html::decode(Form::label('icon10', '<i class="fas fa-file-contract"></i>', ['class' => 'custom-control-label'])) !!}
  </div>
  <div class="custom-control custom-radio custom-control-inline">
    {{ Form::radio('icon', 'fa-folder' , false, ['class' => 'custom-control-input', 'id' => 'icon11']) }}
    {!! Html::decode(Form::label('icon11', '<i class="fas fa-folder"></i>', ['class' => 'custom-control-label'])) !!}
  </div>
  <div class="custom-control custom-radio custom-control-inline">
    {{ Form::radio('icon', 'fa-folder-open' , false, ['class' => 'custom-control-input', 'id' => 'icon12']) }}
    {!! Html::decode(Form::label('icon12', '<i class="fas fa-folder-open"></i>', ['class' => 'custom-control-label'])) !!}
  </div>
  <div class="custom-control custom-radio custom-control-inline">
    {{ Form::radio('icon', 'fa-folder-plus ' , false, ['class' => 'custom-control-input', 'id' => 'icon13']) }}
    {!! Html::decode(Form::label('icon13', '<i class="fas fa-folder-plus "></i>', ['class' => 'custom-control-label'])) !!}
  </div>
  <div class="custom-control custom-radio custom-control-inline">
    {{ Form::radio('icon', 'fa-folder-minus' , false, ['class' => 'custom-control-input', 'id' => 'icon14']) }}
    {!! Html::decode(Form::label('icon14', '<i class="fas fa-folder-minus"></i>', ['class' => 'custom-control-label'])) !!}
  </div>
  <div class="custom-control custom-radio custom-control-inline">
    {{ Form::radio('icon', 'fa-th' , false, ['class' => 'custom-control-input', 'id' => 'icon15']) }}
    {!! Html::decode(Form::label('icon15', '<i class="fas fa-th"></i>', ['class' => 'custom-control-label'])) !!}
  </div>
  <div class="custom-control custom-radio custom-control-inline">
    {{ Form::radio('icon', 'fa-photo-video' , false, ['class' => 'custom-control-input', 'id' => 'icon16']) }}
    {!! Html::decode(Form::label('icon16', '<i class="fas fa-photo-video"></i>', ['class' => 'custom-control-label'])) !!}
  </div>
  <div class="custom-control custom-radio custom-control-inline">
    {{ Form::radio('icon', 'fa-clone' , false, ['class' => 'custom-control-input', 'id' => 'icon17']) }}
    {!! Html::decode(Form::label('icon17', '<i class="fas fa-clone"></i>', ['class' => 'custom-control-label'])) !!}
  </div>
  <div class="custom-control custom-radio custom-control-inline">
    {{ Form::radio('icon', 'fa-save' , false, ['class' => 'custom-control-input', 'id' => 'icon18']) }}
    {!! Html::decode(Form::label('icon18', '<i class="fas fa-save"></i>', ['class' => 'custom-control-label'])) !!}
  </div>
  <div class="custom-control custom-radio custom-control-inline">
    {{ Form::radio('icon', 'fa-book' , false, ['class' => 'custom-control-input', 'id' => 'icon19']) }}
    {!! Html::decode(Form::label('icon19', '<i class="fas fa-book"></i>', ['class' => 'custom-control-label'])) !!}
  </div>
  <div class="custom-control custom-radio custom-control-inline">
    {{ Form::radio('icon', 'fa-envelope' , false, ['class' => 'custom-control-input', 'id' => 'icon20']) }}
    {!! Html::decode(Form::label('icon20', '<i class="fas fa-envelope"></i>', ['class' => 'custom-control-label'])) !!}
  </div>
  <div class="custom-control custom-radio custom-control-inline">
    {{ Form::radio('icon', 'fa-calendar-alt' , false, ['class' => 'custom-control-input', 'id' => 'icon21']) }}
    {!! Html::decode(Form::label('icon21', '<i class="fas fa-calendar-alt"></i>', ['class' => 'custom-control-label'])) !!}
  </div>
  <div class="custom-control custom-radio custom-control-inline">
    {{ Form::radio('icon', 'fa-table' , false, ['class' => 'custom-control-input', 'id' => 'icon22']) }}
    {!! Html::decode(Form::label('icon22', '<i class="fas fa-table"></i>', ['class' => 'custom-control-label'])) !!}
  </div>
  <div class="custom-control custom-radio custom-control-inline">
    {{ Form::radio('icon', 'fa-chart-pie' , false, ['class' => 'custom-control-input', 'id' => 'icon23']) }}
    {!! Html::decode(Form::label('icon23', '<i class="fas fa-chart-pie"></i>', ['class' => 'custom-control-label'])) !!}
  </div>
  <div class="custom-control custom-radio custom-control-inline">
    {{ Form::radio('icon', 'fa-edit' , false, ['class' => 'custom-control-input', 'id' => 'icon24']) }}
    {!! Html::decode(Form::label('icon24', '<i class="fas fa-edit"></i>', ['class' => 'custom-control-label'])) !!}
  </div>
  <div class="custom-control custom-radio custom-control-inline">
    {{ Form::radio('icon', 'fa-file-invoice-dollar' , false, ['class' => 'custom-control-input', 'id' => 'icon25']) }}
    {!! Html::decode(Form::label('icon25', '<i class="fas fa-file-invoice-dollar"></i>', ['class' => 'custom-control-label'])) !!}
  </div>
  <div class="custom-control custom-radio custom-control-inline">
    {{ Form::radio('icon', 'fa-file-csv' , false, ['class' => 'custom-control-input', 'id' => 'icon26']) }}
    {!! Html::decode(Form::label('icon26', '<i class="fas fa-file-csv"></i>', ['class' => 'custom-control-label'])) !!}
  </div>
  <div class="custom-control custom-radio custom-control-inline">
    {{ Form::radio('icon', 'fa-paste' , false, ['class' => 'custom-control-input', 'id' => 'icon27']) }}
    {!! Html::decode(Form::label('icon27', '<i class="fas fa-paste"></i>', ['class' => 'custom-control-label'])) !!}
  </div>
  <div class="custom-control custom-radio custom-control-inline">
    {{ Form::radio('icon', 'fa-tachometer-alt' , false, ['class' => 'custom-control-input', 'id' => 'icon28']) }}
    {!! Html::decode(Form::label('icon28', '<i class="fas fa-tachometer-alt"></i>', ['class' => 'custom-control-label'])) !!}
  </div>
  <div class="custom-control custom-radio custom-control-inline">
    {{ Form::radio('icon', 'fa-chart-line' , false, ['class' => 'custom-control-input', 'id' => 'icon29']) }}
    {!! Html::decode(Form::label('icon29', '<i class="fas fa-chart-line"></i>', ['class' => 'custom-control-label'])) !!}
  </div>
  <div class="custom-control custom-radio custom-control-inline">
    {{ Form::radio('icon', 'fa-home' , false, ['class' => 'custom-control-input', 'id' => 'icon30']) }}
    {!! Html::decode(Form::label('icon30', '<i class="fas fa-home"></i>', ['class' => 'custom-control-label'])) !!}
  </div>
</div>
<br>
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
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.bundle.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.bundle.min.js"></script>
  $(function() {
    //Initialize Select2 Elements
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    })
  });
  $('body').on('click','.store-data',function (e) {

    e.preventDefault();


    //Get Text

    var selected = $('.select2bs4').select2("data");

    for (var i = 0; i <= selected.length-1; i++) {

        console.log(selected[i].text);

    }

  });

</script>