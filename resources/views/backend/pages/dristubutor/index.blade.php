@extends('backend.layouts.master')

@section('title')
    Dristubutor - Dashboard
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    {{-- select2 --}}
    <link rel="stylesheet" href="{{ asset('backend/plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
@endsection

@section('back-content')
<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark">Dristubutor</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">All Dristubutor</li>
          </ol>
        </div><!-- /.col -->
      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content-header -->

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <!-- Small boxes (Stat box) -->
      <div class="row">
        <div class="col-lg-8 col-md-8 col-12">
          <!-- small box -->
          <div class="card card-success">
            <div class="card-header">
              <h3 class="card-title">All Dristubutor</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <table id="category" class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th width="5%">#SL</th>
                  <th width="10%">Image</th>
                  <th width="20%">Name</th>
                  <th width="20%">Email</th>
                  <th width="15%">Phone</th>
                  <th width="10%">Status</th>
                  <th width="10%">Action</th>
                </tr>
                </thead>
                <tbody>
                    @foreach ($dristubutors as $key=>$dristubutor)
                        <tr>
                            <td>{{$loop->index+1}}</td>
                            <td>
                               <img src="{{ URL::to($dristubutor->image) }}" alt="Image" style="height: 60px; width: 60px;">
                            </td>
                            <td>{{ $dristubutor->name }}</td>
                            <td>{{ $dristubutor->email }}</td>
                            <td>{{ $dristubutor->phone }}</td>
                            <td>
                                @if($dristubutor->status == 1)
                                    <span class="right badge badge-success"> Active </span>
                                @else
                                <span class="right badge badge-danger">Deactive</span>
                                @endif
                            </td>
                            <td>
                                <a href="" class="btn btn-success btn-sm" data-toggle="modal" data-target="#edit_{{$key}}"><i class="fas fa-edit"></i></a>
                                <a onclick="return confirm('Are you sure? Please check again.')" href="{{ route('admin.dristubutor.delete',$dristubutor->id) }}" class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i></a>

                            </td>
                        </tr>
                        <div class="modal fade" id="edit_{{$key}}" tabindex="-1" role="dialog" aria-labelledby="divisionEditModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <form action="{{ route('admin.dristubutor.update',$dristubutor->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="modal-content">
                                        <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Dristubutor Name Edit - <strong>{{ $dristubutor->name }}</strong></h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label for="name">Name</label>
                                                <input type="text" class="form-control" id="name" name="name" required value="{{ $dristubutor->name }}" placeholder="Enter Dristubutor Name">
                                            </div>
                                            <div class="form-group row">
                                                <div class="col-lg-6 col-md-6 col-12">
                                                    <label for="email">Email</label>
                                                    <input type="text" class="form-control" id="email" name="email" required value="{{ $dristubutor->email }}" placeholder="Enter Dristubutor Email.">
                                                </div>
                                                <div class="col-lg-6 col-md-6 col-12">
                                                    <label for="phone">Phone Number</label>
                                                    <input type="text" class="form-control" id="phone" name="phone" required value="{{ $dristubutor->phone }}" placeholder="Enter Dristubutor Phone Number.">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="details">Note</label>
                                                <textarea class="form-control" rows="3" name="details" placeholder="Place some text here">{{ $dristubutor->details }}</textarea>
                                                @if ($errors->has('details'))
                                                    <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                                                    Directors details is Required.
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="form-group">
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
                                                            Image is erquired.
                                                        </div>
                                                    @endif
                                                </div><br>
                                                <div class="row">
                                                    <div class="col-3">
                                                        <div class="input-group">
                                                            <img src="{{ URL::to($dristubutor->image) }}" class="thumb-lg img-circle img-thumbnail" alt="featire image" name="old_photo" height="100px" width="100px">
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="input-group">
                                                            <div class="newEmployeeUploadImg"><img id="photo1" src="#" /></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <div class="col-lg-3 col-md-3 col-12">
                                                    <label for="name">Status</label>
                                                </div>
                                                <div class="col-lg-9 col-md-9 col-12">
                                                    <div>
                                                        <input class="" type="radio" name="status" id="exampleRadios211" value="1" @if ($dristubutor->status == '1') checked @endif>
                                                        <label class="" for="exampleRadios211">Yes</label>
                                                    </div>
                                                    <div>
                                                        <input class="" type="radio" name="status" id="exampleRadios212" value="0" @if ($dristubutor->status == '0') checked @endif>
                                                        <label class="" for="exampleRadios212">No</label>
                                                    </div>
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
        <div class="col-lg-4 col-md-4 col-12">
          <!-- small box -->
            <form action="{{ route('admin.dristubutor.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">New Dristubutor</h3>
                    </div>
                    <div class="card-body">

                        <div class="form-group row">
                            <label for="CategoryName">Name</label>
                            <input type="text" class="form-control" id="CategoryName" name="name" required placeholder="Enter Dristubutor Name.">
                        </div>
                        <div class="form-group row">
                            <div class="col-lg-6 col-md-6 col-12">
                                <label for="email">Email</label>
                                <input type="text" class="form-control" id="email" name="email" required placeholder="Enter Dristubutor Email.">
                            </div>
                            <div class="col-lg-6 col-md-6 col-12">
                                <label for="phone">Phone Number</label>
                                <input type="text" class="form-control" id="phone" name="phone" required placeholder="Enter Dristubutor Phone Number.">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="details">Note</label>
                            <textarea class="form-control" rows="3" name="details" placeholder="Place some text here"></textarea>
                            @if ($errors->has('details'))
                                <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                                   Directors details is Required.
                                </div>
                            @endif
                        </div>
                        <div class="form-group">
                            <label for="image">Image</label>
                            <div class="input-group">
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input upload" id="image" name="image" type="file" accept="image/*" required onchange="readURL2(this);">
                                    <label class="custom-file-label" for="image">Choose file</label>
                                </div>
                                <div class="input-group-append">
                                    <span class="input-group-text" id="">Upload</span>
                                </div>
                                @if ($errors->has('image'))
                                    <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                                        Image is erquired.
                                    </div>
                                @endif
                            </div><br>
                            <div class="newEmployeeUploadImg"><img id="photo_new" src="#" /></div>
                        </div>

                        <div class="form-group row">
                            <div class="col-lg-3 col-md-3 col-12">
                                <label for="name">Status</label>
                            </div>
                            <div class="col-lg-9 col-md-9 col-12">
                                <div>
                                    <input class="" type="radio" name="status" id="exampleRadios211" value="1" checked>
                                    <label class="" for="exampleRadios211">Yes</label>
                                </div>
                                <div>
                                    <input class="" type="radio" name="status" id="exampleRadios212" value="0">
                                    <label class="" for="exampleRadios212">No</label>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-success">Add</button>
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
        $(function () {
          $("#category").DataTable({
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
            // this function for image show when select image to upload database------------
        function readURL2(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function (e){
                    $('#photo_new')
                        .attr('src', e.target.result)
                        .width(80)
                        .height(80);
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

    </script>
@endsection
