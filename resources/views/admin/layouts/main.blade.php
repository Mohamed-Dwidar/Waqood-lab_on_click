<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">

<head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="Lab On Click - Lab Dashboard">
        <meta name="keywords" content="Lab On Click - Lab Dashboard">
        <title>Lab On Click - Super Admin Dashboard</title>

        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="apple-touch-icon" href="{{ asset('app-assets/images/ico/apple-icon-120.png') }}">
        <link rel="shortcut icon" type="image/x-icon" href="{{ asset('images/fav.ico') }}">
        <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i%7CMuli:300,400,500,700"
                rel="stylesheet">
        <!-- BEGIN VENDOR CSS-->
        <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/vendors.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/extensions/dragula.min.css') }}">
        <!-- END VENDOR CSS-->
        <!-- BEGIN ROBUST CSS-->
        <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/app.css') }}">
        <!-- END ROBUST CSS-->
        <!-- BEGIN Page Level CSS-->
        <link rel="stylesheet" type="text/css"
                href="{{ asset('app-assets/css/core/menu/menu-types/vertical-compact-menu.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/core/colors/palette-gradient.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/plugins/animate/animate.css') }}">
        <!-- END Page Level CSS-->
        <!-- BEGIN Custom CSS-->
        <link rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}">
        <!-- END Custom CSS-->
        <!-- BEGIN Custom CSS-->


        <link rel="stylesheet" href="{{ asset('js/chosen/chosen.css') }}">

        <link rel="stylesheet" type="text/css" href="{{ asset('css/app-admin.css') }}">

        <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/forms/icheck/icheck.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/forms/icheck/custom.css') }}">

        @if(Request::segment(2) == 'dashboard')
        <link rel="stylesheet"
                href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.11.2/themes/smoothness/jquery-ui.css">
        <link rel="stylesheet" href="{{ asset('css/jquery.comiseo.daterangepicker.css') }}">
        @endif

        @if(Request::segment(2) == 'orders')
        <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/pages/chat-application.css') }}">
        <link rel="stylesheet"
                href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.11.2/themes/smoothness/jquery-ui.css">
        <link rel="stylesheet" href="{{ asset('css/jquery.comiseo.daterangepicker.css') }}">
        @endif


        @if(Request::segment(2) == 'labs')
        <link rel="stylesheet" type="text/css"
                href="{{ asset('app-assets/vendors/css/forms/toggle/switchery.min.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/plugins/forms/switch.css') }}">
        <link rel="stylesheet" type="text/css"
                href="{{ asset('app-assets/vendors/css/file-uploaders/jquery.fileupload.css') }}">
        <link rel="stylesheet" type="text/css"
                href="{{ asset('app-assets/vendors/css/file-uploaders/jquery.fileupload-ui.css') }}">
        @endif


        @if(Request::segment(2) == 'payments')
        <link rel="stylesheet" type="text/css" href="../app-assets/css/pages/invoice.css">
        <link rel="stylesheet" type="text/css"
                href="{{ asset('app-assets/vendors/css/forms/toggle/switchery.min.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/plugins/forms/switch.css') }}">
        {{-- <link rel="stylesheet" type="text/css" href="{{ asset('css/bootstrap-datepicker.css') }}"> --}}
        <link rel="stylesheet" type="text/css"
                href="{{ asset('app-assets/vendors/css/pickers/pickadate/pickadate.css') }}">

        <link rel="stylesheet"
                href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.11.2/themes/smoothness/jquery-ui.css">
        <link rel="stylesheet" href="{{ asset('css/jquery.comiseo.daterangepicker.css') }}">
        @endif


        @if(Request::segment(2) == 'settings')
        <link rel="stylesheet" type="text/css"
                href="{{ asset('app-assets/vendors/css/file-uploaders/jquery.fileupload.css') }}">
        <link rel="stylesheet" type="text/css"
                href="{{ asset('app-assets/vendors/css/file-uploaders/jquery.fileupload-ui.css') }}">
        <link rel="stylesheet" type="text/css"
                href="{{ asset('app-assets/vendors/css/pickers/pickadate/pickadate.css') }}">
        @endif



</head>

<body class="vertical-layout vertical-compact-menu 2-columns   menu-expanded fixed-navbar" data-open="click"
        data-menu="vertical-compact-menu" data-col="2-columns">

        @include('admin.layouts.header')

        @include('admin.layouts.nav')

        @yield('content')

        @include('admin.layouts.footer')

        @include('admin.layouts.modals')

        <!-- BEGIN VENDOR JS-->
        <script src="{{ asset('app-assets/vendors/js/vendors.min.js') }}"></script>
        <!-- BEGIN VENDOR JS-->

        <!-- BEGIN ROBUST JS-->
        <script src="{{ asset('app-assets/js/core/app-menu.js') }}"></script>
        <script src="{{ asset('app-assets/js/core/app.js') }}"></script>
        <!-- END ROBUST JS-->


        <script src="{{ asset('js/chosen/chosen.jquery.js') }}"></script>

        @if(Request::segment(2) == '' || Request::segment(2) == 'dashboard')
        <script src="{{ asset('app-assets/js/scripts/ui/scrollable.js') }}"></script>
        <script src="{{ asset('app-assets/vendors/js/forms/icheck/icheck.min.js') }}"></script>
        <script src="{{ asset('app-assets/js/scripts/forms/checkbox-radio.js') }}"></script>
        <script src="{{ asset('js/canvasjs.min.js') }}"></script>
        <script type="text/javascript" src="https://www.google.com/jsapi"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js@2.8.0"></script>
        <script src="{{ asset('js/customPie_Super.js') }}"></script>
        <script src="{{ asset('js/customBar_Super.js') }}"></script>
        <script src="{{ asset('js/customLine_super.js') }}"></script>
        <script src="{{ asset('js/custom_Super.js') }}"></script>
        <script src="{{ asset('js/jquery.min.js') }}"></script>
        <script src="{{ asset('js/jquery-ui.min.js') }}"></script>
        <script src="{{ asset('js/moment.min.js') }}"></script>
        <script src="{{ asset('js/jquery.comiseo.daterangepicker.js') }}"></script>
        <script src="{{ asset('js/dateRange.js') }}"></script>
        @endif

        @if(Request::segment(2) == 'orders')
        <!-- BEGIN Custom JS-->
        <script src="{{ asset('app-assets/vendors/js/extensions/dragula.min.js') }}"></script>
        <script src="{{ asset('app-assets/js/scripts/cards/draggable.js') }}"></script>
        <script src="{{ asset('app-assets/vendors/js/forms/icheck/icheck.min.js') }}"></script>
        <script src="{{ asset('app-assets/js/scripts/forms/checkbox-radio.js') }}"></script>
        <script src="{{ asset('app-assets/js/scripts/pages/chat-application.js') }}"></script>
        <script src="{{ asset('app-assets/js/core/libraries/jquery.min.js') }}"></script>
        <script src="{{ asset('app-assets/js/core/libraries/jquery_ui/jquery-ui.min.js') }}"></script>
        <script src="{{ asset('js/custom_Super.js') }}"></script>
        <script src="{{ asset('js/jquery.min.js') }}"></script>
        <script src="{{ asset('js/jquery-ui.min.js') }}"></script>
        <script src="{{ asset('js/moment.min.js') }}"></script>
        <script src="{{ asset('js/jquery.comiseo.daterangepicker.js') }}"></script>
        <script src="{{ asset('js/dateRange.js') }}"></script>
        @endif


        @if(Request::segment(2) == 'dentists')
        <!-- BEGIN Custom JS-->
        <script src="{{ asset('app-assets/js/scripts/ui/scrollable.js') }}"></script>
        <script src="{{ asset('app-assets/vendors/js/forms/icheck/icheck.min.js') }}"></script>
        <script src="{{ asset('app-assets/js/scripts/forms/checkbox-radio.js') }}"></script>
        <script src="{{ asset('js/custom_Super.js') }}"></script>
        @endif


        @if(Request::segment(2) == 'labs')
        <script src="{{ asset('app-assets/js/scripts/ui/scrollable.js') }}"></script>
        <script src="{{ asset('app-assets/vendors/js/forms/icheck/icheck.min.js') }}"></script>
        <script src="{{ asset('app-assets/js/scripts/forms/checkbox-radio.js') }}"></script>
        <script src="{{ asset('app-assets/vendors/js/forms/toggle/bootstrap-switch.min.js') }}"></script>
        <script src="{{ asset('app-assets/vendors/js/forms/toggle/bootstrap-checkbox.min.js') }}"></script>
        <script src="{{ asset('app-assets/vendors/js/forms/toggle/switchery.min.js') }}"></script>
        <script src="{{ asset('app-assets/js/scripts/forms/switch.js') }}"></script>
        <script src="{{ asset('js/customDrop_Super.js') }}"></script>
        <script src="{{ asset('js/custom_Super.js') }}"></script>
        @endif

        @if(Request::segment(2) == 'payments')
        <script src="{{ asset('app-assets/js/scripts/ui/scrollable.js') }}"></script>
        <script src="{{ asset('app-assets/vendors/js/forms/icheck/icheck.min.js') }}"></script>
        <script src="{{ asset('app-assets/js/scripts/forms/checkbox-radio.js') }}"></script>
        <script src="{{ asset('app-assets/vendors/js/forms/toggle/bootstrap-switch.min.js') }}"></script>
        <script src="{{ asset('app-assets/vendors/js/forms/toggle/bootstrap-checkbox.min.js') }}"></script>
        <script src="{{ asset('app-assets/vendors/js/forms/toggle/switchery.min.js') }}"></script>
        <script src="{{ asset('app-assets/js/scripts/forms/switch.js') }}"></script>
        <script src="{{ asset('app-assets/vendors/js/pickers/pickadate/picker.js') }}"></script>
        <script src="{{ asset('app-assets/vendors/js/pickers/pickadate/picker.date.js') }}"></script>
        <script src="{{ asset('app-assets/vendors/js/pickers/pickadate/picker.time.js') }}"></script>
        <script src="{{ asset('js/customDrop_Super.js') }}"></script>
        <script src="{{ asset('js/custom_Super.js') }}"></script>
        @if(Request::segment(3) == 'history')
        <script src="{{ asset('js/jquery.min.js') }}"></script>
        <script src="{{ asset('js/jquery-ui.min.js') }}"></script>
        <script src="{{ asset('js/moment.min.js') }}"></script>
        <script src="{{ asset('js/jquery.comiseo.daterangepicker.js') }}"></script>
        <script src="{{ asset('js/dateRange.js') }}"></script>
        @endif
        @endif

        @if(Request::segment(2) == 'settings')
        <script src="{{ asset('app-assets/js/scripts/ui/scrollable.js') }}"></script>
        <script src="{{ asset('app-assets/vendors/js/extensions/dragula.min.js') }}"></script>
        <script src="{{ asset('app-assets/vendors/js/forms/icheck/icheck.min.js') }}"></script>
        <script src="{{ asset('app-assets/js/scripts/forms/checkbox-radio.js') }}"></script>
        <script src="{{ asset('app-assets/js/scripts/forms/switch.js') }}"></script>
        <script src="{{ asset('app-assets/vendors/js/pickers/pickadate/picker.js') }}"></script>
        <script src="{{ asset('app-assets/vendors/js/pickers/pickadate/picker.date.js') }}"></script>
        <script src="{{ asset('app-assets/vendors/js/pickers/pickadate/picker.time.js') }}"></script>
        <script src="{{ asset('js/custom_Super.js') }}"></script>


        <script src="{{ asset('app-assets/vendors/js/editors/ckeditor/ckeditor.js') }}"></script>
        <script src="{{ asset('app-assets/js/scripts/editors/editor-ckeditor.js') }}"></script>


        @if(Request::segment(3) == 'services')
        <script src="{{ asset('js/customDrop_Super.js') }}"></script>
        @endif
        @endif


        <script>
                function filterLabsDropList() {
                        var input, filter, ul, li, a, i;
                        input = document.getElementById("FilterLabInput");
                        filter = input.value.toUpperCase();
                        div = document.getElementById("labsDropdown");
                        
                        label = div.getElementsByTagName("label");
                        for (i = 0; i < label.length; i++) {
                                txtValue = label[i].textContent || label[i].innerText;
                                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                                $(label[i]).parents('fieldset').show();
                                
                                } else {
                                $(label[i]).parents('fieldset').hide();
                                }
                        }
                }
                function filterDentsDropList() {
                        var input, filter, ul, li, a, i;
                        input = document.getElementById("FilterDentInput");
                        filter = input.value.toUpperCase();
                        div = document.getElementById("dentsDropdown");
                        
                        label = div.getElementsByTagName("label");
                        for (i = 0; i < label.length; i++) {
                                txtValue = label[i].textContent || label[i].innerText;
                                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                                $(label[i]).parents('fieldset').show();
                                
                                } else {
                                $(label[i]).parents('fieldset').hide();
                                }
                        }
                }
        </script>

        <script src="{{ asset('js/custom_all.js') }}"></script>

        @stack('scripts')
</body>

</html>