<nav
        class="background-container header-navbar navbar-expand-md navbar navbar-with-menu fixed-top navbar-dark bg-primary navbar-shadow navbar-brand-center">
        <div class="navbar-wrapper">
                <div class="navbar-header">
                        <ul class="nav navbar-nav flex-row">
                                <li class="nav-item mobile-menu d-md-none mr-auto">
                                        <a class="nav-link nav-menu-main menu-toggle hidden-xs" href="#">
                                                <i class="ft-menu font-large-1"></i></a></li>
                                <li class="nav-item"><a class="navbar-brand" href=""><img class="brand-logo"
                                                        alt="robust admin logo" src="{{ asset('images/logo.png') }}">
                                                <h3 class="brand-text">{{$header_title}}</h3>
                                        </a></li>
                                <li class="nav-item d-md-none"><a class="nav-link open-navbar-container"
                                                data-toggle="collapse" data-target="#navbar-mobile"><i
                                                        class="fa fa-ellipsis-v"></i></a></li>
                        </ul>
                </div>
                <div class="navbar-container content">
                        <div class="collapse navbar-collapse" id="navbar-mobile">
                                <ul class="nav navbar-nav mr-auto float-left">

                                        <li>
                                                {{-- <form role="search" class="input-search">
                                                        <input type="text" placeholder="Search..."
                                                                class="search-int form-control">
                                                </form> --}}
                                        </li>

                                </ul>
                                <ul class="nav navbar-nav float-right">
                                        <li class="nav-item">
                                                <a class="nav-link" href="#">
                                                        <span class="avatar">
                                                                <img src="@if(Auth::user()->admin->logo != null)
                                                                        {{ url('/uploads/admins/'.Auth::user()->admin->id.'/'.Auth::user()->admin->logo) }}
                                                                        @else
                                                                        {{ asset('images/logo.png') }}
                                                                        @endif">
                                                        </span>
                                                </a>
                                        </li>
                                        <li>
                                                <div id="verticle-line"></div>
                                        </li>
                                        <li class="nav-item">
                                                <a class="nav-link" href="{{url('/admin/logout')}}">Logout</a>
                                        </li>
                                </ul>
                        </div>
                </div>
        </div>
</nav>