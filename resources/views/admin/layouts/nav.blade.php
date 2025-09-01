<div class="background-container main-menu menu-fixed menu-light menu-accordion menu-shadow"
    data-scroll-to-active="true">
    <div class="main-menu-content">
        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">

            @if(in_array(Auth::user()->admin->type,['super','cr','acc']))
            <li class="@if(Request::segment(2) == 'dashboard') active @endif nav-item">
                <a href="@if(Request::segment(2) !='dashboard'){{route('admin.dashboard')}}@endif">Dashboard</a>
            </li>
            @endif

            @if(in_array(Auth::user()->admin->type,['super']))
            <li class="@if(Request::segment(2) == 'orders') active @endif nav-item">
                <a href="@if(Request::segment(2) !='orders'){{route('admin.orders.list_orders')}}@endif">Orders</a>
            </li>
            @endif

            @if(in_array(Auth::user()->admin->type,['super','cr']))
            <li class="@if(Request::segment(2) == 'dentists') active @endif nav-item">
                <a
                    href="@if(Request::segment(2) !='dentists'){{route('admin.dentists.list_dentists')}}@endif">Dentists</a>
            </li>
            @endif

            @if(in_array(Auth::user()->admin->type,['super','cr']))
            <li class="@if(Request::segment(2) == 'labs') active @endif nav-item">
                <a href="{{route('admin.labs.list_labs')}}">Laboratories</a>
            </li>
            @endif

            @if(in_array(Auth::user()->admin->type,['super','cr']))
            <li class="@if(Request::segment(2) == 'clinics') active @endif nav-item">
                <a href="#">Clinics</a>
            </li>
            @endif

            @if(in_array(Auth::user()->admin->type,['super','acc']))
            <li class="@if(Request::segment(2) == 'payments') active @endif nav-item">
                <a
                    href="@if(Request::segment(2) !='payments'){{route('admin.payments.list_payments')}}@endif">Payment</a>
            </li>
            @endif

            @if(in_array(Auth::user()->admin->type,['super']))
            <li class="@if(Request::segment(2) == 'settings') active @endif nav-item lastChild">
                <a href="@if(Request::segment(2) !='settings'){{route('admin.settings.account')}}@endif">Settings</a>
            </li>
            @endif
        </ul>
    </div>
</div>