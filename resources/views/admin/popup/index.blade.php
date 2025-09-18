@extends('admin.layout')

@section('title','Leads')
<style>
    .gap-3{
        gap: 10px;
    }
</style>
@section('content')

<!-- Breadcrumb -->
<div class="breadcrumb-holder">
    <div class="container-fluid">
        <ul class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dash') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Leads</li>
        </ul>
    </div>
</div>

<section>
    <div class="container-fluid">
        <!-- Header -->
        <header>
            <div class="row">
                <div class="col-md-7">
                    <h2 class="h3 display">Leads</h2>
                </div>
                <div class="col-md-5 d-flex justify-content-end gap-3">
                    <!-- Export button -->
                    <a href="javascript:void(0);" id="export-excel" class="btn btn-primary rounded-pill">
                        <i class="fas fa-download me-1"></i> Export
                    </a>

                    <!-- Date filter -->
                    <select id="period-filter" class="form-select form-select-sm ms-2" style="width: 180px;">
                        <option value="today">Today</option>
                        <option value="7" selected>Last 7 days</option>
                        <option value="30">Last 30 days</option>
                        <option value="90">Last 90 days</option>
                        <option value="all">All time</option>
                    </select>
                </div>
            </div>
        </header>

        <!-- Table Card -->
        <div class="card mt-3">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table id="popup-table" class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Created At</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('page-script')
<!-- Bootstrap 5 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- DataTables Bootstrap 5 CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables + Bootstrap 5 -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(function () {
    let table = $('#popup-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('popup.list') }}",
            data: function (d) {
                d.period = $('#period-filter').val();
            }
        },
        order: [[0, 'desc']],
        columns: [
            { data: 'id', name: 'id', render: (data, type, row, meta) => meta.row + 1 }, // numbering
            { data: 'name', name: 'name' },
            { data: 'email', name: 'email' },
            { data: 'phone', name: 'phone' },
            { data: 'created_at', name: 'created_at' }
        ]
    });

    // Reload on period change
    $('#period-filter').on('change', () => table.ajax.reload());

    // Export
    $('#export-excel').on('click', function () {
        let params = { period: $('#period-filter').val() };
        window.location.href = "{{ route('popup.export') }}?" + $.param(params);
    });
});

// Delete function
function deletePopup(id) {
    if(confirm("Are you sure you want to delete this record?")){
        $.ajax({
            url: "{{ url('admin/popup-submissions') }}/" + id,
            type: 'DELETE',
            data: { _token: "{{ csrf_token() }}" },
            success: function(res){
                $('#popup-table').DataTable().ajax.reload();
                alert(res.message);
            }
        });
    }
}
</script>
@endsection
