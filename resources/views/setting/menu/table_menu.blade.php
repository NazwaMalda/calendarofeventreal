<table id="datatable" class="table table-bordered table-striped table-hover" style="white-space: nowrap;">
    <thead>
        <tr>
          <th>No</th>
          <th>Name</th>
          <th>Destination</th>
          <th>Sequence</th>
          <th>Icon</th>
          <th>Rule</th>
          <th>Status</th>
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
          ajax: "{{ route('table.menu') }}",
          columns: [
              {data: 'DT_RowIndex', name: 'id'},
              {data: 'name', name: 'name'},
              {data: 'destination', name: 'destination'},
              {data: 'sequence', name: 'sequence'},
              {data: 'icon', name: 'icon'},
              {data: 'rule', name: 'rule'},
              {data: 'status', name: 'status'},
              {data: 'created_at', name: 'created_at'},
              {data: 'created_by', name: 'created_by'},
              {data: 'updated_at', name: 'updated_at'},
              {data: 'updated_by', name: 'updated_by'},
              {data: 'action', name: 'action'}
          ],
      });
  </script>
  @endpush