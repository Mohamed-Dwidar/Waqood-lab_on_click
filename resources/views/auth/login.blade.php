@extends('dent.layouts.login')

@section('content')

<div class="card-content">
    <p class="card-subtitle text-center mx-2 my-1">
        <span>WELCOME</span>
    </p>

    <div class="card-body">
        @isset($url)
        <form method="POST" action='{{ url("$url/login") }}' id="form-login" autocomplete="off">
            @else
         <form method="POST" action="{{ route('login') }}" aria-label="{{ __('Login') }}" autocomplete="off">
        @endisset
                @csrf

                @if ($errors->any())
                <div class="alert alert-warning mb-2" role="alert">
                    <strong>Error!</strong>
                    {{$errors->first()}}
                </div>
                @endif

                <fieldset class="form-group position-relative has-icon-left">
                    <input id="mobile" type="mobile" autocomplete="off"
                           class="form-control{{ $errors->has('mobile') ? ' is-invalid' : '' }}" name="mobile"
                        value="{{ old('mobile') }}" required readonly>
                    <div class="form-control-position">
                        {{-- <i class="ft-user"></i> --}}
                        +966
                    </div>
                    @if ($errors->has('mobile'))
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $errors->first('mobile') }}</strong>
                    </span>
                    @endif
                </fieldset>

                <fieldset class="form-group position-relative">
                    <input id="password" type="password" autocomplete="off"
                           class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" name="password"
                        required readonly>
                    {{-- <div class="form-control-position">
                            <i class="fa fa-key"></i>
                        </div> --}}
                    @if ($errors->has('password'))
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $errors->first('password') }}</strong>
                    </span>
                    @endif
                </fieldset>

                <fieldset class="form-group position-relative has-icon-left text-center">
                    @if (Route::has('password.request'))
                    <a class="btn btn-link" href="{{ url('dent/password/reset') }}">
                        {{ __('Forgot Your Password?') }}
                    </a>
                    @endif
                </fieldset>

                <fieldset class="form-group position-relative">
                        <button type="submit" class="btn btn-primary btn-center">
                            {{ __('Login') }}
                        </button>
                </fieldset>
            </form>

    </div>
</div>
@endsection