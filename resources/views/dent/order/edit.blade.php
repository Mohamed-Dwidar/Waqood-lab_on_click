@extends('dent.layouts.main')

@section('content')

<!-- ////////////////////////////////////////////////////////////////////////////-->
<form action="{{ Route('dent.order.update') }}" method="POST" id="newOrderFrm" enctype="multipart/form-data"
    class="form-horizontal new_case_form" autocomplete="off">
    @csrf
    <input type="hidden" name="id" value="{{$order->id}}">
    <input type="hidden" name="profile_id" value="{{$order->profile_id}}">

    <div class="row case-top-form" style="width: 100%;max-width: 100%">

        <div class="col-lg-1 col-md-4 col-sm-4 col-xs-12">
            <div class="form-group">
                <h5>Patient ID</h5>
                <div class="controls form-control-parent">
                    <input type="text" name="patient_nrmber" class="form-control" required autocomplete="off"
                        data-validation-required-message="This field is required" id="req_1"
                        value="{{$order->patient_id}}">
                </div>
            </div>
        </div>

        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">
            <div class="form-group">
                <h5>Patient First Name</h5>
                <div class="controls form-control-parent">
                    <input type="text" name="patient_f_name" class="form-control" required autocomplete="off"
                        data-validation-required-message="This field is required" id="req_2"
                        value="{{$order->patient_f_name}}">
                </div>
            </div>
        </div>

        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">
            <div class="form-group">
                <h5>Patient Last Name</h5>
                <div class="controls form-control-parent">
                    <input type="text" name="patient_l_name" class="form-control" required autocomplete="off"
                        data-validation-required-message="This field is required" id="req_3"
                        value="{{$order->patient_l_name}}">
                </div>
            </div>
        </div>


        <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
            <div class="form-group gender-select">
                <h5>Gender</h5>
                <div class="controls">
                    <div class="skin skin-square">
                        <input type="radio" value="male" name="patient_gender" required id="radio1"
                            @if($order->patient_gender == 'male') echo checked @endif>
                        <label for="radio1">Male</label>
                    </div>
                    <div class="skin skin-square">
                        <input type="radio" value="female" name="patient_gender" id="radio2" @if($order->patient_gender
                        == 'female') echo checked @endif>
                        <label for="radio2">Female</label>
                    </div>
                </div>
            </div>
        </div>

        @php
        $due_date = ($order->due_date != null) ? date('d F Y', strtotime($order->due_date)) : '';
        $next_appointment = ($order->next_appointment != null) ? date('d F Y', strtotime($order->next_appointment)) :
        '';
        @endphp
        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">
            <div class="form-group">
                <h5>Due Date</h5>
                <div class="controls form-control-parent">
                    <input type='text' name="due_date" class="form-control pickadate-short-string-due" id="req_4"
                        value="{{$due_date}}" />
                </div>
            </div>
        </div>

        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">
            <div class="form-group">
                <h5>Next Appointment</h5>
                <div class="controls form-control-parent">
                    <input type='text' name="next_appointment" class="form-control pickadate-short-string"
                        value="{{$next_appointment}}" />
                </div>
            </div>
        </div>
    </div>

    <!-- ////////////////////////////////////////////////////////////////////////////-->


    <div class="main-menu menu-light menu-accordion menu-shadow new_case_menu" data-scroll-to-active="true">
        <div class="main-menu-content">
            <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">

                <li class="nav-item disable_tab @if($serviceName == 'Diagnostic') {{'active'}} @endif;"><a href="#">
                        <span class="menu-title" data-i18n="nav.dash.main">Diagnostic</span><i
                            class="fa fa-circle"></i></a>
                </li>
                <li class="nav-item disable_tab @if($serviceName == 'Crown') {{'active'}} @endif;"><a href="#">
                        <span class="menu-title" data-i18n="nav.dash.main">Crown</span><i class="fa fa-circle"></i></a>
                </li>
                <li class="nav-item disable_tab @if($serviceName == 'Bridge') {{'active'}} @endif;"><a href="#">
                        <span class="menu-title" data-i18n="nav.dash.main">Bridge</span><i class="fa fa-circle"></i></a>
                </li>
                <li class="nav-item disable_tab @if($serviceName == 'Denture') {{'active'}} @endif;"><a href="#">
                        <span class="menu-title" data-i18n="nav.dash.main">Denture</span><i
                            class="fa fa-circle"></i></a>
                </li>
                <li class="nav-item disable_tab @if($serviceName == 'Additional') {{'active'}} @endif;"><a href="#">
                        <span class="menu-title" data-i18n="nav.dash.main">Additional</span><i
                            class="fa fa-circle"></i></a>
                </li>

            </ul>
        </div>
    </div>

    <div class="app-content content new_case_tabs new_case disable_tab" id="tabs_form_container">
        <div class="content-body">
            <!-- Input Validation start -->
            <section class="input-validation">
                <div class="row">
                    <div class="col-md-12">


                        <div class="row content_menu" id="content_menu_0"
                            style="margin: 0;padding: 0;display: {{ $serviceName == 'Diagnostic'? 'flex':  'none'}}">

                            @include('dent.order.diagnostic',['action'=>'edit'])

                        </div>

                        <div class="row content_menu active" id="content_menu_1"
                            style="margin: 0;padding: 0;display: {{ $serviceName  == 'Crown'? 'flex':  'none'}}">

                            @include('dent.order.crown',['action'=>'edit'])

                        </div>

                        <div class="row content_menu" id="content_menu_2"
                            style="margin: 0;padding: 0;display: {{ $serviceName ==  'Bridge'? 'flex':  'none' }}">

                            @include('dent.order.bridge',['action'=>'edit'])

                        </div>

                        <div class="row content_menu" id="content_menu_3"
                            style="margin: 0;padding: 0;display: {{ $serviceName == 'Denture'? 'flex':  'none'}}">

                            @include('dent.order.denture',['action'=>'edit'])

                        </div>

                        <div class="row content_menu" id="content_menu_4"
                            style="margin: 0;padding: 0;display: {{ $serviceName == 'Additional'? 'flex':  'none'}}">

                            @include('dent.order.additional',['action'=>'edit'])

                        </div>


                    </div>
                </div>
            </section>
            <!-- Input Validation end -->

        </div>

        <div class="row" style="float: right">
            {{-- <input type="submit" class="btn submit_button" value="Submit">
            <input type="submit" class="btn checkout_button" value="Checkout"> --}}


            <input type="hidden" name="save_checkout" id="is_save" value="save" />
            <input type="submit" class="btn btn-outline-primary btn-sm submit_button" value="Submit" id="save-btn">
            <input type="submit" class="btn btn-primary btn-sm checkout_button" value="Checkout" id="checkout-btn">
        </div>
    </div>


</form>
<!---->

<!-- Submit Modal -->
{{-- <div class="modal fade text-left" id="submitModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel35"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header" style="text-align:center">
                <div class="col-md-12" id="saving">
                    <img src="{{ asset('images/loading-icon.gif') }}" style="width: 72px;margin:42px">
</div>

<div class="col-md-12" id="succSaved" style="display:none">
    <img src="{{ asset('images/saved.png') }}" style="width: 100px;margin:20px">
    <br />
    <span style="font-weight:bold;font-size:17px">Successfully Saved </span>
</div>


</div>
</div>
</div>
</div> --}}
<!------------------->




<!-- Error Modal -->
<div class="modal fade text-left" id="errReqModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel35"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header" style="text-align:center">
                <div class="col-md-12" id="errReq">
                    <i class="ft-alert-circle"></i>
                    <br />
                    <span style="font-weight:bold;font-size:17px" id="errReqMsg">Err</span>
                </div>


            </div>
        </div>
    </div>
</div>
<!------------------->
<!-- ////////////////////////////////////////////////////////////////////////////-->


<link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/forms/icheck/icheck.css') }}">

<link href="{{ asset('app-assets/css/plugins/forms/validation/form-validation.css') }}" rel="stylesheet"
    type="text/css" />

<link href="https://cdnjs.cloudflare.com/ajax/libs/foundation/6.2.3/foundation.min.css" rel="stylesheet">

<link href="{{ asset('css/new_case.css') }}" rel="stylesheet" />

@push('scripts')

<script src="{{ asset('app-assets/vendors/js/forms/validation/jqBootstrapValidation.js') }}"></script>
<script src="{{ asset('app-assets/vendors/js/forms/icheck/icheck.min.js') }}"></script>


<script src="{{ asset('js/teeth.js') }}"></script>
<script src="{{ asset('js/new_case.js') }}"></script>
<script>
    $(document).ready(function () {
        $("#checkout-btn").on('click', function () {
            $('#is_save').val('checkout');
        });
        
    ///just for test//
    $('.new_case_tabs').removeClass('disable_tab');
    $('.new_case_menu').removeClass('disable_tab');
    $('.new_case_menu .main-menu-content ul li.nav-item').removeClass('disable_tab');
    ///////////

});
</script>

@endpush
@endsection