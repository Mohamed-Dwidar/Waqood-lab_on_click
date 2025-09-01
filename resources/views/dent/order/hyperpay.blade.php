@extends('dent.layouts.main')

@section('content')

    @push('style')

        <style>
            .wpwl-button-pay {
                border-radius: 5px !important;
                border-color: #032329 !important;
                background-color: #032329 !important;
            }
        </style>

        <style>
            #frameDiv {
                border-color: #fcfcfc !important;
            }

        </style>

    @endpush



    <div class="row order-details">
        <div class="col-lg-3 col-md-4 col-sm-12 col-xs-12">

        </div>


        <div class="col-lg-6 col-md-4 col-sm-12 col-xs-12">
            <div class="card">
                <div class="card-content collapse show validation-wrapper">
                    <div class="card-body">
                        <div class="form-group">
                            <h5><strong>Payment</strong></h5>

                        </div>

                        <div class="card-body">
                            <h6> Total : SAR {{ $order->total_amount }}</h6>
                            <form action="{{ url('dent/order/completed/') }}/{{ $order->id }}"
                                  class="paymentWidgets">VISA MASTER AMEX
                            </form>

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




    @push('scripts')

        <script src="https://oppwa.com/v1/paymentWidgets.js?checkoutId={{ $result->id }}"></script>

        <script>

            var wpwlOptions = {
                style: "logos",
                brandDetection: true,
                brandDetectionType: "binlist",
                brandDetectionPriority: ["CARTEBANCAIRE", "VISA", "MAESTRO", "MASTER"],

                // Optional. Use SVG images, if available, for better quality.
                imageStyle: "svg",

                onReady: function () {
                    var createRegistrationHtml = '<div class="customLabel">Store payment details?</div>' +
                        '<div class="customInput"><input type="checkbox" name="createRegistration" value="true" />' +
                        '</div>';
                    $('form.wpwl-form-card').find('.wpwl-button').before(createRegistrationHtml);

                    // $(".wpwl-form.wpwl-form-registrations .wpwl-wrapper-submit .wpwl-button-pay").last().html("Add new Card");
                    $(".wpwl-button-pay:eq(1)").html("Add new Card");
                },
                onChangeBrand: function () {

                }
            };
            var ready = false;
            var dotsClicked = false;

        </script>

    @endpush

    <script>
        $(document).on('click', '.wpwl-button-pay:eq(1)', function (event) {
            $('#wpwl-registrations').hide();
        })

        $(document).on('click', '.wpwl-button-pay:eq(0)', function (event) {
            $('.wpwl-button-pay:eq(1)').hide();
        })
    </script>

@endsection
