@extends('backend.layouts.master')

@section('title')
    Site's Slider - Dashboard
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('back-content')
<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark">Banner</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">All Banners</li>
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
        <div class="col-lg-7 col-7">
          <!-- small box -->
          <div class="card card-success">
            <div class="card-header">
              <h3 class="card-title">All Banners</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th>#SL</th>
                  <th>Title</th>
                  <th>Note</th>
                  <th>Action</th>
                </tr>
                </thead>
                <tbody>
                    @foreach ($sliders as $key=>$slider)
                        <tr>
                            <td>{{$loop->index+1}}</td>
                            <td>{{ $slider->text }}</td>
                            <td>{{ $slider->paragraph }}</td>
                            <td>
                                <a href="" class="btn btn-success btn-sm" data-toggle="modal" data-target="#edit_{{$key}}"><i class="fas fa-edit"></i></a>
                              <a onclick="return confirm('Are you sure? Please check again.')" href="{{ route('admin.slider.delete',$slider->id) }}" class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i></a>
                          </td>
                        </tr>
                        <div class="modal fade" id="edit_{{$key}}" tabindex="-1" role="dialog" aria-labelledby="divisionEditModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <form action="{{ route('admin.slider.update',$slider->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="modal-content">
                                        <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Slider Edit</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label for="text">Banner Title</label>
                                                <input type="text" class="form-control" id="text" name="text" value="{{ $slider->text }}" placeholder="Enter title">
                                            </div>
                                            <div class="form-group">
                                                <label for="link">Banner Link</label>
                                                <input type="text" class="form-control" id="link" name="link" value="{{ $slider->link }}" placeholder="Enter Banner Link">
                                            </div>   
                                            
                                            <div class="form-group">
                                                <label for="paragraph">Note</label>
                                                <textarea class="form-control" rows="5" name="paragraph" placeholder="Place some text here">{{$slider->paragraph}}</textarea>
                                                @if ($errors->has('paragraph'))
                                                    <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                                                        Paragraph is erquired.
                                                    </div>
                                                @endif
                                            </div>
                                           <div class="form-group col-lg-12 col-md-12 col-12">
                                              <label for="oldImage" class="control-label col-lg-2">Video</label>
                                              <div class="input-group">
                                                  <img src="{{ URL::to($slider->image) }}" class="thumb-lg img-circle img-thumbnail" alt="image" name="old_image" height="100px" width="100px">
                                              </div>
                                          </div>

                                          <div class="form-group col-lg-12 col-md-12 col-12">
                                              <label for="exampleInputFile">Videos</label>
                                              <div class="input-group">
                                              <div class="custom-file">
                                                  <input type="file" class="custom-file-input upload" id="fevico" name="image" type="file" accept="file/*" onchange="readURL(this);">
                                                  <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                                              </div>
                                              <div class="input-group-append">
                                                  <span class="input-group-text" id="">Upload</span>
                                              </div>
                                              </div>
                                          </div>

                                            <div class="form-group row">
                                                <div class="col-lg-3 col-md-3 col-12">
                                                    <label for="name">Status</label>
                                                </div>
                                                <div class="col-lg-9 col-md-9 col-12">
                                                    <div>
                                                        <input class="" type="radio" name="status" id="exampleRadios211" value="1" @if ($slider->status == '1') checked @endif>
                                                        <label class="" for="exampleRadios211">Yes</label>
                                                    </div>
                                                    <div>
                                                        <input class="" type="radio" name="status" id="exampleRadios212" value="0" @if ($slider->status == '0') checked @endif>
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
        <div class="col-lg-5 col-5">
          <!-- small box -->
            <form action="{{ route('admin.slider.store') }}" method="POST" novalidate="novalidate" enctype="multipart/form-data">
            @csrf
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">New Banner</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="text">Banner Text</label>
                            <input type="text" class="form-control" id="text" name="text" placeholder="Enter Banner Tittle">
                        </div>

                         <div class="form-group">
                            <label for="link">Banner Link</label>
                            <input type="text" class="form-control" id="link" name="link" placeholder="Enter Link">
                        </div>

                         <div class="form-group">
                              <label for="paragraph">Note</label>
                              <textarea class="form-control" rows="5" name="paragraph" placeholder="Place some text here"></textarea>                           
                          </div>
                          <div class="form-group">
                            <label for="image">Videos</label>
                            <div class="input-group">
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input upload" id="image" name="image" type="file" accept="mp4/*" required onchange="readURL(this);">
                                    <label class="custom-file-label" for="image">Upload videos</label>
                                </div>
                            </div><br>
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
                        <button type="submit" class="btn btn-success"> <i class="fas fa-save"></i> Save Slider</button>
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
