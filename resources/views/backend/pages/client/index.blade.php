@extends('backend.layouts.master')

@section('title')
    Client Review - Dashboard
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
          <h1 class="m-0 text-dark">Client Review</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">All Client Review</li>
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
              <h3 class="card-title">All Client Review</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <table id="category" class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th width="5%">#SL</th>
                  <th width="20%">Name</th>
                  <th width="10%">Designation</th>
                  <th width="30%">Description</th>
                  <th width="20%">Image</th>
                  <th width="30%" >Action</th>
                </tr>
                </thead>
                <tbody>
                    @foreach ($client_review as $key=>$client)
                        <tr>
                            <td>{{$loop->index+1}}</td>
                            <td>{{ $client->title }}</td>
                            <td>{{ $client->address }}</td>
                            <td>{!! $client->description !!}</td>
                            <td>
                              <img src="{{ URL::to($client->image) }}" alt="Image" style="height: 60px; width: 60px;">
                          </td>
                            <td>
                                {{-- <a href="" class="btn btn-success btn-sm" data-toggle="modal" data-target="#edit_{{$key}}"><i class="fas fa-edit"></i></a> --}}
                                <a onclick="return confirm('Are you sure? Please check again.')" href="{{ route('admin.client.delete',$client->id) }}" class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i></a>

                              </td>
                        </tr>
                        <div class="modal fade" id="edit_{{$key}}" tabindex="-1" role="dialog" aria-labelledby="divisionEditModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <form action="{{ route('admin.clientview.update',$client->id) }}" method="POST">
                                    @csrf
                                    <div class="modal-content">
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label for="title"> Name</label>
                                                <input type="text" class="form-control" id="title" name="cat_name" required value="{{ $client->title }}" placeholder="Enter Name">
                                            </div>

                                            <div class="form-group">
                                                <label for="address"> Designation</label>
                                                <input type="text" class="form-control" id="address" name="cat_name" required value="{{ $client->address }}" placeholder="Enter Designation">
                                            </div>

                                            <div class="form-group">
                                              <label for="description">Description</label>
                                              <textarea class="form-control" rows="5" name="description" placeholder="Place some text here">{!! $client->description!!}</textarea>
                                              @if ($errors->has('description'))
                                                  <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                                                      Description details is erquired.
                                                  </div>
                                              @endif
                                          </div>
                                          <div class="form-group row">
                                            <div class="col-lg-12 col-md-12 col-12">
                                                <label for="image"> Image</label>
                                                <div class="input-group">
                                                    <div class="custom-file">
                                                        <input type="file" class="custom-file-input upload" id="image" name="image" type="file" accept="image/*" required onchange="readURL(this);">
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
                                         
                                            <div class="form-group row">
                                                <div class="col-lg-3 col-md-3 col-12">
                                                    <label for="name">Status</label>
                                                </div>
                                                <div class="col-lg-9 col-md-9 col-12">
                                                    <div>
                                                        <input class="" type="radio" name="status" id="exampleRadios211" value="1" @if ($client->status == '1') checked @endif>
                                                        <label class="" for="exampleRadios211">Yes</label>
                                                    </div>
                                                    <div>
                                                        <input class="" type="radio" name="status" id="exampleRadios212" value="0" @if ($client->status == '0') checked @endif>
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
            <form action="{{ route('admin.clientreview.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">New Client Review</h3>
                    </div>
                    <div class="card-body">

                        <div class="form-group">
                            <label for="title">Name</label>
                            <input type="text" class="form-control" id="title" name="title" required placeholder="Enter  Name">
                        </div>

                        <div class="form-group">
                            <label for="address">Designation</label>
                            <input type="text" class="form-control" id="address" name="address" required placeholder="Enter Client Designation">
                        </div>
                      
                      <div class="form-group row">
                        <div class="col-lg-12 col-md-12 col-12">
                            <label for="image">Add Image</label>
                            <div class="input-group">
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input upload" id="image" name="image" type="file" accept="image/*" required onchange="readURL(this);">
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
                        <div class="form-group">
                            <label for="description"> Description</label>
                            <textarea class="form-control" rows="5" name="description" placeholder="Place some text here"></textarea>
                            @if ($errors->has('description'))
                                <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                                    Post details is erquired.
                                </div>
                            @endif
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
    </script>
@endsection
