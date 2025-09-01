@extends('dent.layouts.choose-profile')

@section('content')

<div class="card-content">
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
    <p class="card-subtitle text-center mx-2 my-1">
        <span>CHOOSE A PROFILE</span>
    </p>

    <div class="card-body choose-profile-card">

        <form method="POST" action="{{ route('dent.order.initOrder') }}" id="chooseProfileFrm">
            @csrf
            <input type="hidden" name="profile_id" id="profileID">
        </form>

        <div class="row">
            <div class="col-md-2 hash-col">
                &nbsp;
            </div>
            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-8 profiles-list" style="height: 350px;overflow-y: scroll;">
                @foreach ($profiles as $profile)
                <div class="row one-profile" id={{$profile->id}}>
                    <div class="col-md-4 col-sm-2 col-xs-2 prof-name-char">
                        <span>
                            {{ str_limit($profile->profile_name, $limit = 1, $end = '') }}
                        </span>
                    </div>
                    <div class="col-md-8 col-sm-8 col-xs-8 prof-name">
                        {{$profile->profile_name}}
                    </div>
                </div>
                @endforeach
            </div>
            <div class="col-md-2hash-col">
                &nbsp;
            </div>
        </div>
    </div>
</div>
@push('scripts')
<script>
    $(document).ready(function () {
        $(".one-profile").click(function (e) {
            var profile_id = this.id;
            $('#profileID').val(profile_id);
            $('#chooseProfileFrm').submit();
            return false;
        });
    });
</script>
@endpush
@endsection