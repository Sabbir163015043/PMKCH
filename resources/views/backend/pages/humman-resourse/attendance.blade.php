@extends('backend.layouts.master')

@section('title')
    {{ $website->title }}
@endsection

@section('css')

<link rel="stylesheet" href="{{ asset('backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">

<!-- OpenStreetMap -->
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>

<style>

    .attendance-card{
        border-radius:15px;
        overflow:hidden;
    }

    .attendance-header{
        background: linear-gradient(135deg, #007bff, #0056b3);
        color:white;
        padding:20px;
    }

    .live-time{
        font-size:28px;
        font-weight:bold;
    }

    .attendance-btn{
        border-radius:10px;
        padding:12px;
        font-size:18px;
        font-weight:600;
    }

    .status-card{
        border-radius:15px;
        transition:.3s;
    }

    .status-card:hover{
        transform:translateY(-5px);
    }

    .location-box{
        background:#f8f9fa;
        padding:10px;
        border-radius:10px;
        margin-top:15px;
    }

    .camera-preview{
        width:100%;
        max-height:220px;
        object-fit:cover;
        border-radius:12px;
        margin-top:15px;
        display:none;
    }

    #map{
        width:100%;
        height:300px;
        border-radius:12px;
        margin-top:15px;
        overflow:hidden;
    }

</style>

@endsection

@section('back-content')

<div class="content-header">

    <div class="container-fluid">

        <div class="row mb-2">

            <div class="col-sm-6">
                <h1 class="m-0 text-dark">
                    Attendance Sheet
                </h1>
            </div>

        </div>

    </div>

</div>

@if(session('success'))

<div class="alert alert-success">
    {{ session('success') }}
</div>

@endif

@if(session('error'))

<div class="alert alert-danger">
    {{ session('error') }}
</div>

@endif

<div class="container-fluid">

    <div class="row mb-4">

        <!-- Attendance Card -->
        <div class="col-md-4">

            <div class="card attendance-card shadow">

                <div class="attendance-header text-center">

                    <h4>{{ date('d M Y') }}</h4>

                    <div id="liveClock" class="live-time"></div>

                </div>

                <div class="card-body text-center">

                    <!-- Location -->
                    <div class="location-box">

                        <strong>Current Location</strong>

                        <p id="locationStatus">

                            Waiting for location...

                        </p>

                    </div>

                    <!-- Map -->
                    <div id="map"></div>

                    {{-- Check In --}}
                    @if(!$todayAttendance)

                    <form id="checkinForm"
                          action="{{ route('admin.attendance.checkin') }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        <input type="hidden"
                               name="latitude"
                               id="checkin_latitude">

                        <input type="hidden"
                               name="longitude"
                               id="checkin_longitude">

                        <input type="file"
                               name="checkin_image"
                               id="checkin_camera"
                               accept="image/*"
                               capture="camera"
                               style="display:none;">

                        <button type="button"
                                onclick="openCheckinCamera()"
                                class="btn btn-success btn-block attendance-btn mt-3">

                            Login / Check In

                        </button>

                    </form>

                    {{-- Check Out --}}
                    @elseif($todayAttendance && !$todayAttendance->check_out)

                    <form id="checkoutForm"
                          action="{{ route('admin.attendance.checkout') }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        <input type="hidden"
                               name="latitude"
                               id="checkout_latitude">

                        <input type="hidden"
                               name="longitude"
                               id="checkout_longitude">

                        <input type="file"
                               name="checkout_image"
                               id="checkout_camera"
                               accept="image/*"
                               capture="camera"
                               style="display:none;">

                        <button type="button"
                                onclick="openCheckoutCamera()"
                                class="btn btn-danger btn-block attendance-btn mt-3">

                            Logout / Check Out

                        </button>

                    </form>

                    @else

                    <button class="btn btn-secondary btn-block attendance-btn mt-3" disabled>

                        Attendance Completed

                    </button>

                    @endif

                </div>

            </div>

        </div>

        <!-- Status -->
        <div class="col-md-8">

            <div class="row">

                <div class="col-md-4">

                    <div class="card status-card shadow-sm">

                        <div class="card-body text-center">

                            <h6>Status</h6>

                            <h5>
                                {{ $todayAttendance->status ?? 'Not Started' }}
                            </h5>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="card status-card shadow-sm">

                        <div class="card-body text-center">

                            <h6>Check In</h6>

                            <h5>
                                {{ $todayAttendance->check_in ?? '--' }}
                            </h5>

                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="card status-card shadow-sm">

                        <div class="card-body text-center">

                            <h6>Check Out</h6>

                            <h5>
                                {{ $todayAttendance->check_out ?? '--' }}
                            </h5>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Attendance History -->
    <div class="card shadow">

        <div class="card-header">

            <h3 class="card-title">
                Attendance History
            </h3>

        </div>

        <div class="card-body">

            <table id="example1"
                   class="table table-bordered table-striped">

                <thead>

                    <tr>

                        <th>SL</th>
                        <th>Date</th>
                        <th>Check In</th>
                        <th>Check Out</th>
                        <th>Status</th>
                        <th>Late Minutes</th>
                        <th>Work Duration</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($attendances as $key => $attendance)

                    <tr>

                        <td>{{ $key + 1 }}</td>

                        <td>{{ $attendance->attendance_date }}</td>

                        <td>{{ $attendance->check_in }}</td>

                        <td>{{ $attendance->check_out ?? '--' }}</td>

                        <td>

                            <span class="badge badge-info">

                                {{ $attendance->status }}

                            </span>

                        </td>

                        <td>

                            @if($attendance->late_minutes > 0)

                                {{ floor($attendance->late_minutes / 60) }} Hours
                                {{ $attendance->late_minutes % 60 }} Minutes

                            @else

                                In Time

                            @endif

                        </td>

                        <td>

                            {{ $attendance->work_duration ?? '--' }}

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection

@section('js')

<script src="{{ asset('backend/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('backend/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('backend/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('backend/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>

<!-- OpenStreetMap -->
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>

$(function () {

    $("#example1").DataTable({
        responsive: true,
        autoWidth: false,
    });

});


// Live Clock
function updateClock() {

    let now = new Date();

    document.getElementById('liveClock').innerHTML =
        now.toLocaleTimeString();

}

setInterval(updateClock, 1000);

updateClock();


// Map Variable
let map;


// Initialize Map
function initMap(lat, lng) {

    // Remove old map
    if (map) {

        map.remove();

    }

    // Create Map
    map = L.map('map').setView([lat, lng], 16);

    // OpenStreetMap Tile
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {

        attribution: '&copy; OpenStreetMap Contributors'

    }).addTo(map);

    // Marker
    L.marker([lat, lng]).addTo(map)
        .bindPopup('Your Current Location')
        .openPopup();

}


// Get GPS Location
function getLocation(callback) {

    if (!navigator.geolocation) {

        alert('Geolocation not supported');

        return;

    }

    $('#locationStatus').html('Getting location...');

    navigator.geolocation.getCurrentPosition(

        function(position) {

            let lat = position.coords.latitude;
            let lng = position.coords.longitude;

            // Show Location
            $('#locationStatus').html(

                'Latitude: ' + lat +
                '<br>Longitude: ' + lng

            );

            // Hidden Inputs
            $('#checkin_latitude').val(lat);
            $('#checkin_longitude').val(lng);

            $('#checkout_latitude').val(lat);
            $('#checkout_longitude').val(lng);

            // Load Map
            initMap(lat, lng);

            if(callback){

                callback(lat, lng);

            }

        },

        function(error){

            alert('Location access denied');

        },

        {
            enableHighAccuracy: true,
            timeout: 15000,
            maximumAge: 0
        }

    );

}


// Auto Load Map
window.onload = function(){

    getLocation();

};


// Check In
function openCheckinCamera(){

    getLocation(function(lat, lng){

        setTimeout(function(){

            $('#checkin_camera').click();

        }, 500);

    });

}


// Check Out
function openCheckoutCamera(){

    getLocation(function(lat, lng){

        setTimeout(function(){

            $('#checkout_camera').click();

        }, 500);

    });

}


// Auto Submit Check In
$('#checkin_camera').on('change', function(){

    if(this.files.length > 0){

        $('#checkinForm').submit();

    }

});


// Auto Submit Check Out
$('#checkout_camera').on('change', function(){

    if(this.files.length > 0){

        $('#checkoutForm').submit();

    }

});

</script>

@endsection
