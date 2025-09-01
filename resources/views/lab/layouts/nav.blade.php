<div class="background-container main-menu menu-fixed menu-light menu-accordion menu-shadow"
    data-scroll-to-active="true">
    <div class="main-menu-content">
        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">

            @if(Request::segment(2) == 'orders')
            <li class="active nav-item">
                    <a href=""><img src="{{ asset('app-assets/images/icons/orders.svg')}}"></a>
            </li>
            @else
            <li class="nav-item">
                <a href="{{route('lab.orders.list_orders')}}">Orders</a>
            </li>
            @endif

            @if(Request::segment(2) == 'reports')
            <li class="active nav-item">
                <a href=""><img src="{{ asset('app-assets/images/icons/reports.svg')}}"></a>
            </li>
            @else
            <li class="nav-item">
                <a href="{{route('lab.reports.show_reports')}}">Reports</a>
            </li>
            @endif

            @if(Request::segment(2) == 'invoices')
            <li class="active nav-item">
                <a href=""><img src="{{ asset('app-assets/images/icons/invoice.svg')}}"></a>
            </li>
            @else
            <li class="nav-item">
                <a href="{{route('lab.invoices.list_invoices')}}">Invoices</a>
            </li>
            @endif

            @if(Request::segment(2) == 'settings')
            <li class="active nav-item lastChild">
                <a href=""><img class="big-height" src="{{ asset('app-assets/images/icons/setting.svg')}}"></a>
            </li>
            @else
            <li class="nav-item lastChild">
                <a href="{{route('lab.settings.account')}}">Settings</a>
            </li>
            @endif
            
        </ul>
    </div>
</div>