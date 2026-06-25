@extends('backend.layouts.master')

@section('title')
Edit Management - Dashboard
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
          <h1 class="m-0 text-dark">Management Update</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active"><a href="">All Management</a></li>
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
                  <div class="col-10"><h3 class="card-title">Management Update</h3></div>
              </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <form class="" action="{{ route('admin.management.update',$managements->id) }}" method="POST" novalidate="novalidate" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group row">
                        <div class="col-lg-6 col-md-6 col-12">
                            <label for="name">Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{$managements->name}}" placeholder="Enter name">
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                            <label for="designation">Designation</label>
                            <input type="text" class="form-control" id="designation" name="designation" value="{{$managements->designation}}" placeholder="Enter designation">
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-lg-6 col-md-6 col-12">
                            <label for="image">Image</label>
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
                                        Image is erquired.
                                    </div>
                                @endif
                            </div><br>
                            <div class="row">
                                <div class="col-3">
                                    <div class="input-group">
                                        <img src="{{ URL::to($managements->image) }}" class="thumb-lg img-circle img-thumbnail" alt="featire image" name="old_photo" height="100px" width="100px">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="input-group">
                                        <div class="newEmployeeUploadImg"><img id="photo" src="#" /></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                            <label for="details">Note</label>
                            <textarea class="form-control" rows="5" name="details" placeholder="Place some text here">{{$managements->details}}</textarea>
                            @if ($errors->has('details'))
                                <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                                    Post details is erquired.
                                </div>
                            @endif
                        </div>
                    </div>
                     <!-- Additional fild -->
                     <table class="table table-striped">
                        <thead>
                            <tr class="bg-primary">
                                <th>Social icon ( https://fontawesome.com/v4.7.0/icons/ )</th>
                                <th>Link</th>
                                <th width="160" class="text-center">Add / Remove</th>
                            </tr>
                        </thead>
                        <tbody id="diagnosis">
                            @php
                                $icon = explode("|",$managements->icon);
                                $link = explode("|",$managements->link);
                            @endphp
                            @foreach($icon as $key=>$icon)
                            <tr>
                                <td>
                                    <input type="text" name="icon[]" autocomplete="off" class="form-control" placeholder="https://fontawesome.com/v4.7.0/icons/" value="{{$icon}}" >
                                </td>

                                <td>
                                    <input type="text" name="link[]" class="form-control" placeholder="https://" value="@if(isset($link[$key])){{$link[$key]}}@endif" >
                                </td>
                                <td class="text-center">
                                    <div class="btn btn-group">
                                    <button type="button" class="btn btn-sm btn-primary DiaAddBtn">+</button>
                                    <button type="button" class="btn btn-sm btn-danger DiaRemoveBtn">-</button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="form-group row">
                        <div class="col-lg-3 col-md-3 col-12">
                            <label for="name">Status</label>
                        </div>
                        <div class="col-lg-9 col-md-9 col-12">
                            <div>
                                <input class="" type="radio" name="status" id="exampleRadios211" value="1" @if ($managements->status == '1') checked @endif>
                                <label class="" for="exampleRadios211">Yes</label>
                            </div>
                            <div>
                                <input class="" type="radio" name="status" id="exampleRadios212" value="0" @if ($managements->status == '0') checked @endif>
                                <label class="" for="exampleRadios212">No</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Update Management</button>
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
