<table id="datatable" class="table table-bordered table-striped table-hover" style="white-space: nowrap;">
    <thead>
        <tr style="text-align: center">
          <th rowspan="2">No</th>
          <th rowspan="2">Tanggal</th>
          <th rowspan="2">Customer</th>
          <th rowspan="2">Status<br>Pelaksanaan</th>
          <th colspan="4">Plan</th>
          <th colspan="2">Jumlah</th>
          <th rowspan="2">Action</th>
        </tr>
        <tr>          
          <th>Skema</th>
          <th>Asesor</th>
          <th>TUK</th>          
          <th>Bln</th>
          <th>Plan</th>
          <th>Actual</th> 
        </tr>
    </thead>
  </table>
  @push('scripts')
  <script>
      $('#datatable').DataTable({
          responsive: true,
          ajax: "{{ route('table.calendar') }}",
          columns: [
              {data: 'DT_RowIndex', name: 'id'},
              {data: 'date', name: 'date'},
              {data: 'customer', name: 'customer'},
              {data: 'status', name: 'status'},
              {data: 'skema', name: 'skema'},
              {data: 'asesor', name: 'asesor'},
              {data: 'tuk', name: 'tuk'},              
              {data: 'bln', name: 'bln'},
              {data: 'plan', name: 'plan'},
              {data: 'actual', name: 'actual'},
              {data: 'action', name: 'action'}
          ],
      });
  </script>
  @endpush