@extends('parent.layouts.app')

@section('content')
<style>
/* form */
.map-form {
  margin: 0 auto;
  max-width: 40.2rem;
  width: 100%;
  position: relative;
  margin-top: 35px;
}

.map-form input {
  width: 100%;
  background-color: #10a7d8;
  border-radius: 40px;
  padding: 15px 160px 15px 70px;
  box-sizing: border-box;
  border: 1px solid #10a7d8;
  font-size: 1.6rem;
  line-height: 1.3;
  color: #fff;
  outline: 0;
  font-family: "Open Sans", sans-serif;
  font-optical-sizing: auto;
  font-weight: 700;
  font-style: normal;
}

.map-form input::placeholder {
  color: #fff;
  font-family: "Open Sans", sans-serif;
  font-weight: 400;
  font-size: 21px;
}

.map-form span {
  position: absolute;
  top: 30%;
  left: 5%;
}

.map-form button {
  position: absolute;
  top: 15%;
  right: 2%;
  max-width: 100%;
  cursor: pointer;
  outline: 0;
  font-weight: 700;
  letter-spacing: 1.5px;
  border: 1px solid #fff;
  border-radius: 40px;
  box-sizing: border-box;
  text-align: center;
  background-color: #ffffff;
  font-size: 20px;
  text-transform: uppercase;
  color: #e5178a;
  padding: 10px 25px;
  padding: 7px 30px;
  transition: all 0.5s ease;
  font-family: Fatfrank3;
}

.need-help a {
  text-decoration: none;
  width: 300px;
  height: 63px;
  border: 2px solid #f32085;
  border-radius: 121px 121px 121px 121px;
  background-color: #f32085;
  font-family: "Open Sans", sans-serif;
  font-optical-sizing: auto;
  font-weight: 700;
  font-style: normal;
  font-size: 28px;
  color: #fff;
  display: flex !important;
  justify-content: center;
  align-items: center;
  margin: 0 auto;
  margin-top: 45px;
  box-shadow: 0px 3px 0px 1px #b40056;
}

.need-help:hover a {
  box-shadow: 0px 3px 0px 1px #f32085;
}

#myUL li{
    display: flex;
    justify-content: center;
    align-items: center;    
}

#myUL li a{
    margin-top: 0px;
    background-color: #08526a !important;
    padding: 5px 10px !important;
    font-size: 16px !important;
    color: #fff !important;
    width: 90%;  
}

#myUL li a:hover{
    background-color: #10a7d8 !important;
}

.map-form {
  position: relative;
}

#myUL {
  position: absolute;
  top: 100%;
  left: 0;
  right: 0;
  max-height: 200px;
  overflow-y: auto;
  z-index: 1000;
  list-style: none;
  padding: 0;
  margin: 0;
  display: none;
}
</style>

<section class="header-bottom hb-cor"></section>

<div class="container">
    <div class="cor-top">
        <div class="cor-top-logo">
            <img src="{{ $school->school_logo }}" alt="">
        </div>
        <div class="top-heading top-cop text-center">
            <h1>FIND A PROFILE AND DONATE </h1>
        </div>
        <div class="top-p text-center">
            <p>Donations are made to the organisation through particippant fundraising pages. Search for
                a participant’s profile by typing their profile name into the search bar.</p>
        </div>
        <form action="{{ route('state_search')}}" class="map-form cor-map" method="POST">
            @csrf
            <span>

                <svg width="25" height="25" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">

                    <path d="M16.0161 13.8129H15.0615L14.7231 13.4867C15.4783 12.6094 16.0302 11.576 16.3394 10.4606C16.6485 9.34507 16.7073 8.17504 16.5115 7.03419C15.9436 3.67502 13.1402 0.992521 9.7569 0.581688C8.56743 0.431209 7.35931 0.554828 6.22497 0.943087C5.09063 1.33135 4.06014 1.97395 3.21236 2.82173C2.36458 3.66952 1.72197 4.7 1.33371 5.83434C0.945453 6.96868 0.821834 8.17681 0.972313 9.36627C1.38315 12.7496 4.06565 15.5529 7.42481 16.1209C8.56566 16.3167 9.73569 16.2579 10.8512 15.9487C11.9667 15.6396 13 15.0877 13.8773 14.3325L14.2036 14.6709V15.6254L19.339 20.7609C19.8344 21.2563 20.644 21.2563 21.1394 20.7609C21.6348 20.2654 21.6348 19.4559 21.1394 18.9604L16.0161 13.8129ZM8.76606 13.8129C5.75731 13.8129 3.32856 11.3842 3.32856 8.37544C3.32856 5.36669 5.75731 2.93794 8.76606 2.93794C11.7748 2.93794 14.2036 5.36669 14.2036 8.37544C14.2036 11.3842 11.7748 13.8129 8.76606 13.8129Z" fill="white" />

                </svg>

            </span>

            <input type="text" id="myInput" name="keyword" value="{{ $keyword ?? '' }}" placeholder="Search for your organisation here...">
            <input type="hidden" name="school_state" value="{{ isset($state) ? $state : '' }}">
            <button type="submit">SEARCH</button>


            <ul id="myUL">
                @if($school_childs)
                @foreach($school_childs as $child)
                <li>
                    <img src="{{ $child->avatar }}" alt="{{ $child->first_name }}" style="height: 30px; width: 30px; border-radius: 50%;">
                    <a href="{{ url('/profile/?'.$school->campaign_name.'/'.$child->child_profile_url)}}">{{ $child->first_name }} {{ $child->last_name }}</a>
                </li>
                @endforeach
                @endif
            </ul>

        </form>
    </div>
</div>


<section class="corporate-page">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="corSP-sec">
                    <div class="corSP-h">
                        <h1>CORPORATE SPONSORSHIP</h1>
                    </div>
                    <div class="corSP-p">
                        <p>If you are a corporate sponsor looking to donate directly to the organisation and not through a participant, please visit the organisation’s sponsor page.
                        </p>
                    </div>
                    <div class="corSP-btn">
                        <a href="{{ url('/sponsor/?id='.base64_encode($school->id))}}"><button>SPONSOR PAGE</button></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="troBLUE-sec">
                    <div class="troBLUE-h">
                        <h1>TROUBLE USING <br>
                            OR ACCESSING OUR SITE?</h1>
                    </div>
                    <div class="troBLUE-p">
                        <p>• We recommend using Chrome, Firefox or Safari as your browser. If using other browsers, results may be unpredictable.<br>
                            • Try clearing your browsing history (data/cache) and restarting your computer or device.<br>
                            • You may need to allow pop-ups in your browser settings.<br>
                            • If you need further assistance, please lodge a support request and our team will reach out to assist you.
                        </p>
                    </div>
                    <div class="troBLUE-btn">
                        <a href="{{ url('user-enquiry')}}"><button>USER SUPPORT</button></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="will_help-sec">
                    <img src="{{ asset('frontend/assets/images/help-us.png')}}" alt="">
                </div>
            </div>
        </div>
    </div>
</section>

<script>
$(document).ready(function () {

    // input pe click
    $('#myInput').on('focus click', function () {
        $('#myUL').show();
    });

    // search filter
    $('#myInput').on('keyup', function () {
        let value = $(this).val().toLowerCase();

        $('#myUL li').filter(function () {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });

    // bahar click → hide
    $(document).on('click', function (e) {
        if (!$(e.target).closest('#myInput, #myUL').length) {
            $('#myUL').hide();
        }
    });

});
</script>

@endsection
