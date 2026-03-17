@extends('auth.layouts.app')

@section('content')
<style>

    .register-Sec{
        margin-top: 80px;
    }

    #reg-popup{
       display: flex;
        position: fixed;
        top: 50%;
        left: 50%;
        width: 520px;
        width: 100%;
        max-width: 600px;
        height: 250px;
        background: url(https://initialdemo.com/colourBlast/public/frontend/assets/images/backgrounds/reset.png);
        background-repeat: no-repeat;
        background-size: cover;
        z-index: 9999;
        justify-content: center;
        align-items: center;
        transform: translate(-50%, -50%);
    }
    
    .reg-popup-overlay{
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.6);
        z-index: 999;
        justify-content: center;
        align-items: center;
    }
    
    #reg-popup h1 {
        font-size: 55px;
        font-family: "Have Heart Two";
        color: white;
        letter-spacing: 0.1rem;
        line-height: normal;
        font-weight: 400;
        text-align: center;
        margin-top: -40px; 
    }

    .sl-reset-btn{
        text-align: center;
         margin-top: 35px;
    }
    
    .sl-reset-btn button {
        background-color: rgb(138, 190, 68);
        font-size: 27px;
        letter-spacing: normal;
        color: rgb(255, 255, 255);
        font-family: Fatfrank3;
        font-weight: 700;
        box-shadow: rgb(61, 89, 23) 1px 4px 0px 0px;
        padding: 10px 90px;
        border-width: 0px;
        border-style: initial;
        border-color: initial;
        border-image: initial;
        border-radius: 50px;
        transition: 0.2s;
   }
    .sl-reset-btn button:hover {
        box-shadow: rgb(138, 190, 68) 1px 2px 0px 0px;
    }
    
    .close-btn{
        position: absolute;
        top: 10px;
        right: 15px;
        font-size: 24px;
        color: white;
        background: none;
        border: none;
        cursor: pointer;
    }
</style>


<section class="register-Sec">
    <div class="container">
        <div class="sl-back">
            <div class="sl-h">
                <h1>PLEASE ENTER YOUR REGISTERED <br>
                    EMAIL ADDRESS</h1>
            </div>
            @if (session('status'))
                <div class="alert alert-success" role="alert">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf    
                <div class="sl-inputs">
                    <div class="sl-login-flex">
                        <label for="">Email Address</label>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>
                <div class="sl-reset-btn">
                     <button onclick="openPopup()">RESET</button> 
                     <!--<button type="submit">RESET</button>-->
                </div>
            </form>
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
                <div class="card-header">{{ __('Reset Password') }}</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf

                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Email Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Send Password Reset Link') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div> -->

<script>
    function openPopup() {
        document.getElementById('reg-popupOverlay').style.display = 'flex';
    }

    function closePopup() {
        document.getElementById('reg-popupOverlay').style.display = 'none';
    }

    document.getElementById('reg-popupOverlay').addEventListener('click', function(e) {
        if (e.target.id === 'reg-popupOverlay') {
            closePopup();
        }
    });
</script>

@endsection
