@extends('dent.layouts.main')

@section('content')



<div class="app-content content">
    <div class="content-wrapper">
        <div class="content-header row">
        </div>
        <div class="content-body">
            <!--fitness stats-->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-content">
                            <div class="card-body">
                                <div class="row">
                                    <div
                                        class="col-xl-3 col-lg-6 col-md-12 border-right-grey border-right-lighten-3 clearfix">
                                        <div class="float-left pl-2">
                                            <span class="grey darken-1 block">Age</span>
                                            <span class="font-large-3 line-height-1 text-bold-300">25</span>
                                        </div>
                                        <div class="float-left mt-2">
                                            <span class="grey darken-1 block">Years</span>
                                        </div>
                                    </div>
                                    <div
                                        class="col-xl-3 col-lg-6 col-md-12 border-right-grey border-right-lighten-3 clearfix">
                                        <div class="float-left pl-2">
                                            <span class="grey darken-1 block">Height</span>
                                            <span class="font-large-3 line-height-1 text-bold-300">185</span>
                                        </div>
                                        <div class="float-left mt-2">
                                            <span class="grey darken-1 block">cm</span>
                                        </div>
                                    </div>
                                    <div
                                        class="col-xl-3 col-lg-6 col-md-12 border-right-grey border-right-lighten-3 clearfix">
                                        <div class="float-left pl-2">
                                            <span class="grey darken-1 block">Weight</span>
                                            <span class="font-large-3 line-height-1 text-bold-300">64</span>
                                        </div>
                                        <div class="float-left mt-2">
                                            <span class="grey darken-1 block">Kg</span>
                                            <span class="block"><i
                                                    class="ft-arrow-down deep-orange accent-3"></i></span>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-6 col-md-12 clearfix">
                                        <div class="float-left pl-2">
                                            <span class="grey darken-1 block">Body
                                                mass
                                                index</span>
                                            <span class="font-large-3 line-height-1 text-bold-300">22.3</span>
                                        </div>
                                        <div class="float-left mt-2">
                                            <span class="grey darken-1 block">Kg/m</span>
                                            <span class="block"><i class="ft-arrow-up success"></i></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--fitness stats-->

            <!-- activity charts -->
            <div class="row match-height">
                <div class="col-xl-8 col-lg-12">
                    <div class="card">
                        <div class="card-header no-border-bottom">
                            <h4 class="card-title">Activity Chart <span class="text-muted text-bold-400">Weekly</span>
                            </h4>
                            <a class="heading-elements-toggle"><i class="ft-more-horizontal font-medium-3"></i></a>
                            <div class="heading-elements">
                                <ul class="list-inline mb-0">
                                    <li><a data-action="reload"><i class="ft-rotate-cw"></i></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="card-content">
                            <div class="card-body">
                                <ul class="list-inline text-right m-0">
                                    <li>
                                        <h6><i class="ft-circle primary"></i>
                                            Runnig</h6>
                                    </li>
                                    <li class="ml-1">
                                        <h6><i class="ft-circle success"></i>
                                            Walking</h6>
                                    </li>
                                    <li class="ml-1">
                                        <h6><i class="ft-circle warning"></i>
                                            Cycling</h6>
                                    </li>
                                </ul>
                                <div id="weekly-activity-chart" class="height-250"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-12">
                    <div class="card">
                        <div class="card-content mt-2">
                            <div class="card-body">
                                <div id="activity-division" class="height-250 echart-container">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--/ activity charts -->
        </div>
    </div>
</div>




{{-- <div class="container">
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-default">
                <div class="panel-heading">Dashboard</div>

                <div class="panel-body">
                    @if (session('status'))
                        <div class="alert alert-success">
                            {{ session('status') }}
                        </div>
                    @endif
                   Welcome  {{ Auth::user()->dentist->first_name . ' ' . Auth::user()->dentist->last_name }}, 
                    You are logged in!
                </div>
            </div>
        </div>
    </div>
</div> --}}
@endsection
