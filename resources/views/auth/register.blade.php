@extends('auth.layouts.app')

@section('content')

<section class="register-Sec">
    <div class="container">
        <div class="sl-back">
            <div class="sl-h">
                <h1>PLEASE ENTER YOUR REGISTERED <br>
                    EMAIL ADDRESS</h1>
            </div>
            <div class="sl-inputs">
                <div class="sl-login-flex">
                    <label for="">Email Address</label>
                    <input type="text">
                </div>
            </div>
            <div class="sl-reset-btn">
                <button onclick="openPopup()">RESET</button>
            </div>
        </div>
    </div>
    <div class="reg-popup-overlay" id="reg-popupOverlay">
        <div id="reg-popup">
            <button class="close-btn" onclick="closePopup()">×</button>
            <h1>Please check your registered email <br> address for instruction to reset your <br> password</h1>
        </div>
    </div>
</section>

<section class="trouble-sec dash-reg">
    <div class="container">
        <div class="tr-h">
            <h1>trouble using or <br>
                accessing our site?
            </h1>
        </div>
        <div class="tr-p">
            <p>• We recommend using Chrome, Firefox or Safari as your browser. If using other browsers, results may be unpredictable.
            </p>
            <p>• Try clearing your browsing history (data/cache) and restarting your computer or device.</p>
            <p>• You may need to allow pop-ups in your browser settings.
            </p>
            <p>• If you need further assistance, please lodge a support request and our team will reach out to assist you.
            </p>
        </div>
        <div class="tr-btn">
            <button>USE SUPPORT</button>
        </div>
    </div>
</section>

<!-- <div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Register') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="row mb-3">
                            <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('Name') }}</label>

                            <div class="col-md-6">
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Email Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('Password') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password-confirm" class="col-md-4 col-form-label text-md-end">{{ __('Confirm Password') }}</label>

                            <div class="col-md-6">
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Register') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div> -->
@endsection
