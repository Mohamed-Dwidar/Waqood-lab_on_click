@extends('admin.settings.settings_frame')

@section('setting')


<div id="tab3_content">
    <div class="row tech-container promo-container">
        <div class="col-12">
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
        </div>

        <div class="col-6">
            <h3>List of promo codes</h3>
            <div class="vertical-scroll scroll-example height-600">
                @if(!empty($promo_codes))
                @foreach ($promo_codes as $promo_code)
                <div class="card">
                    <div class="heading-elements">
                        <ul class="list-inline mb-0">
                            <li><a class="history">{{$promo_code->exp_date}}</a></li>
                            <li><a class="heading-elements-toggle"><i class="fa fa-ellipsis-v font-medium-3"></i></a>
                            </li>
                        </ul>
                    </div>
                    <div class="card-header">
                        <div class="info-dentist">
                            <h4 class="card-title">{{$promo_code->code}}</h4>
                            <p class="sub-title">
                                @if($promo_code->target == 'dents')
                                {{$promo_code->promoCodeDentists->count()}} Dentists
                                @elseif($promo_code->target == 'labs')
                                {{$promo_code->promoCodeLabs->count()}} Labs
                                @endif

                            </p>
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
                            <a class="heading-elements-toggle">
                                <i class="fa fa-ellipsis-v font-medium-3"></i></a>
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
                                                <a class="del-promo-item" data-toggle="modal"
                                                    data-target="#remove-promo"
                                                    data-codeinfo="{{json_encode($promo_code)}}">Remove</a>
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>



                @endforeach
                @endif
            </div>



        </div>
        <div class="col-6">
            <h3>Add new promo code</h3>
            <div class="card text-center card-show-promo">
                <div class="card-content">
                    <div class="card-body">
                        <div class="form-group">
                            <a class="icon-add-promo">
                                <img src="{{ asset('app-assets/images/icons/noun_Plus_669265.svg') }}">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="hide card-add-promo customer-drop">
                <div class="card add-tech add-promo">
                    <div class="card-block">
                        <div class="card-body">
                            <form method="POST" action='{{ route("admin.settings.addPromoCode") }}'>
                                @csrf
                                <div class="row">
                                    <div class="col-2">
                                        <label for="code">code</label>
                                    </div>
                                    <div class="col-9">
                                        <fieldset class="form-group">
                                            <input type="text" class="form-control" id="code" name="code"
                                                value="{{old('code')}}">
                                        </fieldset>

                                    </div>
                                    <div class="col-12">
                                        <div class="row group-radio">
                                            <div class="col-3">
                                                <p>
                                                    <input type="radio" id="Dentists" name="target" value="dents"
                                                        @if(old('target')=='dents' ) checked @endif>
                                                    <label for="Dentists">Dentists</label>
                                                </p>
                                            </div>
                                            {{-- <div class="col-3">
                                                <p>
                                                    <input type="radio" id="Clinics" name="target" value="clincs">
                                                    <label for="Clinics">Clinics</label>
                                                </p>
                                            </div> --}}
                                            <div class="col-3">
                                                <p>
                                                    <input type="radio" id="Labs" name="target" value="labs"
                                                        @if(old('target')=='labs' ) checked @endif>
                                                    <label for="Labs">Labs</label>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-2">
                                        <div class="form-group">
                                            <label for="select">Select</label>
                                        </div>
                                    </div>

                                    <div class="col-9">
                                        <div class="form-group box target-select dents-select"
                                            style="display:none;float:left;width:200px">
                                            <select name="dentists[]" data-placeholder="Choose Dentists" multiple
                                                class="chosen-select promo-add-dents">
                                                @if(!empty($dentists))
                                                @foreach ($dentists as $dentist)
                                                <option value="{{$dentist->id}}" @if(old('target')=='dents' &&
                                                    in_array($dentist->id,old('dentists'))) selected
                                                    @endif>{{$dentist->full_name}}</option>
                                                @endforeach
                                                @endif
                                            </select>
                                            <p class="text-right help"
                                                style="left: 4em;text-align:right;float:right;width:60px">
                                                <small class="text-muted select-all"
                                                    style="margin:-14px 3px 0;float: right;text-align: right">Select
                                                    all</small>
                                                <small class="text-muted deselect-all"
                                                    style="margin:0 3px;float: right;text-align: right">Deselect
                                                    all</small>
                                            </p>
                                        </div>
                                        <div class="form-group box target-select labs-select"
                                            style="display:none;float:left;width:200px">
                                            <select name="labs[]" data-placeholder="Choose Labs" multiple
                                                class="chosen-select promo-add-labs"
                                                style="display:none;float:left;width:100px">
                                                @if(!empty($labs))
                                                @foreach ($labs as $lab)
                                                <option value="{{$lab->id}}" @if(old('target')=='labs' &&
                                                    in_array($lab->id,old('labs'))) selected
                                                    @endif>{{$lab->lab_name}}</option>
                                                @endforeach
                                                @endif
                                            </select>
                                            <p class="text-right help"
                                                style="left: 4em;text-align:right;float:right;width:60px">
                                                <small class="text-muted select-all-labs"
                                                    style="margin:-14px 3px 0;float: right;text-align: right">Select
                                                    all</small>
                                                <small class="text-muted deselect-all-labs"
                                                    style="margin:0 3px;float: right;text-align: right">Deselect
                                                    all</small>
                                            </p>
                                        </div>

                                    </div>


                                    <div class="col-2">
                                        <label for="discount">Discount</label>
                                    </div>
                                    <div class="col-3">
                                        <fieldset class="form-group">
                                            <input type="text" class="form-control" id="discount" name="discount"
                                                value="">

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
                                    <div class="col-9">
                                        <fieldset class="form-group">
                                            <input type="text" class="form-control pickadate-exp" id="exp_date"
                                                name="exp_date" value="{{old('exp_date')}}">
                                        </fieldset>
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

                                    <div class="col-12 mt-1">
                                        <button type="sumbit" class="btn btn-secondary btn-block btn-add-tech">Add
                                            Promo Code</button>
                                    </div>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>



    </div>





    @push('scripts')
    <script>
        $(document).ready(function () {
        $("#tab3_content").show();
        $("#tab3").addClass("active");

        showTargets();
        
        // $("#addDenitests").select2();
        
        $('.pickadate-exp').pickadate({
            weekdaysShort: ['SUN', 'MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT'],
            format: 'd mmmm yyyy',
            formatSubmit: 'yyyy-mm-dd',
            showMonthsShort: true,
            today: false,
            close: 'Close',
            clear: false,
            // onSet: function (context) {
            //     if (new Date(context.select) != '') {
            //         enable_order();
            //     } else {
            //         alert('Due Date required');
            //     }
            // }
        });

        $(".select-dropdown__button").click(function(){
            return false;
        });

        $('input[name=target]').change(function(event){
            showTargets();
        });

        function showTargets(){
            var target = $('input[name=target]:checked').val();
            $(".target-select").hide();
            $("." + $('input[name=target]:checked').val() + "-select").show();

        }
        //target-select-edit edt-dents
        $('.edit-promo-item').click(function(event){
                event.preventDefault();
                var e = $(this); 

                $(".target-select-edit").hide();
                if(e.data('codeinfo').target == 'dents'){
                    $(".edt-dents").show();
                }else if(e.data('codeinfo').target == 'labs'){
                    $(".edt-labs").show();
                }
        });


        $('.del-promo-item').click(function(event){
                event.preventDefault();
                var e = $(this);
                $('#remove-promo #id').val(e.data('codeinfo').id);
                $('#remove-promo #code').html(e.data('codeinfo').code);
        });

        $(".chosen-select").chosen({width: "100%"}); 
        
        $('.select-all').click(function(){
            $('.dents-select .chosen-select option').prop('selected', true);  
            $('.dents-select .chosen-select').trigger('chosen:updated');
        });

        $('.deselect-all-edt-dents').click(function(){
            $('.edt-dents .chosen-select option').prop('selected', false);
            $('.edt-dents .chosen-select').trigger('chosen:updated');
        });
        
        $('.select-all-edt-dents').click(function(){
            $('.edt-dents .chosen-select option').prop('selected', true);  
            $('.edt-dents .chosen-select').trigger('chosen:updated');
        });

        $('.deselect-all').click(function(){
            $('.dents-select .chosen-select option').prop('selected', false);
            $('.dents-select .chosen-select').trigger('chosen:updated');
        });
        
        $('.select-all-labs').click(function(){
            $('.labs-select .chosen-select option').prop('selected', true);  
            $('.labs-select .chosen-select').trigger('chosen:updated');
        });

        $('.deselect-all-labs').click(function(){
            $('.labs-select .chosen-select option').prop('selected', false);
            $('.labs-select .chosen-select').trigger('chosen:updated');
        });
        
        $('.select-all-edt-labs').click(function(){
            $('.edt-labs .chosen-select option').prop('selected', true);  
            $('.edt-labs .chosen-select').trigger('chosen:updated');
        });

        $('.deselect-all-edt-labs').click(function(){
            $('.edt-labs .chosen-select option').prop('selected', false);
            $('.edt-labs .chosen-select').trigger('chosen:updated');
        });
    });
    </script>
    @endpush

    @endsection