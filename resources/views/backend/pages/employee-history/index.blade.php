@extends('backend.layouts.master')

@section('title')
    Employee History - Dashboard
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
@endsection

@section('back-content')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">

                <div class="col-sm-6">
                    <h1>Employee History</h1>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}">Home</a>
                        </li>
                        <li class="breadcrumb-item active">Employee History</li>
                    </ol>
                </div>

            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            <div class="row">

                {{-- ================= LEFT SIDE ================= --}}
                <div class="col-lg-8">

                    <div class="card card-success">

                        <div class="card-header">
                            <h3 class="card-title">All Employee History</h3>
                        </div>

                        <div class="card-body">

                            <table id="category" class="table table-bordered table-striped">

                                <thead>
                                    <tr>
                                        <th>#SL</th>
                                        <th>Employee</th>
                                        <th>Emp ID</th>
                                        <th>Designation</th>
                                        <th>Zone</th>
                                        <th>Branch</th>
                                        <th>Start</th>
                                        <th>End</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @foreach ($histories as $history)
                                        <tr>

                                            <td>{{ $loop->iteration }}</td>

                                            <td>{{ $history->employee->name ?? 'N/A' }}</td>

                                            <td>{{ $history->employee->employee_id ?? 'N/A' }}</td>

                                            <td>{{ $history->designation->name ?? 'N/A' }}</td>

                                            <td>{{ $history->zone->branch_name ?? 'N/A' }}</td>

                                            <td>{{ $history->branch->branch_name ?? 'N/A' }}</td>

                                            <td>
                                                {{ \Carbon\Carbon::parse($history->start_date)->format('d F Y') }}
                                            </td>

                                            <td>
                                                @if ($history->end_date)
                                                    {{ \Carbon\Carbon::parse($history->end_date)->format('d F Y') }}
                                                @else
                                                    <span class="badge badge-success">Active</span>
                                                @endif
                                            </td>

                                            <td>
                                                @if ($history->is_current == 1)
                                                    <span class="badge badge-success">Current</span>
                                                @else
                                                    <span class="badge badge-danger">Old</span>
                                                @endif
                                            </td>

                                            {{-- ACTION --}}
                                            <td>

                                                {{-- EDIT --}}
                                                <button class="btn btn-sm btn-success" data-toggle="modal"
                                                    data-target="#editModal{{ $history->id }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>

                                                {{-- DELETE --}}
                                                <a href="{{ route('admin.history.delete', $history->id) }}"
                                                    onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i>
                                                </a>

                                            </td>

                                        </tr>

                                        {{-- ================= EDIT MODAL ================= --}}
                                        <div class="modal fade" id="editModal{{ $history->id }}">
                                            <div class="modal-dialog modal-lg">

                                                <form action="{{ route('admin.history.update', $history->id) }}"
                                                    method="POST">
                                                    @csrf

                                                    <div class="modal-content">

                                                        <div class="modal-header bg-success">
                                                            <h5>Edit Employee History</h5>
                                                            <button type="button" class="close" data-dismiss="modal">
                                                                <span>&times;</span>
                                                            </button>
                                                        </div>

                                                        <div class="modal-body">

                                                            {{-- Employee --}}
                                                            <div class="form-group">
                                                                <label>Employee</label>
                                                                <select class="form-control select2" name="employee_id">
                                                                    @foreach ($employees as $employee)
                                                                        <option value="{{ $employee->id }}"
                                                                            {{ $history->employee_id == $employee->id ? 'selected' : '' }}>
                                                                            {{ $employee->employee_id }} -
                                                                            {{ $employee->name }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>

                                                            {{-- Designation --}}
                                                            <div class="form-group">
                                                                <label>Designation</label>
                                                                <select class="form-control select2" name="designation_id">
                                                                    @foreach ($designations as $designation)
                                                                        <option value="{{ $designation->id }}"
                                                                            {{ $history->designation_id == $designation->id ? 'selected' : '' }}>
                                                                            {{ $designation->name }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>

                                                            {{-- Zone --}}
                                                            <div class="form-group">
                                                                <label>Zone</label>
                                                                <select class="form-control select2" name="zone_id">
                                                                    @foreach ($zones as $zone)
                                                                        <option value="{{ $zone->id }}"
                                                                            {{ $history->zone_id == $zone->id ? 'selected' : '' }}>
                                                                            {{ $zone->branch_name }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>

                                                            {{-- Branch --}}
                                                            <div class="form-group">
                                                                <label>Branch</label>
                                                                <select class="form-control select2" name="branch_id">
                                                                    @foreach ($branches as $branch)
                                                                        <option value="{{ $branch->id }}"
                                                                            {{ $history->branch_id == $branch->id ? 'selected' : '' }}>
                                                                            {{ $branch->branch_name }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>

                                                            {{-- Start --}}
                                                            <div class="form-group">
                                                                <label>Start Date</label>
                                                                <input type="date" class="form-control" name="start_date"
                                                                    value="{{ $history->start_date }}">
                                                            </div>

                                                            {{-- End --}}
                                                            <div class="form-group">
                                                                <label>End Date</label>
                                                                <input type="date" class="form-control" name="end_date"
                                                                    value="{{ $history->end_date }}">
                                                            </div>

                                                            {{-- Remarks --}}
                                                            <div class="form-group">
                                                                <label>Remarks</label>
                                                                <textarea class="form-control" name="remarks" rows="3">{{ $history->remarks }}</textarea>
                                                            </div>

                                                        </div>

                                                        <div class="modal-footer">
                                                            <button class="btn btn-secondary"
                                                                data-dismiss="modal">Close</button>
                                                            <button class="btn btn-success">Update</button>
                                                        </div>

                                                    </div>

                                                </form>

                                            </div>
                                        </div>
                                    @endforeach

                                </tbody>

                            </table>

                        </div>
                    </div>

                </div>

                {{-- ================= RIGHT SIDE ================= --}}
                <div class="col-lg-4">

                    <form action="{{ route('admin.history.store') }}" method="POST">
                        @csrf

                        <div class="card card-primary">

                            <div class="card-header">
                                <h3>Add Employee History</h3>
                            </div>

                            <div class="card-body">

                                {{-- Employee --}}
                                <div class="form-group">
                                    <label>Employee</label>
                                    <select class="form-control select2" name="employee_id" required>
                                        <option value="">Select</option>
                                        @foreach ($employees as $employee)
                                            <option value="{{ $employee->id }}">
                                                {{ $employee->employee_id }} - {{ $employee->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Designation --}}
                                <div class="form-group">
                                    <label>Designation</label>
                                    <select class="form-control select2" name="designation_id" required>
                                        <option value="">Select</option>
                                        @foreach ($designations as $designation)
                                            <option value="{{ $designation->id }}">{{ $designation->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Zone --}}
                                <div class="form-group">
                                    <label>Zone</label>
                                    <select class="form-control select2" id="zone_id" name="zone_id" required>
                                        <option value="">Select Zone</option>
                                        @foreach ($zones as $zone)
                                            <option value="{{ $zone->id }}">{{ $zone->branch_name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Branch --}}
                                <div class="form-group">
                                    <label>Branch</label>
                                    <select class="form-control select2" id="branch_id" name="branch_id">
                                        <option value="">Select Branch</option>
                                    </select>
                                </div>

                                {{-- Start --}}
                                <div class="form-group">
                                    <label>Start Date</label>
                                    <input type="date" class="form-control" name="start_date" required>
                                </div>

                                {{-- End --}}
                                <div class="form-group">
                                    <label>End Date</label>
                                    <input type="date" class="form-control" name="end_date">
                                </div>

                                {{-- Remarks --}}
                                <div class="form-group">
                                    <label>Remarks</label>
                                    <textarea class="form-control" name="remarks" rows="3"></textarea>
                                </div>

                            </div>

                            <div class="card-footer">
                                <button class="btn btn-success">Submit</button>
                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </div>
    </section>
@endsection

@section('js')
    <script src="{{ asset('backend/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('backend/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('backend/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>

    <script src="{{ asset('backend/plugins/select2/js/select2.full.min.js') }}"></script>

    <script>
        $(function() {
            $("#category").DataTable({
                responsive: true,
                autoWidth: false,
            });

            $('.select2').select2();
        });

        /* AJAX: Zone → Branch */
        $('#zone_id').on('change', function() {

            let zone_id = $(this).val();

            $.ajax({
                url: "{{ route('admin.get.branch.by.zone') }}",
                type: "GET",
                data: {
                    zone_id: zone_id
                },

                success: function(res) {

                    $('#branch_id').html('<option value="">Select Branch</option>');

                    $.each(res, function(key, value) {

                        $('#branch_id').append(
                            `<option value="${value.id}">${value.branch_name}</option>`
                        );

                    });

                }
            });

        });
    </script>
@endsection
