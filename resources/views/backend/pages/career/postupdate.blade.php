@extends('backend.layouts.master')

@section('title')
Edit Career Post - Dashboard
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
          <h1 class="m-0 text-dark">Career Post Update</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active"><a href="">All Career Post</a></li>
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
                  <div class="col-10"><h3 class="card-title">Career Post Update</h3></div>
              </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <form class="" action="{{ route('admin.career.update',$career->id) }}" method="POST" novalidate="novalidate" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group row">
                        <div class="col-lg-6 col-md-6 col-12">
                            <label for="post_name"> Post Name</label>
                            <input type="text" class="form-control" id="post_name" name="post_name" value="{{$career->post_name}}" placeholder="Enter post name">
                            @if ($errors->has('post_name'))
                                <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                                    Post name is erquired.
                                </div>
                            @endif
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                            <label for="location">Location</label>
                            <input type="text" class="form-control" id="location" name="location" value="{{$career->location}}" placeholder="Enter location">
                            @if ($errors->has('location'))
                                <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                                location name is erquired.
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-lg-12 col-md-12 col-12">
                            <label for="qualification"> Qualification</label>
                            <input type="text" class="form-control" id="qualification" name="qualification" value="{{$career->qualification}}" placeholder="Enter qualification">
                            @if ($errors->has('qualification'))
                                <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                                    Qualification is erquired.
                                </div>
                            @endif
                        </div>
                    </div>


                    <div class="form-group">
                        <label for="details"> Details</label>
                        <textarea id="mytextarea" class="textarea" rows="10" name="details" placeholder="Place some text here">{{$career->details}}</textarea>
                        @if ($errors->has('details'))
                            <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                                Post details is erquired.
                            </div>
                        @endif
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Update Career </button>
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
