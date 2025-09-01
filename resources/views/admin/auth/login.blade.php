@extends('admin.layouts.login')

@section('content')

<div class="card-content">
    <p class="card-subtitle text-center mx-2 my-1">
        <span>WELCOME</span>
    </p>

    <div class="card-body">
        @isset($url)
        <form method="POST" action='{{ url("$url/login") }}' id="form-login">
            @else
            <form method="POST" action="{{ route('login') }}" aria-adminel="{{ __('Login') }}">
                @endisset
                @csrf

                @if ($errors->any())
                <div class="alert alert-warning mb-2" role="alert">
                    <strong>Error!</strong>
                    {{$errors->first()}}
                </div>
                @endif

                <fieldset class="form-group position-relative">
                    <input id="email" type="email"
                        class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email"
                        value="{{ old('email') }}" placeholder="Email" required autofocus>
                    {{-- <div class="form-control-position">
                        <i class="ft-user"></i>
                        +966
                    </div> --}}
                    @if ($errors->has('email'))
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $errors->first('email') }}</strong>
                    </span>
                    @endif
                </fieldset>

                <fieldset class="form-group position-relative">
                    <input id="password" type="password"
                        class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" name="password" placeholder="Password"
                        required>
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
                    <a class="btn btn-link" href="{{ url('admin/password/reset') }}">
                        {{ __('Forgot Your Password?') }}
                    </a>
                    @endif
                </fieldset>

                <div class="form-group row mb-0">
                    <div class="col-md-8 offset-md-4">
                        <button type="submit" class="btn btn-primary">
                            {{ __('Login') }}
                        </button>
                    </div>
                </div>
            </form>
    </div>

</div>
@endsection