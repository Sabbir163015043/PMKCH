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
            position: absolute;
            margin: -4px 0 0px 65px;
        }
        button.btn.btn-light.btn-sm {
            margin-left: -16px;
        }
    </style>
@endsection

@section('back-content')
<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark">Member</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">All Member</li>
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
                  <div class="col-10"><h3 class="card-title">All Member</h3></div>
                  <div class="col-2">
                    <button type="button" class="btn btn-light btn-sm" data-toggle="modal" data-target="#modal-lg"><i class="fas fa-user-plus"></i> New Member</button>
                  </div>
              </div>
            </div>
            <!-- /.card-header -->
             <div class="row mb-3">


            </div>
            <div class="card-body">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr>
                    <th width="2%">#SL</th>
                    <th width="7%">Image</th>
                    <th width="7%">Name</th>
                    <th width="4%">Phone</th>
                    <th width="6%">Card Number</th>
                    <th width="6%">NID</th>
                    <th width="6%">Age</th>
                    <th width="6%">Sex</th>
                    <th width="6%">Marital Status</th>
                    <th width="6%">MFI Status</th>
                    <th width="6%">Status</th>
                    <th width="6%">Action</th>
                </tr>
                </thead>
                <tbody>
                    @foreach ($members as $key=>$member)
                        <tr>
                            <td>{{ $key+1 }}</td>
                            <td>
                                <img src="{{ URL::to($member->image) }}" alt="{{ $member->name }}" style="height: 60px; width: 60px;">
                            </td>
                            <td>{{ $member->name }}</td>
                            <td>{{ $member->phone }}</td>
                            <td>{{ $member->card_number }}</td>
                            <td>{{ $member->nid }}</td>
                            <td>{{ $member->age }}</td>
                            <td>{{ $member->sex }}</td>
                            <td>{{ $member->marital_status }}</td>
                            <td>{{ $member->status_member }}</td>
                            <td>
                                @if($member->status == 1)
                                    <span class="right badge badge-success"> Active </span>
                                @else
                                <span class="right badge badge-danger">Non Active</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.member.view',$member->id) }}" class="btn btn-success btn-sm"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('admin.member.edit',$member->id) }}" class="btn btn-success btn-sm"><i class="fas fa-edit"></i></a>
                                @if (in_array(Auth::user()->role_id, [1,2]))
                                <a onclick="return confirm('Are you sure? Please check again.')" href="{{ route('admin.member.delete',$member->id) }}" class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i></a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
              </table>
            </div>
        </div>
    </div><!-- /.container-fluid -->
    @include('backend.pages.tele-medcine.create-member')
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
