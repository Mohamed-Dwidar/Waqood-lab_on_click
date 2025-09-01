<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">

<head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport"
                content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
        <meta name="author" content="PIXINVENT">
        <meta name="description" content="Lab On Click - Dentist Dashboard">
        <meta name="keywords" content="Lab On Click - Dentist Dashboard">
        <meta name="author" content="PIXINVENT">
        <title>Lab On Click - Dentist Dashboard</title>

        <meta name="csrf-token" content="{{ csrf_token() }}">

        <link rel="apple-touch-icon" href="{{ asset('app-assets/images/ico/apple-icon-120.png') }}">
        <link rel="shortcut icon" type="image/x-icon" href="{{ asset('images/fav.ico') }}">
        <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i%7CMuli:300,400,500,700"
                rel="stylesheet">
        <!-- BEGIN VENDOR CSS-->
        <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/vendors.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/forms/icheck/icheck.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/forms/icheck/custom.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/charts/morris.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/extensions/unslider.css') }}">
        <link rel="stylesheet" type="text/css"
                href="{{ asset('app-assets/vendors/css/pickers/daterange/daterangepicker.css') }}">
        <link rel="stylesheet" type="text/css"
                href="{{ asset('app-assets/vendors/css/pickers/pickadate/pickadate.css') }}">
        {{-- <link rel="stylesheet" type="text/css"
                href="{{ asset('app-assets/css/plugins/pickers/daterange/daterange.css') }}"> --}}

        <!-- END VENDOR CSS-->
        <link rel="stylesheet" type="text/css"
                href="{{ asset('app-assets/vendors/css/weather-icons/climacons.min.css') }}">
        <!-- END VENDOR CSS-->
        <!-- BEGIN ROBUST CSS-->
        <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/app.css') }}">
        <!-- END ROBUST CSS-->
        <!-- BEGIN Page Level CSS-->
        <link rel="stylesheet" type="text/css"
                href="{{ asset('app-assets/css/core/menu/menu-types/vertical-compact-menu.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/core/colors/palette-gradient.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/core/colors/palette-climacon.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/pages/users.css') }}">
        {{-- <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/file-uploaders/dropzone.min.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/plugins/file-uploaders/dropzone.css') }}">
        --}}
        <!-- END Page Level CSS-->
        <!-- BEGIN Custom CSS-->
        <link rel="stylesheet" type="text/css" href="{{ asset('css/app.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ asset('css/app-dent.css') }}">
        {{-- <link rel="stylesheet" type="text/css" href="{{ asset('css/app-dent-h.css') }}"> --}}
        <!-- END Custom CSS-->
        @stack('style')
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
</head>

<body class="vertical-layout vertical-compact-menu 2-columns menu-expanded fixed-navbar" data-open="click"
        data-menu="vertical-compact-menu" data-col="2-columns">
        <!-- fixed-top-->

        <!-- ////////////////////////////////////////////////////////////////////////////-->

        @include('dent.layouts.header')

        @include('dent.layouts.nav')

        @yield('content')


        <!-- ////////////////////////////////////////////////////////////////////////////-->


        @include('dent.layouts.footer')

        <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/forms/icheck/icheck.css') }}">

        <link href="{{ asset('app-assets/css/plugins/forms/validation/form-validation.css') }}" rel="stylesheet"
                type="text/css" />

        <link href="https://cdnjs.cloudflare.com/ajax/libs/foundation/6.2.3/foundation.min.css" rel="stylesheet">

        <link href="{{ asset('css/new_case.css') }}" rel="stylesheet" />


        <!-- BEGIN VENDOR JS-->
        <script src="{{ asset('app-assets/vendors/js/vendors.min.js') }}"></script>
        <!-- BEGIN VENDOR JS-->
        <!-- BEGIN PAGE VENDOR JS-->
        <script src="{{ asset('app-assets/vendors/js/pickers/pickadate/picker.js') }}"></script>
        <script src="{{ asset('app-assets/vendors/js/pickers/pickadate/picker.date.js') }}"></script>
        <script src="{{ asset('app-assets/vendors/js/pickers/pickadate/picker.time.js') }}"></script>

        {{-- <script src="//maps.googleapis.com/maps/api/js?key=AIzaSyAt6ahmcuCBnzg1UzGkqLiLq61Ws3alH-g"></script> --}}
        <script async defer
                src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAt6ahmcuCBnzg1UzGkqLiLq61Ws3alH-g&callback=initMap&libraries=places&v=weekly">
        </script>
        <script src="{{ asset('app-assets/vendors/js/charts/gmaps.min.js') }}"></script>
        <script src="{{ asset('app-assets/vendors/js/forms/validation/jqBootstrapValidation.js') }}"></script>
        <script src="{{ asset('app-assets/vendors/js/forms/icheck/icheck.min.js') }}"></script>
        <script src="{{ asset('app-assets/vendors/js/extensions/jquery.knob.min.js') }}"></script>
        <script src="{{ asset('app-assets/vendors/js/charts/raphael-min.js') }}"></script>
        <script src="{{ asset('app-assets/vendors/js/charts/morris.min.js') }}"></script>
        <script src="{{ asset('app-assets/vendors/js/extensions/unslider-min.js') }}"></script>
        <script src="{{ asset('app-assets/vendors/js/charts/echarts/echarts.js') }}"></script>
        {{-- <script src="{{ asset('app-assets/vendors/js/extensions/dropzone.min.js') }}"></script>
        <script src="{{ asset('app-assets/vendors/js/ui/prism.min.js') }}"></script> --}}
        <!-- END PAGE VENDOR JS-->
        <!-- END PAGE VENDOR JS-->
        <!-- BEGIN ROBUST JS-->
        <script src="{{ asset('app-assets/js/core/app-menu.js') }}"></script>
        <script src="{{ asset('app-assets/js/core/app.js') }}"></script>
        <!-- END ROBUST JS-->
        <!-- BEGIN PAGE LEVEL JS-->
        <script src="{{ asset('app-assets/js/scripts/pages/dashboard-fitness.js') }}"></script>
        <!-- END PAGE LEVEL JS-->
        <!-- BEGIN PAGE LEVEL JS-->
        {{-- <script src="{{ asset('app-assets/js/scripts/extensions/dropzone.js') }}"></script> --}}
        <!-- END PAGE LEVEL JS-->
        {{-- <script src="{{ asset('app-assets/vendors/js/forms/checkbox-radio.js') }}"></script> --}}
        {{-- <script src="{{ asset('app-assets/vendors/js/forms/icheck/icheck.min.js') }}"></script> --}}


        <script src="{{ asset('js/custom_all.js') }}"></script>
        
        @stack('scripts')
</body>

</html>