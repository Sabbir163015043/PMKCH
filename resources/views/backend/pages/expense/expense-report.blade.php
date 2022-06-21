@extends('backend.layouts.master')

@section('title')
Employee Salary Report - Dashboard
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
                <h1 class="m-0 text-dark">Employee Salary Report</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">All Employee Salary Report</li>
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
            <div class="col-lg-12 col-md-12 col-12">
                <!-- small box -->
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title">All Employee Salary Report</h3>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <table id="category" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th width="5%">#SL</th>
                                    <th width="10%">Name</th>
                                    <th width="10%">Date</th>
                                    <th width="10%">Amount</th>
                                    <th width="30%">Remark</th>
                                    <th width="5%">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($expenses as $key=>$expense)
                                    @php
                                        $exp_cat = App\Models\Admin\ExpenseCategory::find($expense->cat_id);
                                    @endphp
                                    <tr>
                                        <td>{{$loop->index+1}}</td>
                                        <td>
                                            @if ($exp_cat)
                                                {{ $exp_cat->name }}
                                            @else
                                                No Specific
                                            @endif
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($expense->expense_date)->format('d-M-Y') }}</td>
                                        <td>{{ $expense->expense_amount }} Tk</td>
                                        <td>{{ $expense->remark }}</td>
                                        <td>
                                            <a href="" class="btn btn-success btn-sm" data-toggle="modal" data-target="#edit_{{$key}}"><i class="fas fa-edit"></i></a>
                                            <a href="{{ route('admin.expense.delete',$expense->id) }}" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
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
