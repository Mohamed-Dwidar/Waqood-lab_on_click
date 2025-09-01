<!-- Loading Modal -->
<div class="modal fade text-left" id="loadingModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel35"
    aria-hidden="true">
    <div class="modal-dialog" role="document" style="margin-top: 180px;">
        <div class="modal-content">
            <div class="modal-header" style="text-align:center">
                <div class="col-md-12" id="saving">
                    <img src="{{ asset('images/loading-icon.gif') }}" style="width: 72px;margin:42px">
                </div>

                <div class="col-md-12" id="succSaved" style="display:none">
                    <img src="{{ asset('images/saved.png') }}" style="width: 75px;margin:20px">
                    <br />
                    <span style="font-weight:bold;font-size:17px" id="savedMsg">Successfully Saved </span>
                </div>


            </div>
        </div>
    </div>
</div>
<!------------------->
<!-- Error Modal -->
<div class="modal fade text-left" id="errorModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel35"
    aria-hidden="true">
    <div class="modal-dialog" role="document" style="margin-top: 180px;">
        <div class="modal-content">
            <div class="modal-header" style="text-align:center">
                <div class="col-md-12" id="errReq">
                    <img src="{{ asset('images/error-flat.png') }}" style="width: 72px;margin:20px">
                    <br />
                    <span style="font-weight:bold;font-size:17px" id="errMsg">Err</span>
                </div>
            </div>
        </div>
    </div>
</div>
<!------------------->


@if(Request::segment(2) == '' || (Request::segment(1) == 'lab' && Request::segment(2) == 'orders'))

<!-- Modal order info -->
<div class="modal animated zoomIn text-left modal-order-info" id="order-info" tabindex="-1" role="dialog"
    aria-labelledby="myModalLabel69" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="o-modal-orderNu">#233454</h2>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-xs-12 col-md-6 col-lg-6 mb-1">
                        <div class="-webkit-inline-box">
                            <img src="{{ asset('app-assets/images/icons/Artboard – 6.png')}}">
                            <h3>Technician Name</h3>
                        </div>
                        <p id="o-modal-techname" style="display:none">
                            tName
                        </p>
                        {{-- <div class="custom-select" style="width:200px;" id="assigsn-tech"> --}}
                        <div class="custom-select" style="width:200px">
                            <select class="tch-slct">
                                <option value="##">Choose One</option>
                                <option value="0" selected>Choose One</option>
                                @if(!empty($technicians))
                                @foreach ($technicians as $technician)
                                <option value="{{$technician->id}}">{{$technician->full_name}}
                                </option>
                                @endforeach
                                @endif
                            </select>
                        </div>
                    </div>
                    <div class="col-xs-12 col-md-6 col-lg-6 mb-1">
                        <h3>Date of submission </h3>
                        <p id="o-modal-submissiondate">01/01/2018</p>
                    </div>
                    <div class="col-xs-12 col-md-6 col-lg-6 mb-1">
                        <div class="-webkit-inline-box">
                            <img src="{{ asset('app-assets/images/icons/Artboard – 4.png')}}">
                            <h3>Dentist name</h3>
                        </div>
                        <p id="o-modal-dentname">Ahmed Al Ahmed</p>
                    </div>
                    <div class="col-xs-12 col-md-6 col-lg-6 mb-1">
                        <button class="view-chat">View Chat History</button>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-xs-12 col-md-6 col-lg-6 mb-1">
                        <div class="-webkit-inline-box">
                            <img src="{{ asset('app-assets/images/icons/Artboard – 5.png')}}">
                            <h3>Location</h3>
                        </div>
                        <p class="pl-2" id="o-modal-deliverymethod"
                            style="padding-left: 2.6em !important;line-height: 1;">Delivery*</p>
                        <p class="line-height-2" id="o-modal-location">--</p>
                    </div>
                    <div class="col-xs-12 col-md-6 col-lg-6 mb-1">
                        <h3>Due date</h3>
                        <p id="o-modal-duedate">01/01/2018</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-xs-12 col-md-6 col-lg-6 mb-1">&nbsp;</div>
                    <div class="col-xs-12 col-md-6 col-lg-6 mb-1">
                        <h3>Date of invoice </h3>
                        <p id="o-modal-dateinvoice">01/01/2018</p>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-xs-12 col-md-6 col-lg-6 mb-1">
                        <div class="-webkit-inline-box">
                            <h3>Estimated invoice</h3>
                        </div>
                        <p class="text-large" id="o-modal-estinvoice">800 <span>SAR</span></p>
                    </div>

                    <div class="col-xs-12 col-md-6 col-lg-6 mb-1">
                        <div class="-webkit-inline-box">
                            <h3>Lab on click payment </h3>
                        </div>
                        <p class="text-large" id="o-modal-locpayment">100 <span>SAR</span></p>
                    </div>
                </div>
                <div class="row">

                    <div class="col-xs-12 col-md-6 col-lg-6 mb-1">
                        <div class="-webkit-inline-box">
                            <h3>Discount </h3>
                        </div>
                        <p class="text-large" id="o-modal-discount">100 <span>%</span></p>
                    </div>


                    <div class="col-xs-12 col-md-6 col-lg-6 mb-1">
                        <div class="-webkit-inline-box">
                            <h3>Discount Amount</h3>
                        </div>
                        <p class="text-large" id="o-modal-discount-amount">100 <span>SAR</span></p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-12 col-md-6 col-lg-6 mb-1" id="reject-dv" style="display: none;">
                        <h3 style="margin-top:3px;color:#ff0000">Order Rejected </h3>
                        <p id="o-modal-rejection-reason" style="line-height: 1;">-----</p>
                    </div>
                </div>
                <hr>
                <div class="row footer-modal">
                    <div class="col-12">
                        <button class="change-status">Move To</button>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <div class="modal-chat hide">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <section class="chat-app-window chat-application">
                    <div class="scrollbar">
                        <div class="overflow">
                            <div class="chats" id="chats-list">

                            </div>
                        </div>

                </section>
            </div>

        </div>
    </div>
    <div class="modal-change-status hide">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Received by lab</h3>
            </div>
            <div class="modal-body">
                <ul>
                    <li>
                        <a href="" id="o-modal-on-recived-st">Recived By Lab</a>
                    </li>
                    <li>
                        <a href="" id="o-modal-on-prossess-st">On Process</a>
                    </li>
                    <li>
                        <a href="" id="o-modal-on-completed-st">Complated</a>
                    </li>
                    <li>
                        <a href="" id="o-modal-on-deliverd-st">Deliverd</a>
                    </li>
                    {{-- <li>
                        <a href="" id="o-modal-on-approved-st">Approved</a>
                    </li> --}}
                </ul>
            </div>
            <div class="modal-footer">
                <a href="" id="o-modal-to-prev-st">Back To The previous status</a>
            </div>

        </div>
    </div>
</div>

<!-- Modal Filter dentists -->
<div class="modal animated zoomIn text-left" id="sort-destist" tabindex="-1" role="dialog"
    aria-labelledby="myModalLabel69" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <h5>Dentist Name</h5>
                <div class="row skin skin-square">
                    <div class="col-md-6 col-sm-12" id="dentsDropdown">
                        <input type="text" placeholder="Search.." id="FilterDentInput" onkeyup="filterDentsDropList()">

                        @if(!empty($dentists))
                        @php
                        $arr_saved_dents = [];
                        if(app('request')->input('d') != null)
                        $arr_saved_dents = explode(',', app('request')->input('d') );
                        @endphp

                        @foreach ($dentists as $dentist)
                        @php
                        $is_checked = "" ;
                        if(in_array($dentist->id,$arr_saved_dents)) $is_checked = "checked" ;
                        @endphp
                        <fieldset>
                            <input type="checkbox" id="{{$dentist->id}}" value="{{$dentist->id}}" name="filter-dents"
                                {{$is_checked}}>
                            <label for="{{$dentist->id}}">{{$dentist->full_name}}</label>
                        </fieldset>
                        @endforeach
                        @endif
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn order-sort-filter-btn">Show Result</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Filter services -->
<div class="modal animated zoomIn text-left" id="sort-by" tabindex="-1" role="dialog" aria-labelledby="myModalLabel69"
    aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <h5>Sort By</h5>
                <div class="row skin skin-square">
                    <div class="col-md-6 col-sm-12">
                        <fieldset>
                            @php
                            if(app('request')->input('s') != null && app('request')->input('s') == "newset")
                            $arr_saved_dents = explode(',', app('request')->input('d') );
                            @endphp

                            <input type="radio" name="sort_by" id="newset" value="newset" @if(app('request')->input('s')
                            != null && app('request')->input('s') == "newset")checked @endif>
                            <label for="newset">Newest</label>
                        </fieldset>
                        <fieldset>
                            <input type="radio" name="sort_by" id="oldest" value="oldest" @if(app('request')->input('s')
                            != null && app('request')->input('s') == "oldest")checked @endif>
                            <label for="oldest">Oldest</label>
                        </fieldset>
                        <fieldset>
                            <input type="radio" name="sort_by" id="highest" value="highest"
                                @if(app('request')->input('s')
                            != null && app('request')->input('s') == "highest")checked @endif>
                            <label for="highest">Highest Price</label>
                        </fieldset>
                        <fieldset>
                            <input type="radio" name="sort_by" id="lowest" value="lowest" @if(app('request')->input('s')
                            != null && app('request')->input('s') == "lowest")checked @endif>
                            <label for="lowest">Lowest Price</label>
                        </fieldset>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn order-sort-filter-btn" id="order-sort-btn">Show Result</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Date -->
<div class="modal animated zoomIn text-left modal-date1" id="date" tabindex="-1" role="dialog"
    aria-labelledby="myModalLabel69" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row">

                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                        <input type="text" id="filter-date">
                        <div class="two-calendars"></div>
                        <div class="group-btns">
                            <button style="cursor:pointer">Clear</button>
                            <button class="f-right" style="cursor:pointer">Apply</button>
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </div>
</div>


<!-- Modal notifaction center -->
<div class="modal animated zoomIn text-left modal-notify-center" id="zoomIn" tabindex="-1" role="dialog"
    aria-labelledby="myModalLabel69" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myModalLabel69">Notifaction Center</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="scrollbar">
                    <section id="timeline" class="overflow timeline-outer">
                        <div class="container" id="content">
                            <div class="row">
                                <div class="col s12 m12 l12">
                                    <ul class="timeline">
                                        <li class="event" data-date="May 2 20:30am">
                                            <h3>Order Number</h3>
                                            <p>
                                                This September 2015 I will begin an MSc in Management and
                                                Entrepreneurship at University of Sussex, to broaden my knowledge
                                                and gain skills necessary for my future in business and management.
                                            </p>
                                            <small>#455555</small>
                                        </li>
                                        <li class="event" data-date="May 2 20:30am">
                                            <h3>Order Number</h3>
                                            <p>
                                                This September 2015 I will begin an MSc in Management and
                                                Entrepreneurship at University of Sussex, to broaden my knowledge
                                                and gain skills necessary for my future in business and management.
                                            </p>
                                            <small>#455555</small>
                                        </li>
                                        <li class="event" data-date="May 2 20:30am">
                                            <h3>Order Number</h3>
                                            <p>
                                                This September 2015 I will begin an MSc in Management and
                                                Entrepreneurship at University of Sussex, to broaden my knowledge
                                                and gain skills necessary for my future in business and management.
                                            </p>
                                            <small>#455555</small>
                                        </li>
                                        <li class="event" data-date="May 2 20:30am">
                                            <h3>Order Number</h3>
                                            <p>
                                                This September 2015 I will begin an MSc in Management and
                                                Entrepreneurship at University of Sussex, to broaden my knowledge
                                                and gain skills necessary for my future in business and management.
                                            </p>
                                            <small>#455555</small>
                                        </li>
                                        <li class="event" data-date="May 2 20:30am">
                                            <h3>Order Number</h3>
                                            <p>
                                                This September 2015 I will begin an MSc in Management and
                                                Entrepreneurship at University of Sussex, to broaden my knowledge
                                                and gain skills necessary for my future in business and management.
                                            </p>
                                            <small>#455555</small>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </section>

                </div>

            </div>

        </div>
    </div>
</div>
@endif


@if(Request::segment(1) == 'lab' && Request::segment(2) == 'settings' && Request::segment(3) == 'account')
<!-- Modal change phone -->
{{-- <div class="modal animated zoomIn text-center" id="edit-phone" tabindex="-1" role="dialog"
    aria-labelledby="myModalLabel69" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-body card-change">
                <h3>Change Your Phone Number</h3>
                <p>We'll send a code to this
                    phone number</p>
                <div class="row">
                    <div class="col-3">
                        <label for="country">Country</label>
                    </div>
                    <div class="col-9">
                        <fieldset class="form-group">
                            <input type="text" class="form-control" id="country">
                        </fieldset>

                    </div>
                    <div class="col-3">
                        <label for="phone">Phone
                            N.</label>
                    </div>
                    <div class="col-9">
                        <fieldset class="form-group">
                            <input type="text" class="form-control" id="phone">
                            <small class="text-muted">this
                                number is
                                already
                                exist</small>
                        </fieldset>

                    </div>

                    <div class="col-12 text-center mt-2">
                        <a href="">Resend
                            code?</a>
                    </div>
                    <div class="col-12">
                        <button data-dismiss="modal" aria-label="Close" type="button"
                            class="btn btn-secondary btn-block btn-add-tech">
                            Vertify</button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div> --}}

<div class="modal animated zoomIn text-center" id="edit-phone" tabindex="-1" role="dialog"
    aria-labelledby="myModalLabel69" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-body card-change">
                <h3>Change Your Phone Number</h3>
                <p class="mob-type">We'll send a code to this phone number</p>
                <div class="row">

                    <div class="col-3 mob-type">
                        <label for="phone">Phone N.</label>
                    </div>
                    <div class="col-9 mob-type">
                        <fieldset class="form-group">
                            <input type="text" class="form-control" id="phone"
                                style="padding-left: 30px;padding-top: 21px;font-size: 13px;">
                            <div class="form-control-position" style="left: 9px;font-size: 13px;">+966</div>
                            <small class="text-muted mob-type" id="mob-not-valid" style="display:none"></small>
                        </fieldset>
                    </div>
                    <div class="col-12 mob-type">
                        <button aria-label="Close" type="button" id="send-code11"
                            class="btn btn-secondary btn-block btn-add-tech send-code">
                            Send Code
                        </button>
                    </div>

                    <div class="col-md-12" id="code-loading">
                        <img src="{{ asset('images/loading-icon.gif') }}" style="width: 35px;margin:0px">
                    </div>


                    <div class="col-md-12" id="code-success">
                        <img src="{{ asset('images/saved.png') }}" style="width: 35px;margin:20px 0">
                    </div>


                    <div class="col-4 code-type">
                        <label for="phone">Verification Code</label>
                    </div>
                    <div class="col-5 code-type">
                        <fieldset class="form-group">
                            <input type="text" class="form-control" id="vcode">
                            <small class="text-muted code-type" id="code-not-valid" style="display:none"></small>
                        </fieldset>
                    </div>
                    <div class="col-12 text-center mt-2 code-type">
                        <a href="" id="resend-code" class="send-code">Resend code?</a>
                    </div>
                    <div class="col-12 code-type">
                        <button aria-label="Close" type="button" id="verfiy-code"
                            class="btn btn-secondary btn-block btn-add-tech">
                            Vertify
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

@endif

@if(Request::segment(1) == 'lab' && Request::segment(2) == 'settings' && Request::segment(3) == 'technicians')
<!-- Modal edit tech -->
<div class="modal animated zoomIn text-center edit-promo" id="edit-tech" tabindex="-1" role="dialog"
    aria-labelledby="myModalLabel69" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-body add-tech">
                <h5>Edit Technician</h5>

                <form method="POST" action='{{ route("lab.settings.updateTechnician") }}'>
                    @csrf
                    <div class="row">
                        <input type="hidden" class="form-control" id="tech_id" name="id">
                        <div class="col-3">
                            <label for="full_name">Full Name</label>
                        </div>
                        <div class="col-9">
                            <fieldset class="form-group">
                                <input type="text" class="form-control" id="full_name" name="full_name">
                            </fieldset>

                        </div>

                        <div class="col-3">
                            <label for="phone">Phone N.</label>
                        </div>
                        <div class="col-9">
                            <fieldset class="form-group">
                                <input type="text" class="form-control" id="mobile" name="mobile"
                                    style="padding-left: 30px;padding-top: 21px;font-size: 13px;">
                                <div class="form-control-position" style="left: 9px;font-size: 13px;top: -1px;">+966
                                </div>
                            </fieldset>
                        </div>
                        <div class="col-12">
                            <button type="button" class="btn btn-white" data-dismiss="modal"
                                aria-label="Close">Cancel</button>
                            <button type="submit" class="btn btn-secondary">Update</button>
                        </div>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

<!-- Modal remove tech  -->
<div class="modal remove-promo animated zoomIn text-center" id="remove-tech" tabindex="-1" role="dialog"
    aria-labelledby="myModalLabel69" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <h5>Are you sure you want to remove </h5>
                <form method="POST" action='{{ route("lab.settings.deleteTechnician") }}'>
                    @csrf
                    <div class="row">
                        <input type="hidden" class="form-control" id="de_tech_id" name="id">
                        <div class="col-12">
                            <p id="del_tech_name">Mohamed Ahmed ?</p>
                        </div>
                        <div class="col-12">
                            <button type="button" class="btn btn-white" data-dismiss="modal"
                                aria-label="Close">Cancel</button>
                            <button type="submit" class="btn btn-secondary">Remove</button>
                        </div>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

@endif



@if(Request::segment(1) == 'lab' && Request::segment(2) == 'settings' && Request::segment(3) == 'promo_code')

<!-- Modal edit promo -->
@if(!empty($promo_codes))
@foreach ($promo_codes as $promo_code)
<!-- Modal edit promo -->
<div class="modal animated zoomIn text-center edit-promo" id="edit-promo-{{$promo_code->id}}" tabindex="-1"
    role="dialog" aria-labelledby="myModalLabel69" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-body add-tech">
                <h5>Edit promo code</h5>

                <form method="POST" action='{{ route("lab.settings.updatePromoCode") }}'>
                    @csrf
                    {{-- <div id="edit-form-{{$promo_code->id}}"> --}}
                    <input type="hidden" class="form-control" id="id" name="id" value="{{$promo_code->id}}">
                    <div class="row">
                        <div class="col-3">
                            <label for="code">Code</label>
                        </div>
                        <div class="col-9">
                            <fieldset class="form-group">
                                <input type="text" class="form-control" id="code" name="code"
                                    value="{{$promo_code->code}}">
                            </fieldset>
                        </div>

                        <div class="col-3">
                            <label for="discount">Discount</label>
                        </div>
                        <div class="col-3">
                            <fieldset class="form-group">
                                <input type="text" class="form-control" id="discount" name="discount"
                                    value="{{$promo_code->discount}}">

                                <p class="text-right help" style="left: 0em">
                                    <small class="text-muted select-all-labs"
                                        style="margin:-8px 7px 0;;font-size:15px;color:#000 !important">%</small>
                                </p>
                            </fieldset>
                        </div>
                        <div class="col-6">&nbsp;</div>


                        <div class="col-3">
                            <label for="exp">Exp.</label>
                        </div>
                        <div class="col-9">
                            <fieldset class="form-group">
                                <input type="text" class="form-control pickadate-exp" id="exp_date" name="exp_date"
                                    value="{{$promo_code->exp_date}}">
                            </fieldset>
                        </div>
                        <div class="col-3">
                            <label for="dentists">Dentists</label>
                        </div>
                        <div class="col-9">
                            <div class="edt-dents">
                                <select name="dentists[]" data-placeholder="Choose Dentists" multiple
                                    class="chosen-select edit-promo-dents">
                                    @if(!empty($dentists))
                                    @foreach ($dentists as $dentist)
                                    <option value="{{$dentist->id}}" @if(in_array($dentist->
                                        id,$promo_code->promoCodeDentists()->pluck('dentist_id')->toArray()))
                                        selected
                                        @endif>
                                        {{$dentist->id}}-{{$dentist->full_name}}</option>
                                    @endforeach
                                    @endif
                                </select>
                                <p class="text-right help" style="left: 0em;text-align:right">
                                    <small class="text-muted select-all-edt"
                                        style="margin:-14px 3px 0;float: right;text-align: right">Select all</small>
                                    <small class="text-muted deselect-all-edt"
                                        style="margin:0 3px;float: right;text-align: right">Deselect all</small>
                                </p>
                            </div>
                        </div>

                        <div class="col-12">
                            <button type="button" class="btn btn-white" data-dismiss="modal"
                                aria-label="Close">Cancel</button>
                            <button type="submit" class="btn btn-secondary">Save</button>
                        </div>

                    </div>
                    {{-- </div> --}}

                </form>
            </div>

        </div>
    </div>
</div>


@endforeach
@endif

<!-- Modal remove-promo-->
<div class="modal remove-promo animated zoomIn text-center" id="remove-promo" tabindex="-1" role="dialog"
    aria-labelledby="myModalLabel69" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <h4>Are you sure you want To remove</h4>
                <form method="POST" action='{{ route("lab.settings.deletePromoCode") }}'>
                    @csrf
                    <div class="row">
                        <input type="hidden" class="form-control" id="id" name="id" value="">
                        <div class="col-12">
                            <h5>This Promo Code?</h5>
                            <p id="code">#13344</p>
                        </div>
                        <div class="col-12">
                            <button type="button" class="btn btn-white" data-dismiss="modal"
                                aria-label="Close">Cancel</button>
                            <button type="submit" class="btn btn-secondary">Remove</button>
                        </div>
                    </div>
                </form>



                {{-- <div class="row">
                    <div class="col-12">
                        <h5>This Promo Code?</h5>
                        <p>#13344</p>
                    </div>
                    <div class="col-12">
                        <button type="button" class="btn btn-white" data-dismiss="modal"
                            aria-label="Close">Cancel</button>
                        <button type="button" class="btn btn-secondary">Remove</button>
                    </div>
                </div> --}}
            </div>

        </div>
    </div>
</div>

@endif



@if(Request::segment(1) == 'lab' && Request::segment(2) == 'invoices')

<!-- Modal Filter dentists -->
<div class="modal animated zoomIn text-left" id="sort-destist" tabindex="-1" role="dialog"
    aria-labelledby="myModalLabel69" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <h5>Dentist Name</h5>
                <div class="row skin skin-square">
                    <div class="col-md-6 col-sm-12" id="dentsDropdown">
                        <input type="text" placeholder="Search.." id="FilterDentInput" onkeyup="filterDentsDropList()">

                        @if(!empty($dentists))
                        @php
                        $arr_saved_dents = [];
                        if(app('request')->input('d') != null)
                        $arr_saved_dents = explode(',', app('request')->input('d') );
                        @endphp

                        @foreach ($dentists as $dentist)
                        @php
                        $is_checked = "" ;
                        if(in_array($dentist->id,$arr_saved_dents)) $is_checked = "checked" ;
                        @endphp
                        <fieldset>
                            <input type="checkbox" id="{{$dentist->id}}" value="{{$dentist->id}}" name="filter-dents"
                                {{$is_checked}}>
                            <label for="{{$dentist->id}}">{{$dentist->full_name}}</label>
                        </fieldset>
                        @endforeach
                        @endif
                    </div>

                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn order-sort-filter-btn">Show Result</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal sort by -->
<div class="modal animated zoomIn text-left" id="sort-by" tabindex="-1" role="dialog" aria-labelledby="myModalLabel69"
    aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <h5>Sort By</h5>
                <div class="row">
                    <div class="col-md-12 col-sm-12">

                        <label class="radio-container">Newest
                            <input type="radio" name="sort_by" id="newset" value="newset" @if(app('request')->input('s')
                            != null && app('request')->input('s') == "newset")checked @endif>
                            <span class="checkmark"></span>
                        </label>
                        <label class="radio-container">Oldest
                            <input type="radio" name="sort_by" id="oldest" value="oldest" @if(app('request')->input('s')
                            != null && app('request')->input('s') == "oldest")checked @endif>
                            <span class="checkmark"></span>
                        </label>
                        <label class="radio-container">Highest price
                            <input type="radio" name="sort_by" id="highest" value="highest"
                                @if(app('request')->input('s')
                            != null && app('request')->input('s') == "highest")checked @endif>
                            <span class="checkmark"></span>
                        </label>
                        <label class="radio-container">Lowest price
                            <input type="radio" name="sort_by" id="lowest" value="lowest" @if(app('request')->input('s')
                            != null && app('request')->input('s') == "lowest")checked @endif>
                            <span class="checkmark"></span>
                        </label>
                    </div>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn order-sort-filter-btn" data-toggle="modal" data-target="#">Show
                    Result</button>
            </div>
        </div>
    </div>
</div>


<!-- Modal invoice -->
<div class="modal animated zoomIn" id="invoice" tabindex="-1" role="dialog" aria-labelledby="myModalLabel69"
    aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-body">

                <div id="invoice-template">
                    <div id="invoice-company-details" class="row pt-1">
                        <div class="col-10 text-md-left">
                            <h2>INVOICE</h2>
                            <p class="" id="orderNu">######</p>
                        </div>
                        <div class="col-2 text-md-right download-btn-dv">
                            <p>
                                <button class="btn">Download</button>
                            </p>
                        </div>
                    </div>

                    <div id="invoice-customer-details" class="row pt-1">
                        <div class="col-md-6 col-sm-12 col-lg-7 pl-0">
                            <div class="row">
                                <div class="col-sm-3 col-md-3 px-0 pr-0">
                                    <h2 class="text-right">Bill To :</h2>
                                </div>
                                <div class="col-sm-9 col-md-9 px-0 pr-0 ">
                                    <ul class="list-unstyled">
                                        <li class="text-bold-800" id="labName">#####</li>
                                        <li id="labAddress">#####</li>
                                        {{-- <li>Jeddah,</li>
                                        <li>925546521.</li> --}}
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-sm-12 col-lg-5 position-relative top-1">
                            <p>
                                <span>Date :</span>
                                <span class="float-right" id="invDate"> 06/05/2017</span>
                            </p>
                            <p>
                                <span>Doctor :</span>
                                <span class="float-right" id="dentName">#####</span>
                            </p>
                            <p>
                                <span>Patient :</span>
                                <span class="float-right" id="patientName">####</span>
                            </p>
                            <p>
                                <span>Order N. :</span>
                                <span class="float-right" id="orderNu">######</span>
                            </p>
                            {{-- <p>
                                <span>Invoice Terms :</span>
                                <span class="float-right" id="invTerms">###########40 days</span>
                            </p> --}}
                        </div>
                    </div>

                    <div id="invoice-items-details">
                        <div class="row">
                            <div class="table-responsive col-sm-12">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Tooth#</th>
                                            <th>Item</th>
                                            {{-- <th>Unit price</th>
                                            <th>Qty</th> --}}
                                            <th>Price</th>
                                        </tr>
                                    </thead>
                                    <tbody id="inv-items">
                                        <tr>
                                            <th scope="row">12</th>
                                            <td width="65%">
                                                Crown Zirconia Layered - A1
                                                <p class="des">Lorem ipsum dolor sit amet, consetetur sadipscing
                                                    elitr, sed diam nonumy eirmod tempor invidunt ut labore et
                                                    dolore magna aliquyam erat, sed diam voluptua. At vero eos et
                                                    accusam et justo duo dolores et ea rebum. Stet clita kasd
                                                    gubergren, no sea takimata sanctus.</p>
                                            </td>
                                            <td>SAR 800.00</td>
                                            <td>1.00</td>
                                            <td>SAR 800.00</td>
                                        </tr>
                                        <tr>
                                        <tr>
                                            <th scope="row">12</th>
                                            <td width="60%">
                                                Crown Zirconia Layered - A1
                                                <p class="des">Lorem ipsum dolor sit amet, consetetur sadipscing
                                                    elitr, sed diam nonumy eirmod tempor invidunt ut labore et
                                                    dolore magna aliquyam erat, sed diam voluptua. At vero eos et
                                                    accusam et justo duo dolores et ea rebum. Stet clita kasd
                                                    gubergren, no sea takimata sanctus.</p>
                                            </td>
                                            <td>SAR 800.00</td>
                                            <td>1.00</td>
                                            <td>SAR 800.00</td>
                                        </tr>
                                        <th scope="row">12</th>
                                        <td width="60%">
                                            Crown Zirconia Layered - A1
                                            <p class="des">Lorem ipsum dolor sit amet, consetetur sadipscing elitr,
                                                sed diam nonumy eirmod tempor invidunt ut labore et dolore magna
                                                aliquyam erat, sed diam voluptua. At vero eos et accusam et justo
                                                duo dolores et ea rebum. Stet clita kasd gubergren, no sea takimata
                                                sanctus.</p>
                                        </td>
                                        <td>SAR 800.00</td>
                                        <td>1.00</td>
                                        <td>SAR 800.00</td>
                                        </tr>
                                        <tr>
                                            <th scope="row">12</th>
                                            <td width="60%">
                                                Crown Zirconia Layered - A1
                                                <p class="des">Lorem ipsum dolor sit amet, consetetur sadipscing
                                                    elitr, sed diam nonumy eirmod tempor invidunt ut labore et
                                                    dolore magna aliquyam erat, sed diam voluptua. At vero eos et
                                                    accusam et justo duo dolores et ea rebum. Stet clita kasd
                                                    gubergren, no sea takimata sanctus.</p>
                                            </td>
                                            <td>SAR 800.00</td>
                                            <td>1.00</td>
                                            <td>SAR 800.00</td>
                                        </tr>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="row pl-2 pr-2">
                            <div class="col-md-12 col-sm-12">
                                <h5 class="text-center"> VAT Registration #  310236822800003</h5>
                                </p>
                            </div>
                            <div class="col-md-7 col-sm-12 text-center text-md-left">
                                <ul class="list-unstyled">
                                    <li id="labName">#######</li>
                                    <li id="labAddress">#######</li>
                                    <li id="labMob">#####</li>
                                </ul>
                            </div>
                            <div class="col-md-4 col-sm-12 summary-total">
                                <p>
                                    <span>Sub Total</span>
                                    <span class="float-right" id="orderSubTotal">SAR 14,900.00</span>
                                </p>
                                <p>
                                    <span>TAX</span>
                                    <span class="float-right" id="ordertax">SAR 14,900.00</span>
                                </p>
                                <p>
                                    <span>Discount</span>
                                    <span class="float-right" id="orderdisc">--</span>
                                </p>
                                <hr>
                                <p>
                                    <span class="text-bold total">Invoice Total</span>
                                    <span class="float-right text-bold invoice-total" id="orderTotalAmount">SAR
                                        14,900.00</span>
                                </p>



                            </div>
                        </div>

                    </div>
                </div>


                <!-- Invoice Footer -->
                <div id="invoice-footer">
                    <div class="row">
                        <div class="col-md-7 col-sm-12">
                            <h5>Terms & Condition</h5>
                            <p>Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod
                                tempor invidunt ut labore et dolore magna aliquyam erat, sed diam voluptua. At vero
                                eos et accusam et justo duo dolores et ea rebum. Stet clita kasd gubergren, no sea
                                takimata sanctus</p>
                        </div>
                        <div class="col-md-5 col-sm-12 text-center">
                            <div class="text-center">
                                <h6>Authorised Sign</h6>
                            </div>
                        </div>
                    </div>
                </div>
                <!--/ Invoice Footer -->

            </div>


        </div>

    </div>
</div>

@endif




@if(Request::segment(1) == 'lab' && Request::segment(2) == 'reports')

<!-- Modal notifaction center -->
<div class="modal animated zoomIn text-left modal-notify-center" id="zoomIn" tabindex="-1" role="dialog"
    aria-labelledby="myModalLabel69" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myModalLabel69">Notifaction Center</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="scrollbar">
                    <section id="timeline" class="overflow timeline-outer">
                        <div class="container" id="content">
                            <div class="row">
                                <div class="col s12 m12 l12">
                                    <ul class="timeline">
                                        <li class="event" data-date="May 2 20:30am">
                                            <h3>Order Number</h3>
                                            <p>
                                                This September 2015 I will begin an MSc in Management and
                                                Entrepreneurship at University of Sussex, to broaden my knowledge
                                                and gain skills necessary for my future in business and management.
                                            </p>
                                            <small>#455555</small>
                                        </li>
                                        <li class="event" data-date="May 2 20:30am">
                                            <h3>Order Number</h3>
                                            <p>
                                                This September 2015 I will begin an MSc in Management and
                                                Entrepreneurship at University of Sussex, to broaden my knowledge
                                                and gain skills necessary for my future in business and management.
                                            </p>
                                            <small>#455555</small>
                                        </li>
                                        <li class="event" data-date="May 2 20:30am">
                                            <h3>Order Number</h3>
                                            <p>
                                                This September 2015 I will begin an MSc in Management and
                                                Entrepreneurship at University of Sussex, to broaden my knowledge
                                                and gain skills necessary for my future in business and management.
                                            </p>
                                            <small>#455555</small>
                                        </li>
                                        <li class="event" data-date="May 2 20:30am">
                                            <h3>Order Number</h3>
                                            <p>
                                                This September 2015 I will begin an MSc in Management and
                                                Entrepreneurship at University of Sussex, to broaden my knowledge
                                                and gain skills necessary for my future in business and management.
                                            </p>
                                            <small>#455555</small>
                                        </li>
                                        <li class="event" data-date="May 2 20:30am">
                                            <h3>Order Number</h3>
                                            <p>
                                                This September 2015 I will begin an MSc in Management and
                                                Entrepreneurship at University of Sussex, to broaden my knowledge
                                                and gain skills necessary for my future in business and management.
                                            </p>
                                            <small>#455555</small>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </section>

                </div>

            </div>

        </div>
    </div>
</div>

<!-- Modal sort dentist -->
<div class="modal animated zoomIn text-left" id="sort-destist" tabindex="-1" role="dialog"
    aria-labelledby="myModalLabel69" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <h5>Dentist Name</h5>
                <div class="row skin skin-square">
                    <div class="col-md-6 col-sm-12" id="dentsDropdown">
                        <input type="text" placeholder="Search.." id="FilterDentInput" onkeyup="filterDentsDropList()">

                        @if(!empty($dentists))
                        @php
                        $arr_saved_dents = [];
                        if(app('request')->input('d') != null)
                        $arr_saved_dents = explode(',', app('request')->input('d') );
                        @endphp

                        @foreach ($dentists as $dentist)
                        @php
                        $is_checked = "" ;
                        if(in_array($dentist->id,$arr_saved_dents)) $is_checked = "checked" ;
                        @endphp
                        <fieldset>
                            <input type="checkbox" id="dent-{{$dentist->id}}" value="{{$dentist->id}}"
                                name="filter-dents" {{$is_checked}}>
                            <label for="dent-{{$dentist->id}}">{{$dentist->full_name}}</label>
                        </fieldset>
                        @endforeach
                        @endif

                    </div>

                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn show-result-dentist order-sort-filter-btn">Show Result</button>
            </div>
        </div>
    </div>
</div>


<!-- Modal result dentist -->
<div class="modal animated zoomIn text-left" id="modal-result-dentist" tabindex="-1" role="dialog"
    aria-labelledby="myModalLabel70" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myModalLabel69">Top Dentists</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="table-responsive custom-bar">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Dentist</th>
                                <th>Orders</th>
                                <th>Total Amount</th>
                            </tr>
                        </thead>
                        <tbody id="tpDentsMdl">

                            <tr>
                                <td>1.Mohamed </td>
                                <td>5050</td>
                                <td>505<small>SAR</small></td>
                            </tr>

                        </tbody>
                    </table>
                </div>

            </div>

        </div>
    </div>
</div>

<!-- Modal sort tech -->
<div class="modal animated zoomIn text-left" id="sort-tech" tabindex="-1" role="dialog" aria-labelledby="myModalLabel69"
    aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <h5>Technician Name</h5>
                <div class="row skin skin-square">
                    <div class="col-md-6 col-sm-12" id="techsDropdown">
                        <input type="text" placeholder="Search.." id="FilterTechInput" onkeyup="filterTechsDropList()">

                        @if(!empty($technicians))
                        @php
                        $arr_saved_techs = [];
                        if(app('request')->input('t') != null)
                        $arr_saved_techs = explode(',', app('request')->input('t') );
                        @endphp

                        @foreach ($technicians as $technician)
                        @php
                        $is_checked = "" ;
                        if(in_array($technician->id,$arr_saved_techs)) $is_checked = "checked" ;
                        @endphp
                        <fieldset>
                            <input type="checkbox" id="tech-{{$technician->id}}" value="{{$technician->id}}"
                                name="filter-techs" {{$is_checked}}>
                            <label for="tech-{{$technician->id}}">{{$technician->full_name}}</label>
                        </fieldset>
                        @endforeach
                        @endif
                    </div>

                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn show-result-tech order-sort-filter-btn">Show Result</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal result tech -->
<div class="modal animated zoomIn text-left" id="modal-result-tech" tabindex="-1" role="dialog"
    aria-labelledby="myModalLabel70" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myModalLabel69">Top Technicians</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="table-responsive custom-bar">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Technician</th>
                                <th>Orders</th>
                                <th>Total Amount</th>
                            </tr>
                        </thead>
                        <tbody id="tpTechsMdl">
                            <tr>
                                <td>1.Mohamed</td>
                                <td>5050</td>
                                <td>505<small>SAR</small></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>

        </div>
    </div>
</div>


<!-- Modal sort services -->
<div class="modal animated zoomIn text-left" id="sort-service" tabindex="-1" role="dialog"
    aria-labelledby="myModalLabel69" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <h5>Services Name</h5>
                <div class="row skin skin-square">
                    <div class="col-md-11 col-sm-12">
                        @if(!empty($services))
                        @php
                        $arr_saved_srvs = [];
                        if(app('request')->input('sr') != null)
                        $arr_saved_srvs = explode(',', app('request')->input('sr') );
                        @endphp

                        @foreach ($services as $srv)
                        @php
                        // print_r($srv);
                        // exit;
                        $is_checked = "" ;
                        if(in_array($srv['id'],$arr_saved_srvs)) $is_checked = "checked" ;
                        @endphp
                        <fieldset>
                            <input type="checkbox" id="srv-{{$srv['id']}}" value="{{$srv['id']}}" name="filter-srvs"
                                {{$is_checked}}>
                            <label for="srv-{{$srv['id']}}">{{$srv['name']}}</label>
                        </fieldset>
                        @endforeach
                        @endif
                    </div>

                </div>

            </div>



            <div class="modal-footer">
                <button type="button" class="btn show-result-services order-sort-filter-btn">Show Result</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal result services -->
<div class="modal animated zoomIn text-left" id="modal-result-services" tabindex="-1" role="dialog"
    aria-labelledby="myModalLabel70" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myModalLabel69">Top Services</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="table-responsive custom-bar">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Service</th>
                                <th>Order</th>
                                <th>Total Amount</th>
                            </tr>
                        </thead>
                        <tbody id="tpSrvsMdl">
                            <tr>
                                <td>1.crown</td>
                                <td>5050</td>
                                <td>505<small>SAR</small></td>
                            </tr>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


@endif