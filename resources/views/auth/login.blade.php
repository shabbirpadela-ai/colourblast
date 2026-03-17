@extends('auth.layouts.app')

@section('content')
<style>
    .login-Sec {
        margin-top: 50px;
    }
    .invalid-feedback strong {
        font-weight: bolder;
        color: #fff;
        background: #1f1f1f;
        padding: 3px 8px;
        width: 100%;
        display: block;
    }
    .invalid-feedback strong span {
        color: #ff0000;
    }
</style>

<section class="login-Sec">
    <div class="container">
        <div class="sl-back">
            <div class="sl-h">
                <h1>LOG IN TO YOUR ACCOUNT</h1>
            </div>
            <form method="POST" action="{{ route('login') }}" class="pt-3">
            @csrf
                <div class="sl-inputs">
                    <div class="sl-login-flex">
                        <label for="">Email Address</label>
                        <input id="email" type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                        @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong><span>Error: </span>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                    <div class="sl-login-flex">
                        <label for="">Password</label>
                        <input id="password" type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
                        @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong><span>Error: </span>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                    <div class="forget-pass">
                        @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}">
                            FORGOT PASSWORD?
                        </a>
                        @endif 
                    </div>
                </div>
                <div class="sl-login-btn">
                    <button type="submit">LOGIN</button>
                </div>
            </form>
        </div>

        <div class="yel-text">
            <h1>Haven’t registered yet?</h1>
            <div class="yel-btn">
                <a href="{{ url('/findmyschoolorclub')}}">REGISTER NOW</a>
            </div>
        </div>
    </div>
</section>

<section class="trouble-sec dash-login">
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
            <a href="{{ url('/user-enquiry')}}">USER SUPPORT</a>
        </div>
    </div>
</section>

@endsection