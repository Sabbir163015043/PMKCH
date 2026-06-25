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
    </style>
@endsection

@section('back-content')
<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark">Member Edit</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active"><a href="{{ route('admin.member') }}">All Members</a></li>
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
                  <div class="col-10"><h3 class="card-title">All Members</h3></div>
              </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <form class="row" action="{{ route('admin.member.update',$member->id) }}" method="POST" novalidate="novalidate" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group col-lg-6 col-md-6 col-6">
                        <label for="name">Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ $member->name }}" required placeholder="Enter Member Name">
                    </div>

                    <div class="form-group col-lg-6 col-md-6 col-6">
                        <label for="phone">Phone</label>
                        <input type="number" class="form-control" id="phone" name="phone" value="{{ $member->phone }}" required placeholder="Phone number must be start  01/+8801/8801 ">
                    </div>

                    <div class="form-group col-lg-6 col-md-6 col-6">
                        <label for="card_number">Card Number</label>
                        <input type="text" class="form-control" id="card_number" name="card_number" value="{{ $member->card_number }}" required placeholder="Enter Member Ship Card Number">
                    </div>

                    <div class="form-group col-lg-6 col-md-6 col-6">
                        <label for="nid">NId</label>
                        <input type="number" class="form-control" id="nid" name="nid" value="{{ $member->nid }}" required placeholder="Enter Nid">
                    </div>

                    <div class="form-group col-lg-6 col-md-6 col-6">
                        <label for="age">Age</label>
                        <input type="number" class="form-control" id="age" name="age" value="{{ $member->age }}" required placeholder="Enter Age">
                    </div>

                    <div class="form-group col-lg-6 col-md-6 col-6">
                        <label for="sex">Sex</label>
                        <select class="form-control select2" name="sex" style="width: 100%;">
                            <option value="">---Select One---</option>
                            <option value="Male" {{ $member->sex == 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ $member->sex == 'Female' ? 'selected' : '' }}>Female</option>
                            <option value="Third Gender" {{ $member->sex == 'Third Gender' ? 'selected' : '' }}>Third Gender</option>
                        </select>
                    </div>
                    <div class="form-group col-lg-6 col-md-6 col-6">
                        <label for="sex">MFI Status</label>
                        <select class="form-control select2" name="status_member" style="width: 100%;">
                            <option value="">---Select One---</option>
                            <option value="MFI Member" {{ $member->status_member == 'MFI Member' ? 'selected' : '' }}>MFI Member</option>
                            <option value="NOT MFI Member" {{ $member->status_member == 'NOT MFI Member' ? 'selected' : '' }}>NOT MFI Member</option>
                        </select>
                    </div>

                    <div class="form-group col-lg-6 col-md-6 col-6">
                        <label for="marital_status">Marital Status</label>
                        <select class="form-control select2" name="marital_status" style="width: 100%;">
                            <option value="">---Select One---</option>
                            <option value="Married" {{ $member->marital_status == 'Married' ? 'selected' : '' }}>Married</option>
                            <option value="Unmarried" {{ $member->marital_status == 'Unmarried' ? 'selected' : '' }}>Unmarried</option>
                            <option value="Divorced" {{ $member->marital_status == 'Divorced' ? 'selected' : '' }}>Divorced</option>
                            <option value="Widower" {{ $member->marital_status == 'Widower' ? 'selected' : '' }}>Widower</option>
                            <option value="Widow" {{ $member->marital_status == 'Widow' ? 'selected' : '' }}>Widow</option>
                        </select>
                    </div>

                    <div class="form-group col-lg-6 col-md-6 col-12">
                        <label for="exampleInputFile">Image</label>
                        <div class="input-group">
                          <div class="custom-file">
                            <input type="file" class="custom-file-input upload" id="image" name="image" type="file" accept="image/*" required onchange="readURL(this);">
                            <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                          </div>
                          <div class="input-group-append">
                            <span class="input-group-text" id="">Upload</span>
                          </div>
                        </div><br>
                        <div class="row">
                            <div class="col-6">
                                <div class="input-group">
                                    <img src="{{ URL::to($member->image) }}" class="thumb-lg img-circle img-thumbnail" alt="{{ $member->name }}" name="old_photo" height="100px" width="100px">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="input-group">
                                    <div class="newEmployeeUploadImg"><img id="photo" src="#" /></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group col-lg-12 col-md-12 col-12">
                        <div class="col-lg-3 col-md-3 col-12">
                            <label for="name">Status</label>
                        </div>
                        <div class="col-lg-9 col-md-9 col-12">
                            <div>
                                <input class="" type="radio" name="status" id="exampleRadios211" value="1" @if ($member->status == '1') checked @endif>
                                <label class="" for="exampleRadios211">Active</label>
                            </div>
                            <div>
                                <input class="" type="radio" name="status" id="exampleRadios212" value="0" @if ($member->status == '0') checked @endif>
                                <label class="" for="exampleRadios212">Non Active</label>
                            </div>
                        </div>
                    </div>


                    <button type="submit" class="btn btn-primary">Update</button>
                </form>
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
