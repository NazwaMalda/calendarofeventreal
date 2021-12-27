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
<!-- date-range-picker -->
<script src="{{asset('css/daterangepicker/daterangepicker.js')}}"></script>
<!-- jQuery -->
<script src="{{asset('js/jquery/jquery.min.js')}}"></script>
<!-- Bootstrap 4 -->
<script src="{{asset('js/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<script src="{{asset('js/dropify/dist/js/dropify.min.js')}}"></script>
<!-- DataTables  & Plugins -->
<script src="{{asset('css/datatables/datatables/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('css/datatables/datatables-bs4/js/dataTables.bootstrap4.min.js')}}"></script>
<script src="{{asset('css/datatables/datatables-responsive/js/dataTables.responsive.min.js')}}"></script>
<script src="{{asset('css/datatables/datatables-responsive/js/responsive.bootstrap4.min.js')}}"></script>
<script src="{{asset('css/datatables/datatables-buttons/js/dataTables.buttons.min.js')}}"></script>
<script src="{{asset('css/datatables/datatables-buttons/js/buttons.bootstrap4.min.js')}}"></script>
<script src="{{asset('css/datatables/jszip/jszip.min.js')}}"></script>
<script src="{{asset('css/datatables/pdfmake/pdfmake.min.js')}}"></script>
<script src="{{asset('css/datatables/pdfmake/vfs_fonts.js')}}"></script>
<script src="{{asset('css/datatables/datatables-buttons/js/buttons.html5.min.js')}}"></script>
<script src="{{asset('css/datatables/datatables-buttons/js/buttons.print.min.js')}}"></script>
<script src="{{asset('css/datatables/datatables-buttons/js/buttons.colVis.min.js')}}"></script>

<!-- AdminLTE App -->
<script src="{{asset('js/adminlte.min.js')}}"></script>
<script src="{{asset('js/sweetalert/sweetalert.min.js')}}"></script>
<script src="{{asset('js/custom.js')}}"></script>
<!-- Select2 -->
<script src="{{asset('css/select2/js/select2.full.min.js')}}"></script>
<script src="https://code.jquery.com/ui/1.13.0/jquery-ui.js"></script>
<!-- multisellect -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-gtEjrD/SeCtmISkJkNUaaKMoLD0//ElJ19smozuHV6z3Iehds+3Ulb9Bn9Plx0x4" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.14.0-beta2/js/bootstrap-select.min.js" integrity="sha512-FHZVRMUW9FsXobt+ONiix6Z0tIkxvQfxtCSirkKc5Sb4TKHmqq1dZa8DphF0XqKb3ldLu/wgMa8mT6uXiLlRlw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
@stack('scripts')
 <!-- end modal change password -->
 <script type="text/javascript">
    var isClickNavBar = false;
    $("#a_change_password").on("click", function(){
        event.preventDefault()
        var me  = $(this),
            title = me.attr('title'),
            size  = me.attr('size');
            $('#modal-title').text(title);
            $('.modal-dialog').removeClass('modal-full').addClass(size);
        var form = $('.modal-body form');
            form.trigger('reset'),
            form.find('.text-danger').remove(),
            form.find('.vld').removeClass('border-danger');
        $('#modal_upload2').modal('show');
    });
        $('#submitForm').click(function (event) {
        event.preventDefault();
        var form = $('.modal-body form');
        form.find('.text-danger').remove();
        form.find('.vld').removeClass('border-danger');
        
        var data = new FormData(this.form);
        
            $.ajax({
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                url : '/store_change_password',
                method : 'POST',
                data : data,
                processData: false,
                contentType: false,
                success: function (response) {
                    form.trigger('reset');
                    $('#modal_upload2').modal('hide');
                    $('#defaultModal').modal('hide');
                    swal({html:true, title: "Success!", text: "Password berhasil dirubah! <br><br><b>Anda harus login dengan password yang baru!</b> ", type: "success"},
                        function(){ 
                            location.reload();
                        }
                    );
                },
                error : function (xhr) {
                    var res = xhr.responseJSON;
                    if ($.isEmptyObject(res) == false) {
                        $.each(res.errors, function (key, value) {
                            $('#' + key)
                            .closest('.vld')
                            .addClass('border-danger')
                            .after('<span class="form-text text-danger">' + value + '</span>')
                        })
                    }
                }
            })
        });

        var itemFolderFile = document.getElementsByClassName("item-folder-file");
        console.log('jml folder ',itemFolderFile.length)
        for(var i=0; i<itemFolderFile.length;i++){
            var itemName = itemFolderFile[i].getAttribute('name');
            var download = itemFolderFile[i].getAttribute('download');
            var type = itemFolderFile[i].getAttribute('type');
            var isDownload;
            if(type == 1){
                isDownload = download;
            }else{
                isDownload = "hidden";
            }
            var url_download = itemFolderFile[i].getAttribute('url_download');
            var destroy = itemFolderFile[i].getAttribute('destroy');
            var edit = itemFolderFile[i].getAttribute('edit');
            var editRule = itemFolderFile[i].getAttribute('editRule');
            console.log('nama item',itemName);
            var screening = itemName.match(/[.]/g)
            console.log('screening ',itemName+"-"+screening);
            var icons;
            var title_icons;
            console.log(screening);
            if(screening != null){
                var formatFile = itemName.split(".");
                title_icons = "File";
                switch(formatFile[1]){
                    case 'pdf':
                        icons = '{{ asset('storage/icons/pdf.png') }}'
                    break;
                    case 'doc':
                    case 'docx':
                        icons = '{{ asset('storage/icons/word.png') }}'
                    break;
                    case 'txt':
                        icons = '{{ asset('storage/icons/txt.png') }}'
                    break;
                    case 'ppt':
                    case 'pptx':
                        icons = '{{ asset('storage/icons/powerpoint.png') }}'
                    break;
                    case 'xls':
                    case 'xlsx':
                        icons = '{{ asset('storage/icons/excel.png') }}'
                    break;
                    case 'jpg':
                    case 'jpeg':
                    case 'png':
                        icons = '{{ asset('storage/icons/photo.png') }}'
                    break;
                }
            }else{
                icons = '{{ asset('storage/icons/folder.png') }}'
                title_icons = "Folder";
            }
            var currentUrl = window.location.href;
            var urlOpen = currentUrl+"/"+itemName;
            itemFolderFile[i].innerHTML ="<div class='row col-md-12' style='margin:20px'>"+
            "<div onclick='clickProperties(this)' name='"+itemName+"' style='width:200px'><img class='folder' src='"+icons+"' alt='"+title_icons+"' />"+
                "<p style='white-space: initial;width:200px'>"+itemName+"</p>"+
            "</div>"+
            "<div id='box-"+itemName+"' class='box-items'>"+
                "<div><a href='"+urlOpen+"' style='color:#000'>Open</a></div>"+
                "<div "+isDownload+"><a style='color:#000' href='"+url_download+"'>Download</a></div>"+
                "<div><a style='color:#000' class='modal-show edit' title='Rename' href='"+edit+"'>Rename</a></div>"+
                "<div "+editRule+"><a style='color:#000' class='modal-show edit' title='Edit Rule' href='"+edit+"'>Edit Rule</a></div>"+
                "<div><a style='color:#000' href='"+destroy+"' class='btn-delete' title='Delete'>Delete</a></div>"+
            "</div></div>"
        }
        
        function clickProperties(btn){
            var atrName = btn.getAttribute('name');
            var box = document.getElementsByClassName('box-items');
            console.log('ini jml box-items ',box.length);
            for(var i=0;i<box.length; i++){
                var boxId = box[i].getAttribute('id');
                if(boxId == 'box-'+atrName){
                    document.getElementById('box-'+atrName).style.display='block';
                }else{
                    document.getElementById(boxId).style.display='none';
                }
            }
        }

        $(".modal-btn-close").on("click",function(){
            $('#modal').modal('hide');
        })

        $(".close").on("click",function(){
            $('#modal').modal('hide');
        })

        $("#addFolder").on('click',function(){
            // document.getElementById('uploadFileDirectory')
        })

        $("#addFile").on('click',function(){
            console.log('ini clik add file');
            document.getElementById('uploadFileDirectory').innerHTML="<div class='form-group'>TExt</div>"
        })

        $("#nav-bars").on("click",function(){
            console.log('nav bar click');
            var w = document.getElementById('body').offsetWidth;
            var imgLogo = document.getElementById('img-logo');
            var txtLogo = document.getElementById('txt-logo');
            var isShow = imgLogo.style.display;
            isClickNavBar = !isClickNavBar;
            console.log('ini width sidebar ',txtLogo.style.display);
            if(w > 700){
                if(isShow === 'block' ){
                    imgLogo.style.display = "none";
                    txtLogo.style.display = "block";
                }else{
                    imgLogo.style.display = "block";
                    txtLogo.style.display = "none";
                }
            }else{
                imgLogo.style.display = "block";
                txtLogo.style.display = "none";
            }
            console.log('ini width sidebar ',w);
        });

        function refresh(){
            location.reload();
        }

        function onClickMenu(menu,haveAccess){
            // alert(haveAccess)
            if(haveAccess == 1){
                var x = document.getElementsByName("menu-item");
                for(var i = 0; i < x.length; i++){
                    if(i === menu-1){
                        document.getElementById('nav-'+menu).className = "nav-link active";
                    }else{
                        x[i].className = "nav-link";
                    }
                }
            }else{
                swal("Info!", "Anda tidak memiliki akses untuk menu ini!", "success");
            }
            
        }

        function hoverNav(event){
            var w = document.getElementById('main-sidebar').offsetWidth;
            var wBody = document.getElementById('body').offsetWidth;
            var imgLogo = document.getElementById('img-logo');
            var txtLogo = document.getElementById('txt-logo');
            if(wBody > 700){
                if(event.screenX < 80 ){
                    imgLogo.style.display = "block";
                    txtLogo.style.display = "none";
                }else{
                    console.log('ini hover clik ',isClickNavBar );
                    if(isClickNavBar && event.screenX > 80 ){
                        imgLogo.style.display = "none";
                        txtLogo.style.display = "block";
                    }else{
                        imgLogo.style.display = "block";
                        txtLogo.style.display = "none";
                    }
                    
                }
            }else{
                imgLogo.style.display = "block";
                txtLogo.style.display = "none";
            }
            console.log('ini hover clik ',isClickNavBar );
            console.log('ini hover ',wBody);
            console.log('ini hover event ',event.screenX);

            // var isShow = imgLogo.style.display;
            // console.log('ini width sidebar ',txtLogo.style.display);
            // if(isShow === 'block' ){
            //     imgLogo.style.display = "none";
            //     txtLogo.style.display = "block";
            // }else{
            //     imgLogo.style.display = "block";
            //     txtLogo.style.display = "none";
            // }
        }

        $("#a_change_profile").on("click", function(){
            event.preventDefault()
            var me  = $(this),
                title = me.attr('title'),
                size  = me.attr('size');
                $('#modal-title').text(title);
                $('.modal-dialog').removeClass('modal-full').addClass(size);
            var form = $('.modal-body form');
                form.trigger('reset'),
                form.find('.text-danger').remove(),
                form.find('.vld').removeClass('border-danger');
            $('#modal_upload3').modal('show');
        });
            $('#submitForm2').click(function (event) {
            event.preventDefault();
            var form = $('.modal-body form');
            form.find('.text-danger').remove();
            form.find('.vld').removeClass('border-danger');
            
            var data = new FormData(this.form);
            var files = $('.dropify')[0].files[0];
            data.append('file',files);
                $.ajax({
                    headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                    url : '/store_change_profile',
                    method : 'POST',
                    data : data,
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        form.trigger('reset');
                        $('#modal_upload3').modal('hide');
                        $('#defaultModal2').modal('hide');
                        swal({html:true, title: "Success!", text: "Profile berhasil dirubah! ", type: "success"},
                            function(){ 
                                location.reload();
                            }
                        );
                    },
                    error : function (xhr) {
                        var res = xhr.responseJSON;
                        if ($.isEmptyObject(res) == false) {
                            $.each(res.errors, function (key, value) {
                                $('#' + key)
                                .closest('.vld')
                                .addClass('border-danger')
                                .after('<span class="form-text text-danger">' + value + '</span>')
                            })
                        }
                    }
                })
            });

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
            });
        });

        function getSelectValues(idSelect,idText,idValue) {
            var select = document.getElementById(idSelect);
            var options = select && select.options;
            var opt;
            var rule2 = document.getElementById(idText);
            var rule = document.getElementById(idValue);
            var ruleValue = [];
            var ruleText = [];
            if(rule.value.length === 1){
                ruleValue = [rule.value];
            }else if(rule.value.length > 1){
                ruleValue = rule.value.split(',');
            }else{
                ruleValue = [];
            }
            ruleText = rule2.value.length === 1 ? [rule2.value] : rule2.value.split(',');
            // alert(ruleValue);
            for (var i=0, iLen=options.length; i<iLen; i++) {
                opt = options[i];
                if (opt.selected && ruleValue.includes(opt.value) === false ) {
                    opt.style.backgroundColor='rgb(100, 149, 237)';
                    if(ruleValue.length < 1){
                        ruleText = [opt.text]
                    }else{
                        ruleText.push(opt.text);
                    }
                    ruleValue.push(opt.value);
                }else if(opt.selected && ruleValue.includes(opt.value) === true){
                    opt.style.backgroundColor='';
                    for(var x = 0; x < ruleValue.length; x++){
                        if(ruleValue[x] === opt.value){
                            ruleValue.splice(x,1);
                        }
                    }
                    for(var x = 0; x < ruleText.length; x++){
                        if(ruleText[x] === opt.text){
                            ruleText.splice(x,1);
                        }
                    }
                }
            }
            rule2.value= ruleText;
            rule.value= ruleValue;
        }

        var isNS = (navigator.appName == "Netscape") ? 1 : 0;
        if(navigator.appName == "Netscape") document.captureEvents(Event.MOUSEDOWN||Event.MOUSEUP);
        function mischandler(){
        return false;
        }
        function mousehandler(e){
        var myevent = (isNS) ? e : event;
        var eventbutton = (isNS) ? myevent.which : myevent.button;
        if((eventbutton==2)||(eventbutton==3)) return false;
        }
        document.oncontextmenu = mischandler;
        document.onmousedown = mousehandler;
        document.onmouseup = mousehandler;

        document.onkeydown = function(e) {
                if (e.ctrlKey && 
                    (e.keyCode === 67 || 
                    e.keyCode === 86 || 
                    e.keyCode === 85 || 
                    e.keyCode === 117)) {
                    return false;
                } else {
                    return true;
                }
        };
        $(document).keypress("u",function(e) {
        if(e.ctrlKey)
        {
        return false;
        }
        else
        {
        return true;
        }
        });

  </script>
</body>
</html>