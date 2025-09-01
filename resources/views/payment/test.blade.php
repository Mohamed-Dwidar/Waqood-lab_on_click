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

                                    <form action="{{ route('payment.do') }}" method="post">

                                        {{ csrf_field() }}
                                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">
                                            <div class="form-group">
                                                <h5> Amount </h5>
                                                <div class="controls form-control-parent">
                                                    <input type="text" name="amount" class="form-control">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-2 col-md-4 col-sm-4 col-xs-12">
                                            <div class="form-group">
                                                <h5>Currency </h5>
                                                <div class="controls form-control-parent">
                                                    <input type="text" name="currency" class="form-control">
                                                </div>
                                            </div>
                                        </div>

                                        <input type="submit" class="btn btn-outline-primary btn-sm submit_button" value="Submit">

                                    </form>

                                </div>
                            </div>
                        </div>
                    </div>
                </section>

            </div>
        </div>
    </div>





@endsection