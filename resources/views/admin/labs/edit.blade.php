@extends('admin.layouts.main')

@section('content')

<div class="app-content content content-settings hide content-add-lab content-single-lab customer-drop"
    style="display:block">

    <div class="content-wrapper">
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
        <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-3 lab-left">
                <section class="flexbox-container account-container">

                    <form class="form-account" method="POST" action='{{ route("admin.labs.update") }}'
                        enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="id" value="{{ old('id', $lab->id) }}">
                        <h1>Edit Lab</h1>
                        <h2>Account Information</h2>
                        <div class="col-12 d-flex">
                            <div class="card-header border-0 text-center" style="margin-left: -20px;">
                                <h5 class="card-title mt-1">Logo Image</h5>
                                <span class="fileinput-button">
                                    <span>
                                        <a href="" class="brand-company">
                                            <div class="inner-brand">
                                                <div class="img-company" @if($lab->logo !=
                                                    null)style="background-image:
                                                    url({{asset('/uploads/labs/'.$lab->id.'/'.$lab->logo)}});"@endif>
                                                </div>
                                                <span>Edit</span>
                                            </div>
                                        </a>
                                    </span>
                                    <input type="file" name="logo">
                                </span>
                            </div>
                        </div>
                        <div class="form-body">
                            <div class="row mb-1">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="lab-name">Lab Name </label>
                                    </div>
                                </div>
                                <div class="col-md-9">
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="name" name="name"
                                            value="{{ old('name', $lab->name) }}">
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="first_name">First Name</label>
                                    </div>
                                </div>
                                <div class="col-md-9">
                                    <div class="form-group">
                                        <input type="text" class="form-control" name="first_name" id="first_name"
                                            value="{{ old('first_name', $lab->first_name) }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="last_name">Last Name</label>
                                    </div>
                                </div>
                                <div class="col-md-9">
                                    <div class="form-group">
                                        <input type="text" class="form-control" name="last_name" id="last_name"
                                            value="{{ old('last_name', $lab->last_name) }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="username">User Name</label>
                                    </div>
                                </div>
                                <div class="col-md-9">
                                    <div class="form-group">
                                        <input type="text" class="form-control" name="username" id="username"
                                            value="{{ old('username', $lab->user->username) }}">
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="mobile">Phone N.</label>
                                    </div>
                                </div>
                                <div class="col-md-9">
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="mobile" name="mobile"
                                            value="<?php echo str_replace('+966','',old('mobile', $lab->user->mobile)); ?>"
                                            style="padding-left: 30px;padding-top: 21px;font-size: 13px;">
                                        <div class="form-control-position" style="left: 9px;font-size: 13px;top: 1px;">
                                            +966</div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="email">Email</label>
                                    </div>
                                </div>
                                <div class="col-md-9">
                                    <div class="form-group">
                                        <input type="email" class="form-control" id="email" name="email"
                                            value="{{ old('email', $lab->user->email) }}">
                                    </div>
                                </div>

                            </div>

                            <div class="row mb-1">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="license">License N.</label>
                                    </div>
                                </div>
                                <div class="col-md-9">
                                    <div class="form-group">
                                        <input type="text" class="form-control" name="license" id="license"
                                            value="{{ old('license', $lab->license) }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="commercial_reg">Commercial Registration</label>
                                    </div>
                                </div>
                                <div class="col-md-9">
                                    <div class="form-group">
                                        <input type="text" class="form-control" name="commercial_reg"
                                            id="commercial_reg"
                                            value="{{ old('commercial_reg', $lab->commercial_reg) }}">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="national_id">National id</label>
                                    </div>
                                </div>
                                <div class="col-md-9">
                                    <div class="form-group">
                                        <input type="text" class="form-control" name="national_id" id="national_id"
                                            value="{{ old('national_id', $lab->national_id) }}">
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="commission">Commission</label>
                                    </div>
                                </div>
                                <div class="col-md-9">
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="commission" name="commission"
                                            value="{{ old('commission', $lab->commission) }}"
                                            style="width:100px !important">
                                        <p class="text-right help">
                                            <small class="text-muted edit-pass">%</small>
                                        </p>
                                    </div>
                                </div>

                            </div>

                        </div>

                        <div class="row payment-container">
                            <div class="col-12">
                                <h5 class="mt-1">Bank Account</h5>
                                {{-- <form class="form-account bank-account"> --}}
                                <div class="form-body">

                                    <div class="row mb-half">

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="bank_name">Bank Name</label>
                                            </div>
                                        </div>
                                        <div class="col-md-9">
                                            <div class="form-group">
                                                {{-- <select id="bank_name" name="bank_name"
                                                    value="{{ old('bank_name', $lab->bank_name) }}">
                                                <option value="hide">Riyad Bank</option>
                                                <option value="1">Bank</option>
                                                <option value="2">Riyad Bank</option>
                                                <option value="3">Riyad Bank</option>
                                                </select> --}}
                                                <input type="text" class="form-control" id="bank_name" name="bank_name"
                                                    value="{{old('bank_name', $lab->bank_name)}}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mb-half">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="bank_account_name">Account Name</label>
                                            </div>
                                        </div>
                                        <div class="col-md-9">
                                            <div class="form-group">
                                                <input type="text" class="form-control" id="bank_account_name"
                                                    name="bank_account_name"
                                                    value="{{ old('bank_account_name', $lab->bank_account_name) }}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mb-half">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="bank_account_number">Account Number</label>
                                            </div>
                                        </div>
                                        <div class="col-md-9">
                                            <div class="form-group">
                                                <input type="text" class="form-control" id="bank_account_number"
                                                    name="bank_account_number"
                                                    value="{{ old('bank_account_number', $lab->bank_account_number) }}">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mb-half">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="bank_iban_number">IBAN Number</label>
                                            </div>
                                        </div>
                                        <div class="col-md-9">
                                            <div class="form-group">
                                                <input type="text" class="form-control" id="bank_iban_number"
                                                    name="bank_iban_number"
                                                    value="{{ old('bank_iban_number', $lab->bank_iban_number) }}">
                                            </div>
                                        </div>
                                    </div>


                                </div>
                                {{-- </form> --}}
                            </div>


                        </div>

                        <div class="summary-table">
                            <div>
                                <h3 class="mb-2 mt-2">Upload the lab contract</h3>
                                <div class="dotted">
                                    <span class="fileinput-button">
                                        <span>
                                            <img src="{{asset('app-assets/images/icons/noun_Plus_669265.svg')}}"></span>
                                        <input type="file" name="contract" multiple="">
                                    </span>
                                    <p>Drag And Drop</p>
                                </div>
                                @if(!empty($lab->contract))
                                <div style="margin-left:40px;margin-top:10px">
                                    <a class="btn-download" style="padding:8px 20px"
                                        href="{{url('/uploads/labs/'.$lab->id.'/'.$lab->contract)}}" target="_blank">
                                        Download Current file
                                    </a>
                                </div>
                                @endif
                            </div>
                        </div>

                </section>
            </div>
            <div class="col-xs-12 col-sm-12 col-md-9">
                <div class="row service-container">
                    <div class="col-6 mb-1">
                        <div class="filters">
                            <a href="{{url('admin/labs/edit?id='.$lab->id.'&s=az')}}">A-Z</a>
                            <a href="{{url('admin/labs/edit?id='.$lab->id.'&s=za')}}">Z-A</a>
                            <a href="{{url('admin/labs/edit?id='.$lab->id.'&s=price')}}">Price</a>
                            <a href="{{url('admin/labs/edit?id='.$lab->id.'&s=time')}}">Estimate Time</a>
                        </div>
                    </div>
                    <div class="col-4 mb-1">
                        <button class="btn-download"
                            onclick="location.href='{{url('exports/services_template.xls')}}';return false;">Download
                            Excel
                            file</button>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-8 col-lg-8">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th>Service</th>
                                        <th>Estimate Time</th>
                                        <th>Price</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                            </table>
                            <div class="table-responsive vertical-scroll scroll-example height-900">
                                <table class="table mb-0">
                                    <tbody>
                                        @if(!empty($services))
                                        @foreach ($services as $service)
                                        <tr>
                                            <td>{{$service->full_name}}</td>
                                            <td><input type="text" name="services[{{$service->id}}][est_time]"
                                                    value="{{$service->est_time}}"><span>Days</span>
                                            </td>
                                            <td><input type="text" name="services[{{$service->id}}][price]"
                                                    value="{{$service->price}}"> <span>SAR</span>
                                            </td>
                                            <td>
                                                <input type="checkbox" id="switcherySize3" class="switchery" value="1"
                                                    data-size="xs" name="services[{{$service->id}}][is_available]"
                                                    @if($service->is_available
                                                == 1)
                                                checked @endif/>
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
                        <div class="summary-table pt-0">
                            <div>
                                <h3 class="mb-2">Upload Excel File</h3>
                                <div class="dotted">
                                    <span class="fileinput-button">
                                        <span>
                                            <img src="{{asset('app-assets/images/icons/noun_Plus_669265.svg')}}">
                                        </span>
                                        <input type="file" name="temp" id="upload-excl">
                                    </span>
                                    <p>Drag And Drop</p>
                                </div>
                                <div id="uploaded-files" style="display:none"></div>
                            </div>
                        </div>
                        {{-- <div class="summary-table">
                            <div>
                                <h3>Total Services</h3>
                                <p>55<span>service</span></p>
                            </div>
                        </div>
                        <div class="summary-table">
                            <div>
                                <h3>Total Amount</h3>
                                <p>27,000<span>SAR</span></p>
                            </div>
                        </div>
                        <div class="summary-table">
                            <div>
                                <h3>Transactions</h3>
                                <p>32<span></span></p>
                            </div>
                        </div> --}}
                        <div class="summary-table">
                            <div>

                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <a href="{{route('admin.labs.list_labs')}}" class="btn btn-discard">Discard</a>
                                <button type="submit" class="btn btn-save btn-back-content-lab">Save</button>
                            </div>
                        </div>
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
        $('#upload-excl').change(function(e){
            $('#uploaded-files').show();
             $('#uploaded-files').html(e.target.files[0].name);
        });
    });
   
</script>

@endpush



@endsection