@extends('dent.layouts.main')

@section('content')
<div class="row order-details">
    <div class="col-lg-3 col-md-4 col-sm-12 col-xs-12">
        &nbsp;
    </div>


    <div class="col-lg-6 col-md-4 col-sm-12 col-xs-12">
        <div class="card">
            <div class="card-content collapse show validation-wrapper">
                <div class="card-body enclose-with">
                    <div class="form-group">
                        <h5><strong>Choose Lab</strong></h5>
                        <form action="{{ Route('dent.order.saveLab') }}" method="POST" id="chooseOrderFrm"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="order_id" value="{{$order->id}}" />
                            @php
                            $lab_id_val = '';
                            @endphp
                            @if($order->lab_id > 0)
                            @php
                            $lab_id_val = $order->lab_id;
                            @endphp
                            @endif
                            <input type="hidden" name="lab_id" id="oLabID" value="{{$lab_id_val}}" />
                        </form>
                        
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 labs-list">
                                @if(!empty($arr_labs))
                                @foreach ($arr_labs as $one_lab)

                                @php
                                $active = '';
                                @endphp
                                @if($order->lab_id == $one_lab['id'])
                                @php
                                $active = 'active';
                                @endphp
                                @endif
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 float-left one-lab {{$active}}"
                                    id="lab{{$one_lab['id']}}">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <div class="col-lg-3 col-md-8 col-sm-8 col-xs-8 float-left lab-name">
                                            {{$one_lab['name']}}
                                        </div>
                                        <div class="ol-lg-4 col-md-4 col-sm-4 col-xs-4 float-right lab-price">
                                            SAR {{$one_lab['price']}}
                                        </div>
                                    </div>

                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8 float-left lab-address">
                                            {{$one_lab['address']}}
                                        </div>
                                        <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8 float-left lab-delivery">
                                            @php
                                            echo $one_lab['have_delivery'] == 1 ? 'Delivery' : '' ;
                                            @endphp
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                                 
                                @endif
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-center">
                                <a href="{{Route('dent.order.showInfo',$order->id)}}"
                                    class="btn btn-outline-primary btn-sm submit_button">Back</a>
                                <a href="#" class="btn btn-primary btn-sm checkout_button nxt-btn">Next</a>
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


@push('scripts')
<script>
    ////////////Choose lab///////
$(document).ready(function () {
    $('.one-lab').click(function (e) {
        e.preventDefault();
        var labID = this.id.replace(/^(lab)/, "");
        $('.one-lab').removeClass('active');
        $('#'+this.id).addClass('active');
        
        $('#oLabID').val(labID);
    });



    $('.nxt-btn').click(function (e) {
        var labID = $('#oLabID').val();
        if(labID == ''){
            return false;
        }



        $( "#chooseOrderFrm" ).submit();
        return false;
    });
});
/////////////////////////////////

</script>


@endpush


@endsection