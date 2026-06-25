@extends('backend.layouts.master')

@section('title')
    Add Attendance
@endsection

@section('back-content')

<div class="content-header">
    <div class="container-fluid">
        <h1>Manual Attendance Add</h1>
    </div>
</div>

<div class="container-fluid">

    <div class="card">
        <div class="card-body">

            <form action="{{ route('admin.attendance.store') }}" method="POST">
                @csrf

                <div class="row">

                    <!-- Employee -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Select Employee</label>
                            <select name="user_id" class="form-control" required>
                                <option value="">Select Employee</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">
                                        {{ $user->name }} ({{ $user->branch_name }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Date -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Date</label>
                            <input type="date" name="attendance_date" class="form-control" required>
                        </div>
                    </div>

                    <!-- Check In -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Check In</label>
                            <input type="time" name="check_in" class="form-control" required>
                        </div>
                    </div>

                    <!-- Check Out -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Check Out</label>
                            <input type="time" name="check_out" class="form-control">
                        </div>
                    </div>

                    <!-- Remarks -->
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Remarks</label>
                            <textarea name="remarks" class="form-control"></textarea>
                        </div>
                    </div>

                </div>

                <button class="btn btn-primary">
                    Save Attendance
                </button>

                <a href="{{ route('admin.attendance_list') }}" class="btn btn-secondary">
                    Back
                </a>

            </form>

        </div>
    </div>

</div>

@endsection
