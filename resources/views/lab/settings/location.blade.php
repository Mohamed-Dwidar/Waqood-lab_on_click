@extends('lab.settings.settings_frame')

@section('setting')

<div id="tab5_content">

    <div class="row location-container">
        <div class="col-6">
            <form method="POST" action='{{ route("lab.settings.update_location") }}'>
                @csrf
                @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Whoops!</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                @if ($message = Session::get('success'))
                <div class="alert alert-success">
                    <p>{{ $message }}</p>
                </div>
                @endif

                <fieldset class="right-checkbox">
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" name="have_delivery" id="have_delivery"
                            value="1" @if($lab->have_delivery == 1) checked @endif>
                        <label class="custom-control-label w-100" for="have_delivery">Delivery and pickup by the
                            lab</label>
                    </div>
                </fieldset>

                <div class="mt-2 col-5">
                    <h4>Lab Location</h4>
                    <fieldset class="right-checkbox">
                        <div class="custom-control custom-checkbox">
                            {{-- <input type="checkbox" class="custom-control-input" name="customCheckRight"
                                id="customCheckRight2" checked=""> --}}
                            <label class="raduis w-100" for="customCheckRight2">
                                <p>{{$lab->address}}</p>
                            </label>
                        </div>
                    </fieldset>


                    <a class="change-loc">Change</a>
                </div>

                <input type="hidden" name="lat_lng" id="oLabLatLng" value="{{$lab->lat_lng}}" />

                <input id="pac-input" class="controls hide" type="text" placeholder="Search Box"
                    style="margin-bottom: -46px;z-index: 28;position: relative;width: 350px;margin-left: 9px;" />
                <div class="col-12 block-map mt-2 hide text-center" id="map-dv">
                </div>

                {{-- <div class="col-12 block-map mt-2 hide">
                    <img class="map" src="{{ asset('app-assets/images/map.jpg') }}">
                <div class="position-absolute box-search">
                    <fieldset class="form-group position-relative">
                        <input type="text" class="form-control form-control-xl input-xl" id="iconLeft1" placeholder="">
                        <div class="form-control-position">
                            <i class="ft-search font-medium-1"></i>
                        </div>
                    </fieldset>
                </div>
                <div class="card">
                    <h5>Jeddah</h5>
                    <h3>Lab Name1</h3>
                    <p>Alhamra, Alhamra st. Omegatron, Vicent Smith
                        Quarters, Victoria Island, Lagos, Nigeria</p>
                </div>

        </div> --}}
        <div class="col-12 block-map mt-2">
            <button type="submit" class="mt-1 btn btn-block">
                Save</button>
        </div>
        </form>
    </div>
</div>
</div>

@push('scripts')
<script>
    ////////////Choose lab///////
$(document).ready(function () {
    $("#tab5_content").show();
    $("#tab5").addClass("active");
});
/////////////////////////////////
 
    function initMap() {
            var input = document.getElementById("pac-input");
            var searchBox = new google.maps.places.SearchBox(input);

            var myLatLng = {lat: 21.543333	, lng: 39.172779};
            var map = new google.maps.Map(document.getElementById('map-dv'), {
                zoom: 6,
                center: myLatLng,
                mapTypeControl: false,
            });

            var marker = new google.maps.Marker({
                position: myLatLng,
                map: map,
                // title: 'Hello World!',
                draggable: true,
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
                    draggable: true,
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
     $('.skin-square input').iCheck({
        checkboxClass: 'icheckbox_minimal-aero',
        radioClass: 'iradio_square-aero',
        increaseArea: '100%' // optional
    });

</script>
<script async defer
    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAt6ahmcuCBnzg1UzGkqLiLq61Ws3alH-g&callback=initMap&libraries=places&v=weekly">
</script>
@endpush



@endsection