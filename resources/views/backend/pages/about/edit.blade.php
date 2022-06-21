@extends('backend.layouts.master')

@section('title')
Edit About - Dashboard
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    {{-- select2 --}}
    <link rel="stylesheet" href="{{ asset('backend/plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
    <!-- summernote -->
    <link rel="stylesheet" href="{{ asset('backend/plugins/summernote/summernote-bs4.css') }}">
@endsection

@section('back-content')
<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark">Edit About</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active"> <a href="{{ route('admin.about') }}">Abouts</a></li>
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
        <div class="col-lg-12 col-md-12 col-12">
          <!-- small box -->
          <div class="card card-success">
            <div class="card-header">
              <h3 class="card-title">Edit Abouts</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <form action="{{ route('admin.about.update',$about->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="form-group row">
                        <div class="col-lg-12 col-md-12 col-12">
                            <label for="main_title">Main Title</label>
                            <input type="text" class="form-control" id="main_title" name="main_title" value="{{ $about->main_title }}" placeholder="Enter Main Title">
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-lg-6 col-md-6 col-12">
                            <label for="title">Title One</label>
                            <input type="text" class="form-control" id="title" name="title" value="{{ $about->title }}" placeholder="Enter Title">
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                            <label for="title_two">Title Two</label>
                            <input type="text" class="form-control" id="title_two" name="title_two" value="{{ $about->title_two }}" placeholder="Enter Title">
                        </div>
                    </div>
                    <div class="form-group row">
                    <div class="col-lg-6 col-md-6 col-12">
                            <label for="short_description">Short Note One</label>
                            <textarea class="form-control" rows="2" name="short_description" placeholder="Place some text here">{{$about->short_description}}</textarea>
                            @if ($errors->has('short_description'))
                                <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                                    Post details is erquired.
                                </div>
                            @endif
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                            <label for="short_description_two">Short Note Two</label>
                            <textarea class="form-control" rows="2" name="short_description_two" placeholder="Place some text here">{{$about->short_description_two}}</textarea>
                            @if ($errors->has('short_description_two'))
                                <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                                    Post details is erquired.
                                </div>
                            @endif
                        </div> 
                    </div>
                    
                    <div class="form-group row">
                        <div class="col-lg-6 col-md-6 col-12">
                            <label for="image">Image One : </label>
                            <div class="input-group">
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input upload" id="image" name="image" type="file" accept="image/*" onchange="readURL(this);">
                                    <label class="custom-file-label" for="image">Choose file</label>
                                </div>
                                <div class="input-group-append">
                                    <span class="input-group-text" id="">Upload</span>
                                </div>
                                @if ($errors->has('gal_image'))
                                    <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                                        Image is erquired.
                                    </div>
                                @endif
                            </div><br>
                            <div class="newEmployeeUploadImg"><img id="" src="{{URL::to($about->image)}}" height="100px" width="100px" /></div>
                        </div>

                    
                        <div class="col-lg-6 col-md-6 col-12">
                            <label for="image_two">Image Two : </label>
                            <div class="input-group">
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input upload" id="image_two" name="image_two" type="file" accept="image/*" onchange="readURL(this);">
                                    <label class="custom-file-label" for="image_two">Choose file</label>
                                </div>
                                <div class="input-group-append">
                                    <span class="input-group-text" id="">Upload</span>
                                </div>
                                @if ($errors->has('image_two'))
                                    <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                                        Image is erquired.
                                    </div>
                                @endif
                            </div><br>
                            <div class="newEmployeeUploadImg"><img id="" src="{{URL::to($about->image_two)}}" height="100px" width="100px" /></div>
                        </div>
                      </div>
                   

                    <div class="form-group">
                        <label for="details"> Description</label>
                        <textarea id="mytextarea" class="textarea" rows="10" name="long_description"  placeholder="Place some text here">{!!$about->long_description!!}</textarea>
                        @if ($errors->has('details'))
                            <div class="invalid-feedback"  style="display: block !important; margin-top: 5px !important">
                                Post details is erquired.
                            </div>
                        @endif
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-success">Update</button>
                    </div>
              </form>
            </div>
        </div>
        <!-- ./col -->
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
     <!-- Summernote -->
     <script src="{{ asset('backend/plugins/summernote/summernote-bs4.min.js') }}"></script>
 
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
