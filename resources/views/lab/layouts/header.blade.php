<nav
        class="background-container header-navbar navbar-expand-md navbar navbar-with-menu fixed-top navbar-dark bg-primary navbar-shadow navbar-brand-center">
        <div class="navbar-wrapper">
                <div class="navbar-header">
                        <ul class="nav navbar-nav flex-row">
                                <li class="nav-item mobile-menu d-md-none mr-auto">
                                        <a class="nav-link nav-menu-main menu-toggle hidden-xs" href="#">
                                                <i class="ft-menu font-large-1"></i></a></li>
                                <li class="nav-item">
                                        <a class="navbar-brand" href="">
                                                <img class="brand-logo" alt="robust admin logo"
                                                        src="{{ asset('images/logo.png') }}">
                                                <h3 class="brand-text">{{$header_title}}</h3>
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

                                @php
                                $notifications =
                                \App\Order::select('id','order_nu','dentist_id','created_at','updated_at')
                                ->where('lab_id', Auth::user()->lab->id)
                                ->where('lab_notifi', 1)
                                ->orderBy('updated_at','desc')
                                ->get();

                                // print_r($notifications->toArray());
                                // exit;
                                @endphp

                                <ul class="nav navbar-nav float-right">
                                        <li class="dropdown dropdown-notification nav-item">
                                                <a class="nav-link nav-link-label" href="#" data-toggle="dropdown">
                                                        <i class="ficon ft-bell"></i>
                                                        @if($notifications->count() >= 1)
                                                        <span
                                                                class="badge badge-pill badge-default badge-danger badge-default badge-up">
                                                                {{$notifications->count()}}
                                                        </span>
                                                        @endif
                                                </a>

                                                <ul class="dropdown-menu dropdown-menu-media dropdown-menu-right">
                                                        <li class="dropdown-menu-header">
                                                                <h6 class="dropdown-header m-0">
                                                                        <span class="">Notifications</span>
                                                                </h6>
                                                                @if($notifications->count() >= 1)
                                                                <span class="notification-tag float-right m-0">
                                                                        <a href="{{route('lab.orders.read_notifi',0)}}">Mark
                                                                                all Read</a>
                                                                </span>
                                                                @endif
                                                        </li>
                                                        @foreach ($notifications as $notifi)
                                                        <li class="scrollable-container media-list w-100">
                                                                <a
                                                                        href="{{route('lab.orders.read_notifi', $notifi->id)}}">
                                                                        <div class="media">
                                                                                <div class="media-body">
                                                                                        <p class="notification-text">
                                                                                                New Order From Dr :
                                                                                                {{$notifi->dentist->first_name}}
                                                                                                <br />
                                                                                                Order Nu :
                                                                                                #{{$notifi->order_nu}}
                                                                                                <br />
                                                                                                At :
                                                                                                {{date("d-m-Y",strtotime($notifi->updated_at))}}
                                                                                        </p>
                                                                                        {{-- <h5
                                                                                                class="sub-notification-text">
                                                                                                {{date("d-m-Y",strtotime($notifi->updated_at))}}
                                                                                        </h5> --}}
                                                                                </div>
                                                                        </div>
                                                                </a>
                                                        </li>
                                                        @endforeach

                                                        {{-- <li class="dropdown-menu-footer">
                                                                <a data-toggle="modal" data-target="#zoomIn"
                                                                        class="dropdown-item text-muted text-center">
                                                                        View All Notifications</a>
                                                        </li> --}}
                                                </ul>
                                        </li>

                                        <li class="nav-item"><a class="nav-link" href="#">
                                                        <span class="avatar">
                                                                <img src="@if(Auth::user()->lab->logo != null)
                                                                        {{ url('/uploads/labs/'.Auth::user()->lab->id.'/'.Auth::user()->lab->logo) }}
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
                                                <a class="nav-link" href="{{url('/lab/logout')}}">Logout</a>
                                        </li>
                                </ul>
                        </div>
                </div>
        </div>
</nav>