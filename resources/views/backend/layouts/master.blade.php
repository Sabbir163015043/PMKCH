<!DOCTYPE html>
<html>

<!-- Mirrored from adminlte.io/themes/v3/ by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 10 Nov 2020 11:31:30 GMT -->
<!-- Added by HTTrack --><meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->
<head>
  @php
      $website = App\Models\Admin\Website::latest()->first();
      $notices = App\Models\Backend\Ads::where('status', '1')->orderBy('id','DESC')->get();
  @endphp
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>@yield('title', 'Bohemiyan - Dashboard')</title>
  <!-- CSRF Token -->
  <meta name="csrf-token" content="{{ csrf_token() }}"/>
  <!-- Tell the browser to be responsive to screen width -->
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="shortcut icon" href="#" />
  <link rel="icon" href="{{ URL::to($website->favicon) }}" type="image/x-icon">

  @include('backend.layouts.partials.styles')

  <style>
    .news-ticker{
    display:flex;
    align-items:center;
    background:linear-gradient(110deg,#92a592 60%,#7764a4 60%);
    overflow:hidden;
}

    .news-title{
        background:rgb(65, 65, 65);
        color:#fff;
        padding:10px 20px;
        font-weight:bold;
    }

    .news-scroll{
        overflow:hidden;
        white-space:nowrap;
        width:100%;
    }

    .news-track{
        display:inline-block;
        padding-left:100%;
        animation:scrollNews 20s linear infinite;
    }

    .news-track a{
        font-size: 18px;
        color:#fff;
        text-decoration:none;
        margin:0 10px;
    }

    .separator{
        color:#fff;
    }

    @keyframes scrollNews{
        0%{
            transform:translateX(0);
        }
        100%{
            transform:translateX(-100%);
        }
    }
  </style>
  @yield('css')

</head>
<body class="hold-transition sidebar-mini layout-fixed">
    @if($notices->where('status',1)->count() > 0)
        <div class="news-ticker">
            <div class="news-title">Notice</div>

            <div class="news-scroll">
                <div class="news-track">
                    @foreach ($notices as $key => $notice)
                        <a href="{{ URL::to($notice->image) }}" target="_blank">
                            {{ $notice->title }}
                        </a>
                        @if(!$loop->last)
                            <span class="separator"> | </span>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>

</div>

  <!-- Navbar -->
  @include('backend.layouts.partials.navbar')
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  @include('backend.layouts.partials.sidebar')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    @yield('back-content')
  </div>
  <!-- /.content-wrapper -->
  @include('backend.layouts.partials.footer')

</div>
<!-- ./wrapper -->

  @include('backend.layouts.partials.scripts')

  @yield('js')

</body>

<!-- Mirrored from adminlte.io/themes/v3/ by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 10 Nov 2020 11:32:04 GMT -->
</html>
