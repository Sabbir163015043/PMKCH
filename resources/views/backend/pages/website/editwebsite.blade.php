@extends('backend.layouts.master')

@section('title')
    Site Information - Dashboard
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    {{-- select2 --}}
    <link rel="stylesheet" href="{{ asset('backend/plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
    <link href="https://gitcdn.github.io/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet">
    <style>
        .new-user{
            position: absolute;
            margin: -4px 0 0px 58px;
        }
    </style>
@endsection

@section('back-content')
<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark">Website Info</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">Website Setting</li>
          </ol>
        </div><!-- /.col -->
      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content-header -->
  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
        <div class="card card-success">
            <div class="card-header">
                <h3 class="card-title">Website Info Update</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <form class="row" action="{{ route('admin.website.update',$website->id) }}" method="POST" enctype="multipart/form-data" >
                    @csrf
                    <div class="form-group col-lg-4 col-md-4 col-12">
                        <label for="title">Application Title</label>
                        <input type="text" class="form-control" id="title" name="title" value="{{ $website->title }}" placeholder="Application Title">
                    </div>

                    <div class="form-group col-lg-4 col-md-4 col-12">
                        <label for="title">Site Email</label>
                        <input name="email" type="text" class="form-control" id="email" placeholder="Factory Email Address"  value="{{$website->email}}">
                    </div>

                    <div class="form-group col-lg-4 col-md-4 col-12">
                        <label for="title">Site Mobile Number</label>
                        <input name="phone" type="text" class="form-control" id="phone" placeholder="Factory Phone No"  value="{{$website->phone}}" >
                    </div>
                    <div class="form-group col-lg-4 col-md-4 col-12">
                        <label for="title">Address</label>
                        <textarea name="address" class="form-control"  placeholder="Office Address" rows="2">{{$website->address}}</textarea>
                    </div>
                    <div class="form-group col-lg-4 col-md-4 col-12">
                        <label for="days">Days</label>
                        <input name="days" type="text" class="form-control" id="days" placeholder="Office Days"  value="{{$website->days}}">
                    </div>
                    <div class="form-group col-lg-4 col-md-4 col-12">
                        <label for="time">Time</label>
                        <input name="time" type="text" class="form-control" id="time" placeholder="Office Time"  value="{{$website->time}}">
                    </div>

                    <div class="form-group col-lg-6 col-md-6 col-12">
                        <label for="oldImage" class="control-label col-lg-2"> Favicon Image</label>
                        <div class="input-group">
                            <img src="{{ URL::to($website->favicon) }}" class="thumb-lg img-circle img-thumbnail" alt="Site favicon" name="old_favicon" height="100px" width="100px">
                        </div>
                    </div>

                    <div class="form-group col-lg-6 col-md-6 col-12">
                        <label for="exampleInputFile">Favicon Image</label>
                        <div class="input-group">
                        <div class="custom-file">
                            <input type="file" class="custom-file-input upload" id="fevico" name="favicon" type="file" accept="image/*" onchange="readURL(this);">
                            <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                        </div>
                        <div class="input-group-append">
                            <span class="input-group-text" id="">Upload</span>
                        </div>
                        </div>
                    </div>

                    <div class="form-group col-lg-6 col-md-6 col-12">
                        <label for="oldImage" class="control-label col-lg-2"> Logo Image</label>
                        <div class="input-group">
                            <img src="{{ URL::to($website->logo) }}" class="thumb-lg img-circle img-thumbnail" alt="Site Logo" name="old_logo" height="100px" width="100px">
                        </div>
                    </div>

                    <div class="form-group col-lg-6 col-md-6 col-12">
                        <label for="exampleInputFile">Logo Image</label>
                        <div class="input-group">
                        <div class="custom-file">
                            <input type="file" class="custom-file-input upload" id="image" name="logo" type="file" accept="image/*" onchange="readURL(this);">
                            <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                        </div>
                        <div class="input-group-append">
                            <span class="input-group-text " id="">Upload</span>
                        </div>
                        </div>
                    </div>

                    <div class="form-group col-lg-6 col-md-6 col-12">
                        <label for="oldImage" class="control-label col-lg-2"> Log In Page</label>
                        <div class="input-group">
                            <img src="{{ URL::to($website->image) }}" class="thumb-lg img-circle img-thumbnail" alt="Login" name="old_image" height="100px" width="100px">
                        </div>
                    </div>

                    <div class="form-group col-lg-6 col-md-6 col-12">
                        <label for="exampleInputFile">Log In Page Background</label>
                        <div class="input-group">
                        <div class="custom-file">
                            <input type="file" class="custom-file-input upload" id="image" name="image" type="file" accept="image/*" onchange="readURL(this);">
                            <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                        </div>
                        <div class="input-group-append">
                            <span class="input-group-text " id="">Upload</span>
                        </div>
                        </div>
                    </div>

                    <!-- /.box-body -->

                    <div class="form-group row">
                        <div class="col-sm-6">
                            <div class="ui buttons">
                                <button type="submit" class="btn btn-success m-t-15 waves-effect">UPDATE</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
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

    <script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>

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

    </script>


<script>
    $(document).ready(function() {
      //#------------------------------------
      //   STARTS OF DIAGNOSIS
      //#------------------------------------
      //add row
      $('body').on('click','.DiaAddBtn' ,function() {
          var itemData = $(this).parent().parent().parent();
          $('#diagnosis').append("<tr>"+itemData.html()+"</tr>");
          $('#diagnosis tr:last-child').find(':input').val('');
      });
      //remove row
      $('body').on('click','.DiaRemoveBtn' ,function() {
          $(this).parent().parent().parent().remove();
      });

    });
  </script>
@endsection
