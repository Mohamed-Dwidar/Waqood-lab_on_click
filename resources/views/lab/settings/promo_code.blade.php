@extends('lab.settings.settings_frame')

@section('setting')


<div id="tab6_content">
    <div class="row tech-container promo-container">
        <div class="col-6 card-show">
            <div class="card text-center">
                @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Whoops!</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                @if ($message = Session::get('success'))
                <div class="alert alert-success">
                    <p>{{ $message }}</p>
                </div>
                @endif

                <div class="card-content">
                    <div class="card-body">
                        <div class="form-group">
                            <h5>Add New promo code</h5>
                            <a class="icon-add"><i class="ficon ft-plus-circle"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 hide card-add-tech">
            <div class="card add-tech">
                <div class="card-header">
                    <h4 class="card-title">Add New promo code</h4>
                </div>
                <div class="card-block">
                    <div class="card-body">
                        <form method="POST" action='{{ route("lab.settings.addPromoCode") }}'>
                            @csrf
                            <div class="row">
                                <div class="col-2">
                                    <label for="code">code</label>
                                </div>
                                <div class="col-10">
                                    <fieldset class="form-group">
                                        <input type="text" class="form-control" id="code" name="code">
                                    </fieldset>

                                </div>
                                <div class="col-2">
                                    <label for="discount">Discount</label>
                                </div>
                                <div class="col-3">
                                    <fieldset class="form-group">
                                        <input type="text" class="form-control" id="discount" name="discount">

                                        <p class="text-right help" style="left: 0em">
                                            <small class="text-muted select-all-labs"
                                                style="margin:-8px 7px 0;;font-size:15px;color:#000 !important">%</small>
                                        </p>
                                    </fieldset>
                                </div>
                                <div class="col-7">&nbsp;</div>

                                <div class="col-2">
                                    <label for="exp">EXP.</label>
                                </div>
                                <div class="col-10">
                                    <fieldset class="form-group">
                                        <input type="text" class="form-control pickadate-exp" id="exp_date"
                                            name="exp_date">
                                    </fieldset>
                                </div>

                                <div class="col-2">
                                    <label for="denites">Denites</label>
                                </div>

                                <div class="col-10 add-dents">

                                    <select name="dentists[]" data-placeholder="Choose Dentists" multiple
                                        class="chosen-select promo-add-dents">
                                        @if(!empty($dentists))
                                        @foreach ($dentists as $dentist)
                                        <option value="{{$dentist->id}}">{{$dentist->full_name}}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                    <p class="text-right help" style="left: 0em;text-align:right">
                                        <small class="text-muted select-all"
                                            style="margin:-14px 3px 0;float: right;text-align: right">Select all</small>
                                        <small class="text-muted deselect-all"
                                            style="margin:0 3px;float: right;text-align: right">Deselect all</small>
                                    </p>
                                </div>

                                <div class="col-2">
                                    <label for="exp">SMS Message</label>
                                </div>
                                <div class="col-9">
                                    <fieldset class="form-group">
                                        <textarea class="form-control" id="sms_msg"
                                            name="sms_msg">{{old('sms_msg')}}</textarea>
                                    </fieldset>
                                </div>
                                <div class="col-12">
                                    <button type="sumbit" class="btn btn-secondary btn-block btn-add-tech">Add
                                        Promo Code</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <hr>
        </div>
    </div>
    <div class="row tech-container promo-container">
        <div class="col-6 vertical-scroll scroll-example height-400">
            <h3>List of promo codes </h3>
            @if(!empty($promo_codes))
            @foreach ($promo_codes as $promo_code)
            <div class="card">
                <div class="heading-elements">
                    <ul class="list-inline mb-0">
                        <li><a class="history">{{$promo_code->exp_date}}</a></li>
                        <li><a class="heading-elements-toggle"><i class="fa fa-ellipsis-v font-medium-3"></i></a></li>
                    </ul>
                </div>
                <div class="card-header">
                    <div class="info-dentist">
                        <h4 class="card-title">{{$promo_code->code}}</h4>
                        <p class="sub-title">{{$promo_code->promoCodeDentists->count()}} Dentists</p>
                    </div>
                    @if(Carbon\Carbon::parse($promo_code->exp_date)->isPast())
                    <p class="days-left bg-red color-red">
                        <i class="fa fa-clock-o" aria-hidden="true"></i>
                        {{Carbon\Carbon::parse($promo_code->exp_date)->diffForHumans(null, true)}}
                        Ago
                    </p>
                    @else
                    <p class="days-left bg-black color-black">
                        <i class="fa fa-clock-o" aria-hidden="true"></i>
                        {{Carbon\Carbon::parse($promo_code->exp_date)->diffForHumans(null, true)}}
                        Left
                    </p>
                    @endif
                    <div class="heading-elements">
                        <ul class="list-inline mb-0">
                            <li class="dropdown nav-item">
                                <a class="nav-link nav-link-label" href="#" data-toggle="dropdown">
                                    <img src="{{ asset('app-assets/images/icons/noun_more.png') }}">
                                </a>

                                <ul class="dropdown-menu dropdown-menu-right">
                                    <li>
                                        <a class="edit-promo-item" data-toggle="modal"
                                            data-target="#edit-promo-{{$promo_code->id}}"
                                            data-codeinfo="{{json_encode($promo_code)}}"
                                            data-dents="@if(!empty($promo_code->promoCodeDentists())){{json_encode($promo_code->promoCodeDentists()->pluck('dentist_id'))}}@else{{json_encode([])}}@endif">Edit</a>
                                    </li>
                                    <li>
                                        <a class="del-promo-item" data-toggle="modal" data-target="#remove-promo"
                                            data-codeinfo="{{json_encode($promo_code)}}">Remove</a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>



            @endforeach
            @endif

        </div>
    </div>
</div>





@push('scripts')
<script>
    $(document).ready(function () {
        $("#tab6_content").show();
        $("#tab6").addClass("active");
        
        $('.pickadate-exp').pickadate({
            weekdaysShort: ['SUN', 'MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT'],
            format: 'd mmmm yyyy',
            formatSubmit: 'yyyy-mm-dd',
            showMonthsShort: true,
            today: false,
            close: 'Close',
            clear: false,
        });

        $(".select-dropdown__button").click(function(){
            return false;
        });

        $('.edit-promo-item').click(function(event){
                event.preventDefault();
                var e = $(this);
        });

        $('.del-promo-item').click(function(event){
                event.preventDefault();
                var e = $(this);
                $('#remove-promo #id').val(e.data('codeinfo').id);
                $('#remove-promo #code').html(e.data('codeinfo').code);
        });
        

        $(".chosen-select").chosen({width: "100%"}); 
        

        $('.select-all').click(function(){
            $('.add-dents .chosen-select option').prop('selected', true);  
            $('.add-dents .chosen-select').trigger('chosen:updated');
        });

        $('.deselect-all').click(function(){
            $('.add-dents .chosen-select option').prop('selected', false);
            $('.add-dents .chosen-select').trigger('chosen:updated');
        });


        $('.deselect-all-edt').click(function(){
            $('.edt-dents .chosen-select option').prop('selected', false);
            $('.edt-dents .chosen-select').trigger('chosen:updated');
        });
        
        $('.select-all-edt').click(function(){
            $('.edt-dents .chosen-select option').prop('selected', true);  
            $('.edt-dents .chosen-select').trigger('chosen:updated');
        });

    });
</script>
@endpush

@endsection