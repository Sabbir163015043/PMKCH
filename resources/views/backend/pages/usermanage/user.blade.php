@extends('backend.layouts.master')

@section('title')
    {{ $website->title }}
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    {{-- select2 --}}
    <link rel="stylesheet" href="{{ asset('backend/plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
    <style>
    .new-user{
        white-space: nowrap;
    }

    .table-responsive{
        overflow-x:auto;
    }

    table td,
    table th{
        white-space: nowrap;
        vertical-align: middle !important;
    }

    .user-img{
        width:60px;
        height:60px;
        object-fit:cover;
        border-radius:6px;
    }

    @media(max-width:767px){

        .content-header .row{
            text-align:center;
        }

        .breadcrumb{
            float:none !important;
            justify-content:center;
        }

        .user-header{
            flex-direction:column;
            align-items:flex-start;
        }

        .new-user{
            width:100%;
        }

        .new-user button{
            width:100%;
        }

        table{
            font-size:13px;
        }

    }

</style>
    </style>
@endsection

@section('back-content')
<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark">User</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">All Users</li>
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
                  <div class="col-10"><h3 class="card-title">All Users</h3></div>
                  <div class="col-2">
                    <button type="button" class="btn btn-light btn-sm" data-toggle="modal" data-target="#modal-lg"><i class="fas fa-user-plus"></i> New User</button>
                  </div>
              </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <div class="table-responsive">
                    <table id="example1" class="table table-bordered table-striped">
                        <thead>
                        <tr>
                            <th width="6%">#SL</th>
                            <th width="7%">Image</th>
                            <th width="7%">User Name</th>
                            <th width="4%">Zone Name</th>
                            <th width="4%">Branch Name</th>
                            <th width="4%">Branch Code</th>
                            <th width="4%">Employee ID</th>
                            <th width="6%">Email</th>
                            <th width="6%">Phone</th>
                            <th width="6%">Role</th>
                            <th width="6%">Action</th>
                        </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $key=>$user)
                                <tr>
                                    <td>{{ $key+1 }}</td>
                                    <td>
                                        <img src="{{ URL::to($user->image) }}" alt="{{ $user->name }}" style="height: 60px; width: 60px;">
                                    </td>
                                    <td>{{ $user->username  }}</td>

                                    <td>{{ $user->zone->branch_name ?? 'N/A' }}</td>
                                    <td>{{ $user->branch->branch_name ?? 'N/A' }}</td>
                                    <td>{{ $user->branch->branch_code ?? 'N/A' }}</td>

                                    <td>{{ $user->employe_id }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->phone }}</td>
                                    <td>{{ $user->role->name }}</td>
                                    <td>
                                        <a href="{{ route('admin.user.edit',$user->id) }}" class="btn btn-success btn-sm"><i class="fas fa-edit"></i></a>
                                        <a onclick="return confirm('Are you sure? Please check again.')" href="{{ route('admin.user.delete',$user->id) }}" class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i></a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div><!-- /.container-fluid -->
    @include('backend.pages.usermanage.partials.usercreatemodal')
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
