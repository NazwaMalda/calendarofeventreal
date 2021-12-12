</div>
<!-- /.content-header -->
</div>
</div>
<!-- ./wrapper -->
<div id="modal_upload2" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title">Change Password</h6>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" id="modal-change">
                {!! Form::open(['route' => 'store_change_password', 'id' => 'change-password', 'files'  => true]) !!}
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group form-float">
                        {!! Html::decode(Form::label('old_password', 'Old Password <span class="text-danger2">*</span>', ['class' => 'form-label'])) !!}
                        {!! Form::password('old_password', ['class' => 'form-control vld', 'id' => 'old_password','placeholder' => 'Old Password', 'required' => 'required']) !!}
                    </div>
                    <div class="form-group form-float">
                        {!! Html::decode(Form::label('new_password', 'New Password <span class="text-danger2">*</span>', ['class' => 'form-label'])) !!}
                        {!! Form::password('new_password', ['class' => 'form-control vld', 'id' => 'new_password','placeholder' => 'New Password']) !!}                                
                    </div>
                    <div class="form-group form-float">
                        {!! Html::decode(Form::label('confirm_password', 'New Password (confirm) <span class="text-danger2">*</span>', ['class' => 'form-label'])) !!}
                        {!! Form::password('confirm_password', ['class' => 'form-control vld', 'id' => 'confirm_password','placeholder' => 'New Password (confirm)']) !!}                                
                    </div>     
                </div>
                
            </div>                       
            </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link" data-dismiss="modal">Close</button>
                    <button type="submit" id="submitForm" class="btn bg-primary">Save</button>
                </div>
                {!! Form::close() !!}
        </div>
    </div>
</div>

<div id="modal_upload3" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title">Change Profile</h6>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" id="modal-change">
                {!! Form::open(['route' => 'store_change_password', 'id' => 'change-password', 'files'  => true]) !!}
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                      <label for="exampleInputFile">Foto </label>
                        <div class="input-group">
                          <input type="file" id="foto" name="foto" class="dropify"
                          @if(Auth::user()->foto !="") 
                            value="{{Auth::user()->foto}}"
                            data-default-file="{{ asset('storage/foto/'.Auth::user()->foto) }}"
                          @endif
                            data-default-file="{{ asset('storage/foto/user.jpeg') }}"
                          />
                        </div>
                    </div>
                  </div>
                <div class="col-md-12">
                    <div class="form-group form-float">
                        {!! Html::decode(Form::label('name', 'Nama <span class="text-danger2">*</span>')) !!}
                        {!! Form::text('name', null, ['class' => 'form-control vld', 'id' => 'name', 'placeholder' => 'Nama', 'required' => 'required']) !!}
                    </div>
                    <div class="form-group form-float">
                        {!! Html::decode(Form::label('jabatan', 'Jabatan <span class="text-danger2">*</span>')) !!}
                        {!! Form::text('jabatan', null, ['class' => 'form-control vld', 'id' => 'jabatan', 'placeholder' => 'Jabatan']) !!}                               
                    </div>    
                </div>                
            </div>                       
            </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link" data-dismiss="modal">Close</button>
                    <button type="submit" id="submitForm2" class="btn bg-primary">Save</button>
                </div>
                {!! Form::close() !!}
        </div>
    </div>
</div>
<!-- REQUIRED SCRIPTS -->
<!-- jQuery -->
<script src="/../js/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="/../js/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="/../js/dropify/dist/js/dropify.min.js"></script>
<!-- DataTables  & Plugins -->
<script src="/../css/datatables/datatables/jquery.dataTables.min.js"></script>
<script src="/../css/datatables/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="/../css/datatables/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="/../css/datatables/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="/../css/datatables/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="/../css/datatables/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="/../css/datatables/jszip/jszip.min.js"></script>
<script src="/../css/datatables/pdfmake/pdfmake.min.js"></script>
<script src="/../css/datatables/pdfmake/vfs_fonts.js"></script>
<script src="/../css/datatables/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="/../css/datatables/datatables-buttons/js/buttons.print.min.js"></script>
<script src="/../css/datatables/datatables-buttons/js/buttons.colVis.min.js"></script>
<!-- AdminLTE App -->
<script src="/../js/adminlte.min.js"></script>
<script src="/../js/sweetalert/sweetalert.min.js"></script>
<script src="/../js/custom.js"></script>
<!-- Select2 -->
<script src="/../css/select2/js/select2.full.min.js"></script>
@stack('scripts')
</body>
</html>