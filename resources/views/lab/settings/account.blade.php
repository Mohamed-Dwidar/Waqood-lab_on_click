@extends('lab.settings.settings_frame')

@section('setting')

<div id="tab1_content">
    <section class="flexbox-container account-container">
        <div class="col-12 d-flex">
            <div class="col-lg-8 col-md-8 col-sm-12">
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
                <div class="">
                    <form class="form-account" method="POST" action='{{ route("lab.settings.updateAccount") }}'
                        enctype="multipart/form-data">
                        @csrf
                        <div class="card-header border-0 text-center" style="margin-left: -55px;">
                            <h5 class="card-title mt-1">Logo Name</h5>
                            <span class="fileinput-button">
                                <span>
                                    <a href="" class="brand-company">
                                        <div class="inner-brand">
                                            <div class="img-company" @if($user->lab->logo !=
                                                null)style="background-image:
                                                url({{asset('/uploads/labs/'.$user->lab->id.'/'.$user->lab->logo)}});"@endif>
                                            </div>
                                            <span>Edit</span>
                                        </div>
                                    </a>
                                </span>
                                <input type="file" name="logo" multiple="" id="acc_logo">
                            </span>
                        </div>

                        <div class="card-content">
                            <div class="card-body">
                                <div class="form-body">
                                    <div class="row">
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="lab-name">Lab Name </label>
                                            </div>
                                        </div>
                                        <div class="col-md-10">
                                            <div class="form-group">
                                                <input type="text" class="form-control" id="lab-name" name="name"
                                                    value="{{$user->lab->name}}" placeholder="">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="fname">First Name</label>
                                            </div>
                                        </div>
                                        <div class="col-md-10">
                                            <div class="form-group">
                                                <input type="text" class="form-control" name="first_name" id="fname"
                                                    value="{{$user->lab->first_name}}" placeholder="">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="lname">Last Name</label>
                                            </div>
                                        </div>
                                        <div class="col-md-10">
                                            <div class="form-group">
                                                <input type="text" class="form-control" name="last_name" id="lname"
                                                    value="{{$user->lab->last_name}}" placeholder="">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="uname">User Name</label>
                                            </div>
                                        </div>
                                        <div class="col-md-10">
                                            <div class="form-group">
                                                <input type="text" class="form-control" name="username" id="uname"
                                                    value="{{$user->username}}" placeholder="">
                                            </div>
                                        </div>
                                        <div class="col-md-2 old-email">
                                            <div class="form-group">
                                                <label for="email">Email</label>
                                            </div>
                                        </div>
                                        <div class="col-md-10 old-email">
                                            <div class="form-group">
                                                <input type="email" class="form-control" id="email"
                                                    value="{{$user->email}}" readonly>
                                                <p class="text-right help">
                                                    <small class="text-muted edit-email">Change</small>
                                                </p>
                                            </div>
                                        </div>

                                        <div class="row hide change-old-email">
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label for="old-email">Old Email</label>
                                                </div>
                                            </div>
                                            <div class="col-md-10">
                                                <div class="form-group">
                                                    <input type="email" class="form-control chng-eml" id="old-email"
                                                        name="old_email" value="{{$user->email}}" readonly>
                                                </div>
                                            </div>


                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label for="new-email">New Email</label>
                                                </div>
                                            </div>
                                            <div class="col-md-10">
                                                <div class="form-group">
                                                    <input type="email" class="form-control chng-eml" id="new-email"
                                                        name="email">
                                                    <p class="text-right help">
                                                        <small class="text-muted btn-cancel-email">Cancel</small>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-md-2 old-pass">
                                            <div class="form-group">
                                                <label for="password">Password</label>
                                            </div>
                                        </div>
                                        <div class="col-md-10 old-pass">
                                            <div class="form-group">
                                                <input type="password" class="form-control" id="password"
                                                    value="********" readonly>
                                                <p class="text-right help">
                                                    <small class="text-muted edit-pass">Change</small>
                                                </p>
                                            </div>
                                        </div>



                                        <div class="row hide change-old-pass">
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label for="old-pass">Old Password</label>
                                                </div>
                                            </div>
                                            <div class="col-md-10">
                                                <div class="form-group">
                                                    <input type="text" class="form-control chng-pass"
                                                        name="old_password" id="old-pass">
                                                </div>
                                            </div>


                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label for="new-pass">New Password</label>
                                                </div>
                                            </div>
                                            <div class="col-md-10">
                                                <div class="form-group">
                                                    <input type="text" class="form-control chng-pass" id="new-pass"
                                                        name="password">
                                                    <p class="text-right help">
                                                        <small class="text-muted btn-cancel-pass">Cancel</small>
                                                    </p>
                                                </div>
                                            </div>


                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label for="confirm-pass">Confirm Password</label>
                                                </div>
                                            </div>
                                            <div class="col-md-10">
                                                <div class="form-group">
                                                    <input type="text" class="form-control chng-pass" id="confirm-pass"
                                                        name="password_confirmation">
                                                    <p class="text-right help">
                                                        <small class="text-muted btn-cancel-pass">Cancel</small>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>





                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="phone">Phone N.</label>
                                            </div>
                                        </div>
                                        <div class="col-md-10">
                                            <div class="form-group">
                                                <input type="text" class="form-control" id="phone"
                                                    value="{{$user->mobile}}" readonly>
                                                <p class="text-right help"><small class="text-muted edit-phone"
                                                        data-toggle="modal" data-target="#edit-phone">Edit</small>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-9 save-change-btn">
                                    <button type="submit" class="btn btn-secondary">Save</button>
                                    <button type="submit" class="btn btn-white btn-cancel-phone">Cancel</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>



@push('scripts')
<script>
    $(document).ready(function () {
        $("#tab1_content").show();
        $("#tab1").addClass("active");

        $(".edit-email").click(function(){
            $("#old-email").val($("#email").val());
        });
        $(".btn-cancel-email").click(function(){
            $(".chng-eml").val("");
        });

        $(".edit-pass, .btn-cancel-pass").click(function(){
            $(".chng-pass").val("");
        });

        $(".code-type").hide();
        $("#code-loading").hide();
        $("#code-success").hide();
        var mobNu = 0;
        $("#edit-phone .send-code").click(function(){
            $("#mob-not-valid").hide();
            mobNu = $("#edit-phone #phone").val();
            if(mobNu == '') return false;

            //check the mobile number if available
            $("#code-loading").show();
            $("#mob-not-valid").hide();
            $("#edit-phone #phone").hide();
            $("#edit-phone .send-code").hide();

            if(this.id == 'resend-code'){
                $("#code-not-valid").hide();
                $("#edit-phone .code-type").hide();        
            }

            $.ajax({
                type:'POST',
                url:'{{url("lab/settings/account/sendVCode")}}',
                data:{
                    'mobNu':mobNu,
                    '_token':'<?php echo csrf_token() ?>'
                },
                success:function(res){
                    var obj_res = JSON.parse(res);
                    // alert(obj_res.success);
                    // return false;
                    if(obj_res.success == "true"){
                        $("#code-loading").hide();
                        
                        $(".mob-type").hide();
                        $(".code-type").show();
                        $("#resend-code").show();
                    }else{
                        $("#code-loading").hide();

                        $("#mob-not-valid").show();
                        $("#edit-phone #phone").show();
                        $("#edit-phone .send-code").show();
                        if(obj_res.errorCode == 400 ){
                            $("#mob-not-valid").html(obj_res.message); 
                        }else{
                            $("#mob-not-valid").html('Code not sent');
                        }
                    }
                },
                error: function(data){
                    var errors = data.responseJSON;
                    console.log(errors);
                }
            });

            return false;
        });

        $("#edit-phone #verfiy-code").click(function(){
            $("#code-not-valid").hide();
            var vCode = $("#edit-phone #vcode").val();
            if(vCode == '') return false;

            //check the mobile number if available
            $("#code-loading").show();
            $("#code-not-valid").hide();
            $("#edit-phone #vcode").hide();
            $("#edit-phone .code-type").hide();        
            $("#edit-phone #verfiy-code").hide();
            
            $.ajax({
                type:'POST',
                url:'{{url("lab/settings/account/verifyNumber")}}',
                data:{
                    'mobNu':mobNu,
                    'vCode':vCode,
                    '_token':'<?php echo csrf_token() ?>'
                },
                success:function(res){
                    var obj_res = JSON.parse(res);
                    // alert(obj_res.success);
                    // return false;
                    if(obj_res.success == "true"){
                        //Update Mobile
                        $.ajax({
                            type:'POST',
                            url:'{{url("lab/settings/account/updateMobileNumber")}}',
                            data:{
                                'mobNu':mobNu,
                                '_token':'<?php echo csrf_token() ?>'
                            },
                            success:function(res){
                                // alert(res.success);
                                if(res.success == "true"){                                
                                    $("#code-loading").hide();                            
                                    $(".code-type").hide();
                                    $("#code-success").show();
                                    setTimeout(function(){
                                        $('#edit-phone').modal('hide');
                                        $('#phone').val(mobNu);
                                    }, 1000);
                                }else{
                                    //alert('false');
                                    $("#code-loading").hide();
                                    $("#code-not-valid").show();
                                    $("#code-not-valid").html('Mobile not updated'); 
                                    $("#edit-phone .code-type").show();
                                    $("#edit-phone #vcode").show();
                                    $("#edit-phone #verfiy-code").show();
                                }
                            },
                            error: function(data){
                                var errors = data.responseJSON;
                                console.log(errors);
                            }
                        });
                        /////////////
                        
                    }else{
                        //alert('false');
                        $("#code-loading").hide();

                        $("#code-not-valid").show();
                        $("#code-not-valid").html('Code not true'); 
                        $("#edit-phone .code-type").show();
                        $("#edit-phone #vcode").show();
                        $("#edit-phone #verfiy-code").show();
                    }
                },
                error: function(data){
                    var errors = data.responseJSON;
                    console.log(errors);
                }
            });

            return false;
        });
    });
</script>
@endpush


@endsection