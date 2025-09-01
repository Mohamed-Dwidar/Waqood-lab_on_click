@extends('dent.layouts.main')

@section('content')



    <!-- ////////////////////////////////////////////////////////////////////////////-->
    <form class="form-horizontal" method="post" action="" enctype="multipart/form-data">
        <div class="row case-top-form" style="width: 100%;max-width: 100%">

            <div class="col-lg-2 col-md-4 col-sm-4 col-xs-122">
                <div class="form-group">
                    <h5>Patient First Name</h5>
                    <div class="controls form-control-parent">
                        <input type="text" name="patient_fname" class="form-control" required
                               data-validation-required-message="This field is required">
                    </div>
                </div>
            </div>

            <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">
                <div class="form-group">
                    <h5>Patient Last Name</h5>
                    <div class="controls form-control-parent">
                        <input type="text" name="patient_lname" class="form-control" required
                               data-validation-required-message="This field is required">
                    </div>
                </div>
            </div>

            <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">
                <div class="form-group">
                    <h5>Gender</h5>
                    <div class="controls">
                        <div class="skin skin-square">
                            <input type="radio" value="male" name="patient_gender" required id="radio1">
                            <label for="radio1">Male</label>
                        </div>
                        <div class="skin skin-square">
                            <input type="radio" value="female" name="patient_gender" id="radio2">
                            <label for="radio2">Female</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <h5>Due Date</h5>
                    <div class="controls">
                        <div class="row">
                            <div class="col-md-4 col-sm-4 col-xs-4  form-control-parent text-center max-date-width-parent">
                                <select class="form-control text-center max-date-width" name="due_day" required>
                                    <option value=""></option>
                                    @for($d=1; $d < 32; $d++)
                                        <option value="{{$d}}">
                                            {{$d}}
                                        </option>
                                    @endfor
                                </select>
                            </div>

                            <div class="col-md-4 col-sm-4 col-xs-4  form-control-parent text-center max-date-width-parent">
                                <select class="form-control text-center max-date-width" name="due_month" required
                                        data-validation-required-message="This field is required">
                                    <option value=""></option>
                                    @for($m=1; $m<=12; ++$m)
                                        <option value="{{ date('m', mktime(0, 0, 0, $m, 1))}}">{{ date('M', mktime(0, 0, 0, $m, 1))}}</option>
                                    @endfor
                                </select>
                            </div>

                            <div class="col-md-4 col-sm-4 col-xs-4  form-control-parent text-center max-date-width-parent">
                                <select class="form-control text-center max-date-width" name="due_year" required
                                        data-validation-required-message="This field is required">
                                    <option value=""></option>
                                    @for($m=date('Y'); $m < date('Y')+20; $m++)
                                        <option value="{{$m}}">
                                            {{$m}}
                                        </option>
                                    @endfor
                                </select>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                <div class="form-group">
                    <h5>Next Appointment</h5>
                    <div class="controls">
                        <div class="row">
                            <div class="col-md-4 col-sm-4 col-xs-4 form-control-parent text-center max-date-width-parent">
                                <select class="form-control text-center max-date-width" name="next_day">
                                    <option value=""></option>

                                    @for($d=1; $d < 32; $d++)
                                        <option value="{{$d}}">
                                            {{$d}}
                                        </option>
                                    @endfor
                                </select>
                            </div>

                            <div class="col-md-4 col-sm-4 col-xs-4 form-control-parent text-center max-date-width-parent">
                                <select class="form-control text-center max-date-width" name="next_month">
                                    <option value=""></option>
                                    @for($m=1; $m<=12; ++$m)
                                        <option value="{{ date('m', mktime(0, 0, 0, $m, 1))}}">{{ date('M', mktime(0, 0, 0, $m, 1))}}</option>
                                    @endfor
                                </select>
                            </div>

                            <div class="col-md-4 col-sm-4 col-xs-4 form-control-parent text-center max-date-width-parent">
                                <select class="form-control text-center max-date-width" name="next_year">
                                    <option value=""></option>
                                    @for($m=date('Y'); $m < date('Y')+20; $m++)
                                        <option value="{{$m}}">
                                            {{$m}}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-1"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ////////////////////////////////////////////////////////////////////////////-->


        <div class="main-menu menu-light menu-accordion menu-shadow new_case_menu" data-scroll-to-active="true">
            <div class="main-menu-content">
                <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">

                    <li class="nav-item active"><a href="#">
                            <span class="menu-title" data-i18n="nav.dash.main">Diagnostic</span><i
                                    class="fa fa-circle"></i></a>
                    </li>
                    <li class="nav-item"><a href="#">
                            <span class="menu-title" data-i18n="nav.dash.main">Crown</span><i class="fa fa-circle"></i></a>
                    </li>
                    <li class="nav-item"><a href="#">
                            <span class="menu-title" data-i18n="nav.dash.main">Bridge</span><i class="fa fa-circle"></i></a>
                    </li>
                    <li class="nav-item"><a href="#">
                            <span class="menu-title" data-i18n="nav.dash.main">Denture</span><i
                                    class="fa fa-circle"></i></a>
                    </li>
                    <li class="nav-item"><a href="#">
                            <span class="menu-title" data-i18n="nav.dash.main">Additional</span><i
                                    class="fa fa-circle"></i></a>
                    </li>

                </ul>
            </div>
        </div>

        <div class="app-content content new_case_tabs" id="tabs_form_container">
            <div class="content-body"><!-- Input Validation start -->
                <section class="input-validation">
                    <div class="row">
                        <div class="col-md-12" style="margin: 0;padding: 0">


                            <div class="row content_menu" id="content_menu_0">

                                @include('dent.order.diagnostic')

                            </div>

                            <div class="row content_menu" id="content_menu_1" style="display: none">
                                Crown Tab
                            </div>

                            <div class="row content_menu" id="content_menu_2" style="display: none">
                                Bridge Tab
                            </div>

                            <div class="row content_menu" id="content_menu_3" style="display: none">
                                Denture Tab
                            </div>

                            <div class="row content_menu" id="content_menu_4" style="display: none">
                                Additional Tab
                            </div>


                        </div>
                    </div>
                </section>
                <!-- Input Validation end -->

            </div>

            <div class="row" style="float: right">
                <input type="submit" class="btn submit_button" value="Submit">
                <input type="submit" class="btn checkout_button" value="Checkout">
            </div>
        </div>


    </form><!---->
    <!-- ////////////////////////////////////////////////////////////////////////////-->


    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/forms/icheck/icheck.css') }}">

    <link href="{{ asset('app-assets/css/plugins/forms/validation/form-validation.css') }}" rel="stylesheet"
          type="text/css"/>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/foundation/6.2.3/foundation.min.css" rel="stylesheet">

    <link href="{{ asset('css/new_case.css') }}" rel="stylesheet"/>

    @push('scripts')

        <script src="{{ asset('app-assets/vendors/js/forms/validation/jqBootstrapValidation.js') }}"></script>
        <script src="{{ asset('app-assets/vendors/js/forms/icheck/icheck.min.js') }}"></script>


        <script src="{{ asset('js/teeth.js') }}"></script>
        <script src="{{ asset('js/new_case.js') }}"></script>


    @endpush
@endsection