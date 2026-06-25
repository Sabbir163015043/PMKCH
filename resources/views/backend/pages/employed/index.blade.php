@extends('backend.layouts.master')

@section('title')
    Employee List - {{ $website->title }}
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    {{-- select2 --}}
    <link rel="stylesheet" href="{{ asset('backend/plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
    <style>
        .new-user{
            position: absolute;
            margin: -4px 0 0px 65px;
        }
        .days-column {
            width: 180px;
        }

        .comments-column {
            width: 140px;
        }
    </style>
@endsection

@section('back-content')
<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark">Employee</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">All Employee</li>
          </ol>
        </div><!-- /.col -->
      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content-header -->
  @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
        <div class="card card-success">
            <div class="card-header">
              <div class="row">
                  <div class="col-10"><h3 class="card-title">All Employee</h3></div>
                  <div class="col-2">
                    <button type="button" class="btn btn-light btn-sm" data-toggle="modal" data-target="#modal-lg" style=" margin-left: -38px;"><i class="fas fa-briefcase-medical"></i> Add Employee</button>
                  </div>
              </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <tr>
                            <th width="5%">#SL</th>
                            <th width="5%">Employe ID</th>
                            <th width="10%">Name</th>
                            <th width="10%">Email</th>
                            <th width="7%">Phone</th>
                            <th width="8%">NID</th>
                            <th width="5%">Joining Date</th>
                            <th width="5%">Gender</th>
                            <th width="5%">Photo</th>
                            <th width="5%">Status</th>
                            <th width="15%">Action</th>
                        </tr>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($employeds as $key=>$employed)
                        <tr>
                            <td>{{$loop->index+1}}</td>
                            <td>{{$employed->employee_id}}</td>
                            <td>{{$employed->name}}</td>
                            <td>{{$employed->email}}</td>
                            <td>{{$employed->phone}}</td>
                            <td>{{$employed->nid}}</td>
                            <td>{{$employed->joining_date}}</td>
                            <td>{{$employed->gender}}</td>
                            <td>
                               <img src="{{ URL::to($employed->image) }}" alt="Image" style="height: 60px; width: 60px;">
                            </td>
                             <td>
                                @if($employed->status == 1)
                                    <span class="right badge badge-success"> Active </span>
                                @else
                                <span class="right badge badge-danger">Deactive</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.employe.view',$employed->id) }}" class="btn btn-success btn-sm" target="_blank"><i class="fas fa-eye"></i></a>
                                @if($employed->created_at->diffInHours(now()) < 24)
                                    <a href="{{ route('admin.employe.edit',$employed->id) }}" class="btn btn-success btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                @endif
                                @if($employed->created_at->diffInHours(now()) < 24)
                                <a onclick="return confirm('Are you sure? Please check again.')" href="{{ route('admin.employe.delete',$employed->id) }}" class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i></a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
              </table>
            </div>
        </div>
    </div><!-- /.container-fluid -->
    @include('backend.pages.employed.add')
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
        $(function () {
          $("#example1").DataTable({
            "responsive": true,
            "autoWidth": false,
          });
          $('#example2').DataTable({
            "paging": true,
            "lengthChange": false,
            "searching": false,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
          });
        });

        $(function () {
            $('.select2').select2();
        });

        // this function for image show when select image to upload database------------
        function readURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function (e){
                    $('#photo')
                        .attr('src', e.target.result)
                        .width(80)
                        .height(80);
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endsection
