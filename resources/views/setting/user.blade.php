<table id="datatable" class="table table-bordered table-striped table-hover" style="white-space: nowrap;">
    <thead>
        <tr>
          <th>No</th>
          <th>Name</th>
          <th>Email</th>
          <th>Rule</th>
          <th>Jabatan</th>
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
      $('#datatable').DataTable({
          responsive: true,
          ajax: "{{ route('table.user') }}",
          columns: [
              {data: 'DT_RowIndex', name: 'id'},
              {data: 'name', name: 'name'},
              {data: 'email', name: 'email'},
              {data: 'name_rule', name: 'name_rule'},
              {data: 'jabatan', name: 'jabatan'},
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
  
  </script>
  @endpush