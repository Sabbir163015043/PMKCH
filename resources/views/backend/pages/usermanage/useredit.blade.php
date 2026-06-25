@extends('backend.layouts.master')

@section('title')
    {{ $website->title }}
@endsection

@section('css')

<link rel="stylesheet" href="{{ asset('backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">

<link rel="stylesheet" href="{{ asset('backend/plugins/select2/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('backend/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">

<style>

    .new-user{
        position: absolute;
        margin: -4px 0 0px 65px;
    }

</style>

@endsection

@section('back-content')

<div class="content-header">

    <div class="container-fluid">

        <div class="row mb-2">

            <div class="col-sm-6">
                <h1 class="m-0 text-dark">User Edit</h1>
            </div>

            <div class="col-sm-6">

                <ol class="breadcrumb float-sm-right">

                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.dashboard') }}">Home</a>
                    </li>

                    <li class="breadcrumb-item active">
                        <a href="{{ route('admin.user') }}">All Users</a>
                    </li>

                </ol>

            </div>

        </div>

    </div>

</div>

@if ($errors->any())

    <div class="alert alert-danger">

        <ul>

            @foreach ($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

@endif


<section class="content">

    <div class="container-fluid">

        <div class="card card-success">

            <div class="card-header">

                <div class="row">

                    <div class="col-10">
                        <h3 class="card-title">Edit User</h3>
                    </div>

                </div>

            </div>

            <div class="card-body">

                <form class="row"
                      action="{{ route('admin.user.update',$user->id) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="form-group col-lg-6 col-md-6 col-12">

                        <label>Name</label>

                        <input type="text"
                               class="form-control"
                               name="name"
                               value="{{ $user->name }}"
                               required
                               placeholder="Enter User Name">

                    </div>

                    <div class="form-group col-lg-6 col-md-6 col-12">

                        <label>Username</label>

                        <input type="text"
                               class="form-control"
                               name="username"
                               value="{{ $user->username }}"
                               required
                               placeholder="Enter Username">

                    </div>


                    {{-- Zone --}}

                    <div class="form-group col-lg-4 col-md-4 col-12">

                        <label>Zone Name</label>

                        <select class="form-control select2"
                                name="zone_id"
                                id="zoneSelect"
                                style="width: 100%;"
                                required>

                            <option value="">
                                --- Select Zone ---
                            </option>

                            @foreach($zones as $zone)

                                <option value="{{ $zone->id }}"
                                    {{ $user->zone_id == $zone->id ? 'selected' : '' }}>

                                    {{ $zone->branch_name }}

                                </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- Branch --}}

                    <div class="form-group col-lg-4 col-md-4 col-12">

                        <label>Branch Name</label>

                        <select class="form-control select2"
                                name="branch_id"
                                id="branchSelect"
                                style="width: 100%;"
                                required>

                            <option value="">
                                --- Select Branch ---
                            </option>

                            @foreach($branches as $branch)

                                @if($branch->parent_zone == $user->zone_id)

                                    <option value="{{ $branch->id }}"
                                        {{ $user->branch_id == $branch->id ? 'selected' : '' }}>

                                        {{ $branch->branch_name }} - {{ $branch->branch_code ?? 'N/A' }}

                                    </option>

                                @endif

                            @endforeach

                        </select>

                    </div>


                    <div class="form-group col-lg-4 col-md-4 col-12">

                        <label>Role</label>

                        <select class="form-control select2"
                                name="role_id"
                                style="width: 100%;">

                            <option value="">
                                --- Select Role ---
                            </option>

                           @foreach ($roles as $role)

                            {{-- Role ID 1 শুধু Super Admin দেখবে --}}
                            @if($role->id == 1)

                                @if(auth()->user()->role_id == 1)
                                    <option value="{{ $role->id }}"
                                        {{ $user->role_id == $role->id ? 'selected' : '' }}>

                                        {{ $role->name }}

                                    </option>
                                @endif

                            @else

                                <option value="{{ $role->id }}"
                                    {{ $user->role_id == $role->id ? 'selected' : '' }}>

                                    {{ $role->name }}

                                </option>

                            @endif

                        @endforeach

                        </select>

                    </div>


                    <div class="form-group col-lg-4 col-md-4 col-12">

                        <label>Specility</label>

                        <input type="text"
                               class="form-control"
                               name="specility"
                               value="{{ $user->specility }}"
                               placeholder="Enter Specility">

                    </div>


                    <div class="form-group col-lg-4 col-md-4 col-12">

                        <label>Education</label>

                        <input type="text"
                               class="form-control"
                               name="designation"
                               value="{{ $user->designation }}"
                               placeholder="Enter Education">

                    </div>


                    <div class="form-group col-lg-4 col-md-4 col-12">

                        <label>Email</label>

                        <input type="email"
                               class="form-control"
                               name="email"
                               value="{{ $user->email }}"
                               required
                               placeholder="Enter Email">

                    </div>


                    <div class="form-group col-lg-4 col-md-6 col-12">

                        <label>Phone</label>

                        <input type="text"
                               class="form-control"
                               name="phone"
                               value="{{ $user->phone }}"
                               required
                               placeholder="Phone number must start with 01/+8801/8801">

                    </div>
                    <div class="form-group col-lg-4 col-md-6 col-12">

                        <label>Employee ID</label>

                        <input type="number"
                               class="form-control"
                               name="employe_id"
                               value="{{ $user->employe_id }}"
                               required
                               placeholder="Employee ID must start in Number">

                    </div>
                    <div class="form-group col-lg-4 col-md-6 col-12">

                        <label>Password</label>

                        <input type="password"
                            class="form-control"
                            name="password"
                            placeholder="Enter New Password">

                    </div>

                    <div class="form-group col-lg-6 col-md-6 col-12">

                        <label>Confirm Password</label>

                        <input type="password"
                            class="form-control"
                            name="password_confirmation"
                            placeholder="Confirm New Password">

                    </div>

                    <div class="form-group col-lg-6 col-md-6 col-12">

                        <label>Image</label>

                        <div class="input-group">

                            <div class="custom-file">

                                <input type="file"
                                       class="custom-file-input upload"
                                       id="image"
                                       name="image"
                                       accept="image/*"
                                       onchange="readURL(this);">

                                <label class="custom-file-label">
                                    Choose file
                                </label>

                            </div>

                            <div class="input-group-append">

                                <span class="input-group-text">
                                    Upload
                                </span>

                            </div>

                        </div>

                        <br>

                        <div class="row">

                            <div class="col-6">

                                <img src="{{ URL::to($user->image) }}"
                                     class="img-thumbnail"
                                     width="100">

                            </div>

                            <div class="col-6">

                                <div class="newEmployeeUploadImg">
                                    <img id="photo" src="#" />
                                </div>

                            </div>

                        </div>

                    </div>


                    <div class="col-12">

                        <button type="submit" class="btn btn-success">

                            <i class="fas fa-save"></i>
                            Update User

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</section>

@endsection


@section('js')

<script src="{{ asset('backend/plugins/datatables/jquery.dataTables.min.js') }}"></script>

<script src="{{ asset('backend/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>

<script src="{{ asset('backend/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>

<script src="{{ asset('backend/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>

<script src="{{ asset('backend/plugins/select2/js/select2.full.min.js') }}"></script>


<script>

    $(document).ready(function () {

        $('.select2').select2();

        let allBranches = @json($branches);

        $('#zoneSelect').on('change', function () {

            let zoneId = $(this).val();

            let options =
                '<option value="">--- Select Branch ---</option>';

            $.each(allBranches, function (index, branch) {

                if (branch.parent_zone == zoneId) {

                    options += `
                        <option value="${branch.id}">
                            ${branch.branch_name} (${branch.branch_code })
                        </option>
                    `;

                }

            });

            $('#branchSelect').html(options);

        });

    });


    function readURL(input) {

        if (input.files && input.files[0]) {

            var reader = new FileReader();

            reader.onload = function (e){

                $('#photo')
                    .attr('src', e.target.result)
                    .width(100)
                    .height(100);

            };

            reader.readAsDataURL(input.files[0]);

        }

    }

</script>

@endsection
