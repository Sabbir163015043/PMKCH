@extends('backend.layouts.master')

@section('title')
    {{ $website->title }}
@endsection

@section('back-content')
<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0 text-dark">Dashboard</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">Dashboard</li>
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

          <!-- ./col -->
       @if (in_array(Auth::user()->role_id, [1,2]))
          <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h4>Total : {{$users}}</h4>

                    <p>User</p>
                </div>
                <div class="icon">
                    <i class="ion ion-bag"></i>
                </div>
                <a href="{{ route('admin.user') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
        @endif
       @if (in_array(Auth::user()->role_id, [1,2]))
          <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h4>Total : {{$areas}}</h4>

                    <p>Area</p>
                </div>
                <div class="icon">
                    <i class="ion ion-bag"></i>
                </div>
                <a href="{{ route('admin.zone') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
        @endif

        @if (in_array(Auth::user()->role_id, [1,2,6]))
          <div class="col-lg-3 col-6">
              <div class="small-box bg-success">
                  <div class="inner">
                      <h4>Total : {{$category}}</h4>

                      <p> Product Category</p>
                  </div>
                  <div class="icon">
                      <i class="ion ion-bag"></i>
                  </div>
                  <a href="{{ route('admin.category') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
              </div>
          </div>
        @endif

        @if (in_array(Auth::user()->role_id, [1,2,6]))
          <div class="col-lg-3 col-6">
              <div class="small-box bg-info">
                  <div class="inner">
                      <h4>Total : {{$dristubutors}}</h4>

                      <p> Dristubutor</p>
                  </div>
                  <div class="icon">
                      <i class="ion ion-bag"></i>
                  </div>
                  <a href="{{ route('admin.dristubutor') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
              </div>
          </div>
        @endif

        @if (in_array(Auth::user()->role_id, [1,2,6]))
          <div class="col-lg-3 col-6">
              <div class="small-box bg-secondary">
                  <div class="inner">
                      <h4>Total : {{$products}}</h4>

                      <p> Product Stock</p>
                  </div>
                  <div class="icon">
                      <i class="ion ion-bag"></i>
                  </div>
                  <a href="{{ route('admin.product') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
              </div>
          </div>
        @endif

        @if (in_array(Auth::user()->role_id, [1,2]))
          <div class="col-lg-3 col-6">
              <div class="small-box bg-danger">
                  <div class="inner">
                      <h4>Total : {{$lists}}</h4>

                      <p> Order List</p>
                  </div>
                  <div class="icon">
                      <i class="ion ion-bag"></i>
                  </div>
                  <a href="{{ route('admin.order') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
              </div>
          </div>
        @endif
        @if (in_array(Auth::user()->role_id, [1,3,4]))
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h4>{{$products}}</h4>

                    <p> Create Order</p>
                </div>
                <div class="icon">
                    <i class="ion ion-bag"></i>
                </div>
                <a href="{{ route('admin.product-list') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
        @endif
        @if (in_array(Auth::user()->role_id, [1,3,4]))
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h4>Total : {{$orders}}</h4>

                    <p> My Order</p>
                </div>
                <div class="icon">
                    <i class="ion ion-bag"></i>
                </div>
                <a href="{{ route('admin.my-list') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
        @endif
        @if (in_array(Auth::user()->role_id, [1,2,3,4]))
        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h4>Total : {{$members}}</h4>

                    <p> Member's (Patient Profile)</p>
                </div>
                <div class="icon">
                    <i class="ion ion-bag"></i>
                </div>
                <a href="{{ route('admin.member') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
        @endif
        @if (in_array(Auth::user()->role_id, [1,2,3,4]))
        <div class="col-lg-3 col-6">
            <div class="small-box bg-primary">
                <div class="inner">
                    <h4>Total : {{$prescription}}</h4>

                    <p> My Prescription</p>
                </div>
                <div class="icon">
                    <i class="ion ion-bag"></i>
                </div>
                <a href="{{ route('admin.presciption') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
        @endif

        @if (in_array(Auth::user()->role_id, [1,2,3]))
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h4>Total : {{$all_product_sell}}</h4>

                    <p>Product Sell List</p>
                </div>
                <div class="icon">
                    <i class="ion ion-bag"></i>
                </div>
                <a href="{{ route('admin.product_sell_all') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
        @endif

        @if (in_array(Auth::user()->role_id, [1,2,3]))
          <div class="col-lg-3 col-6">
            <div class="small-box bg-primary">
                <div class="inner">
                    <h4>Total : {{$all_work_list}}</h4>

                    <p>Total Work List</p>
                </div>
                <div class="icon">
                    <i class="ion ion-bag"></i>
                </div>
                <a href="{{ route('admin.all_work') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
        @endif
        @if (in_array(Auth::user()->role_id, [1,4]))
          <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h4>Total : {{$my_isuue}}</h4>

                    <p>My Issue</p>
                </div>
                <div class="icon">
                    <i class="ion ion-bag"></i>
                </div>
                <a href="{{ route('admin.support') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
        @endif

        @if (in_array(Auth::user()->role_id, [1,3]))
          <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h4>Total : {{$assigned_isuue}}</h4>

                    <p>Assigned Issue</p>
                </div>
                <div class="icon">
                    <i class="ion ion-bag"></i>
                </div>
                <a href="{{ route('admin.asigned_support') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
        @endif

        @if (Auth::user()->role_id == 1)
          <div class="col-lg-3 col-6">
            <div class="small-box bg-dark">
                <div class="inner">
                    <h4>Total : {{$all_isuue}}</h4>

                    <p>All Issue</p>
                </div>
                <div class="icon">
                    <i class="ion ion-bag"></i>
                </div>
                <a href="{{ route('admin.issue_list') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
        @endif

        @if (Auth::user()->role_id == 1)
          <div class="col-lg-3 col-6">
              <div class="small-box bg-info">
                  <div class="inner">
                      <h4>Total : {{$notices}}</h4>

                      <p> Notice</p>
                  </div>
                  <div class="icon">
                      <i class="ion ion-bag"></i>
                  </div>
                  <a href="{{ route('admin.notice') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
              </div>
          </div>
        @endif

        @if (in_array(Auth::user()->role_id, [1,2]))
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h4>Total : {{$all_presciption}}</h4>

                    <p>Presciption List</p>
                </div>
                <div class="icon">
                    <i class="ion ion-bag"></i>
                </div>
                <a href="{{ route('admin.report_presciption') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
        @endif
        <div class="col-lg-3 col-6">
            <div class="small-box bg-secondary">
                <div class="inner">
                    <h4>Total : {{$leaves}}</h4>

                    <p>My Leave</p>
                </div>
                <div class="icon">
                    <i class="ion ion-bag"></i>
                </div>
                <a href="{{ route('admin.leave') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
        <div class="col-lg-3 col-6 d-lg-none">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h4>Total : {{$attendances}}</h4>
                    <p>My Attendance</p>
                </div>
                <div class="icon">
                    <i class="ion ion-bag"></i>
                </div>
                <a href="{{ route('admin.attendance') }}" class="small-box-footer">
                    More info <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

      </div>
    </div><!-- /.container-fluid -->
  </section>
  <!-- /.content -->
@endsection
