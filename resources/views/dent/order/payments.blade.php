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
                        <div class="form-group" style="min-height:250px">
                            <h5><strong>Payment</strong></h5>
                            <form action="{{ Route('dent.order.saveLocation') }}" method="POST" id="saveLocationFrm"
                                  enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="order_id" value="{{$order->id}}"/>
                                <input type="hidden" name="lab_id" id="oLabID"/>
                            </form>


                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 select-payment ">
                                <div class="row">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <div class="col-lg-3 col-md-8 col-sm-8 col-xs-8 float-left labelname">
                                            Sub Total
                                        </div>
                                        <div class="ol-lg-4 col-md-4 col-sm-4 col-xs-4 float-right valname">
                                            SAR {{$order->amount}}
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <div class="col-lg-3 col-md-8 col-sm-8 col-xs-8 float-left labelname">
                                            Tax
                                        </div>
                                        <div class="ol-lg-4 col-md-4 col-sm-4 col-xs-4 float-right valname">
                                            SAR {{$order->tax}}
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <div class="col-lg-3 col-md-8 col-sm-8 col-xs-8 float-left labelname">
                                            Total
                                        </div>
                                        <div class="ol-lg-4 col-md-4 col-sm-4 col-xs-4 float-right valname">
                                            SAR {{$order->total_amount}}
                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>



                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-center">
                                <a href="{{Route('dent.order.selectLocation',$order->id)}}"
                                   class="btn btn-outline-primary btn-sm submit_button">Back</a>
                                <a href="{{Route('dent.order.summary',$order->id)}}"
                                   class="btn btn-primary btn-sm checkout_button nxt-btn">Next</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-content collapse show validation-wrapper">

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

            //When the page has loaded.
            {{--$(document).ready(function () {--}}

                {{--$.ajaxSetup({--}}
                    {{--headers: {--}}
                        {{--'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')--}}
                    {{--}--}}
                {{--});--}}
                {{--//Perform Ajax request.--}}
                {{--$.ajax({--}}
                    {{--url: '{{ route('payment.do') }}',--}}
                    {{--type: 'POST',--}}
                    {{--data: {'amount': 55},--}}
                    {{--success: function (data) {--}}
                       {{--var res= $.parseJSON(data);--}}


                    {{--},--}}
                    {{--error: function (xhr, ajaxOptions, thrownError) {--}}

                    {{--}--}}
                {{--});--}}
            {{--});--}}

        </script>

        <script>
            ////////////Choose lab///////
            // $(document).ready(function () {
            //     $('.one-lab').click(function (e) {
            //         e.preventDefault();
            //         var labID = this.id.replace(/^(lab)/, "");
            //         $('.one-lab').removeClass('active');
            //         $('#'+this.id).addClass('active');

            //         $('#oLabID').val(labID);
            //     });


            //     $('.nxt-btn').click(function (e) {
            //         var labID = $('#oLabID').val();
            //         if(labID == ''){
            //             return false;
            //         }


            //         $( "#chooseOrderFrm" ).submit();
            //         return false;
            //     });
            // });
            /////////////////////////////////

        </script>


    @endpush

@endsection