@extends('admin.layouts.main')

@section('content')

    <div class="app-content content">
        <div class="content-wrapper">
            <div class="content-header">
                <div class="heading-elements row">
                </div>
            </div>

            <div class="content-body">
                <section class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-content">
                                <div class="card-body">

                                        <form action="http://localhost/lab-on-click-backend/payment/result/" class="paymentWidgets" data-brands="VISA MASTER AMEX">

                                        </form>


                                </div>
                            </div>
                        </div>
                    </div>
                </section>

            </div>
        </div>
    </div>


    <script src="https://test.oppwa.com/v1/paymentWidgets.js?checkoutId={{ $data->id }}"></script>



@endsection