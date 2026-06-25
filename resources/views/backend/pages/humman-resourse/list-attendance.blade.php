@extends('backend.layouts.master')

@section('title')
    {{ $website->title }}
@endsection

@section('css')
<link rel="stylesheet" href="{{ asset('backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
<style>
    .map-box{
        width:120px;
        height:80px;
        border-radius:10px;
        overflow:hidden;
        box-shadow:0 3px 10px rgba(0,0,0,0.2);
    }

    .map-box iframe{
        width:100%;
        height:100%;
        border:0;
    }
    .select2-container .select2-selection--single {
    height: calc(2.25rem + 2px) !important;
    border: 1px solid #ced4da !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: calc(2.25rem + 2px) !important;
        padding-left: 12px !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px !important;
    }
    .select2-container--default .select2-selection--single {
        height: 38px !important;
        display: flex !important;
        align-items: center !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: normal !important;
        padding-left: 12px !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 38px !important;
    }
</style>
@endsection

@section('back-content')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Attendance List</h1>

            </div>
        </div>
    </div>
</div>

<div class="col-sm-6 text-right">
    <a href="{{ route('admin.attendance.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add Attendance
    </a>
</div>

<div class="card shadow-sm mb-3">
    <div class="card-body">

        <form method="GET">
    <div class="row align-items-end">

        <!-- Employee -->
        <div class="col-md-3 mb-2">
            <label class="form-label">
                <i class="fas fa-user"></i> Employee Name & ID
            </label>

            <select name="user_id" class="form-control select2">
                <option value="">All Employee</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}"
                        {{ request('user_id') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }} - (  {{ $user->employe_id ?? 'N/A' }} )
                    </option>
                @endforeach
            </select>
        </div>

        <!-- From Date -->
        <div class="col-md-3 mb-2">
            <label class="form-label">
                <i class="fas fa-calendar-alt"></i> From Date
            </label>
            <input type="date"
                   name="from_date"
                   value="{{ request('from_date') }}"
                   class="form-control">
        </div>

        <!-- To Date -->
        <div class="col-md-3 mb-2">
            <label class="form-label">
                <i class="fas fa-calendar-check"></i> To Date
            </label>
            <input type="date"
                   name="to_date"
                   value="{{ request('to_date') }}"
                   class="form-control">
        </div>

        <!-- Filter -->
        <div class="col-md-2 mb-2">
            <button type="submit" class="btn btn-primary btn-block">
                <i class="fas fa-filter"></i> Filter
            </button>
        </div>

        <!-- Reset -->
        <div class="col-md-1 mb-2">
            <a href="{{ route('admin.attendance') }}"
               class="btn btn-outline-secondary btn-block">
                <i class="fas fa-sync-alt"></i>
            </a>
        </div>

    </div>
</form>

    </div>
</div>


<div class="card">
    <div class="card-body">

        <table id="example1" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>SL</th>
                    <th>Employee Name</th>
                    <th>Branch Name</th>
                    <th>Date</th>
                    <th>Check In</th>
                    <th>Check In Image</th>
                    <th>Check Out</th>
                    <th>Check Out Image</th>
                    <th>Status</th>
                    <th>Check In  Location</th>
                    <th>Check Out Location</th>
                    <th>Late Minutes</th>
                    <th>Work Duration</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach($todayAttendances as $key => $attendance)
                <tr>
                    <td>{{ $key+1 }}</td>
                    <td>{{ $attendance->user->name ?? 'N/A' }}</td>
                    <td>
                        @if($attendance->user && $attendance->user->branch)

                            {{ $attendance->user->branch->branch_name }}
                            ({{ $attendance->user->branch->branch_code ?? 'N/A' }})

                        @else

                            N/A

                        @endif
                    </td>
                    <td>{{ $attendance->attendance_date }}</td>
                    <td>{{ $attendance->check_in }}</td>
                    <td>
                        @if($attendance->checkin_image)
                            <img src="{{ asset('attendance/'.$attendance->checkin_image) }}"
                                width="80">
                        @endif
                    </td>
                    <td>{{ $attendance->check_out ?? '--' }}</td>
                    <td>
                        @if($attendance->checkout_image)
                            <img src="{{ asset('attendance/'.$attendance->checkout_image) }}"
                                width="80">
                        @endif
                    </td>
                    <td>
                        @if($attendance->status == 'Present')
                            <span class="badge badge-success">Present</span>
                        @elseif($attendance->status == 'Late')
                            <span class="badge badge-warning">Late</span>
                        @elseif($attendance->status == 'Absent')
                            <span class="badge badge-danger">Absent</span>
                        @endif
                    </td>
                    <td>
                        <a href="https://www.google.com/maps?q={{ $attendance->checkin_latitude }},{{ $attendance->checkin_longitude }}"
                        target="_blank">

                            <div class="map-box">
                                <iframe
                                    src="https://www.google.com/maps?q={{ $attendance->checkin_latitude }},{{ $attendance->checkin_longitude }}&output=embed"
                                    frameborder="0">
                                </iframe>
                            </div>

                        </a>
                    </td>
                    <td>
                        @if($attendance->checkout_latitude && $attendance->checkout_longitude)
                            <a href="https://www.google.com/maps?q={{ $attendance->checkout_latitude }},{{ $attendance->checkout_longitude }}"
                            target="_blank">

                                <div class="map-box">
                                    <iframe
                                        src="https://www.google.com/maps?q={{ $attendance->checkout_latitude }},{{ $attendance->checkout_longitude }}&output=embed"
                                        frameborder="0">
                                    </iframe>
                                </div>

                            </a>

                        @else
                            {{-- Blank cell --}}
                        @endif
                    </td>
                    <td>
                         @if($attendance->late_minutes > 0)
                            {{ floor($attendance->late_minutes / 60) }} Hours
                            {{ $attendance->late_minutes % 60 }} Minutes
                        @else
                            In Time
                        @endif
                    </td>
                    <td>{{ $attendance->work_duration ?? '--' }}</td>

                    <td>

                        <button type="button"
                                class="btn btn-success btn-sm"
                                data-toggle="modal"
                                data-target="#editModal{{ $attendance->id }}">
                            <i class="fas fa-edit"></i>
                        </button>

                        <a onclick="return confirm('Are you sure?')"
                           href="{{ route('admin.attendance.delete',$attendance->id) }}"
                           class="btn btn-danger btn-sm">
                            <i class="fas fa-trash-alt"></i>
                        </a>
                    </td>
                </tr>


                <!-- Edit Modal -->
                <div class="modal fade" id="editModal{{ $attendance->id }}">
                    <div class="modal-dialog">
                        <div class="modal-content">

                            <form action="{{ route('admin.attendance.update',$attendance->id) }}"
                                  method="POST">
                                @csrf

                                <div class="modal-header">
                                    <h4>Edit Attendance</h4>
                                    <button type="button"
                                            class="close"
                                            data-dismiss="modal">
                                        &times;
                                    </button>
                                </div>

                                <div class="modal-body">

                                    <div class="form-group">
                                        <label>Check In</label>
                                        <input type="time"
                                               name="check_in"
                                               value="{{ $attendance->check_in }}"
                                               class="form-control">
                                    </div>

                                    <div class="form-group">
                                        <label>Check Out</label>
                                        <input type="time"
                                               name="check_out"
                                               value="{{ $attendance->check_out }}"
                                               class="form-control">
                                    </div>

                                    <div class="form-group">
                                        <label>Status</label>
                                        <select name="status"
                                                class="form-control">
                                            <option value="Present"
                                                {{ $attendance->status == 'Present' ? 'selected' : '' }}>
                                                Present
                                            </option>

                                            <option value="Late"
                                                {{ $attendance->status == 'Late' ? 'selected' : '' }}>
                                                Late
                                            </option>

                                            <option value="Absent"
                                                {{ $attendance->status == 'Absent' ? 'selected' : '' }}>
                                                Absent
                                            </option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Remarks</label>
                                        <textarea name="remarks"
                                                  class="form-control">{{ $attendance->remarks }}</textarea>
                                    </div>

                                </div>

                                <div class="modal-footer">
                                    <button type="submit"
                                            class="btn btn-primary">
                                        Update
                                    </button>
                                </div>

                            </form>

                        </div>
                    </div>
                </div>

                @endforeach
            </tbody>
        </table>

    </div>
</div>

@endsection


@section('js')
<script src="{{ asset('backend/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('backend/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('backend/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('backend/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(function () {
        $("#example1").DataTable({
            responsive: true,
            autoWidth: false,
        });
    });
    $(document).ready(function () {
    $('.select2').select2({
        placeholder: 'Select Employee',
        allowClear: true,
        width: '100%'
    });
});
</script>
@endsection
