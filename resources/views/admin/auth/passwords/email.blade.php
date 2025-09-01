@extends('admin.layouts.login')

@section('content')

<div class="card-content">
    <p class="card-subtitle text-center mx-2 my-1">
        <span>RESET PASSWORD</span>
    </p>

    <div class="card-body">
        <p class="card-subtitle  text-muted text-center font-small-3 mx-2">
            <span>Type your email to Reset Password</span>
        </p>
        {{-- <form method="POST" action="{{ route('password.update') }}"> --}}
        {{-- <form method="POST" action="{{ route('password.email') }}"> --}}
                <form method="POST" action="{{ url('admin/password/email') }}">
                    @csrf

            @if (session('status'))
            <div class="alert alert-warning mb-2" role="alert">
                {{ session('status') }}
            </div>
            @endif

            <fieldset class="form-group position-relative">
                <input id="email" type="email" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}"
                    name="email" placeholder="Email" value="{{ old('email') }}" required autofocus>

                @error('email')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror
            </fieldset>

            <div class="form-group row mb-0">
                <div class="col-md-8 offset-md-3">
                    <a href="{{ url('admin/login') }}" class="btn btn-default">
                        {{ __('Back') }}
                    </a>
                    {{-- </div>
                        <div class="col-md-3 offset-md-3 text-center"> --}}
                    <button type="submit" class="btn btn-primary ">
                        {{ __('Next') }}
                    </button>
                </div>
            </div>
        </form>
    </div>

</div>
@endsection