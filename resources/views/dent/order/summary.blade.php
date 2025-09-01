@extends('dent.layouts.main')

@section('content')
<div class="row order-details">
    <div class="col-lg-3 col-md-4 col-sm-12 col-xs-12">
        &nbsp;
    </div>


    <div class="col-lg-6 col-md-4 col-sm-12 col-xs-12">
        <div class="card">
            <div class="card-content collapse show validation-wrapper">
                <div class="card-body float-left full-width">
                    <div class="form-group summary" style="min-height:450px">
                        <h5><strong>Summary</strong></h5>
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 order">
                                <label class="col-lg-12 col-md-12 col-sm-12 col-xs-12 title">
                                    Order
                                </label>
                                @foreach ($order->orderServices as $orderService)
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 one-service float-left">
                                    <div class="service-name">
                                        <strong>{{$orderService->serviceInfo->name}}</strong>
                                    </div>
                                    <div class="service-options">
                                        @php
                                        $arr_categories_options = json_decode($orderService->categories_options, true);
                                        @endphp

                                        @if($orderService->service_id == 1)

                                        @foreach ($arr_categories_options as $category_id => $options)
                                        <span>{{App\ServiceCategory::where('id', $category_id)->first()['name']}}</span>
                                        @endforeach

                                        @elseif($orderService->service_id == 2)
                                        @foreach ($arr_categories_options['teeth'] as $options)
                                        <span>{{App\ServiceOption::where('id', $options['crown_material_option'])->first()['full_name']}}</span>
                                        @endforeach

                                        @elseif($orderService->service_id == 3)
                                        @foreach ($arr_categories_options['teeth'] as $options)
                                        <span>{{App\ServiceOption::where('id', $options['bridge_material_option'])->first()['full_name']}}</span>
                                        @endforeach


                                        @elseif($orderService->service_id == 4)
                                        @foreach ($arr_categories_options as $cats_name => $cats)

                                        @if($cats_name == 'complete')
                                        <span>Complete</span>
                                        @endif
                                        @if($cats_name != 'complete')
                                        @foreach ($arr_categories_options[$cats_name] as $teeth_option=>$option_val)
                                        @if($teeth_option == 'denture_partial_base_material_option')
                                        <span>{{App\ServiceOption::where('id', $option_val)->first()['full_name']}}</span>
                                        @endif
                                        @endforeach
                                        @endif
                                        @endforeach

                                        @elseif($orderService->service_id == 5)
                                        @foreach ($arr_categories_options as $cat_name => $cat_options)
                                        @php
                                        if(empty($cat_options['option'])) continue;
                                        @endphp
                                        <span>{{$cat_name}}</span>
                                        @endforeach
                                        @endif



                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="space-line">
                            &nbsp;
                        </div>

                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 laboratory">
                            <label class="col-lg-12 col-md-12 col-sm-12 col-xs-12 title">
                                Laboratory
                            </label>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 lab-info float-left">
                                <div class="lab-name">
                                    <strong>{{$order->lab->name}}</strong>
                                </div>
                                <div class="lab-address">
                                    <span>{{$order->lab->address}}</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 shipping">
                            <label class="col-lg-12 col-md-12 col-sm-12 col-xs-12 title">
                                Shipping Address
                            </label>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 lab-info float-left">
                                <div class="lab-address">
                                    <span>
                                        @if($order->delivery_lat_lng == '' || $order->delivery_lat_lng == null)
                                        (Drop-off and Pickup by the Dentist)
                                        @else
                                        (Drop-off and Pickup by the Lab)
                                        <br />
                                        {{$order->delivery_address}}
                                        @endif


                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 payment">
                            <label class="col-lg-12 col-md-12 col-sm-12 col-xs-12 title">
                                Payment
                            </label>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 float-left"
                                style="margin-bottom: 10px;">
                                <div class="total float-left">
                                    <span>Sub Total</span>
                                </div>
                                <div class="total-dots float-left">
                                    &nbsp;
                                </div>
                                <div class="amount float-right">
                                    <span id="sub_amount">SAR {{$order->amount}}</span>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 float-left"
                                style="margin-bottom: 10px;">
                                <div class="total tax float-left">
                                    <span>Tax</span>
                                </div>
                                <div class="total-dots float-left">
                                    &nbsp;
                                </div>
                                <div class="amount float-right">
                                    <span>SAR {{$order->tax}}</span>
                                </div>
                            </div>


                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 float-left"
                                style="margin-bottom: 10px;">
                                <div class="total totamount float-left">
                                    <input type="text" class="form-control" id="promo" placeholder="Enter Promo Code"
                                        value="{{$order->promo_code}}">
                                    <p class="text-right help"><small class="text-muted appl-promo">Apply</small>
                                    </p>
                                </div>
                                <div class="amount float-right" style="margin-top: 15px;">
                                    <span id="promo_desc_val">- SAR {{$order->promo_desc_val}}</span>
                                </div>
                            </div>

                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 float-left"
                                style="margin-bottom: 10px;">
                                <div class="total totamount float-left">
                                    <span>Total Amount</span>
                                </div>
                                <div class="total-dots float-left">
                                    &nbsp;
                                </div>
                                <div class="amount float-right">
                                    <span id="tot_amount">SAR {{$order->total_amount}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>






                <div class="row float-left full-width">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-center">
                        <a href="{{Route('dent.order.selectLocation',$order->id)}}"
                            class="btn btn-outline-primary btn-sm submit_button">Back</a>
                        <a href="{{Route('dent.order.hyperpay',$order->id)}}"
                            class="btn btn-primary btn-sm checkout_button nxt-btn">Next</a>
                    </div>
                </div>
            </div>
        </div>
    </div>


</div>
</div>


<div class="col-lg-3 col-md-4 col-sm-12 col-xs-12">
    &nbsp;
</div>

</div>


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

@push('scripts')
<script>
    $(document).ready(function () {
        $(".appl-promo").click(function(event){
            event.preventDefault();
            var e = $(this);
            var orderID = '{{ $order->id }}' ;
            var promo = $('#promo').val();

            if(promo == '') return false;

            showLoadingWindow();        //show loading window
            
            $.ajax({
                type:'POST',
                url:'{{url("dent/order/applyPromoCode")}}',
                data:{
                    'orderID':orderID, 
                    'promo':promo,
                    '_token':'<?php echo csrf_token() ?>'
                },
                success:function(res){
                    // alert(JSON.stringify(res));
                    // return false;
                    if(res.success == 'true'){
                        showSavedInLoadingWindow();         //show saved

                        $('#amount').html('SAR' + formatCurrency(parseInt(res.amount)));
                        $('#promo_desc_val').html('- SAR' + formatCurrency(parseInt(res.promo_val)));
                        $('#tot_amount').html('SAR' + formatCurrency(parseInt(res.total_amount)));

                        setTimeout(function(){
                            hideLoadingWindow();        //hide loading window
                        }, 2000);
                    }else{
                        showErrorWindow('Promo Code Not Valid');
                        setTimeout(function(){
                            hideLoadingWindow();        //hide loading window
                            hideErrorWindow();        //hide loading window
                        }, 3000);
                    }
                },
                error: function(res){
                    showErrorWindow('Status Not Updated');
                    return false;
                    // var errors = data.responseJSON;
                    // console.log(errors);
                }
            });
            return false;
        });

        function formatCurrency(num) {
            var p = num.toFixed(2).split(".");
            return p[0].split("").reverse().reduce(function(acc, num, i, orig) {
                return  num=="-" ? acc : num +  acc;
            }, "") + "." + p[1];
        }
    });
</script>


@endpush


@endsection