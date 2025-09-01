@extends('dent.layouts.main')

@section('content')

<?php
$showMyLocation = 'no' ;
// print_r($order->delivery_lat_lng);
if($order->lab->lat_lng != '' || $order->lab->lat_lng != null){     //if the lab have address
    $arr_lat_lng = explode(',',$order->lab->lat_lng);
    $location_lat_lng = '{"lat": '.$arr_lat_lng[0].', "lng": '.$arr_lat_lng[1].'}' ;
}else{
    $location_lat_lng = '{"lat": 21.543333	, "lng": 39.172779}' ;
    // $location_lat_lng = '' ;
}

if($order->lab->have_delivery == 1){
    $showMyLocation = 'yes' ;
    if($order->delivery_lat_lng != '' || $order->delivery_lat_lng != null){      //If Delivery by lab
        $arr_lat_lng = explode(',',$order->delivery_lat_lng);
        $location_lat_lng = '{"lat": '.$arr_lat_lng[0].'	, "lng": '.$arr_lat_lng[1].'}' ;
        $showMyLocation = 'no' ;
    }
}
?>

<div class="row order-details">
    <div class="col-lg-3 col-md-4 col-sm-12 col-xs-12">
        &nbsp;
    </div>


    <div class="col-lg-6 col-md-4 col-sm-12 col-xs-12">
        <div class="card">
            <div class="card-content collapse show validation-wrapper">
                <div class="card-body enclose-with">
                    <div class="form-group" style="min-height:450px">
                        <h5><strong>Delivery Location</strong></h5>
                        <form action="{{ Route('dent.order.saveLocation') }}" method="POST" id="saveLocationFrm"
                            enctype="multipart/form-data">
                            @csrf

                            <div class="row">
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    &nbsp;

                                    <?php
                                        //print_r($order->lab->have_delivery);
                                    ?>
                                </div>
                                @if($order->lab->have_delivery == 1)
                                <div class="custom-control custom-checkbox col-lg-9 col-md-9 col-sm-9 col-xs-9">
                                    <div class="skin skin-square checkbox_inline">
                                        <input type="checkbox" value="1" name="delivery_by_lab" id="delivery_by_lab"
                                            @if($order->delivery_lat_lng != '' || $order->delivery_lat_lng != null)
                                        checked
                                        @endif>
                                        <label class="sub_label col-md-2" for="delivery_by_lab">Delivery and pickup by
                                            the lab</label>
                                    </div>
                                </div>
                                @endif
                            </div>

                            <input type="hidden" name="order_id" value="{{$order->id}}" />
                            <input type="hidden" name="lab_id" id="oLabID" />
                            <input type="hidden" name="lat_lng" id="oLabLatLng" value="{{$order->delivery_lat_lng}}" />
                        </form>

                        <input id="pac-input" class="controls" type="text" placeholder="Search Box" style="margin-bottom: -46px;z-index: 28;position: relative;width: 350px;margin-left: 9px;" />
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-center" id="map-dv">
                            {{-- <img src="{{ asset('images/map.png') }}" style="width:400px;padding:30px 0;"> --}}
                        </div>



                    </div>

                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-center">
                            <a href="{{Route('dent.order.chooseLab',$order->id)}}"
                                class="btn btn-outline-primary btn-sm submit_button">Back</a>
                            <a href="{{Route('dent.order.payments',$order->id)}}"
                                class="btn btn-primary btn-sm checkout_button nxt-btn">Next</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>
</div>


<div class="col-lg-3 col-md-4 col-sm-12 col-xs-12">
    &nbsp;
</div>

</div>


@push('scripts')
<script>
    var canDraggable = {!! $order->lab->have_delivery !!} ;
    ////////////Choose lab///////
    $(document).ready(function () {
        
        updateDragable(); 
        $("#delivery_by_lab").on('ifChanged', function (e) {
            $(this).trigger("change", e);
            
        });  
        $('#delivery_by_lab').change(function() {     
            updateDragable(); 
        });

        function updateDragable(){
            var showMyLocation = "{!! $showMyLocation !!}" ;  
            canDraggable = 1 ;
            if($('.skin-square input').iCheck('update')[0].checked == false) {
                canDraggable = 0 ;
            }

            initMap();
            
            if($('.skin-square input').iCheck('update')[0].checked == true && showMyLocation == 'yes') {
                getLocation();
            }   
        }


        $('.nxt-btn').click(function (e) {
            $( "#saveLocationFrm" ).submit();
            return false;
        });
    });
    /////////////////////////////////
 
    var marker;
    var map ;
    var myLatLng;
    function initMap() {
            var input = document.getElementById("pac-input");
            var searchBox = new google.maps.places.SearchBox(input);

            if(myLatLng == null){
                myLatLng = {!! $location_lat_lng !!};
            }
            
            map = new google.maps.Map(document.getElementById('map-dv'), {
                zoom: 9,
                center: myLatLng,
                mapTypeControl: false,
            });

            marker = new google.maps.Marker({
                position: myLatLng,
                map: map,
                //title: 'Lab On Click!',
                draggable: can_draggable(),
                geodesic: true
            });

            searchBox.addListener("places_changed", function() {
                var places = searchBox.getPlaces();
                if (places.length == 0) {
                    return;
                }

                // Clear out the old markers.
                marker.setMap(null);
                
                marker = new google.maps.Marker({
                    position: places[0].geometry.location,
                    map: map,
                    //title: 'Lab On Click!',
                    draggable: can_draggable(),
                    geodesic: true
                });
                marker.addListener('drag', handleEvent);
                
                $('#oLabLatLng').val(places[0].geometry.location.lat().toFixed(5) + ',' + places[0].geometry.location.lng().toFixed(5));

                const center = new google.maps.LatLng(places[0].geometry.location.lat().toFixed(5), places[0].geometry.location.lng().toFixed(5))
                map.panTo(center);
            });

            marker.addListener('drag', handleEvent);
    }

    function handleEvent(event) {
        $('#oLabLatLng').val(event.latLng.lat().toFixed(5) + ',' + event.latLng.lng().toFixed(5));
    }
    function can_draggable(){
        if(canDraggable === 1){
                return true ;  
        }else{
            return false;
        }
    }     
    $('.skin-square input').iCheck({
        checkboxClass: 'icheckbox_minimal-aero',
        radioClass: 'iradio_square-aero',
        increaseArea: '100%' // optional
    });

    function getLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function (position) {
                myLatLng = {"lat": position.coords.latitude	, "lng": position.coords.longitude} ;
                $('#oLabLatLng').val(position.coords.latitude.toFixed(5) + ',' + position.coords.longitude.toFixed(5));
                initMap();
            });
        }
    }
</script>

@endpush


@endsection