@extends('admin.layout')

@section('content')
<div class="container">
    <h2>Leads</h2>
    <table class="table table-bordered" id="leads-table" style="width:100%">
        <thead>
            <tr>
                <th>#</th>
                <th>id</th>
                <th>name</th>
                <th>email</th>
                <th>phone</th>
                <th>created_at</th>
                <th>Action</th>
            </tr>
        </thead>
    </table>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
@endpush

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script>
$(function () {
  $('#leads-table').DataTable({
    processing: true,
    serverSide: true,
    ajax: "{{ route('admin.leads.data') }}", // <-- IMPORTANT: use the *data* route
    columns: [
      { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
      { data: 'name',       name: 'name' },
      { data: 'email',      name: 'email' },
      { data: 'phone',      name: 'phone' },
      { data: 'created_at', name: 'created_at' },
      { data: 'action',     name: 'action', orderable: false, searchable: false },
    ]
  });
});
</script>

@endpush
