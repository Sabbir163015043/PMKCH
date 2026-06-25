@extends('backend.layouts.master')

@section('title')
    Employee Information - Dashboard
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">

    <style>
        .employee-profile-card {
            border-radius: 12px;
            overflow: hidden;
        }

        .employee-img {
            width: 140px;
            height: 140px;
            object-fit: cover;
            border-radius: 12px;
            border: 4px solid #e9ecef;
        }

        .info-box-custom {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            height: 100%;
            border: 1px solid #eee;
        }

        .info-title {
            font-size: 13px;
            color: #777;
            margin-bottom: 4px;
        }

        .info-value {
            font-weight: 600;
            color: #222;
        }

        .history-table th {
            font-size: 14px;
        }

        .history-table td {
            vertical-align: middle;
            font-size: 14px;
        }

        .badge-current {
            background: #28a745;
            color: #fff;
            padding: 6px 10px;
            border-radius: 5px;
            font-size: 12px;
        }

        .employee-name {
            font-size: 24px;
            font-weight: 700;
        }

        .designation-text {
            font-size: 15px;
            color: #666;
            margin-bottom: 10px;
        }
    </style>
@endsection

@section('back-content')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-12 text-center">
                <h1 class="m-0 text-dark">Employee Information</h1>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">

        <!-- Employee Profile -->
        <div class="card card-success employee-profile-card shadow-sm border-0">
            <div class="card-body">

                <div class="row align-items-center">

                    <!-- Left Side -->
                    <div class="col-md-3 text-center">

                        <img src="{{ URL::to($employees->image) }}"
                             class="employee-img">

                        <div class="employee-name mt-3">
                            {{ $employees->name }}
                        </div>

                        {{-- Current Designation --}}
                        <div class="designation-text">
                           <h6>Designation : {{ $histories->where('is_current', 1)->first()->designation->name ?? 'N/A' }} </h6>
                        </div>

                        {{-- Status --}}
                        @if($employees->status == 1)
                            <span class="badge badge-success px-3 py-2">
                                Active
                            </span>
                        @else
                            <span class="badge badge-danger px-3 py-2">
                                Inactive
                            </span>
                        @endif

                    </div>

                    <!-- Right Side -->
                    <div class="col-md-9">
                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <div class="info-box-custom">
                                    <div class="info-title">Employee ID</div>
                                    <div class="info-value">
                                        {{ $employees->employee_id }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="info-box-custom">
                                    <div class="info-title">Phone</div>
                                    <div class="info-value">
                                        {{ $employees->phone }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="info-box-custom">
                                    <div class="info-title">Email</div>
                                    <div class="info-value">
                                        {{ $employees->email }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="info-box-custom">
                                    <div class="info-title">NID</div>
                                    <div class="info-value">
                                        {{ $employees->nid }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="info-box-custom">
                                    <div class="info-title">Gender</div>
                                    <div class="info-value">
                                        {{ $employees->gender }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="info-box-custom">
                                    <div class="info-title">Date Of Birth</div>
                                    <div class="info-value">
                                        {{ \Carbon\Carbon::parse($employees->dob)->format('d F Y') }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="info-box-custom">
                                    <div class="info-title">Joining Date</div>
                                    <div class="info-value">
                                        {{ \Carbon\Carbon::parse($employees->joining_date)->format('d F Y') }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="info-box-custom">
                                    <div class="info-title">Address</div>
                                    <div class="info-value">
                                        {{ $employees->address }}
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>

            </div>
        </div>

        <!-- Employee History -->

        @if($histories->count() > 0)
            <div class="card card-success mt-4">
                <div class="card-header">
                    <h3 class="card-title">Employee History</h3>
                </div>

                <div class="card-body">

                    <div class="table-responsive">

                        <table id="example1" class="table table-bordered table-hover history-table">

                            <thead>
                                <tr>
                                    <th>#SL</th>
                                    <th>Designation</th>
                                    <th>Zone</th>
                                    <th>Branch</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach($histories as $key => $history)

                                    <tr>

                                        <td>{{ $key + 1 }}</td>

                                        <td>
                                            {{ $history->designation->name ?? 'N/A' }}
                                        </td>

                                        <td>
                                            {{ $history->zone->branch_name ?? 'N/A' }}
                                        </td>

                                        <td>
                                            {{ $history->branch->branch_name ?? 'N/A' }}
                                        </td>

                                        <td>
                                            {{ \Carbon\Carbon::parse($history->start_date)->format('d F Y') }}
                                        </td>

                                        <td>
                                            @if($history->end_date)
                                                {{ \Carbon\Carbon::parse($history->end_date)->format('d F Y') }}
                                            @else
                                                <span class="badge badge-success">
                                                    Active
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            @if ($history->is_current == 1)
                                                <span class="badge badge-success">Current</span>
                                            @else
                                                <span class="badge badge-danger">Old</span>
                                            @endif
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>
                        </table>

                    </div>

                </div>
            </div>
        @endif
    </div>
</section>

@endsection

@section('js')

<script src="{{ asset('backend/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('backend/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('backend/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('backend/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>

<script>
    $(function () {

        $("#example1").DataTable({
            responsive: true,
            autoWidth: false,
        });

    });
</script>

@endsection
