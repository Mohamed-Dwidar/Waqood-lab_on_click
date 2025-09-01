@extends('lab.settings.settings_frame')

@section('setting')
<div id="tab2_content" style="display: block;">
    <div class="row tech-container">
        <div class="col-8">
            <div class="filters">
                <a href="{{url('lab/settings/technicians?s=az')}}">A-Z</a>
                <a href="{{url('lab/settings/technicians?s=za')}}">Z-A</a>
                <a href="{{url('lab/settings/technicians?s=oldest')}}">Oldest</a>
                <a href="{{url('lab/settings/technicians?s=newset')}}">Newest</a>
            </div>
        </div>
        <div class="col-6 card-show">
            <div class="card text-center">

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

                <div class="card-content">
                    <div class="card-body">
                        <div class="form-group">
                            <h5>Add New Technician</h5>
                            <a class="icon-add">
                                <i class="ficon ft-plus-circle"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
        </div>
        <div class="col-6 hide card-add-tech">
            <div class="card add-tech">
                <div class="card-header">
                    <h4 class="card-title">Add New Technician</h4>
                </div>
                <div class="card-block">

                    <div class="card-body">
                        <form method="POST" action='{{ route("lab.settings.addTechnician") }}'>
                            @csrf
                            <div class="row">
                                <div class="col-3">
                                    <label for="name">Full Name</label>
                                </div>
                                <div class="col-9">
                                    <fieldset class="form-group">
                                        <input type="text" class="form-control" id="name" name="full_name">
                                        <!-- <p class="text-left"><small class="text-muted">error</small></p> -->
                                    </fieldset>

                                </div>
                                <div class="col-3">
                                    <label for="email">Email</label>
                                </div>
                                <div class="col-9">
                                    <fieldset class="form-group">
                                        <input type="email" class="form-control" id="email" name="email">
                                        <!-- <p class="text-left"><small class="text-muted">error</small></p> -->
                                    </fieldset>

                                </div>
                                <div class="col-3">
                                    <label for="phone">Phone N.</label>
                                </div>
                                <div class="col-9">
                                    <fieldset class="form-group">
                                        <input type="text" class="form-control" id="phone" name="mobile" style="padding-left: 30px;padding-top: 21px;font-size: 13px;">
                                        <div class="form-control-position" style="left: 9px;font-size: 13px;top: -1px;">+966</div>
                                        <!-- <p class="text-left"><small class="text-muted">error</small></p> -->
                                    </fieldset>

                                </div>
                                <div class="col-12">
                                    <button type="sumbit" class="btn btn-secondary btn-block btn-add-tech">Add
                                        Technician</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <hr>
        </div>

    </div>
    <div class="row tech-container">
        <div class="col-6 vertical-scroll scroll-example height-300">
            @if(!empty($technicians))
            @foreach ($technicians as $technician)
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">{{$technician->full_name}}</h4>
                    <p class="sub-title">{{$technician->mobile}}</p>
                    <a class="heading-elements-toggle">
                        <i class="fa fa-ellipsis-v font-medium-3"></i></a>
                    <div class="heading-elements">
                        <ul class="list-inline mb-0">
                            <li class="dropdown nav-item">
                                <a class="nav-link nav-link-label" href="#" data-toggle="dropdown">
                                    <img src="{{ asset('app-assets/images/icons/noun_more.png') }}">
                                </a>
                                <ul class="dropdown-menu dropdown-menu-right">
                                    <li>
                                        <a class="edit-tech-item" data-toggle="modal" data-target="#edit-tech"
                                            data-techinfo="{{json_encode($technician)}}">Edit</a>
                                    </li>
                                    <li>
                                        <a class="del-tech-item" data-toggle="modal" data-target="#remove-tech"
                                            data-techinfo="{{json_encode($technician)}}">Remove</a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            @endforeach
            @endif



        </div>
    </div>
</div>







@push('scripts')

<script>
    $(document).ready(function () {
        $("#tab2_content").show();
        $("#tab2").addClass("active");

        $('.edit-tech-item').click(function(event){
                event.preventDefault();
                var e = $(this);
                $('#edit-tech #tech_id').val(e.data('techinfo').id);
                $('#edit-tech #full_name').val(e.data('techinfo').full_name);
                $('#edit-tech #mobile').val((e.data('techinfo').mobile).replace('+966',''));
        });


        $('.del-tech-item').click(function(event){
                event.preventDefault();
                var e = $(this);
                $('#remove-tech #de_tech_id').val(e.data('techinfo').id);
                $('#remove-tech #del_tech_name').html(e.data('techinfo').full_name + ' ?');
        });
    });
</script>

@endpush




@endsection