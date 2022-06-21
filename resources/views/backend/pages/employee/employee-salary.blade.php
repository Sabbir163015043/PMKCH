@extends('backend.layouts.master')

@section('title')
Employee Salary - Dashboard
@endsection

@section('css')
<link rel="stylesheet" href="{{ asset('backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
{{-- select2 --}}
<link rel="stylesheet" href="{{ asset('backend/plugins/select2/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('backend/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
@endsection

@section('back-content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">Employee Salary</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">All Employee Salary</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row">
            <div class="col-lg-8 col-md-8 col-12">
                <!-- small box -->
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title">All Employee Salary</h3>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <table id="category" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th width="5%">#SL</th>
                                    <th width="10%">Name</th>
                                    <th width="10%">Phone</th>
                                    <th width="10%">Date</th>
                                    <th width="10%">Amount</th>
                                    <th width="30%">Remark</th>
                                    <th width="5%">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($employeeSalary as $key=>$employeeSalary)
                                    @php
                                        $c_employee = App\Models\Admin\Employee::find($employeeSalary->employee_id);
                                    @endphp
                                    @if($c_employee)
                                        <tr>
                                            <td>{{$loop->index+1}}</td>
                                            <td>{{ $c_employee->name }}</td>
                                            <td>{{ $c_employee->phone }}</td>
                                            <td>{{ \Carbon\Carbon::parse($employeeSalary->salary_date)->format('d-m-Y') }}</td>
                                            <td>{{ $employeeSalary->salary_amount }} Tk</td>
                                            <td>{{ $employeeSalary->remark }}</td>
                                            <td>
                                                <a href="{{ route('admin.employee-salary.delete',$employeeSalary->id) }}" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></a>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- ./col -->
            </div>
            <div class="col-lg-4 col-md-4 col-12">
                <!-- small box -->
                <form action="{{ route('admin.employee-salary.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">New Salary Payment</h3>
                        </div>
                        <div class="card-body">

                            <div class="form-group">
                                <label for="name">Employee</label>
                                <select class="form-control select2" style="width: 100%;" required name="employee_id" id="cr_employee_id">
                                    <option selected="selected" value="">Select employee</option>
                                    @foreach ($employees as $employee)
                                        <option value="{{ $employee->id }}" >{{ $employee->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="salary_amount">Amount</label>
                                <input type="number" class="form-control" id="cr_salary_amount" name="salary_amount" required value="0" min="0">
                            </div>

                            <div class="form-group">
                                <label for="salary_date">Date</label>
                                <input type="date" class="form-control" id="salary_date" name="salary_date" value="{{ date('Y-m-d') }}">
                            </div>

                            <div class="form-group">
                                <label for="nid_no">Remark</label>
                                <textarea class="form-control" name="remark" id="remark" cols="30" rows="3"></textarea>
                            </div>

                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-success">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
            <!-- ./col -->
            <!-- /.row -->
        </div><!-- /.container-fluid -->
</section>
<!-- /.content -->
@endsection

@section('js')
<script src="{{ asset('backend/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('backend/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('backend/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('backend/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
<!-- Select2 -->
<script src="{{ asset('backend/plugins/select2/js/select2.full.min.js') }}"></script>

<script>
    $(function() {
        $("#category").DataTable({
            "responsive": true
            , "autoWidth": false
        , });
        $('#example2').DataTable({
            "paging": true
            , "lengthChange": false
            , "searching": false
            , "ordering": true
            , "info": true
            , "autoWidth": false
            , "responsive": true
        , });
    });

    $(function() {
        $('.select2').select2();
    });


    // Get salary---------------
    $(document).ready(function () {
        $('#cr_employee_id').on('change',function(e) {
            var cr_employee_id = e.target.value;
            console.log(cr_employee_id);
            $.ajax({
                url:"{{ route('admin.get.salary') }}",
                type:"POST",
                data: {
                    cr_employee_id: cr_employee_id,
                    _token: '{{ csrf_token() }}',
                },
                success:function (data) {
                    $('#cr_salary_amount').val(data.salary);
                }
            })
        });
    });

</script>
@endsection
