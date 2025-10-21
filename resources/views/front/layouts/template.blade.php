<!DOCTYPE html>
<html class="no-js" lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <title>@yield('title', config('app.name', 'Waste2Product')) - {{ config('app.name') }}</title>
    <meta name="description" content="@yield('meta_description', 'Sustainable marketplace for waste management and recycling solutions')" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('template/images/favicon.svg') }}" />
    
    <!-- ========================= CSS here ========================= -->
    <link rel="stylesheet" href="{{ asset('template/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('template/css/LineIcons.3.0.css') }}" />
    <link rel="stylesheet" href="{{ asset('template/css/animate.css') }}" />
    <link rel="stylesheet" href="{{ asset('template/css/tiny-slider.css') }}" />
    <link rel="stylesheet" href="{{ asset('template/css/glightbox.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('template/css/main.css') }}" />
    
    <style>
        /* Header Button Styles */
        .header .home-btn {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .btn-white-header {
            background: #ffffff;
            color: #081828;
            padding: 12px 24px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 14px;
            border: 2px solid #ffffff;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
        }
        
        .btn-white-header:hover {
            background: #081828;
            color: #ffffff;
            border-color: #081828;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }
        
        .btn-outline-header {
            background: transparent;
            color: #ffffff;
            padding: 12px 24px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 14px;
            border: 2px solid #ffffff;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
        }
        
        .btn-outline-header:hover {
            background: #ffffff;
            color: #081828;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(255, 255, 255, 0.3);
        }
        
        .btn-outline-header i,
        .btn-white-header i {
            font-size: 16px;
        }
        
        @media (max-width: 991px) {
            .header .home-btn {
                margin-top: 15px;
                justify-content: center;
            }
        }
        
        @media (max-width: 768px) {
            .header .home-btn {
                flex-direction: column;
                width: 100%;
            }
            
            .btn-white-header,
            .btn-outline-header {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
    
    @stack('styles')
</head>

<body>
    <!--[if lte IE 9]>
      <p class="browserupgrade">
        You are using an <strong>outdated</strong> browser. Please
        <a href="https://browsehappy.com/">upgrade your browser</a> to improve
        your experience and security.
      </p>
    <![endif]-->

    <!-- Preloader -->
    <div class="preloader">
        <div class="preloader-inner">
            <div class="preloader-icon">
                <span></span>
                <span></span>
            </div>
        </div>
    </div>
    <!-- /End Preloader -->

    @include('front.layouts.partials.header')

    @yield('content')

    @include('front.layouts.partials.footer')

    <!-- ========================= scroll-top ========================= -->
    <a href="#" class="scroll-top">
        <i class="lni lni-chevron-up"></i>
    </a>

    <!-- ========================= JS here ========================= -->
    <script src="{{ asset('template/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('template/js/wow.min.js') }}"></script>
    <script src="{{ asset('template/js/tiny-slider.js') }}"></script>
    <script src="{{ asset('template/js/glightbox.min.js') }}"></script>
    <script src="{{ asset('template/js/count-up.min.js') }}"></script>
    <script src="{{ asset('template/js/main.js') }}"></script>
    
    @stack('scripts')
</body>

</html>
