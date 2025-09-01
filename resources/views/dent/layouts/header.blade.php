<nav
        class="header-navbar navbar-expand-md navbar navbar-with-menu fixed-top navbar-dark bg-primary navbar-shadow navbar-brand-center">
        <div class="navbar-wrapper">
                <div class="navbar-header">
                        <ul class="nav navbar-nav flex-row">
                                <li class="nav-item mobile-menu d-md-none mr-auto">
                                        <a class="nav-link nav-menu-main menu-toggle hidden-xs" href="#">
                                                <i class="ft-menu font-large-1"></i>
                                        </a>
                                </li>
                                <li class="nav-item">
                                        <a href="{{route('dent.order.chooseProfile')}}" class="navbar-brand">
                                                <img src="{{ asset('images/logo.png') }}">
                                        </a>
                                </li>
                                <li class="nav-item d-md-none">
                                        <a class="nav-link open-navbar-container" data-toggle="collapse"
                                                data-target="#navbar-mobile">
                                                <i class="fa fa-ellipsis-v"></i>
                                        </a>
                                </li>
                        </ul>
                </div>
                <div class="navbar-header page-title">
                        {{-- @if(Request::segment(1) == 'dent' && Request::segment(2) == 'order' && Request::segment(3) == 'completed')--}}
                        
                        <a href="{{route('dent.order.chooseProfile')}}">
                                <h1>Case Entry</h1>
                        </a>
                        {{-- @else --}}
                        {{-- <h1>Case Entry</h1> --}}
                        {{-- @endif --}}

                </div>
                <div class="navbar-container content">
                        <div class="collapse navbar-collapse" id="navbar-mobile">
                                <ul class="nav navbar-nav mr-auto float-left">
                                </ul>
                                <ul class="nav navbar-nav float-right nav-link-top">
                                        <li class="nav-item">
                                                {{-- <a class="nav-link noborder" href="#">{{ Auth::user()->dent->name }}</a>
                                                --}}
                                                <span class="avatar avatar-online" style="width: 50px;">
                                                        <img src="{{ asset('images/logo.png') }}" style="height: 40px">
                                                </span>
                                        </li>
                                        <li class="nav-item">
                                                <a class="nav-link" href="{{url('/dent/logout')}}">Logout</a>
                                        </li>
                                </ul>
                        </div>
                </div>
        </div>
</nav>