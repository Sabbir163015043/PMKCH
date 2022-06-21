@extends('backend.layouts.master')

@section('title')
Employee List - Dashboard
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
                <h1 class="m-0 text-dark">Employee List</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">All Employee List</li>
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
            <div class="col-lg-9 col-md-9 col-12">
                <!-- small box -->
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title">All Employee List</h3>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <table id="category" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th width="5%">#SL</th>
                                    <th width="8%">Image</th>
                                    <th width="10%">Name</th>
                                    <th width="10%">Phone</th>
                                    <th width="10%">Email</th>
                                    <th width="10%">Address</th>
                                    <th width="10%">NID</th>
                                    <th width="10%">Joining Data</th>
                                    <th width="8%">Salary</th>
                                    <th width="10%">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($employees as $key=>$employee)
                                <tr>
                                    <td>{{$loop->index+1}}</td>
                                    <td>
                                        <img src="{{ URL::to($employee->image) }}" alt="{{ $employee->name }}" style="height: 60px; width: 60px;">
                                    </td>
                                    <td>{{ $employee->name }}</td>
                                    <td>{{ $employee->phone }}</td>
                                    <td>{{ $employee->email }}</td>
                                    <td>{{ $employee->address }}</td>
                                    <td>{{ $employee->nid_no }}</td>
                                    <td>{{ \Carbon\Carbon::parse($employee->joining_date)->format('d-m-Y') }}</td>
                                    <td>{{ $employee->salary }}Tk</td>
                                    <td>
                                        <a href="" class="btn btn-success btn-sm" data-toggle="modal" data-target="#edit_{{$key}}"><i class="fas fa-edit"></i></a>
                                        <a onclick="return confirm('Are you sure? Please check again.')" href="{{ route('admin.employee.delete',$employee->id) }}" class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i></a>

                                    </td>
                                </tr>
                                <div class="modal fade" id="edit_{{$key}}" tabindex="-1" role="dialog" aria-labelledby="divisionEditModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <form action="{{ route('admin.employee.update',$employee->id) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="modal-content">
                                                <div class="modal-body">
                                                    <div class="form-group">
                                                        <label for="name"> Name</label>
                                                        <input type="text" class="form-control" id="name" name="name" required value="{{ $employee->name }}" placeholder="Enter Category Name">
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="phone">Phone</label>
                                                        <input type="text" class="form-control" id="phone" name="phone" required value="{{ $employee->phone }}" placeholder="Enter employee Phone">
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="email">Email</label>
                                                        <input type="email" class="form-control" id="email" name="email" value="{{ $employee->email }}" placeholder="Enter employee Email">
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="nid_no">NID No</label>
                                                        <input type="text" class="form-control" id="nid_no" name="nid_no" value="{{ $employee->nid_no }}" placeholder="Enter employee NID">
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="address">Address</label>
                                                        <input type="text" class="form-control" id="address" name="address" value="{{ $employee->address }}" placeholder="Enter employee Address">
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="joining_date">Joining Data</label>
                                                        <input type="date" class="form-control" id="joining_date" name="joining_date" value="{{ \Carbon\Carbon::parse($employee->joining_date)->format('Y-m-d') }}">
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="salary">Salary</label>
                                                        <input type="number" class="form-control" id="salary" name="salary" value="{{ $employee->salary }}" min="0">
                                                    </div>

                                                    <div class="form-group row">
                                                        <div class="col-lg-12 col-md-12 col-12">
                                                            <label for="image"> Image</label>
                                                            <div class="input-group">
                                                                <div class="custom-file">
                                                                    <input type="file" class="custom-file-input upload" id="image" name="image" type="file" accept="image/*" onchange="readURL(this);">
                                                                    <label class="custom-file-label" for="image">Choose file</label>
                                                                </div>
                                                                <div class="input-group-append">
                                                                    <span class="input-group-text" id="">Upload</span>
                                                                </div>
                                                                @if ($errors->has('image'))
                                                                <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                                                                    Feature image is erquired.
                                                                </div>
                                                                @endif
                                                            </div><br>
                                                            <div class="newEmployeeUploadImg"><img id="photo" src="#" /></div>
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                    <button type="submit" class="btn btn-success">Update</button>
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
                <!-- ./col -->
            </div>
            <div class="col-lg-3 col-md-3 col-12">
                <!-- small box -->
                <form action="{{ route('admin.employee.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">New employee List</h3>
                        </div>
                        <div class="card-body">

                            <div class="form-group">
                                <label for="name">Name</label>
                                <input type="text" class="form-control" id="name" name="name" required placeholder="Enter employee Name">
                            </div>

                            <div class="form-group">
                                <label for="phone">Phone</label>
                                <input type="text" class="form-control" id="phone" name="phone" required placeholder="Enter employee Phone">
                            </div>

                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="Enter employee Email">
                            </div>

                            <div class="form-group">
                                <label for="nid_no">NID No</label>
                                <input type="text" class="form-control" id="nid_no" name="nid_no" placeholder="Enter employee NID">
                            </div>

                            <div class="form-group">
                                <label for="address">Address</label>
                                <input type="text" class="form-control" id="address" name="address" placeholder="Enter employee Address">
                            </div>

                            <div class="form-group">
                                <label for="joining_date">Joining Data</label>
                                <input type="date" class="form-control" id="joining_date" name="joining_date" value="{{ date('Y-m-d') }}">
                            </div>

                            <div class="form-group">
                                <label for="salary">Salary</label>
                                <input type="number" class="form-control" id="salary" name="salary" value="0" min="0">
                            </div>

                            <div class="form-group row">
                                <div class="col-lg-12 col-md-12 col-12">
                                    <label for="image">Image</label>
                                    <div class="input-group">
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input upload" id="image" name="image" type="file" accept="image/*" onchange="readURL(this);">
                                            <label class="custom-file-label" for="image">Choose file</label>
                                        </div>
                                        <div class="input-group-append">
                                            <span class="input-group-text" id="">Upload</span>
                                        </div>
                                        @if ($errors->has('image'))
                                        <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                                            Feature image is erquired.
                                        </div>
                                        @endif
                                    </div><br>
                                    <div class="newEmployeeUploadImg"><img id="photo" src="#" /></div>
                                </div>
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

</script>
@endsection
