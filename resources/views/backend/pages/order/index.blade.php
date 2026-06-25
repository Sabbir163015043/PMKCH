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
          <h1 class="m-0 text-dark">Product List</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">Product List</li>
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
              <h3 class="card-title">All Product List</h3>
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
                  <th width="5%">Validation</th>
                  <th width="10%">Product Price</th>
                  <th width="10%">Company Name</th>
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
                            <td>
                                @if($product->qty > 10)
                                    <span class="badge bg-success">({{ $product->qty }})</span>

                                @elseif($product->qty > 0)
                                    <span class="badge bg-warning text-dark">
                                        ⚠️ Low ({{ $product->qty }})
                                    </span>

                                @else
                                    <span class="badge bg-danger">Out of Stock</span>
                                @endif
                            </td>
                            <td>{{ $product->validation }}</td>
                            <td>{{ $product->s_price }}</td>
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
                            @if($product->qty > 0)
                            <td>
                                <a href="" class="btn btn-success btn-sm" data-toggle="modal" data-target="#edit_{{$key}}"><i class="fas fa-wallet"></i></a>
                            </td>
                            @endif
                        </tr>
                        <div class="modal fade" id="edit_{{$key}}" tabindex="-1" role="dialog" aria-labelledby="divisionEditModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">

                                <form action="{{ route('admin.order.store') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="modal-content big">
                                        <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Please Fill up all information </strong></h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-group row">
                                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                <input type="hidden" name="user_id" value="{{ auth()->id() }}">

                                               <div class="container">
                                                    <div class="row">
                                                        <div class="col-sm text-bold">
                                                        Product Name :
                                                        </div>
                                                        <div class="col-sm">
                                                            {{ $product->name }}
                                                        </div>
                                                    </div>
                                                    <br>
                                                    <div class="row">
                                                        <div class="col-sm text-bold">
                                                        Product Image :
                                                        </div>
                                                        <div class="col-sm">
                                                            <img src="{{ URL::to($product->image) }}" alt="{{ $product->name }}" style="height: 60px; width: 100px;">
                                                        </div>
                                                    </div>
                                                    <br>
                                                    <div class="row">
                                                        <div class="col-sm text-bold">
                                                        Product Price :
                                                        </div>
                                                        <div class="col-sm">
                                                            <input type="number" class="s_price" value="{{ $product->s_price }}" readonly>
                                                        </div>
                                                    </div>
                                                    <br>
                                                    <div class="row">
                                                        <div class="col-sm text-bold">
                                                        Product QTY :
                                                        </div>
                                                        <div class="col-sm">
                                                          <input type="number" class="qty" name="qty" value="1" min="1">
                                                        </div>
                                                    </div>
                                                    <br>
                                                    <div class="row">
                                                        <div class="col-sm text-bold">
                                                        Grand Total :
                                                        </div>
                                                        <div class="col-sm">
                                                            <input type="number"  class="total_price" readonly>
                                                        </div>
                                                    </div>

                                                    <div class="form-group">
                                                        <label for="note">Note</label>
                                                        <textarea class="form-control" rows="5" name="note" placeholder="Place some text here"></textarea>
                                                        @if ($errors->has('note'))
                                                            <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                                                            Order note is Required.
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>


                                        </div>
                                        <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-success">Confirm Order</button>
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
        function calculateTotals() {

            let prices = document.querySelectorAll('.s_price');
            let qtys = document.querySelectorAll('.qty');
            let totals = document.querySelectorAll('.total_price');

            prices.forEach((price, index) => {
                let total = price.value * qtys[index].value;
                totals[index].value = total;
            });
        }

            document.querySelectorAll('.qty').forEach(q => {
            q.addEventListener('input', calculateTotals);
        });

    calculateTotals();
</script>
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
