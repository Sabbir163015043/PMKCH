@extends('backend.layouts.master')

@section('title')
    Product Stock - Dashboard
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
          <h1 class="m-0 text-dark">Product Stock</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">All Stock</li>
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
              <h3 class="card-title">All Product Stock</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <table id="category" class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th width="5%">#SL</th>
                  <th width="10%">Image</th>
                  <th width="20%">Product Name</th>
                  <th width="5%">QTY(Avaliable)</th>
                  <th width="15%">Company Name</th>
                  <th width="15%">Dristubutor Name</th>
                  <th width="5%">Status</th>
                  <th width="15%">Action</th>
                </tr>
                </thead>
                <tbody>
                    @foreach ($products as $key=>$product)
                        <tr>
                            <td>{{$loop->index+1}}</td>
                            <td>
                               <img src="{{ URL::to($product->image) }}" alt="Image" style="height: 60px; width: 60px;">
                            </td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->qty }}</td>
                            <td>{{ $product->c_name }}</td>
                            @php
                                $distrutor_name = App\Models\Backend\Dristubutor::where('id', $product->dis_id)->latest()->first();
                            @endphp
                                <td>
                                    @if($distrutor_name)
                                        {{ $distrutor_name->name }}
                                    @else
                                        None
                                    @endif
                                </td>
                            <td>
                                @if($product->status == 1)
                                    <span class="right badge badge-success"> Avaliable </span>
                                @else
                                <span class="right badge badge-danger">In progress</span>
                                @endif
                            </td>
                            <td>
                                <a href="" class="btn btn-success btn-sm" data-toggle="modal" data-target="#edit_{{$key}}"><i class="fas fa-edit"></i></a>
                                <a onclick="return confirm('Are you sure? Please check again.')" href="{{ route('admin.product.delete',$product->id) }}" class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i></a>

                            </td>
                        </tr>
                        <div class="modal fade" id="edit_{{$key}}" tabindex="-1" role="dialog" aria-labelledby="divisionEditModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <form action="{{ route('admin.product.update',$product->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="modal-content big">
                                        <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Product Name Edit - <strong>{{ $product->name }}</strong></h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-group row">
                                                <div class="col-lg-6 col-md-6 col-12">
                                                    <label for="name">Product Name</label>
                                                    <input type="text" class="form-control" id="name" name="name" required value="{{ $product->name }}" placeholder="Enter Product Name.">
                                                </div>
                                                <div class="col-lg-6 col-md-6 col-12">
                                                    <label for="validation">Validation</label>
                                                    <input type="date" class="form-control" id="validation" name="validation" required value="{{ $product->validation }}" placeholder="Enter Product Velidation.">
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <div class="col-lg-6 col-md-6 col-12">
                                                    <label for="text">Product Price</label>
                                                    <input type="number" class="form-control" id="p_price" name="p_price" required value="{{ $product->p_price }}" placeholder="Enter Product Buying Price.">
                                                </div>
                                                <div class="col-lg-6 col-md-6 col-12">
                                                    <label for="_price">Selling Price</label>
                                                    <input type="number" class="form-control" id="_price" name="s_price" required value="{{ $product->s_price }}" placeholder="Enter Selling Price.">
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <div class="col-lg-6 col-md-6 col-12">
                                                    <label for="title">Product Category</label>
                                                    <select class="form-control select2" style="width: 100%;" name="cat_id">
                                                        <option selected="selected" value="">---Select One---</option>
                                                        @foreach ($categorys as $category)
                                                            <option value="{{ $category->id }}" @if ($category->id == $product->cat_id) selected @endif>{{ $category->cat_name }}</option>
                                                        @endforeach
                                                    </select>
                                                    @if ($errors->has('cat_id'))
                                                        <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                                                            Category is erquired.
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="col-lg-6 col-md-6 col-12">
                                                    <label for="title">Dristubutor Name</label>
                                                    <select class="form-control select2" style="width: 100%;" name="dis_id">
                                                        <option selected="selected" value="">---Select One---</option>
                                                        @foreach ($dristubutors as $dristubutor)
                                                            <option value="{{ $dristubutor->id }}" @if ($dristubutor->id == $product->dis_id) selected @endif>{{ $dristubutor->name }}</option>
                                                        @endforeach
                                                    </select>
                                                    @if ($errors->has('cat_id'))
                                                        <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                                                            Dristubutor is erquired.
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <div class="col-lg-6 col-md-6 col-12">
                                                    <label for="c_name">Company Name</label>
                                                    <input type="text" class="form-control" id="c_name" name="c_name" required value="{{ $product->c_name }}" placeholder="Enter Company Name.">
                                                </div>
                                                <div class="col-lg-6 col-md-6 col-12">
                                                    <label for="qty">QTY(STOCK)</label>
                                                    <input type="number" class="form-control" id="qty" name="qty" required value="{{ $product->qty }}" placeholder="Enter QTY.">
                                                </div>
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
                                                            <img src="{{ URL::to($product->image) }}" class="thumb-lg img-circle img-thumbnail" alt="featire image" name="old_photo" height="100px" width="100px">
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="input-group">
                                                            <div class="newEmployeeUploadImg"><img id="photo" src="#" /></div>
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
                                                        <input class="" type="radio" name="status" id="exampleRadios211" value="1" @if ($product->status == '1') checked @endif>
                                                        <label class="" for="exampleRadios211">Avaliable</label>
                                                    </div>
                                                    <div>
                                                        <input class="" type="radio" name="status" id="exampleRadios212" value="0" @if ($product->status == '0') checked @endif>
                                                        <label class="" for="exampleRadios212">In Progress</label>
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
            <form action="{{ route('admin.product.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">New Product Store</h3>
                    </div>
                    <div class="card-body">

                        <div class="form-group row">
                            <div class="col-lg-6 col-md-6 col-12">
                                <label for="title">Product Category</label>
                                <select class="form-control select2" style="width: 100%;" name="cat_id" >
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
                            <div class="col-lg-6 col-md-6 col-12">
                                <label for="title">Product Distrubutor</label>
                                <select class="form-control select2" style="width: 100%;" name="dis_id" >
                                    <option selected="selected" value="">---Select One---</option>
                                    @foreach ($dristubutors as $dristubutor)
                                        <option value="{{ $dristubutor->id }}">{{ $dristubutor->name }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('dis_id'))
                                    <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                                        Distrubutor is erquired.
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-lg-6 col-md-6 col-12">
                                <label for="name">Product Name</label>
                                <input type="text" class="form-control" id="name" name="name" required placeholder="Enter Product Name.">
                            </div>
                            <div class="col-lg-6 col-md-6 col-12">
                                <label for="validation">Validation Date</label>
                                <input type="date" class="form-control" id="validation" name="validation" required placeholder="Enter Validation Date.">
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-lg-6 col-md-6 col-12">
                                <label for="c_name">Company Name</label>
                                <input type="text" class="form-control" id="c_name" name="c_name" required placeholder="Enter Company Name.">
                            </div>
                            <div class="col-lg-6 col-md-6 col-12">
                                <label for="qty">Avaliable(Stock)</label>
                                <input type="number" class="form-control" id="qty" name="qty" required placeholder="Enter Avaliable(Stock).">
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-lg-6 col-md-6 col-12">
                                <label for="p_price">Buying Price</label>
                                <input type="number" class="form-control" id="p_price" name="p_price" required placeholder="Enter Buying Price.">
                            </div>
                            <div class="col-lg-6 col-md-6 col-12">
                                <label for="s_price">Selling Price</label>
                                <input type="number" class="form-control" id="s_price" name="s_price" required placeholder="Enter Selling Price.">
                            </div>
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
                            <div class="newEmployeeUploadImg"><img id="photo1" src="#" /></div>
                        </div>

                        <div class="form-group row">
                            <div class="col-lg-3 col-md-3 col-12">
                                <label for="name">Status</label>
                            </div>
                            <div class="col-lg-9 col-md-9 col-12">
                                <div>
                                    <input class="" type="radio" name="status" id="exampleRadios211" value="1" checked>
                                    <label class="" for="exampleRadios211">Avaliable</label>
                                </div>
                                <div>
                                    <input class="" type="radio" name="status" id="exampleRadios212" value="0">
                                    <label class="" for="exampleRadios212">In progress</label>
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
                    $('#photo1')
                        .attr('src', e.target.result)
                        .width(80)
                        .height(80);
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

    </script>
@endsection
