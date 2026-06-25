@extends('backend.layouts.master')

@section('title')
Edit Prescription - Dashboard
@endsection

@section('css')
<link rel="stylesheet" href="{{ asset('backend/plugins/select2/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('backend/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">

<style>
.btn-text-color{
    color:#000 !important;
}
</style>
@endsection


@section('back-content')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">Prescription Update</h1>
            </div>

            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}">Home</a>
                </li>

                <li class="breadcrumb-item">
                    <a href="{{ route('admin.presciption') }}">All Prescription</a>
                </li>
                </ol>
            </div>
        </div>
    </div>
</div>


<section class="content">
<div class="container-fluid">

<div class="card card-success">

<div class="card-header">
    <h3 class="card-title">Prescription Update</h3>
</div>


<div class="card-body">

<form action="{{ route('admin.presciption.update',$prescription->id) }}" method="POST">
@csrf

<input type="hidden" name="user_id" value="{{ auth()->id() }}">

    <div class="form-group row">
        <div class="col-lg-2 col-md-2 col-12">
            <label for="blood_group"> Blood Group</label>
            <input type="text" class="form-control" id="blood_group" name="blood_group" value="{{$prescription->blood_group}}" placeholder="Enter Blood Group">
            @if ($errors->has('blood_group'))
                <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                    Blood Group is erquired.
                </div>
            @endif
        </div>
        <div class="col-lg-2 col-md-2 col-12">
            <label for="bp">B/P</label>
            <input type="text" class="form-control" id="bp" name="bp" value="{{$prescription->bp}}" placeholder="Enter B/P">
            @if ($errors->has('bp'))
                <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                    B/P is erquired.
                </div>
            @endif
        </div>
        <div class="col-lg-2 col-md-2 col-12">
            <label for="fm"> F/M</label>
            <input type="text" class="form-control" id="fm" name="fm" value="{{$prescription->fm}}" placeholder="Enter F/M">
            @if ($errors->has('fm'))
                <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                    F/M is erquired.
                </div>
            @endif
        </div>
        <div class="col-lg-2 col-md-2 col-12">
            <label for="pulse"> Pulse</label>
            <input type="text" class="form-control" id="pulse" name="pulse" value="{{$prescription->pulse}}" placeholder="Enter Pulse">
            @if ($errors->has('pulse'))
                <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                    Pulse is erquired.
                </div>
            @endif
        </div>
        <div class="col-lg-2 col-md-2 col-12">
            <label for="height">Height</label>
            <input type="text" class="form-control" id="height" name="height" value="{{$prescription->height}}" placeholder="Enter Height">
            @if ($errors->has('height'))
                <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                    Height is erquired.
                </div>
            @endif
        </div>
        <div class="col-lg-2 col-md-2 col-12">
            <label for="weight"> Weight</label>
            <input type="text" class="form-control" id="weight" name="weight" value="{{$prescription->weight}}" placeholder="Enter Weight">
            @if ($errors->has('weight'))
                <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                    Weight is erquired.
                </div>
            @endif
        </div>
    </div>

    <div class="form-group row">
        <div class="col-lg-2 col-md-6 col-12">
            <label for="dm">DM</label>
            <select class="form-control select2" name="dm" style="width:100%">
                <option value="">---Select One---</option>
                <option value="Yes"
                    @if($prescription->dm == "Yes") selected @endif>
                    Yes
                </option>
                <option value="No"
                    @if($prescription->dm == "No") selected @endif>
                    No
                </option>
            </select>
        </div>
        <div class="col-lg-2 col-md-6 col-12">
            <label for="htn">HTN</label>
            <select class="form-control select2" name="htn" style="width:100%">
                <option value="">---Select One---</option>
                <option value="Yes"
                    @if($prescription->htn == "Yes") selected @endif>
                    Yes
                </option>
                <option value="No"
                    @if($prescription->htn == "No") selected @endif>
                    No
                </option>
            </select>
        </div>
        <div class="col-lg-2 col-md-2 col-12">
            <label for="kd"> Kidney Disease</label>
            <input type="text" class="form-control" id="kd" name="kd" value="{{$prescription->kd}}" placeholder="Enter Disease">
            @if ($errors->has('kd'))
                <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                    Kidney Disease is erquired.
                </div>
            @endif
        </div>
        <div class="col-lg-2 col-md-2 col-12">
            <label for="cvd"> CVD </label>
            <input type="text" class="form-control" id="cvd" name="cvd" value="{{$prescription->cvd}}" placeholder="Enter CVD">
            @if ($errors->has('cvd'))
                <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                    Cvd is erquired.
                </div>
            @endif
        </div>
        <div class="col-lg-2 col-md-2 col-12">
            <label for="nc">Neurological Conditions</label>
            <input type="text" class="form-control" id="nc" name="nc" value="{{$prescription->nc}}" placeholder="Enter Neurological Conditions">
            @if ($errors->has('nc'))
                <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                    Neurological Conditions is erquired.
                </div>
            @endif
        </div>
        <div class="col-lg-2 col-md-2 col-12">
            <label for="imd"> Immunity Disorders</label>
            <input type="text" class="form-control" id="imd" name="imd" value="{{$prescription->imd}}" placeholder="Enter imd">
            @if ($errors->has('imd'))
                <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                    Immunity Disorders is erquired.
                </div>
            @endif
        </div>
    </div>



    <div class="form-group row">
    <div class="col-lg-6 col-md-6 col-12">
        <label>Member Name & Card No.</label>
            <select class="form-control select2" name="member_id" style="width:100%">
                <option value="">---Select One---</option>
                    @foreach ($members as $member)
                        <option value="{{ $member->id }}"
                        @if ($member->id == $prescription->member_id) selected @endif>
                        {{ $member->name }} - {{ $member->card_number }}
                        </option>
                    @endforeach
            </select>

    </div>
        <div class="col-lg-3 col-md-3 col-12">
            <label for="type">Treatment Type</label>

            <select class="form-control select2" name="type" style="width:100%">

                <option value="">---Select One---</option>

                <option value="Tele Medicine"
                    @if($prescription->type == "Tele Medicine") selected @endif>
                    Tele Medicine
                </option>

                <option value="Field Treatment"
                    @if($prescription->type == "Field Treatment") selected @endif>
                    Field Treatment
                </option>

            </select>
    </div>
    <div class="col-lg-3 col-md-3 col-12">
        <label for="next_weak">Next Visit Date/Time</label>
        <input type="text" class="form-control" id="next_weak" name="next_weak" value="{{ $prescription->next_weak }}">
        @if ($errors->has('next_weak'))
            <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                Next Weeks is erquired.
            </div>
        @endif

    </div>

</div>



@php

$product_ids = explode("|",$prescription->product_id);
$time = explode("|",$prescription->time);
$days = explode("|",$prescription->days);
$comments = explode("|",$prescription->comments);

@endphp


<div class="table-responsive">
    <table class="table table-bordered table-striped">

        <thead>

            <tr class="bg-primary">

                <th>Medicine Name</th>
                <th>Time</th>
                <th>Days</th>
                <th>Comments</th>
                <th width="150" class="text-center">Add / Remove</th>

            </tr>

        </thead>



        <tbody id="diagnosis">
            @foreach($product_ids as $key=>$pid)

            <tr>

                <td>
                    <select class="form-control select2" name="product_id[]" style="width:100%">
                        <option value="">---Select One---</option>
                            @foreach($all_products as $product)
                                <option value="{{ $product->id }}"
                                    @if($pid == $product->id) selected @endif>
                                    {{ $product->name }}
                                </option>
                            @endforeach
                    </select>
                </td>


                <td style="width:120px; min-width:120px;">
                    <input type="text" name="time[]" class="form-control" placeholder="Time" value="{{ $time[$key] ?? '' }}">
                </td>

                <td style="width:120px; min-width:120px;">
                    <input type="text" name="days[]" class="form-control" placeholder="Days" value="{{ $days[$key] ?? '' }}">
                </td>

                <td style="width:120px; min-width:120px;">
                    <input type="text" name="comments[]" class="form-control" placeholder="Comments" value="{{ $comments[$key] ?? '' }}">
                </td>

                <td class="text-center">

                    <div class="btn-group">

                        <button type="button" class="btn btn-sm btn-primary DiaAddBtn">+</button>

                        <button type="button" class="btn btn-sm btn-danger DiaRemoveBtn">-</button>

                    </div>

                </td>

            </tr>

            @endforeach

        </tbody>

    </table>
</div>

    <div class="form-group row">
        <div class="form-group col-lg-6 col-md-12 col-12">
            <label for="test">Investigation Advice</label>
            <textarea id="mytextarea" class="textarea" rows="10" name="test" placeholder="Place some text here">{!! $prescription->test !!}</textarea>
            @if ($errors->has('test'))
                <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                    Investigation Advice is erquired.
                </div>
            @endif
        </div>
            <div class="form-group col-lg-6 col-md-12 col-12">
            <label for="cc">C/C  — Chief Complaints</label>
            <textarea id="mytextarea" class="textarea" rows="10" name="cc" placeholder="Place some text here">{!! $prescription->cc !!}</textarea>
            @if ($errors->has('cc'))
                <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                    Chief Complaints is erquired.
                </div>
            @endif
        </div>
            <div class="form-group col-lg-12 col-md-12 col-12">
            <label for="advice">Advice / Follow-up Instructions</label>
            <textarea id="mytextarea" class="textarea" rows="10" name="advice" placeholder="Place some text here">{!! $prescription->advice !!}</textarea>
            @if ($errors->has('advice'))
                <div class="invalid-feedback" style="display: block !important; margin-top: 5px !important">
                    Advice / Follow-up Instructions is erquired.
                </div>
            @endif
        </div>
    </div>


<div class="form-group">

<button type="submit" class="btn btn-success">

<i class="fas fa-save"></i> Update Prescription

</button>

</div>


</form>

</div>

</div>

</div>

</section>

@endsection



@section('js')

<script src="{{ asset('backend/plugins/select2/js/select2.full.min.js') }}"></script>


<script>

$(document).ready(function(){

$('.select2').select2();


// Add Row
$('body').on('click','.DiaAddBtn',function(){

var row = $(this).closest('tr').clone();

row.find('input').val('');
row.find('select').val('').removeClass("select2-hidden-accessible");

row.find('.select2-container').remove();

$('#diagnosis').append(row);

$('#diagnosis tr:last').find('.select2').select2();

});



// Remove Row
$('body').on('click','.DiaRemoveBtn',function(){

if($('#diagnosis tr').length > 1){

$(this).closest('tr').remove();

}

});


});

</script>
@endsection
