@extends('admin.settings.settings_frame')

@section('setting')
<div id="tab2_content" style="display: block;">
    <div class="row tech-container">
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
        </div>
        <div class="col-6">
            <h2>Admins List</h2>
            <div class="vertical-scroll scroll-example height-600">
                @if(!empty($admins))
                @foreach ($admins as $admin)
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{$admin->full_name}}</h4>
                        <p class="sub-title">
                            @if($admin->type == 'super')
                            {{'Super Admin'}}
                            @elseif($admin->type == 'acc')
                            {{'Accounting admin'}}
                            @elseif($admin->type == 'cr')
                            {{'Customer Relationship admin'}}
                            @endif
                        </p>
                        <a class="heading-elements-toggle">
                            <i class="fa fa-ellipsis-v font-medium-3"></i></a>
                        <div class="heading-elements">
                            <ul class="list-inline mb-0">
                                <li class="dropdown nav-item">
                                    <a class="nav-link nav-link-label" href="#" data-toggle="dropdown">
                                        <img src="{{asset('app-assets/images/icons/noun_more.png')}}">
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-right" id="">
                                        <li>
                                            <a class="edit-tech-item" data-toggle="modal" data-target="#edit-tech"
                                                data-admininfo="{{json_encode($admin)}}">Edit</a>
                                        </li>
                                        <li>
                                            <a class="del-tech-item" data-toggle="modal" data-target="#remove-tech"
                                                data-admininfo="{{json_encode($admin)}}">Remove</a>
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
        <div class="col-6">
            <h2>Add new Admin</h2>
            <div class="card text-center card-show">
                <div class="card-content">
                    <div class="card-body">
                        <div class="form-group">
                            <a class="icon-add-admin">
                                <img src="{{asset('app-assets/images/icons/noun_Plus_669265.svg')}}">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card add-tech hide card-add-admin">
                <div class="card-block">
                    <div class="card-body">
                        <form method="POST" action='{{ route("admin.settings.addAdmin") }}'>
                            @csrf
                            <div class="row">
                                <div class="col-3">
                                    <label for="first_name">First Name</label>
                                </div>
                                <div class="col-9 mb-1">
                                    <fieldset class="form-group">
                                        <input type="text" class="form-control" id="first_name" name="first_name"
                                            value="{{old('first_name')}}">
                                    </fieldset>

                                </div>
                                <div class="col-3">
                                    <label for="last_name">Last Name</label>
                                </div>
                                <div class="col-9 mb-1">
                                    <fieldset class="form-group">
                                        <input type="text" class="form-control" id="last_name" name="last_name"
                                            value="{{old('last_name')}}">
                                    </fieldset>

                                </div>
                                <div class="col-3">
                                    <label for="email">Email</label>
                                </div>
                                <div class="col-9 mb-1">
                                    <fieldset class="form-group">
                                        <input type="email" class="form-control" id="email" name="email"
                                            value="{{old('email')}}">
                                        <!-- <p class="text-left"><small class="text-muted">error</small></p> -->
                                    </fieldset>
                                </div>

                                <div class="col-3">
                                    <label for="phone">Phone N.</label>
                                </div>
                                <div class="col-9">
                                    <fieldset class="form-group">
                                        <input type="text" class="form-control" id="mobile" name="mobile"
                                            value="<?php echo str_replace('+966','',old('mobile')); ?>"
                                            style="padding-left: 30px;padding-top: 21px;font-size: 13px;">
                                        <div class="form-control-position" style="left: 9px;font-size: 13px;top: -1px;">
                                            +966</div>
                                    </fieldset>
                                </div>

                                <div class="col-3">
                                    <label for="permission">Profile Permissions</label>
                                </div>
                                <div class="col-9">
                                    <div class="row">
                                        <div class="col-4 d-flex">
                                            <input class="styled-checkbox" id="styled-checkbox-1" type="radio"
                                                value="super" name="type" @if(old('type')=='super' ) checked @endif>
                                            <label for="styled-checkbox-1"></label>
                                            <label class="text-small" for="styled-checkbox-1">Super admin</label>
                                        </div>
                                        <div class="col-4 d-flex">
                                            <input class="styled-checkbox" id="styled-checkbox-2" type="radio"
                                                value="acc" name="type" @if(old('type')=='acc' ) checked @endif>
                                            <label for="styled-checkbox-2"></label>
                                            <label class="text-small" for="styled-checkbox-2">Accounting admin</label>
                                        </div>
                                        <div class="col-4 d-flex">
                                            <input class="styled-checkbox" id="styled-checkbox-3" type="radio"
                                                value="cr" name="type" value="{{old('type')}}" @if(old('type')=='cr' )
                                                checked @endif>
                                            <label for="styled-checkbox-3"></label>
                                            <label class="text-small" for="styled-checkbox-3">Customer Relationship
                                                admin</label>
                                        </div>

                                    </div>

                                </div>
                                <div class="col-12 mt-2">
                                    <button type="submit" class="btn btn-secondary btn-block btn-add-tech">
                                        Add Admin
                                    </button>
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
        $("#tab2_content").show();
        $("#tab2").addClass("active");

        $('.edit-tech-item').click(function(event){
            event.preventDefault();
            var e = $(this);
            $('#edit-tech #admin_id').val(e.data('admininfo').id);
            $('#edit-tech #first_name').val(e.data('admininfo').first_name);
            $('#edit-tech #last_name').val(e.data('admininfo').last_name);
            $('#edit-tech #email').val(e.data('admininfo').email);
            $('#edit-tech #mobile').val((e.data('admininfo').mobile).replace('+966',''));
            if(e.data('admininfo').type == 'super'){
                $("#edit-tech #styled-checkbox-e-super").attr('checked', true);
            }else if(e.data('admininfo').type == 'acc'){
                $("#edit-tech #styled-checkbox-e-acc").attr('checked', true);
            }else if(e.data('admininfo').type == 'cr'){
                $("#edit-tech #styled-checkbox-e-cr").attr('checked', true);
            }  
        });

        $('.del-tech-item').click(function(event){
            event.preventDefault();
            var e = $(this);
            $('#remove-tech #de_tech_id').val(e.data('admininfo').id);
            $('#remove-tech #del_tech_name').html(e.data('admininfo').full_name + ' ?');
        });
        
    });
</script>

@endpush




@endsection