<table id="datatable" class="table table-bordered table-striped table-hover" style="white-space: nowrap;">
  <thead>
      <tr>
        <th>No</th>
        <th>Name</th>
        <th>Email</th>
        <th>Group</th>
        <th>Status</th>
        <th>Last Login At</th>
        <th>Last Login IP</th>
        <th>Created At</th>
        <th>Created By</th>
        <th>Updated At</th>
        <th>Updated By</th>
        <th>Action</th>
      </tr>
  </thead>
</table>
@push('scripts')
<script>
var DatatableButtonsHtml5 = function() {
var _componentDatatableButtonsHtml5 = function() {
    if (!$().DataTable) {
        console.warn('Warning - datatables.min.js is not loaded.');
        return;
    }
    $.extend( $.fn.dataTable.defaults, {
        autoWidth: false,
        dom: '<"datatable-header"fBl><"datatable-scroll-wrap"t><"datatable-footer"ip>',
        language: {
            search: '<span>Filter:</span> _INPUT_',
            searchPlaceholder: 'Type to filter...',
            lengthMenu: '<span>Show:</span> _MENU_',
            paginate: { 'first': 'First', 'last': 'Last', 'next': $('html').attr('dir') == 'rtl' ? '&larr;' : '&rarr;', 'previous': $('html').attr('dir') == 'rtl' ? '&rarr;' : '&larr;' }
        }
    });
    $('#datatable').DataTable({
        ajax: "{{ route('table.user') }}",
        columns: [
            {data: 'DT_RowIndex', name: 'id'},
            {data: 'name', name: 'name'},
            {data: 'email', name: 'email'},
            {data: 'name_group', name: 'name_group'},
            {data: 'status', name: 'status'},
            {data: 'last_login_at', name: 'last_login_at'},
            {data: 'last_login_ip', name: 'last_login_ip'},
            {data: 'created_at', name: 'created_at'},
            {data: 'created_by', name: 'created_by'},
            {data: 'updated_at', name: 'updated_at'},
            {data: 'updated_by', name: 'updated_by'},
            {data: 'action', name: 'action'}
        ],
        buttons: {            
            buttons: 
            [
                { extend: 'copyHtml5', className: 'btn btn-light', exportOptions: { columns: ':visible' } },
                { extend: 'excelHtml5', className: 'btn btn-light', exportOptions: { columns: ':visible'} },
                { extend: 'pdfHtml5', className: 'btn btn-light', exportOptions: { columns: ':visible' } },
                { extend: 'colvis', text: '<i class="icon-three-bars"></i>', className: 'btn bg-blue btn-icon dropdown-toggle' }
            ]
        }
    });
};
var _componentSelect2 = function() {
    if (!$().select2) {
        console.warn('Warning - select2.min.js is not loaded.');
        return;
    }
    $('.dataTables_length select').select2({
        minimumResultsForSearch: Infinity,
        dropdownAutoWidth: true,
        width: 'auto'
    });
};
return {
    init: function() {
        _componentDatatableButtonsHtml5();
        _componentSelect2();
    }
}
}();
document.addEventListener('DOMContentLoaded', function() {
DatatableButtonsHtml5.init();
});
</script>
@endpush