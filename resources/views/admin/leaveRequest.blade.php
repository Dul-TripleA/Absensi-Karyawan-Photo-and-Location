@extends('layouts.hrd')

@section('title', 'Leave Request')
@section('page-title', 'Leave Request Data')
@section('page-description', 'Pengajuan Cuti Al Khair')

@section('content')

<div class="bg-white rounded-xl shadow p-6">

    <div class="mb-5">
        <select id="status" class="border rounded-lg px-4 py-2">
            <option value="">Semua Status</option>
            <option value="Pending">Pending</option>
            <option value="Approved">Approved</option>
            <option value="Rejected">Rejected</option>
        </select>
    </div>

    <table id="approvalTable" class="w-full table-auto text-xs">
        <thead>
            <tr>
                <th>No</th>
                <th>Employee</th>
                <th>Employee Code</th>
                <th>Leave Type</th>
                <th>Date</th>
                <th>Total Days</th>
                <th>Status</th>
                <th width="120">Action</th>
            </tr>
        </thead>
    </table>

</div>

@endsection

@push('scripts')
<script>
$(function(){

    let table = $('#approvalTable').DataTable({

        processing: true,
        serverSide: true,

        ajax: {
            url: "{{ route('hrd.leave_request.data') }}",
            data: function(d){
                d.status = $('#status').val();
            }
        },

        columns: [
            {
                data: 'DT_RowIndex',
                name: 'DT_RowIndex',
                searchable:false,
                orderable:false
            },
            {
                data:'employee_name',
                name:'users.name'
            },
            {
                data:'employee_code',
                name:'employees.employee_code'
            },
            {
                data:'leave_type',
                name:'leave_types.leave_type'
            },
            {
                data:'date',
                name:'leave_requests.start_date'
            },
            {
                data:'total_days',
                name:'leave_requests.total_days',
                className:'text-center'
            },
            {
                data:'status',
                name:'leave_approvals.status',
                className:'text-center'
            },
            {
                data:'action',
                searchable:false,
                orderable:false
            }
        ]

    });

    $('#status').on('change', function(){
        table.ajax.reload();
    });

});
</script>
@endpush