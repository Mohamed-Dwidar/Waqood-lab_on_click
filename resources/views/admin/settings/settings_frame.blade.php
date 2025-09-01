@extends('admin.layouts.main')

@section('content')
<div class="app-content content content-settings">

    <div class="content-wrapper">

        <div class="row background-container">
            <div class="col-xs-2 col-sm-2 col-md-12 col-lg-12">
                <div class="tab_div">

                    @include('admin.settings.settings_tabs')

                    <div class="tab_content">
                            @yield('setting')
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection