@extends('backend.layouts.master')

@section('title')
Create Blog - Dashboard
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    {{-- select2 --}}
    <link rel="stylesheet" href="{{ asset('backend/plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
    <!-- summernote -->
    <link rel="stylesheet" href="{{ asset('backend/plugins/summernote/summernote-bs4.css') }}">
    <style>
        .new-user{
            position: absolute;
            margin: -4px 0 0px 65px;
        }
        .btn-text-color{
            color: #000 !important;
        }
    </style>
@endsection

@section('back-content')
<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark">Blog</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active"><a href="{{ route('admin.blog') }}">All Blogs</a></li>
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
              <div class="row">
                  <div class="col-10"><h3 class="card-title">New Blog</h3></div>
              </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <form class="" action="{{ route('admin.blog.store') }}" method="POST" novalidate="novalidate" enctype="multipart/form-data">
                    @csrf
                    {{-- <div class="form-group row">
                        <div class="col-lg-12 col-md-12 col-12">
                            <label for="title">Post Category</label>
                            <select class="form-control select2" style="width: 100%;" name="cat_id" onchange="showType(this)">
                                <option selected="selected" value="">---Select One---</option>
                                @foreach ($categorys as $category)
                                    <option value="{{ $category->id }}">{{ $category->cat_name }}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('cat_id'))
                                <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                                    Category is erquired.
                                </div>
                            @endif
                        </div>
                    </div> --}}

                    <div class="form-group">
                        <label for="title">Blog Title</label>
                        <input type="text" class="form-control" id="title" name="title" placeholder="Enter Post title">
                        @if ($errors->has('title'))
                            <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                                Post title is erquired.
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

                    <div class="form-group">
                        <label for="short_description">Short Description</label>
                        <textarea class="form-control" rows="5" name="short_description" placeholder="Place some text here"></textarea>
                        @if ($errors->has('short_description'))
                            <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                                Post details is erquired.
                            </div>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="details">Long Description</label>
                        <textarea id="mytextarea" class="textarea" rows="10" name="details" placeholder="Place some text here"></textarea>
                        @if ($errors->has('details'))
                            <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                                Post details is erquired.
                            </div>
                        @endif
                    </div>

                    <div class="form-group row">
                        <div class="col-lg-6 col-md-6 col-12">
                            <label for="meta_keyword">Meta Keyword</label>
                            <textarea class="form-control" rows="10" name="meta_keyword" placeholder="Place some text here"></textarea>
                            @if ($errors->has('meta_keyword'))
                                <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                                    Post details is erquired.
                                </div>
                            @endif
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                            <label for="meta_description">Meta Description</label>
                            <textarea class="form-control" rows="10" name="meta_description" placeholder="Place some text here"></textarea>
                            @if ($errors->has('meta_description'))
                                <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                                    Post details is erquired.
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Save Post</button>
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
    <!-- Summernote -->
    <script src="{{ asset('backend/plugins/summernote/summernote-bs4.min.js') }}"></script>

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

        // text editor---------------
        $(function () {
            // Summernote
            $('.textarea').summernote()
        })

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

        // function readURL('#another_image') {
        //     if ('#another_image'.files && '#another_image'.files[0]) {
        //         var reader = new FileReader();
        //         reader.onload = function (e){
        //             $('#another_photo')
        //                 .attr('src', e.target.result)
        //                 .width(80)
        //                 .height(80);
        //         };
        //         reader.readAsDataURL('#another_image'.files[0]);
        //     }
        // }

    </script>
    <script>
        // Get district---------------
        $(document).ready(function () {
            $('#div_id').on('change',function(e) {
                var div_id = e.target.value;
                console.log(div_id);
                $.ajax({
                    url:"{{ route('admin.get.district') }}",
                    type:"POST",
                    data: {
                        div_id: div_id,
                        _token: '{{ csrf_token() }}',
                    },
                    success:function (data) {
                        $('#dis_id').html(data.html);
                    }
                })
            });
        });
    </script>
@endsection
