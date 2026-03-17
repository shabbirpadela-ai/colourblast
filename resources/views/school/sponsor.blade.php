@extends('school.layouts.app')

@section('content')

<style>
.header-bottom {
  padding-bottom: 350px;
  background: url(https://initialdemo.com/colourBlast/public/frontend/assets/images/banners/headL.png) no-repeat, url(https://initialdemo.com/colourBlast/public/frontend/assets/images/banners/headR.png) no-repeat;
  background-size: 51%;
  background-position: left top, right top;
  position: relative;
  z-index: 1;
  top: -25px;
}

.suh-yellow_panel { 
  background-size: 96% 100%;
  width: 100%;
  padding: 0px 0 35px;
}

.price-circle {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 20px;
  margin: 50px 0;
}

.price-circle span, .price-circle a span, .price-circle a {
  color: #fff;
  background-color: #634583;
  padding: 20px 0px;
  border-radius: 50px;
  width: 70px;
  height: 70px;
  text-align: center;
  font-family: Jelle;
  text-decoration: none;
}

.others {
  display: flex;
  justify-content: center;
  text-align: center;
  margin-top: 30px;
  margin: 50px 0;
}

.others span {
  background-color: #8abe44;
  border-radius: 50px;
  color: #fff;
  padding: 15px 15px;
  width: 450px;
  display: block;
}

.blue-btn {
  text-align: center;
  margin-top: 40px;
}

.blue-btn button {
  position: relative;
  text-decoration: none;
  display: inline-block;
  vertical-align: middle;
  border-radius: 121px 121px 121px 121px;
  box-shadow: 0 2px 1px 1px #0183a7;
  background: #03aad6;
  color: #fff !important;
  padding: 8px 40px;
  font-family: "Open Sans", sans-serif;
  font-optical-sizing: auto;
  font-size: 23px;
  font-weight: 800;
  letter-spacing: 0;
  transition: 0.2s;
  border: 0;
}

.blue-btn button:hover {
  box-shadow: 0 2px 1px 1px #03aad6;
}

.ed-field {
  width: 100%;
}

.ed-field input {
  margin: 10px 0;
  background: #e82c94;
  padding: 15px 20px !important;
  border-radius: 50px;
  border: 1px solid;
  font-size: 15px;
  width: 100%;
  font-family: Montserrat;
  font-weight: 500;
  color: #fff;
  font-size: 14px;
}

.ed-blue input {
  margin: 4px 0px;
  background: #004d67;
  padding: 10px 30px !important;
  border-radius: 50px;
  border: 1px solid;
  text-transform: capitalize;
  font-size: 15px;
  width: 100%;
  font-family: Montserrat;
  font-weight: 500;
  color: #fff;
  font-size: 14px;
}

.ed-blue input::placeholder{
    color: #ffffffa6
}

.ed-flex{
    width: 80%;
    margin: 0px 0;
}

.fundraising_closes_times .timer_mz .timer .circle .count {
    top: 20px;
    left: 10px;
    right: 20px;
    font-size: 18px;
    line-height: 21px;
}

.fundraising_closes_times .timer_mz .timer .circle svg {
    width: 80px;
    height: 80px;
}

.circle svg circle {
    /*cx: 45;*/
    /*cy: 45;*/
    /*r: 42;*/
    cx: 40;
    cy: 38;
    r: 38;
}

.sp-bar div {
    height: 25px;
}

.ed-field.ed-blue.ed-first {
    position: relative;
    left: 40px;
}

.ed-field.ed-blue.ed-second {
    width: 80%;
    position: relative;
    left: 40px;
}

.keep-donation{
    text-align: center;
    margin: 20px 0 0;
    color: #fff;
    font-weight: 600;
    font-size: 17px;
}

.blue-btn {
    margin-top: 10px;
}

input#anonymous {
    height: 15px;
    width: 15px;
    position: relative;
    top: 1px;
}

.ed-third{
    position: relative;
    left: 40px;
}

.total-payment{
    text-align: center;
    margin: 20px 0 0;
    color: #fff;
    font-weight: 600;
    font-size: 17px;
}

.total-payment2{
    text-align: center;
    margin: 5px 0 0;
    color: #fff;
    font-weight: 600;
    font-size: 17px;
}

input#tax_terms{
    height: 15px;
    width: 15px;
    position: relative;
    top: 2px;
}
</style>
<section class="organisation-top sc-sponsor">
    <div class="container">
        <div class="sponsor-main-logo">
            <img src="{{ $school->school_logo }}" alt="">
        </div>
        <div class="sp-new-h">
            <h1>{{ $event->event_name }}</h1>
        </div>
        <div class="sp-new-p">
            <p>
                Funds raised through our Colour Blast event will go directly towards supporting initiatives and resources 
                that enhance student learning and wellbeing at East Woodland.
                <br>
                The money raised will help to fund improvements and opportunities across the school, including learning resources, 
                student programs, and facilities that benefit all students. These initiatives support a positive school environment 
                and help create engaging, meaningful experiences both inside and outside the classroom.
            </p>
        </div>
    </div>
</section>

<main class="main-blue">
    <section class="sponsorBlue-sec">
        <div class="container">
            <div class="row">
                <div class="col-lg-7">
                    <div class="sponsor-pink">
                        <div class="big-pink">
                            <div class="sp-topThree">
                                <!--<div class="sptImg">-->
                                <!--    <img src="{{ asset('frontend/assets/images/sponsor.png')}}" alt="">-->
                                <!--</div>-->
                                <div class="spCenter">
                                    <h2>Sponsors Page
                                    </h2>
                                    <!--<h5>We are fundraising to acquire additional resources for the kindergarten, enhance the outdoor plant boxes, and purchase more sports equipment.-->
                                    <!--</h5>-->
                                </div>
                                <div class="spCenter-h1">
                                    <h1>{{ $event->event_name }}</h1>
                                </div>
                                <!--<div class="sp-last">-->
                                <!--    <h4>Fundraising Money For</h4>-->
                                <!--    <h3>{{ $event->event_name ?? '' }}</h3>-->
                                <!--    <h4>School Main Page</h4>-->
                                <!--    <button>PAGE</button>-->
                                <!--</div>-->
                            </div>
                            <div class="sp-barAndimg">
                                <div class="sp-img-before">
                                    <img src="{{ $school->school_logo }}" alt="img">
                                </div>
                                <div class="sponsor-bar">
                                    <div class="bar-top">
                                    <div class="bt-data">
                                        <span>Funds Raised
                                        </span>
                                        <span>${{ $school_donation->funds_raised ?? "" }}
                                        </span>
                                    </div>
                                    <div class="bt-data">
                                        <span>GOAL
                                        </span>
                                        <span>${{ number_format($event->fundraising_goal ?? 0, 2) }}
                                        </span>
                                    </div>
                                    </div>
                                        <div class="sp-bar">
                                        <div class="progress">
                                            <div class="progress-bar" style="width: {{ $event->fundraising_goal > 0 ? ($school_donation->funds_raised * 100) / $event->fundraising_goal :  $school_donation->funds_raised }}%; background-color:#000" role="progressbar" aria-valuenow="{{ $school_donation->funds_raised ?? '' }}" aria-valuemin="0" aria-valuemax="{{ $event->fundraising_goal ?? '' }}"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="sp-img-after">
                                    <img src="{{ asset('frontend/assets/images/star-img.png')}}" alt="img">
                                </div>
                            </div>
                            <div class="sp-pinkDown">
                                <div class="sp-dateSocial sp-fundraise">
                                    <!--<div class="fundraising_closes_times suh-fundraising_closes_times">-->
                                    <!--    <div class="timer_mz">-->
                                    <!--            <div class="timer">-->
                                    <!--                <div class="circle">-->

                                    <!--    <svg>-->

                                    <!--        <circle cx="40" cy="40" r="40" class="progress-ring days-ring" />-->

                                    <!--        <circle cx="40" cy="40" r="40" id="days-circle" class="circle-element"></circle>-->

                                    <!--    </svg>-->

                                    <!--    <div class="count"><span id="days"></span><br> Days</div>-->

                                    <!--</div>-->
                                    <!--                <div class="circle">-->

                                    <!--    <svg>-->

                                    <!--        <circle cx="40" cy="40" r="40" class="progress-ring hours-ring" />-->

                                    <!--        <circle cx="40" cy="40" r="40" id="hours-circle" class="circle-element"></circle>-->

                                    <!--    </svg>-->

                                    <!--    <div class="count"><span id="hours"></span><br> Hrs</div>-->

                                    <!--</div>-->
                                    <!--                <div class="circle">-->

                                    <!--    <svg>-->

                                    <!--        <circle cx="40" cy="40" r="40" class="progress-ring minutes-ring" />-->

                                    <!--        <circle cx="40" cy="40" r="40" id="minutes-circle" class="circle-element"></circle>-->

                                    <!--    </svg>-->

                                    <!--    <div class="count"><span id="minutes"></span><br> Min</div>-->

                                    <!--</div>-->
                                    <!--                <div class="circle">-->

                                    <!--    <svg>-->

                                    <!--        <circle cx="40" cy="40" r="40" class="progress-ring seconds-ring" />-->

                                    <!--        <circle cx="40" cy="40" r="40" id="seconds-circle" class="circle-element"></circle>-->

                                    <!--    </svg>-->

                                    <!--    <div class="count"><span id="seconds"></span><br> Sec</div>-->

                                    <!--</div>-->
                                    <!--            </div>-->
                                    <!--        </div>-->
                                    <!--    </div>-->
                            
                                       <div class="fund-clo-time">
                                            @if($event->fundraising_end_date <= \Carbon\Carbon::today()->toDateString())
                                                <h3 class="">FUNDRAISING CLOSED</h3>
                                                <h3 class="">{{ \Carbon\Carbon::parse($school->fundraising_end_date)->format('F j, Y') }}</h3>
                                            @else
                
                                            <div class="fundraising_closes_times suh-fundraising_closes_times">
                                            <div class="timer_mz">
                                                <div class="timer">
                                                    <div class="circle">
                                                        <div class="count"><span id="days"></span> <span>Days</span></div>
                                                    </div>
                                                    <div class="circle">
                                                        <div class="count"><span id="hours"></span> <span>Hrs</span></div>
                                                    </div>
                                                    <div class="circle">
                                                        <div class="count"><span id="minutes"></span> <span>Min</span></div>
                                                    </div>
                                                    <div class="circle">
                                                        <div class="count"><span id="seconds"></span> <span>Sec</span></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                    
                                                @endif
                                        </div>
                
                                   <!------------------------------->
                                </div>
                                <div class="sp-dateSocial sp-share">
                                    <h3>Share Page
                                    </h3>
                                    <div class="sp-social">
                                        <span>
                                            <a class="social_share" target="_blank" data-school_id="{{ $school->id }}" data-type="facebook" href="http://www.facebook.com/sharer.php?u={{ url('/profile/?'. base64_encode($school->id))}}">
                                                <svg width="50" height="51" viewBox="0 0 50 51" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <circle cx="25" cy="25.5" r="25" fill="#F1E70D" />
                                                    <path d="M27.5 27.375H30.625L31.875 22.375H27.5V19.875C27.5 18.5875 27.5 17.375 30 17.375H31.875V13.175C31.4675 13.1213 29.9287 13 28.3037 13C24.91 13 22.5 15.0712 22.5 18.875V22.375H18.75V27.375H22.5V38H27.5V27.375Z" fill="black" />
                                                </svg>
                                            </a>
                                        </span>
                                        <span>
                                            <a class="social_share" target="_blank" data-school_id="{{ $school->id }}" data-type="email" href="mailto:?subject= Fund Page&body=This is the fundpage url : {{ url('/profile/?'. base64_encode($school->id)) }}">
                                                <svg width="50" height="51" viewBox="0 0 50 51" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <circle cx="25" cy="25.5" r="25" fill="#F1E70D" />
                                                    <path d="M15.6693 34.8327C15.0276 34.8327 14.4785 34.6044 14.0219 34.1478C13.5654 33.6913 13.3367 33.1418 13.3359 32.4993V18.4993C13.3359 17.8577 13.5646 17.3086 14.0219 16.852C14.4793 16.3955 15.0284 16.1668 15.6693 16.166H34.3359C34.9776 16.166 35.5271 16.3947 35.9844 16.852C36.4418 17.3093 36.67 17.8585 36.6693 18.4993V32.4993C36.6693 33.141 36.441 33.6905 35.9844 34.1478C35.5279 34.6052 34.9784 34.8335 34.3359 34.8327H15.6693ZM25.0026 26.666L15.6693 20.8327V32.4993H34.3359V20.8327L25.0026 26.666ZM25.0026 24.3327L34.3359 18.4993H15.6693L25.0026 24.3327ZM15.6693 20.8327V18.4993V32.4993V20.8327Z" fill="black" />
                                                </svg>
                                            </a>
                                        </span>
                                        <span>
                                            <a class="social_share" id="copyBtn" data-school_id="{{ $school->id }}" data-type="link" data-url="{{ url('/profile/?'. base64_encode($school->id)) }}">
                                                <svg width="50" height="51" viewBox="0 0 50 51" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <circle cx="25" cy="25.5" r="25" fill="#F1E70D" />
                                                    <path d="M36.25 21.675C36.237 21.5602 36.2118 21.447 36.175 21.3375V21.225C36.1149 21.0965 36.0347 20.9783 35.9375 20.875L28.4375 13.375C28.3342 13.2778 28.216 13.1976 28.0875 13.1375C28.0502 13.1322 28.0123 13.1322 27.975 13.1375C27.848 13.0647 27.7078 13.0179 27.5625 13H22.5C21.5054 13 20.5516 13.3951 19.8483 14.0983C19.1451 14.8016 18.75 15.7554 18.75 16.75V18H17.5C16.5054 18 15.5516 18.3951 14.8483 19.0983C14.1451 19.8016 13.75 20.7554 13.75 21.75V34.25C13.75 35.2446 14.1451 36.1984 14.8483 36.9017C15.5516 37.6049 16.5054 38 17.5 38H27.5C28.4946 38 29.4484 37.6049 30.1517 36.9017C30.8549 36.1984 31.25 35.2446 31.25 34.25V33H32.5C33.4946 33 34.4484 32.6049 35.1517 31.9017C35.8549 31.1984 36.25 30.2446 36.25 29.25V21.75V21.675ZM28.75 17.2625L31.9875 20.5H30C29.6685 20.5 29.3505 20.3683 29.1161 20.1339C28.8817 19.8995 28.75 19.5815 28.75 19.25V17.2625ZM28.75 34.25C28.75 34.5815 28.6183 34.8995 28.3839 35.1339C28.1495 35.3683 27.8315 35.5 27.5 35.5H17.5C17.1685 35.5 16.8505 35.3683 16.6161 35.1339C16.3817 34.8995 16.25 34.5815 16.25 34.25V21.75C16.25 21.4185 16.3817 21.1005 16.6161 20.8661C16.8505 20.6317 17.1685 20.5 17.5 20.5H18.75V29.25C18.75 30.2446 19.1451 31.1984 19.8483 31.9017C20.5516 32.6049 21.5054 33 22.5 33H28.75V34.25ZM33.75 29.25C33.75 29.5815 33.6183 29.8995 33.3839 30.1339C33.1495 30.3683 32.8315 30.5 32.5 30.5H22.5C22.1685 30.5 21.8505 30.3683 21.6161 30.1339C21.3817 29.8995 21.25 29.5815 21.25 29.25V16.75C21.25 16.4185 21.3817 16.1005 21.6161 15.8661C21.8505 15.6317 22.1685 15.5 22.5 15.5H26.25V19.25C26.25 20.2446 26.6451 21.1984 27.3483 21.9017C28.0516 22.6049 29.0054 23 30 23H33.75V29.25Z" fill="black" />
                                                </svg>
                                            </a>
                                        </span>
                                    </div>
                                </div>
                                <div class="sp-to-org-btn">
                                    <a href="{{ url('/organisation/?id='.base64_encode($school->id))}}"><button>ORGANISATION FUNDRAISING PAGE</button></a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="sp-pink2">
                        <form method="POST" action="{{ route('sponsor_form') }}">
                            @csrf
                            <input type="hidden" name="school_id" value="{{ $school->id }}">
                            <input type="hidden" name="selected_amount" id="selected_amount" value="">
                            <div class="suh-yellow_panel" id="step1" >
                                <div class="suh-yellow-h">
                                    <h1>MAKE A DONATION</h1>
                                </div>
                                <div class="price-circle">
                                    <a href="javascript:void(0)" class="donate_price" data-amount="10">$10</a>
                                    <a href="javascript:void(0)" class="donate_price" data-amount="25">$25</a>
                                    <a href="javascript:void(0)" class="donate_price" data-amount="50">$50</a>
                                    <a href="javascript:void(0)" class="donate_price" data-amount="100">$100</a>
                                    <a href="javascript:void(0)" class="donate_price" data-amount="200">$200</a>
                                </div>
                                <div class="others">
                                    <div class="ed-flex">
                                        <div class="ed-field ed-blue">
                                            <input type="text" id="other_amount" name="other_amount" placeholder="$ Other">
                                        </div>
                                    </div>
                                </div>
                                <div class="blue-btn">
                                    <button type="button" id="step_2_button">Donate</button>
                                </div>
                            </div>

                            <div class="suh-yellow_panel" id="step2" style="display: none;">
                                <div class="suh-yellow-h">
                                    <h1>Your Details</h1>
                                </div>
                                <div class="ed-input">
                                    <div class="ed-flex">
                                        <div class="ed-field ed-blue ed-first">
                                            <input type="text" name="first_name" id="first_name" placeholder="First Name">
                                            <span class="first_name_errors" style="color:white;"></span>
                                        </div>
                                    </div>
                                    <div class="ed-field ed-blue ed-second">
                                        <input type="text"  name="last_name" id="last_name" placeholder="Last Name">
                                        <span class="last_name_errors" style="color:white;"></span>
                                    </div>
                                    <div class="ed-field ed-blue ed-second">
                                        <input type="email" name="email" id="email" placeholder="Email">
                                        <span class="email_errors" style="color:white;"></span>
                                    </div>
                                    <div class="ed-field ed-blue ed-second">
                                        <input type="text" name="phone" id="phone" placeholder="Phone Number">
                                        <span class="phone_errors" style="color:white;"></span>
                                    </div>
                                    <div class="ed-field ed-blue ed-second">
                                        <input type="text" name="business_name" id="business_name" placeholder="Business Name">
                                        <span class="business_name_errors" style="color:white;"></span>
                                    </div>
                                    <div class="ed-field ed-blue ed-second">
                                        <input type="text" name="website" id="website" placeholder="Website">
                                        <span class="website_errors" style="color:white;"></span>
                                    </div>
                                    <div class="keep-donation">
                                        <input type="checkbox" value="1" name="anonymous" id="anonymous">
                                        Keep my donation anonymous
                                    </div>
                                </div> 
                                <div class="blue-btn">
                                    <button type="button" id="step_1_back"><span class="naext"> < </span></button>
                                    <button type="button" id="step_3_button">Donate <span class="naext"> > </span></button>
                                </div>
                            </div>

                            <div class="suh-yellow_panel" id="step3" style="display: none;">
                                <div class="suh-yellow-h">
                                    <h1>Total Payment <br>$</h1>
                                </div>
                                <div class="ed-input">
                                    <div class="ed-flex">
                                        <div class="ed-field ed-blue ed-third">
                                            <input type="text" name="total_donation" id="total_donation" readonly placeholder="10.48">
                                        </div>
                                    </div>
                                    <div class="total-payment">
                                        <input type="checkbox" value="1" name="tax_terms" id="tax_terms">
                                        I agree to Colour Blast Donation <a href="{{ url('terms-condition') }}" target="_blank">T&C’s</a><br>
                                        <span id="tax_terms_errors" style="color:black;"></span>
                                    </div>
                                    <div class="total-payment2">
                                        Includes Bank Processing Fee of 1.8% & $0.30
                                    </div>    
                                </div> 
                                <div class="blue-btn">
                                    <button type="button" id="step_2_back"><span> < </span></button>
                                    <button type="button" id="submit_form">Submit</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="twoprogress-sec">
        <div class="container">
            <div class="sp-blueBg">
                <div class="tp-h">
                    <h1>RECENT DONATIONS
                    </h1>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                    <div class="tp-one">
                        <div class="tp-btns">
                            @for($i=0 ; $i < 5 ; $i++)
                                @if(isset($sponsors[$i]))
                                    <a href="">
                                        <button>${{ $sponsors[$i]['sponsor_fee'] }} - {{ $sponsors[$i]['first_name'] }} {{ $sponsors[$i]['last_name'] }}</button>
                                    </a>
                                @else
                                    <a href="">
                                    <button>Awaiting Donation - Donate Now to Help</button>
                                </a>
                                @endif
                            @endfor 
                        </div>
                    </div>
                </div>
                    <div class="col-lg-6">
                    <div class="tp-one">
                        <div class="tp-btns">
                            @for($i=0 ; $i < 5 ; $i++)
                                @if(isset($sponsors[$i]))
                                    <a href="">
                                        <button>${{ $sponsors[$i]['sponsor_fee'] }} - {{ $sponsors[$i]['first_name'] }} {{ $sponsors[$i]['last_name'] }}</button>
                                    </a>
                                @else
                                    <a href="">
                                    <button>Awaiting Donation - Donate Now to Help</button>
                                </a>
                                @endif
                            @endfor 
                        </div>
                    </div>
                </div>
                </div>
                <!--<div class="col-lg-6">-->
                <!--    <div class="tp2-h">-->
                <!--        <h1>LEADER BOARD</h1>-->
                <!--    </div>-->
                <!--    @for($i =0; $i < 5; $i++)-->
                <!--        @if(isset($class_donations[$i]))-->
                <!--            <a href="">-->
                <!--                <div class="tp-bar">-->
                <!--                    <div class="tp-barImg">-->
                <!--                        <img src="{{ asset('frontend/assets/images/tp-img.png')}}" alt="">-->
                <!--                    </div>-->
                <!--                    <div class="tp-center">-->
                <!--                        <h6>{{ $class_donations[$i]->first_name }} {{ $class_donations[$i]->last_name }}</h6> -->
                <!--                    </div>-->
                <!--                    <div class="tp-price">-->
                <!--                        <span>${{ $class_donations[$i]->total_amount }}</span>-->
                <!--                    </div>-->
                <!--                </div>-->
                <!--            </a>-->
                <!--        @else-->
                <!--            <a href="">-->
                <!--                <div class="tp-bar">-->
                <!--                    <div class="tp-barImg">-->
                <!--                        <img src="{{ asset('frontend/assets/images/tp-img.png')}}" alt="">-->
                <!--                    </div>-->
                <!--                    <div class="tp-center">-->
                <!--                        <h6>Awaiting Donations</h6> -->
                <!--                    </div>-->
                <!--                    <div class="tp-price">-->
                <!--                        <span>$-</span>-->
                <!--                    </div>-->
                <!--                </div>-->
                <!--            </a>-->
                <!--        @endif-->
                <!--    @endfor -->
                <!--</div>-->
            </div>
        </div>
    </section>
</main>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script>
    $(document).ready(function() {
        // Step navigation
        $('#step_2_button').on('click', function() {

            $('#step1').hide();
            $('#step2').show();
        });

        $('#step_1_back').on('click', function() {
            $('#step2').hide();
            $('#step1').show();
        });

        $('#step_3_button').on('click', function() {
            // Calculate total with fees
            if($('#first_name').val() == ''){
                $('.first_name_errors').text('This field is required');
                return false;
            }else{
                $('.first_name_errors').text('');
            }
            
            if($('#last_name').val() == ''){
                $('.last_name_errors').text('This field is required');
                return false;
            }else{
                $('.last_name_errors').text('');
            }

            if($('#email').val() == ''){
                $('.email_errors').text('This field is required');
                return false;
            }else{  
                $('.email_errors').text('');
            }

            if($('#phone').val() == ''){
                $('.phone_errors').text('This field is required');
                return false;
            }else{
                $('.phone_errors').text('');
            }

            if($('#business_name').val() == ''){
                $('.business_name_errors').text('This field is required');
                return false;
            }else{
                $('.business_name_errors').text('');
            }

            if($('#website').val() == ''){
                $('.website_errors').text('This field is required');
                return false;
            }else{
                $('.website_errors').text('');
            }
                        
            var amount = parseFloat($('#selected_amount').val());
            var total = ((amount/100) * 1.8) + 0.30;
            total += amount; // Add the original amount
            $('#total_donation').val('$' + total.toFixed(2));
            $('#display_total').text(total.toFixed(2));
            $('#step2').hide();
            $('#step3').show();
        });

        $('#step_2_back').on('click', function() {
            $('#step3').hide();
            $('#step2').show();
        });

        // Amount selection logic
        $('.donate_price').on('click', function() {
            $('.donate_price').removeClass('selected');
            $(this).addClass('selected');
            var amount = $(this).data('amount');
            $('#selected_amount').val(amount);
            $('#step_2_button').click();
        });

        $('#other_amount').on('input', function() {
            $('.donate_price').removeClass('selected');
            var val = parseFloat($(this).val());
            if (val > 0) {
                $('#donation_amount').val(val);
                $('#step_2_button').prop('disabled', false);
            } else {
                $('#donation_amount').val('');
                $('#step_2_button').prop('disabled', true);
            }
        });
        $('#submit_form').on('click', function() {
            // Validate form
            if ($('#tax_terms').is(':checked')) {
                $('form').submit();
            }else{
                
                $('#tax_terms_errors').text('This field is required');
                return;
            }

            // Submit the form
            
        });

        // Disable next if no amount
        $('#step_2_button').prop('disabled', true);
    });


    // Set the end date/time for the sale
    var endDate = new Date("{{ $event->fundraising_end_date.' 23:59:59' }}").getTime(); 
    // Update countdown every second
    var timer = setInterval(function() {
        var now = new Date().getTime();
        var distance = endDate - now;

        if (distance < 0) {
            clearInterval(timer);
            $("#countdown").text("Sale Closed!");
            var timerBox = document.querySelector(".fundraising_closes_times");
            if (timerBox) {
                timerBox.style.display = "none";
            }
            return;
        }

        // Time calculations
        var days = Math.floor(distance / (1000 * 60 * 60 * 24));
        var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        var seconds = Math.floor((distance % (1000 * 60)) / 1000); 
            
        $('#days').text(days);
        $('#hours').text(hours);
        $('#minutes').text(minutes);
        $('#seconds').text(seconds);

    }, 1000);
</script>
@endsection