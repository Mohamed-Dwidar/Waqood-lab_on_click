@extends('lab.settings.settings_frame')

@section('setting')

<div id="tab3_content">
    <div class="row service-container">
        <div class="col-12">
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
            <div class="filters">
                <a href="{{url('lab/settings/services?s=az')}}">A-Z</a>
                <a href="{{url('lab/settings/services?s=za')}}">Z-A</a>
                <a href="{{url('lab/settings/services?s=price')}}">Price</a>
                <a href="{{url('lab/settings/services?s=time')}}">Estimate Time</a>
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-8 col-lg-8">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th width="50%">Service</th>
                            <th width="20%">Estimate Time</th>
                            <th width="30%">Price</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                </table>
                <div class="table-responsive vertical-scroll scroll-example height-500">
                    <form method="POST" action='{{ route("lab.settings.update_services") }}'>
                        @csrf
                        <table class="table mb-0">
                            <tbody>
                                @if(!empty($services))
                                @foreach ($services as $service)
                                <tr>
                                    <td>{{$service->full_name}}</td>
                                    <td style="width:150px"><input type="text"
                                            name="services[{{$service->id}}][est_time]"
                                            value="{{$service->est_time}}"><span>Days</span>
                                    </td>
                                    <td style="width:130px"><input type="text" name="services[{{$service->id}}][price]"
                                            value="{{$service->price}}"> <span>SAR</span>
                                    </td>
                                    <td>
                                        <label class="switch" for="checkbox{{$service->id}}">
                                            <input type="checkbox" id="checkbox{{$service->id}}" value="1"
                                                name="services[{{$service->id}}][is_available]"
                                                @if($service->is_available
                                            == 1)
                                            checked @endif />
                                            <div class="slider round"></div>
                                        </label>
                                    </td>
                                </tr>
                                @endforeach
                                @endif
                            </tbody>
                        </table>
                </div>
            </div>
        </div>

        <div class="col-xs-12 col-sm-12 col-md-8 col-lg-4">
            <div class="col-10">
                <button type="sumbit" class="btn btn-secondary btn-block btn-add-tech">Update Services</button>
                </form>
            </div>
            <div class="summary-table mb-5">
                <div>
                    <h3>Active Services</h3>
                    <p>{{$services->where('is_available',1)->count()}}<span>services</span></p>
                </div>
            </div>
            <div class="summary-table">
                <div>
                    <h3>Export Services File</h3>
                    <p>
                        <button class="btn" onclick="location.href='{{url('lab/settings/services?export=yes')}}'">Download</button>
                    </p>
                </div>
            </div>
            <div class="summary-table">
                <div>
                    <h3>Download Template File</h3>
                    <p>
                        <button class="btn"
                            onclick="location.href='{{url('exports/services_template.xls')}}'">Download</button>
                    </p>
                </div>
            </div>
            <div class="summary-table mb-5 pt-0">
                <div>
                    <h3 class="mb-3">Upload Excel File</h3>
                    <div class="dotted">
                        <span class="fileinput-button">
                            <form method="POST" id="upload-tmp-frm"
                                action='{{ route("lab.settings.uploadServicesTemplate") }}'
                                enctype="multipart/form-data">
                                @csrf
                                <span>
                                    <img src="{{ asset('app-assets/images/icons/noun_Plus_669265.svg') }}" />
                                </span>
                                <input type="file" name="temp" id="upload-tmp-input" />
                            </form>
                        </span>
                        <p>Drag And Drop</p>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>

@push('scripts')
<script>
    $(document).ready(function () {
        $("#tab3_content").show();
        $("#tab3").addClass("active");
        $("#upload-tmp-input").change(function () {
            $("#upload-tmp-frm").submit();
        });

    });
</script>
@endpush

@endsection