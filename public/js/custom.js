$('body').on('click', '.modal-show', function (event) {
	event.preventDefault()
    
	var me  = $(this),
	    url = me.attr('href'),
	    title = me.attr('title'),
        size  = me.attr('size');
    $('#modal-title').text(title);
    $('.modal-dialog').removeClass('modal-full').addClass(size);
	$('#modal-btn-save').removeClass('d-none').text(me.hasClass('edit') ? 'Update' : 'Create');
	$.ajax({
		url: url,
		dataType: 'html',
		success: function (response) {
			$('#modal-body').html(response);
			$('.opt2').each(function() { 
                $(this).select2({ dropdownParent: $(this).parent()});
            })
		}
	});
	$('#modal').modal('show');
});

$(".modal-upload").on("click", function(){
    event.preventDefault()
    var me  = $(this),
        url = me.attr('href'),
	    title = me.attr('title'),
        size  = me.attr('size');
        $('#modal-title2').text(title);
        $('.modal-dialog').removeClass('modal-full').addClass(size);
        $('#submitForm2').removeClass('d-none').text(me.hasClass('edit') ? 'Update' : 'Create');
        $.ajax({
            url: url,
            dataType: 'html',
            success: function (response) {
                $('#modal-body2').html(response);
                $('.opt2').each(function() { 
                    $(this).select2({ dropdownParent: $(this).parent()});
                })
            }
        });
    $('#modal_upload').modal('show');
});

$('#modal-btn-save').click(function (event) {
	event.preventDefault();
	var form = $('#modal-body form'),
	    url = form.attr('action'),
	    // method = $('input[name=_method]').val() == undefined ? 'POST' : 'POST';
        data = new FormData(form[0]);
    form.find('.text-danger').remove();
	form.find('.vld').removeClass('border-danger');
	for (instance in CKEDITOR.instances) 
	{
	    CKEDITOR.instances[instance].updateElement();
	}
	$.ajax({
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
		url : url,
		method : 'POST',
        data : data,
        cache: false,
        processData: false,
        contentType: false,
		success: function (response) {
			form.trigger('reset');
			$('#modal').modal('hide');
			$('#datatable').DataTable().ajax.reload();
			swal("Success!", "Data saved successfully!", "success")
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
			// cek error
			// console.log(errors);
		}
	})
});

$('body').on('click', '.btn-delete', function (event) {
	var form = this;
    event.preventDefault();
    var me = $(this),	
        url = me.attr('href'),
        title = me.attr('title'),
        csrf_token = $('meta[name="csrf-token"]').attr('content');
    swal({
        title: 'Are You sure delete this data ?',
        text: "",
        type: "warning",
        showCancelButton: true,
        confirmButtonColor: "#DD6B55",
        confirmButtonText: "Yes, delete it!",
        closeOnConfirm: false
    },
    function(isConfirm){
	  if (isConfirm) {
            $.ajax({
                url: url,
                type: "POST",
                data: {
                    '_method': 'DELETE',
                    '_token': csrf_token
                },
                success: function (response) {
                    $('#datatable').DataTable().ajax.reload();
                    swal("Deleted!", "Data deleted successfully!", "success")
                },
                error: function (xhr) {
                	swal("Can Not Delete this data ", "The data is already in other data!", "error")
                }
            });
        }
	});
});

$('body').on('click', '.btn-show', function (event) {
    event.preventDefault();

    var me = $(this),
        url = me.attr('href'),
        title = me.attr('title');
        size  = me.attr('size');
    $('#modal-title').text(title);
    $('.modal-dialog').addClass(size);
    $('#modal-btn-save').addClass('d-none');

    $.ajax({
        url: url,
        dataType: 'html',
        success: function (response) {
            $('#modal-body').html(response);
        }
    });

    $('#modal').modal('show');
});

$('body').on('click', '.btn-approve', function (event) {
	var form = this;
    event.preventDefault();
    var me = $(this),	
        url = me.attr('href'),
        title = me.attr('title'),
        csrf_token = $('meta[name="csrf-token"]').attr('content');
    swal({
        title: 'Apakah Anda Yakin ' + title + ' ?',
        text: "",
        type: "warning",
        showCancelButton: true,
        confirmButtonColor: "#DD6B55",
        confirmButtonText: "Yes, Approve!",
        closeOnConfirm: false
    },
    function(isConfirm){
	  if (isConfirm) {
            $.ajax({
                url: url,
                type: "POST",
                data: {
                    '_method': 'PUT',
                    '_token': csrf_token
                },
                success: function (response) {
                    $('#datatable').DataTable().ajax.reload();
                    swal("Approved!", "Data Berhasil di approve.", "success")
                },
                error: function (xhr) {
                	swal("Tidak Bisa " + title + '', "Data tidak berhasil di approve!", "error")
                }
            });
        }
	});
});