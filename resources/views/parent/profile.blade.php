@extends('parent.layouts.app')

@section('content')
<style>
.top-logo img,
.austin-img img{
    border-radius: 50%;
    border: 10px solid #000;
}
input::placeholder {
    color: #ffff;       /* Change color */
    opacity: 1;        /* Make sure it's fully visible */
}
#total_donation {
    text-align: center;
}
#other_amount, #other_amount:active, #other_amount:focus {
    background: #a4d669;
    font-size: 24px;
    font-weight: 900;
    text-align: center;
    border-color: #a4d669;
} 

#child_note {
    width: 100%;
    max-width: 100%;
    box-sizing: border-box;
    white-space: normal;
    font-weight: 600;
    border-radius: 50px;
    color: #000;
    padding: 5px 5px;
    border: 2px solid black;
    font-family: OpenSans;
    font-size: 17px;
}
#child_note option {
    color: #fff;
    white-space: normal;
    word-break: break-word;
}
.lineGreen,
.linePink,
.lineBlue,
.linePurple,
.lineYellow{
    width: 100%;
}
.cir-img img{
    width:100%;
}
.trans-h h1{
    line-height: 20px;
}
.trans-p {
    color: #666666;
    font-family: OpenSans;
    text-align: center;
    font-weight: 600;
    font-size: 22px;
    padding: 0 60px;
}
.suh-purple_panel{
    padding: 25px 0 55px;
}
.eastGreen-sec .container-fluid .row .col-lg-9 {
  padding: 0;
}
.eastGreen-sec .container-fluid .row .col-lg-3 {
  padding: 0;
}
.note-p{
    text-align: center;
    margin-top: 20px;
    position: relative;
    max-width: 100%; 
}
span#note_line {
    font-size: 19px;
    font-weight: 600;
    font-family: OpenSans;
}
button#note_submit {
    margin-top: 15px;
}
.note-back{
    overflow: visible;
}
#note_input {
  display: block;
  max-width: 100%;
}
.ed-field.ed-blue {
    width: 100%;
}
.trans-box {
    height: auto;
}
@media screen and (max-width:1199px){
    .top-heading h1 {
        padding-top: 25px;
        font-size: 38px !important;
        -webkit-text-stroke: 6px black !important;
    }
}
.toggle-purple.toggle-pink {
    height: 340px;
    margin-top: 20px;
    padding: 50px 20px 15px;
    background: url(https://initialdemo.com/colourBlast/public/frontend/assets/images/backgrounds/control-panel.png);
    background-repeat: no-repeat;
    background-size: 100% 97%;
}
.rd-yellow.pr-yellow {
    background-image: url(https://initialdemo.com/colourBlast/public/frontend/assets/images/backgrounds/rd-yellow.png);
    margin-top: 20px;
    padding: 35px 20px 40px;
    height: 340px;
    margin-left: 0;
    background-size: 100% 94%;
    background-repeat: no-repeat;
    width: 100%;
}
</style>
<section class="header-bottom-profile">
    <div class="container">
        <div class="top-logo text-center">
            <img src="{{ $child->avatar}}" alt="" width="20%">
        </div>
        <div class="top-heading text-center">
            <h1>{{ $child->first_name }} {{ substr($child->last_name, 0, 1)}}, {{ $child->class_1_name}}</h1>
        </div>
    </div>
</section>

<section class="eastGreen-sec">
    <div class="container">
        <div class="row">
            <!-- Left Content -->
            <div class="col-lg-8">
                <div class="leftthree">
                    <div class="twogreenbox">
                        <div class="eastGreen-background">
                            <div class="eastGreen-h">
                                <h1>HELP ME FUNDRAISE</h1>
<!--                                <a href="{{ url('/profile_rate/?'.$school->campaign_name.'/'.$child->child_profile_url) }}-->
<!--">rate</a>-->
                            </div>
                            <!--<div class="eastGreen-p">-->
                            <!--    <p>We are fundraising this year to be able to build a new building for our senior school.</p>-->
                            <!--</div>-->
                            <div class="austin-center-logo">
                                <img src="{{ $school->school_logo }}" alt="">
                            </div>
                            <div class="fund-bar">
                                <div class="austin-img">
                                    <img src="{{ $child->avatar ?? '' }}" alt="">
                                </div>
                                <div class="bar-box">
                                    <div class="bar-flex">
                                        <span>
                                            Funds Raised $<span id="child_raised">{{ $child->funds_raised ?? '' }}</span>
                                        </span>
                                        <span>
                                            Goal $<span id="child_goal">{{ $child->fundraising_goal ?? '' }}</span>
                                        </span>
                                    </div>
                                    <div class="bar">
                                        <div class="progress">
                                            <div class="progress-bar" style="width: {{ $child->fundraising_goal > 0 ? ($child->funds_raised * 100) / $child->fundraising_goal : $child->funds_raised }}%; background-color:#F32085" role="progressbar" aria-valuenow="{{ $child->funds_raised ?? '' }}" aria-valuemin="0" aria-valuemax="{{ $child->fundraising_goal ?? '' }}"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="bar-star">
                                    <img src="{{ asset('frontend/assets/icons/rightstar1.png')}}" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="badges-back">
                            <div class="badg-h">
                                <h1>FUNDRAISING BADGES EARNT</h1>
                                <h2>{{ $child->first_name }}, {{ $child->class_1_name }}</h2>
                            </div>
                            @php $goal_percent = $child->fundraising_goal > 0 ? (($child->funds_raised * 100) / $child->fundraising_goal) : $child->funds_raised @endphp
                            <div class="rowbadge">
                                <div class="">
                                    <div class="badg-box">
                                        <div class="badg-img">
                                            <img style="opacity: {{ $goal_percent >= 25 ? 1 : 0.2 }};" src="{{ asset('frontend/assets/images/bdg1.png')}}" alt="">
                                        </div>
                                        <span>25% Of Fundraising Goal Reached</span>
                                    </div>
                                </div>
                                <div class="">
                                    <div class="badg-box">
                                        <div class="badg-img">
                                            <img style="opacity: {{ $goal_percent >= 50 ? 1 : 0.2 }};" src="{{ asset('frontend/assets/images/bdg3.png')}}" alt="">
                                        </div>
                                        <span>50% Of Fundraising Goal Reached</span>
                                    </div>
                                </div>
                                <div class="">
                                    <div class="badg-box">
                                        <div class="badg-img">
                                            <img style="opacity: {{ $goal_percent >= 75 ? 1 : 0.2 }};" src="{{ asset('frontend/assets/images/bdg2.png')}}" alt="">
                                        </div>
                                        <span>75% Of Fundraising Goal Reached</span>
                                    </div>
                                </div>
                                <div class="">
                                    <div class="badg-box">
                                        <div class="badg-img">
                                            <img style="opacity: {{ $goal_percent >= 100 ? 1 : 0.2 }};" src="{{ asset('frontend/assets/images/bdg4.png')}}" alt="">
                                        </div>
                                        <span>100% Of Fundraising Goal Reached</span>
                                    </div>
                                </div>
                                <div class="">
                                    <div class="badg-box">
                                        <div class="badg-img">
                                            <img style="opacity: {{ $child->donation_count == 10 ? 1 : 0.2 }};" src="{{ asset('frontend/assets/images/bdg5.png')}}" alt="">
                                        </div>
                                        <span>10 Donation <br> Received</span>
                                    </div>
                                </div>
                                <div class="">
                                    <div class="badg-box">
                                        <div class="badg-img">
                                            <img style="opacity: 0.2;" src="{{ asset('frontend/assets/images/bdg6.png')}}" alt="">
                                        </div>
                                        <span>Highest <br> Fundraiser</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Right Sidebar -->
            <div class="col-lg-4">
                <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <form method="POST" action="{{ route('donate') }}">
                            @csrf
                            <input type="hidden" name="child_id" value="{{ $child->id }}">
                            <input type="hidden" name="school_id" value="{{ $child->school_id }}">
                            <input type="hidden" name="selected_amount" id="selected_amount" value="">
                            @session('success')
                            <div class="alert alert-success" role="alert">
                                {{ $value }}
                            </div>
                            @endsession

                            @if ($errors->any())
                            <div class="alert alert-danger">
                                @foreach ($errors->all() as $error)
                                {{ $error }}<br>
                                @endforeach
                            </div>
                            @endif

                            <!-- Step 1 -->
                            <div class="suh-yellow_panel" id="step1">
                                <div class="suh-yellow-h">
                                    <h1>Donate To <br>{{ $child->first_name }}, {{ $child->class_1_name }}</h1>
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
                                            <input type="text" id="other_amount" name="other_amount" placeholder="$ Other" required="required">
                                        </div>
                                    </div>
                                </div>
                                <div class="blue-btn">
                                    <button type="button" id="step_2_button">Donate</button>
                                </div>
                            </div>

                            <!-- Step 2 -->
                            <div class="suh-yellow_panel" id="step2" style="display: none;">
                                <div class="suh-yellow-h">
                                    <h1>Your Details</h1>
                                </div>
                                <div class="ed-input">
                                    <div class="ed-flex">
                                        <div class="ed-field ed-blue">
                                            <input type="text" name="first_name" id="first_name" placeholder="First Name" required="required">
                                            <span class="first_name_errors" style="color:red;"></span>
                                        </div>
                                    </div>
                                    <div class="ed-field ed-blue">
                                        <input type="text" name="last_name" id="last_name" placeholder="Last Name" required="required">
                                        <span class="last_name_errors" style="color:red;"></span>
                                    </div>
                                    <div class="ed-field ed-blue">
                                        <input type="email" name="email" id="email" placeholder="Email" required="required">
                                        <span class="email_errors" style="color:red;"></span>
                                    </div>
                                    <div class="ed-field ed-blue">
                                        <input type="text" name="phone" id="phone" placeholder="Phone Number" required="required">
                                        <span class="phone_errors" style="color:red;"></span>
                                    </div>
                                    <div class="">
                                        <input type="checkbox" value="1" name="anonymous" id="anonymous">
                                        Keep my donation anonymous
                                    </div>
                                </div>
                                <div class="blue-btn">
                                    <button type="button" id="step_1_back"><span class="naext">
                                            < </span></button>
                                    <button type="button" id="step_3_button">Donate <span class="naext"> > </span></button>
                                </div>
                            </div>

                            <!-- Step 3 -->
                            <div class="suh-yellow_panel" id="step3" style="display: none;">
                                <div class="suh-yellow-h">
                                    <h1>Total Payment <br>$</h1>
                                </div>
                                <div class="ed-input">
                                    <div class="ed-flex">
                                        <div class="ed-field ed-blue">
                                            <input type="text" name="total_donation" id="total_donation" readonly placeholder="10.48" required="required">
                                        </div>
                                    </div>
                                    <div class="">
                                        <input type="checkbox" value="1" name="tax_terms" id="tax_terms" required="required" checked>
                                        I agree to Colour Blast Donation <a href="{{ url('terms-condition') }}" target="_blank">T&C’s</a><br>
                                        <span id="tax_terms_errors" style="color:red;"></span>
                                    </div>
                                    <br>
                                    Includes Bank Processing Fee of 1.8% & $0.30
                                </div>
                                <div class="blue-btn">
                                    <button type="button" id="step_2_back">
                                        <span> < </span></button>
                                    <button type="button" id="submit_form">Submit</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-lg-12">
                        <div class="suh-purple_panel">
                            <div class="main_row">
                                <div class="text-center">
                                    <h2 class="suh-fundraising_panel_heading">FUNDRAISING CLOSES</h2>
                                </div>

                                <div class="fundraising_closes_times suh-fundraising_closes_times">
                                    <div class="timer_mz">
                                        <div class="timer">
                                            <div class="circle">
                                                <svg>
                                                    <circle cx="40" cy="40" r="40" class="progress-ring days-ring" />
                                                    <circle cx="40" cy="40" r="40" id="days-circle" class="circle-element"></circle>
                                                </svg>
                                                <div class="count"><span id="days"></span><br> Days</div>
                                            </div>
                                            <div class="circle">
                                                <svg>
                                                    <circle cx="40" cy="40" r="40" class="progress-ring hours-ring" />
                                                    <circle cx="40" cy="40" r="40" id="hours-circle" class="circle-element"></circle>
                                                </svg>
                                                <div class="count"><span id="hours"></span><br> Hrs</div>
                                            </div>
                                            <div class="circle">
                                                <svg>
                                                    <circle cx="40" cy="40" r="40" class="progress-ring minutes-ring" />
                                                    <circle cx="40" cy="40" r="40" id="minutes-circle" class="circle-element"></circle>
                                                </svg>
                                                <div class="count"><span id="minutes"></span><br> Min</div>
                                            </div>
                                            <div class="circle">
                                                <svg>
                                                    <circle cx="40" cy="40" r="40" class="progress-ring seconds-ring" />
                                                    <circle cx="40" cy="40" r="40" id="seconds-circle" class="circle-element"></circle>
                                                </svg>
                                                <div class="count"><span id="seconds"></span><br> Sec</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-12 suh-share-page">
                                    <p>Share Page</p>
                                </div>

                                <div class="fund-social">
                                    <a class="social_share" target="_blank" data-child-id="{{ $child->id }}" data-type="facebook" href="http://www.facebook.com/sharer.php?u={{ url('/profile/?'. $school->campaign_name.'/'.$child->first_name.''.substr($child->last_name, 0, 1) )}}">
                                        <svg width="70" height="71" viewBox="0 0 50 51" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M29.1693 29.0521H34.3776L36.4609 20.7188H29.1693V16.5521C29.1693 14.4063 29.1693 12.3854 33.3359 12.3854H36.4609V5.38542C35.7818 5.29583 33.2172 5.09375 30.5089 5.09375C24.8526 5.09375 20.8359 8.54583 20.8359 14.8854V20.7188H14.5859V29.0521H20.8359V46.7604H29.1693V29.0521Z" fill="black" />
                                        </svg>
                                    </a>
                                    <a class="social_share" target="_blank" data-child-id="{{ $child->id }}" data-type="email" href="mailto:?subject= Fund Page&body=This is the fundpage url : {{ url('/profile/?'. $school->campaign_name.'/'.$child->first_name.''.substr($child->last_name, 0, 1)) }}">
                                        <svg width="70" height="70" viewBox="0 0 48 49" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M8 40.9258C6.9 40.9258 5.95867 40.5344 5.176 39.7518C4.39333 38.9691 4.00133 38.0271 4 36.9258V12.9258C4 11.8258 4.392 10.8844 5.176 10.1018C5.96 9.31911 6.90133 8.92711 8 8.92578H40C41.1 8.92578 42.042 9.31778 42.826 10.1018C43.61 10.8858 44.0013 11.8271 44 12.9258V36.9258C44 38.0258 43.6087 38.9678 42.826 39.7518C42.0433 40.5358 41.1013 40.9271 40 40.9258H8ZM24 26.9258L8 16.9258V36.9258H40V16.9258L24 26.9258ZM24 22.9258L40 12.9258H8L24 22.9258ZM8 16.9258V12.9258V36.9258V16.9258Z" fill="black" />
                                        </svg>
                                    </a>
                                    <a class="social_share" id="copyBtn" data-child-id="{{ $child->id }}" data-type="link" data-url="{{ url('/profile/?'. $school->campaign_name.'/'.$child->first_name.''.substr($child->last_name, 0, 1)) }}">
                                        <svg width="70" height="70" viewBox="0 0 38 42" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M37.75 14.5521C37.7283 14.3607 37.6864 14.1721 37.625 13.9896V13.8021C37.5248 13.5879 37.3912 13.391 37.2292 13.2188L24.7292 0.71875C24.5569 0.5567 24.36 0.423085 24.1458 0.322916C24.0836 0.314084 24.0205 0.314084 23.9583 0.322916C23.7467 0.201544 23.513 0.123634 23.2708 0.09375H14.8333C13.1757 0.09375 11.586 0.752231 10.4139 1.92433C9.24181 3.09644 8.58333 4.68615 8.58333 6.34375V8.42708H6.5C4.8424 8.42708 3.25269 9.08556 2.08058 10.2577C0.90848 11.4298 0.25 13.0195 0.25 14.6771V35.5104C0.25 37.168 0.90848 38.7577 2.08058 39.9298C3.25269 41.1019 4.8424 41.7604 6.5 41.7604H23.1667C24.8243 41.7604 26.414 41.1019 27.5861 39.9298C28.7582 38.7577 29.4167 37.168 29.4167 35.5104V33.4271H31.5C33.1576 33.4271 34.7473 32.7686 35.9194 31.5965C37.0915 30.4244 37.75 28.8347 37.75 27.1771V14.6771V14.5521ZM25.25 7.19792L30.6458 12.5938H27.3333C26.7808 12.5938 26.2509 12.3743 25.8602 11.9836C25.4695 11.5929 25.25 11.063 25.25 10.5104V7.19792ZM25.25 35.5104C25.25 36.063 25.0305 36.5929 24.6398 36.9836C24.2491 37.3743 23.7192 37.5938 23.1667 37.5938H6.5C5.94747 37.5938 5.41756 37.3743 5.02686 36.9836C4.63616 36.5929 4.41667 36.063 4.41667 35.5104V14.6771C4.41667 14.1245 4.63616 13.5946 5.02686 13.2039C5.41756 12.8132 5.94747 12.5938 6.5 12.5938H8.58333V27.1771C8.58333 28.8347 9.24181 30.4244 10.4139 31.5965C11.586 32.7686 13.1757 33.4271 14.8333 33.4271H25.25V35.5104ZM33.5833 27.1771C33.5833 27.7296 33.3638 28.2595 32.9731 28.6502C32.5824 29.0409 32.0525 29.2604 31.5 29.2604H14.8333C14.2808 29.2604 13.7509 29.0409 13.3602 28.6502C12.9695 28.2595 12.75 27.7296 12.75 27.1771V6.34375C12.75 5.79122 12.9695 5.26131 13.3602 4.87061C13.7509 4.47991 14.2808 4.26042 14.8333 4.26042H21.0833V10.5104C21.0833 12.168 21.7418 13.7577 22.9139 14.9298C24.086 16.1019 25.6757 16.7604 27.3333 16.7604H33.5833V27.1771Z" fill="black" />
                                        </svg>
                                    </a>
                                </div>

                                <div class="col-lg-12 d-flex justify-content-center">
                                    <img src="{{ asset('frontend/assets/images/PATCH-LOGO 1.png')}}" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
            <!-- Center Side -->
            <div class="col-lg-12">
                <div class="trans-box">
                    <div class="trans-h">
                        <h1>{{ $event->event_name }}</h1>
                    </div>
                    <div class="trans-p">
                        <!--{{ $event->fundraising_goal_reason }}-->
                        Entrants are fundraising to support school programs, resources, and activities that directly benefit students. Funds raised help enhance learning opportunities, improve facilities, and support the wider school community.
                    </div>
                </div>
            </div>
            <!-- Left Content -->
            <div class="col-lg-6">
                <div class="last-purple-card">
                    <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="toggle-purple">
                                <div class="prp1">
                                    <div class="prp1-h">
                                        <h1>CLASS AND GROUP <br> LEADER BOARD</h1>
                                    </div>
                                    <div class="prp1-lists">
                                        @for($i=0 ; $i < 5 ; $i++)
                                            @if(isset($donations[$i]))
                                            <div class="prp1-input">
                                            <input class="prp1-i1" type="text" name="" id="" value="${{ $donations[$i]['selected_amount'] }}" readonly>
                                            @if($donations[$i]['is_anonymous'] == 1)
                                            <input class="prp1-i2" type="text" value="Anonymous" readonly>
                                            @else
                                            <input class="prp1-i2" type="text" name="" id="" value="{{ $donations[$i]['first_name'] }} {{ $donations[$i]['last_name'] }}" readonly>
                                            @endif
                                    </div>
                                    @else
                                    <div class="prp1-input">
                                        <input class="prp1-i1" type="text" name="" id="" value="$-" readonly>
                                        <input class="prp1-i2" type="text" name="" id="" value="Awaiting Donation" readonly>
                                    </div>
                                    @endif
                                    @endfor
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
                </div>
            </div>
            <!-- Right Sidebar -->
            <div class="col-lg-6">
                <div class="col-lg-12">
                        <div class="noteone">
                            <div class="container-fluid">
                                <div class="note-back">
                                    <div class="note-h">
                                        <h1>A NOTE FROM {{ $child->first_name }} {{ substr($child->last_name, 0, 1)}}, <span>{{ $child->class_1_name }}</span></h1>
                                    </div>
                                    <div class="note-p">
                                        <span id="note_line">
                                            {{ $child->child_note ?? 'Your support makes a difference. Thank you for donating to our fundraiser.' }}
                                        </span>
                                        
                                        <span id="note_input">
                                            <select name="child_note" id="child_note">
                                                <option value="Your support makes a difference. Thank you for donating to our fundraiser." selected>
                                                    Your support makes a difference. Thank you for donating to our fundraiser.
                                                </option>
                                                <option value="Thank you for helping us reach our fundraising goal.">
                                                    Thank you for helping us reach our fundraising goal.
                                                </option>
                                                <option value="Thank you for your generosity towards our fundraising goal">
                                                    Thank you for your generosity towards our fundraising goal
                                                </option>
                                                <option value="Thank you for your support - every donation helps.">
                                                    Thank you for your support - every donation helps.
                                                </option>
                                            </select>
                                        </span>
                                        
                                        <a type="button" id="note_icon">
                                            <i class="fa fa-pencil" aria-hidden="true"></i>
                                        </a>
                                        
                                        <input type="hidden" name="child_id" id="child_id" value="{{ $child->id }}">
                                        
                                        <span class="blue-btn">
                                            <button type="button" id="note_submit">Submit</button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            </div>
        </div>
    </div>
    
      @if($school->Leader_board == 'No')
       
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="rd-yellow pr-yellow">
                    <div class="rd-yellow-h py-h">
                        <h1>TOP FUNDRAISER</h1>
                    </div> 
                    @for($i =0; $i < 5; $i++)
                        <div class="prp1-input prp-top"> 
                            @if(isset($sponsors[$i]))
                                <input type="text" class="prp1-i1" value="${{ $sponsors[$i]['sponsor_fee'] }}" readonly>  
                                <input type="text" class="prp1-i2" value="{{ $sponsors[$i]['first_name'] }} {{ $sponsors[$i]['last_name'] }}" readonly>
                            @else
                                <input type="text" class="prp1-i1" value="$-" readonly>
                                <input type="text" class="prp1-i2" value="Awaiting Donation" readonly> 
                            @endif  
                        </div>
                    @endfor 
                </div>
            </div>
            <div class="col-lg-6">
                <div class="toggle-purple toggle-pink">
                    <div class="prp1">
                        <div class="tp-h">
                            <!--CLASS AND -->
                            <h1>GROUP LEADER BOARD</h1>
                        </div>
                        <div class="prp1-lists">
                            @for($i =0; $i < 5; $i++)
                                <div class="prp1-input">
                                @if(isset($class_donations[$i]))
                                <input class="prp1-i1" type="text" value="${{ $class_donations[$i]->total_amount }}" readonly>
                                <input class="prp1-i2" type="text" value="{{ $class_donations[$i]->class_name }} " readonly>
                                @else
                                <input class="prp1-i1" type="text" value="$-" readonly>
                                <input class="prp1-i2" type="text" value="Awaiting Donation" readonly>
                                @endif
                        </div>
                        @endfor
                    </div>
                </div>
                </div>
            </div>
        </div>
    </div>


    @else
                                @endif  
    
</section>
 
    
    

<!--<section class="eastGreen-sec">-->
<!--    <div class="container">-->
<!--        <div class="eastGreen-background">-->
<!--            <div class="eastGreen-h">-->
<!--                <h1>-->
<!--                    HELP ME FUNDRAISE-->
<!--                </h1>-->
<!--            </div>-->
<!--            <div class="eastGreen-p">-->
<!--                <p>We are fundraising this year to be able to build a new building for our senior school.</p>-->
<!--            </div>-->
<!--            <div class="austin-center-logo">-->
<!--                <img src="{{ $school->school_logo }}" alt="">-->
<!--            </div>-->
<!--            <div class="fund-bar">-->
<!--                <div class="austin-img">-->
<!--                    <img src="{{ $child->avatar ?? '' }}" alt="">-->
<!--                </div>-->
<!--                <div class="bar-box">-->
<!--                    <div class="bar-flex">-->
<!--                        <span>-->
<!--                            Funds Raised $<span id="child_raised">{{ $child->funds_raised ?? '' }}</span>-->
<!--                        </span>-->
<!--                        <span>-->
<!--                            Goal $<span id="child_goal">{{ $child->fundraising_goal ?? '' }}</span>-->
<!--                        </span>-->
<!--                    </div>-->
<!--                    <div class="bar">-->
<!--                        <div class="progress">-->
<!--                            <div class="progress-bar" style="width: {{ $child->fundraising_goal > 0 ? ($child->funds_raised * 100) / $child->fundraising_goal : $child->funds_raised }}%; background-color:#F32085" role="progressbar" aria-valuenow="{{ $child->funds_raised ?? '' }}" aria-valuemin="0" aria-valuemax="{{ $child->fundraising_goal ?? '' }}"></div>-->
<!--                        </div>-->
<!--                    </div>-->
<!--                </div>-->
<!--                <div class="bar-star">-->
<!--                    <img src="{{ asset('frontend/assets/icons/star.png')}}" alt="">-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</section>-->

<!--<section class="fundYellow-sec">-->
<!--    <div class="container">-->
<!--        <div class="row">-->
<!--            <div class="col-lg-6">-->
<!--                <div class="suh-purple_panel">-->
<!--                    <div class="main_row">-->
<!--                        <div class="text-center">-->
<!--                            <h2 class="suh-fundraising_panel_heading">FUNDRAISING CLOSES</h2>-->
<!--                        </div>-->

<!--                        <div class="fundraising_closes_times suh-fundraising_closes_times">-->
<!--                            <div class="timer_mz">-->
<!--                                <div class="timer">-->
<!--                                    <div class="circle">-->
<!--                                        <svg>-->
<!--                                            <circle cx="40" cy="40" r="40" class="progress-ring days-ring" />-->
<!--                                            <circle cx="40" cy="40" r="40" id="days-circle" class="circle-element"></circle>-->
<!--                                        </svg>-->
<!--                                        <div class="count"><span id="days"></span> Days</div>-->
<!--                                    </div>-->
<!--                                    <div class="circle">-->
<!--                                        <svg>-->
<!--                                            <circle cx="40" cy="40" r="40" class="progress-ring hours-ring" />-->
<!--                                            <circle cx="40" cy="40" r="40" id="hours-circle" class="circle-element"></circle>-->
<!--                                        </svg>-->
<!--                                        <div class="count"><span id="hours"></span> Hrs</div>-->
<!--                                    </div>-->
<!--                                    <div class="circle">-->
<!--                                        <svg>-->
<!--                                            <circle cx="40" cy="40" r="40" class="progress-ring minutes-ring" />-->
<!--                                            <circle cx="40" cy="40" r="40" id="minutes-circle" class="circle-element"></circle>-->
<!--                                        </svg>-->
<!--                                        <div class="count"><span id="minutes"></span> Min</div>-->
<!--                                    </div>-->
<!--                                    <div class="circle">-->
<!--                                        <svg>-->
<!--                                            <circle cx="40" cy="40" r="40" class="progress-ring seconds-ring" />-->
<!--                                            <circle cx="40" cy="40" r="40" id="seconds-circle" class="circle-element"></circle>-->
<!--                                        </svg>-->
<!--                                        <div class="count"><span id="seconds"></span> Sec</div>-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                        <div class="w-100"></div>-->
<!--                        <div class="col-lg-12 suh-share-page">-->
<!--                            <p> Share Page </p>-->
<!--                        </div>-->
<!--                        <div class="fund-social">-->
<!--                            <a class="social_share" target="_blank" data-child-id="{{ $child->id }}" data-type="facebook" href="http://www.facebook.com/sharer.php?u={{ url('/profile/?'. $school->campaign_name.'/'.$child->first_name.''.substr($child->last_name, 0, 1) )}}">-->
<!--                                <svg width="70" height="71" viewBox="0 0 50 51" fill="none" xmlns="http://www.w3.org/2000/svg">-->
<!--                                    <path d="M29.1693 29.0521H34.3776L36.4609 20.7188H29.1693V16.5521C29.1693 14.4063 29.1693 12.3854 33.3359 12.3854H36.4609V5.38542C35.7818 5.29583 33.2172 5.09375 30.5089 5.09375C24.8526 5.09375 20.8359 8.54583 20.8359 14.8854V20.7188H14.5859V29.0521H20.8359V46.7604H29.1693V29.0521Z" fill="black" />-->
<!--                                </svg>-->
<!--                            </a>-->
<!--                            <a class="social_share" target="_blank" data-child-id="{{ $child->id }}" data-type="email" href="mailto:?subject= Fund Page&body=This is the fundpage url : {{ url('/profile/?'. $school->campaign_name.'/'.$child->first_name.''.substr($child->last_name, 0, 1)) }}">-->
<!--                                <svg width="70" height="70" viewBox="0 0 48 49" fill="none" xmlns="http://www.w3.org/2000/svg">-->
<!--                                    <path d="M8 40.9258C6.9 40.9258 5.95867 40.5344 5.176 39.7518C4.39333 38.9691 4.00133 38.0271 4 36.9258V12.9258C4 11.8258 4.392 10.8844 5.176 10.1018C5.96 9.31911 6.90133 8.92711 8 8.92578H40C41.1 8.92578 42.042 9.31778 42.826 10.1018C43.61 10.8858 44.0013 11.8271 44 12.9258V36.9258C44 38.0258 43.6087 38.9678 42.826 39.7518C42.0433 40.5358 41.1013 40.9271 40 40.9258H8ZM24 26.9258L8 16.9258V36.9258H40V16.9258L24 26.9258ZM24 22.9258L40 12.9258H8L24 22.9258ZM8 16.9258V12.9258V36.9258V16.9258Z" fill="black" />-->
<!--                                </svg>-->
<!--                            </a>-->
<!--                            <a class="social_share" id="copyBtn" data-child-id="{{ $child->id }}" data-type="link" data-url="{{ url('/profile/?'. $school->campaign_name.'/'.$child->first_name.''.substr($child->last_name, 0, 1)) }}">    -->
<!--                                <svg width="70" height="70" viewBox="0 0 38 42" fill="none" xmlns="http://www.w3.org/2000/svg">-->
<!--                                    <path d="M37.75 14.5521C37.7283 14.3607 37.6864 14.1721 37.625 13.9896V13.8021C37.5248 13.5879 37.3912 13.391 37.2292 13.2188L24.7292 0.71875C24.5569 0.5567 24.36 0.423085 24.1458 0.322916C24.0836 0.314084 24.0205 0.314084 23.9583 0.322916C23.7467 0.201544 23.513 0.123634 23.2708 0.09375H14.8333C13.1757 0.09375 11.586 0.752231 10.4139 1.92433C9.24181 3.09644 8.58333 4.68615 8.58333 6.34375V8.42708H6.5C4.8424 8.42708 3.25269 9.08556 2.08058 10.2577C0.90848 11.4298 0.25 13.0195 0.25 14.6771V35.5104C0.25 37.168 0.90848 38.7577 2.08058 39.9298C3.25269 41.1019 4.8424 41.7604 6.5 41.7604H23.1667C24.8243 41.7604 26.414 41.1019 27.5861 39.9298C28.7582 38.7577 29.4167 37.168 29.4167 35.5104V33.4271H31.5C33.1576 33.4271 34.7473 32.7686 35.9194 31.5965C37.0915 30.4244 37.75 28.8347 37.75 27.1771V14.6771V14.5521ZM25.25 7.19792L30.6458 12.5938H27.3333C26.7808 12.5938 26.2509 12.3743 25.8602 11.9836C25.4695 11.5929 25.25 11.063 25.25 10.5104V7.19792ZM25.25 35.5104C25.25 36.063 25.0305 36.5929 24.6398 36.9836C24.2491 37.3743 23.7192 37.5938 23.1667 37.5938H6.5C5.94747 37.5938 5.41756 37.3743 5.02686 36.9836C4.63616 36.5929 4.41667 36.063 4.41667 35.5104V14.6771C4.41667 14.1245 4.63616 13.5946 5.02686 13.2039C5.41756 12.8132 5.94747 12.5938 6.5 12.5938H8.58333V27.1771C8.58333 28.8347 9.24181 30.4244 10.4139 31.5965C11.586 32.7686 13.1757 33.4271 14.8333 33.4271H25.25V35.5104ZM33.5833 27.1771C33.5833 27.7296 33.3638 28.2595 32.9731 28.6502C32.5824 29.0409 32.0525 29.2604 31.5 29.2604H14.8333C14.2808 29.2604 13.7509 29.0409 13.3602 28.6502C12.9695 28.2595 12.75 27.7296 12.75 27.1771V6.34375C12.75 5.79122 12.9695 5.26131 13.3602 4.87061C13.7509 4.47991 14.2808 4.26042 14.8333 4.26042H21.0833V10.5104C21.0833 12.168 21.7418 13.7577 22.9139 14.9298C24.086 16.1019 25.6757 16.7604 27.3333 16.7604H33.5833V27.1771Z" fill="black" />-->
<!--                                </svg>-->
<!--                            </a>-->
<!--                        </div>-->
<!--                        <div class="col-lg-12 d-flex justify-content-center mt-2">-->
<!--                            <img src="{{ asset('frontend/assets/images/PATCH-LOGO 1.png')}}" alt="">-->
<!--                        </div>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div> -->
<!--            <div class="col-lg-6">-->
<!--                <form method="POST" action="{{ route('donate') }}">-->
<!--                @csrf-->
<!--                    <input type="hidden" name="child_id" value="{{ $child->id }}">-->
<!--                    <input type="hidden" name="school_id" value="{{ $child->school_id }}">-->
<!--                    <input type="hidden" name="selected_amount" id="selected_amount" value="">-->
<!--                    @session('success')-->
<!--                        <div class="alert alert-success" role="alert"> -->
<!--                            {{ $value }}-->
<!--                        </div>-->
<!--                    @endsession-->

<!--                    @if ($errors->any())-->
<!--                        <div class="alert alert-danger">-->
<!--                            @foreach ($errors->all() as $error)-->
<!--                                {{ $error }}<br>-->
<!--                            @endforeach-->
<!--                        </div>-->
<!--                    @endif -->
<!--                    <div class="suh-yellow_panel" id="step1" >-->
<!--                        <div class="suh-yellow-h">-->
<!--                            <h1>Donate To <br>-->
<!--                                {{ $child->first_name }}, {{ $child->class_1_name }}</h1>-->
<!--                        </div>-->
<!--                        <div class="price-circle">-->
<!--                            <a href="javascript:void(0)" class="donate_price" data-amount="10">$10</a>-->
<!--                            <a href="javascript:void(0)" class="donate_price" data-amount="25">$25</a>-->
<!--                            <a href="javascript:void(0)" class="donate_price" data-amount="50">$50</a>-->
<!--                            <a href="javascript:void(0)" class="donate_price" data-amount="100">$100</a>-->
<!--                            <a href="javascript:void(0)" class="donate_price" data-amount="200">$200</a>-->
<!--                        </div>-->
<!--                        <div class="others">-->
<!--                            <div class="ed-flex">-->
<!--                                <div class="ed-field ed-blue">-->
<!--                                    <input type="text" id="other_amount" name="other_amount" placeholder="$ Other" required="required">-->
<!--                                </div>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                        <div class="blue-btn">-->
<!--                            <button type="button" id="step_2_button">Donate</button>-->
<!--                        </div>-->
<!--                    </div>-->

<!--                    <div class="suh-yellow_panel" id="step2" style="display: none;">-->
<!--                        <div class="suh-yellow-h">-->
<!--                            <h1>Your Details</h1>-->
<!--                        </div>-->
<!--                        <div class="ed-input">-->
<!--                            <div class="ed-flex">-->
<!--                                <div class="ed-field ed-blue">-->
<!--                                    <input type="text" name="first_name" id="first_name" placeholder="First Name" required="required">-->
<!--                                    <span class="first_name_errors" style="color:red;"></span>-->
<!--                                </div>-->
<!--                            </div>-->
<!--                            <div class="ed-field ed-blue">-->
<!--                                <input type="text"  name="last_name" id="last_name" placeholder="Last Name" required="required">-->
<!--                                <span class="last_name_errors" style="color:red;"></span>-->
<!--                            </div>-->
<!--                            <div class="ed-field ed-blue">-->
<!--                                <input type="email" name="email" id="email" placeholder="Email" required="required">-->
<!--                                <span class="email_errors" style="color:red;"></span>-->
<!--                            </div>-->
<!--                            <div class="ed-field ed-blue">-->
<!--                                <input type="text" name="phone" id="phone" placeholder="Phone Number" required="required">-->
<!--                                <span class="phone_errors" style="color:red;"></span>-->
<!--                            </div>-->
<!--                            <div class="">-->
<!--                                <input type="checkbox" value="1" name="anonymous" id="anonymous">-->
<!--                                Keep my donation anonymous-->
<!--                            </div>-->
<!--                        </div> -->
<!--                        <div class="blue-btn">-->
<!--                            <button type="button" id="step_1_back"><span class="naext"> < </span></button>-->
<!--                            <button type="button" id="step_3_button">Donate <span class="naext"> > </span></button>-->
<!--                        </div>-->
<!--                    </div>-->

<!--                    <div class="suh-yellow_panel" id="step3" style="display: none;">-->
<!--                        <div class="suh-yellow-h">-->
<!--                            <h1>Total Payment <br>$</h1>-->
<!--                        </div>-->
<!--                        <div class="ed-input">-->
<!--                            <div class="ed-flex">-->
<!--                                <div class="ed-field ed-blue">-->
<!--                                    <input type="text" name="total_donation" id="total_donation" readonly placeholder="10.48" required="required">-->
<!--                                </div>-->
<!--                            </div>-->
<!--                            <div class="">-->
<!--                                <input type="checkbox" value="1" name="tax_terms" id="tax_terms" required="required" checked>-->
<!--                                    I agree to Colour Blast Donation T&C’s<br>-->
<!--                                <span id="tax_terms_errors" style="color:red;"></span>-->
<!--                            </div>-->
<!--                            <br><br>-->
<!--                            Includes Bank Processing Fee of 1.8% & $0.30-->
<!--                        </div> -->
<!--                        <div class="blue-btn">-->
<!--                            <button type="button" id="step_2_back"><span> < </span></button>-->
<!--                            <button type="button" id="submit_form">Submit</button>-->
<!--                        </div>-->
<!--                    </div>-->
<!--                </form> -->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</section>-->

<!--<section class="purBadges-sec">-->
<!--    <div class="container">-->
<!--        <div class="badges-back">-->
<!--            <div class="badg-h">-->
<!--                <h1>BADGES EARNT</h1>-->
<!--            </div>-->
<!--            @php $goal_percent = $child->fundraising_goal > 0 ? (($child->funds_raised * 100) / $child->fundraising_goal) : $child->funds_raised @endphp-->
<!--            <div class="row">-->
<!--                <div class="col-lg-2">-->
<!--                    <div class="badg-box">-->
<!--                        <div class="badg-img">-->
<!--                            <img style="opacity: {{ $goal_percent >= 25 ? 1 : 0.2 }};" src="{{ asset('frontend/assets/images/bdg1.png')}}" alt="">-->
<!--                        </div>-->
<!--                        <span>25% Of Goal</span>-->
<!--                    </div>-->
<!--                </div>-->
<!--                <div class="col-lg-2">-->
<!--                    <div class="badg-box">-->
<!--                        <div class="badg-img">-->
<!--                            <img style="opacity: {{ $goal_percent >= 50 ? 1 : 0.2 }};" src="{{ asset('frontend/assets/images/bdg3.png')}}" alt="">-->
<!--                        </div>-->
<!--                        <span>50% Of Goal</span>-->
<!--                    </div>-->
<!--                </div>-->
<!--                <div class="col-lg-2">-->
<!--                    <div class="badg-box">-->
<!--                        <div class="badg-img">-->
<!--                            <img style="opacity: {{ $goal_percent >= 75 ? 1 : 0.2 }};" src="{{ asset('frontend/assets/images/bdg2.png')}}" alt="">-->
<!--                        </div>-->
<!--                        <span>75% Of Goal</span>-->
<!--                    </div>-->
<!--                </div>-->
<!--                <div class="col-lg-2">-->
<!--                    <div class="badg-box">-->
<!--                        <div class="badg-img">-->
<!--                            <img style="opacity: {{ $goal_percent >= 100 ? 1 : 0.2 }};" src="{{ asset('frontend/assets/images/bdg4.png')}}" alt="">-->
<!--                        </div>-->
<!--                        <span>100% Of Goal</span>-->
<!--                    </div>-->
<!--                </div>-->
<!--                <div class="col-lg-2">-->
<!--                    <div class="badg-box">-->
<!--                        <div class="badg-img">-->
<!--                            <img style="opacity: {{ $child->donation_count == 10 ? 1 : 0.2 }};" src="{{ asset('frontend/assets/images/bdg5.png')}}" alt="">-->
<!--                        </div>-->
<!--                        <span>received 10 <br> Donation</span>-->
<!--                    </div>-->
<!--                </div>-->
<!--                <div class="col-lg-2">-->
<!--                    <div class="badg-box">-->
<!--                        <div class="badg-img">-->
<!--                            <img style="opacity: 0.2;" src="{{ asset('frontend/assets/images/bdg6.png')}}" alt="">-->
<!--                        </div>-->
<!--                        <span>highest <br> Fundraiser</span>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</section>-->

<!--<section class="green-table">-->
<!--    <div class="container">-->
<!--        <div class="row">-->
<!--            <div class="col-lg-12">-->
<!--                <div class="toggle-purple">-->
<!--                    <div class="prp1">-->
<!--                        <div class="prp1-h">-->
<!--                            <h1>CLASS AND GROUP LEADER BOARD</h1>-->
<!--                        </div>-->
<!--                        <div class="prp1-lists">-->
<!--                            @for($i=0 ; $i < 5 ; $i++)-->
<!--                                @if(isset($donations[$i]))-->
<!--                                    <div class="prp1-input">-->
<!--                                        <input class="prp1-i1" type="text" name="" id="" value="${{ $donations[$i]['selected_amount'] }}" readonly>-->
<!--                                        @if($donations[$i]['is_anonymous'] == 1)-->
<!--                                            <input class="prp1-i2" type="text" value="Anonymous" readonly>-->
<!--                                        @else-->
<!--                                            <input class="prp1-i2" type="text" name="" id="" value="{{ $donations[$i]['first_name'] }} {{ $donations[$i]['last_name'] }}" readonly>-->
<!--                                        @endif-->
<!--                                    </div> -->
<!--                                @else-->
<!--                                    <div class="prp1-input">-->
<!--                                        <input class="prp1-i1" type="text" name="" id="" value="$-" readonly>-->
<!--                                        <input class="prp1-i2" type="text" name="" id="" value="Awaiting Donation" readonly>-->
<!--                                    </div> -->
<!--                                @endif-->
<!--                            @endfor -->
                             
<!--                        </div>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</section>-->

<!--<section class="note-sec">-->
<!--    <div class="container">-->
<!--        <div class="note-back">-->
<!--            <div class="note-h">-->
<!--                <h1>A NOTE FROM {{ $child->first_name }} {{ substr($child->last_name, 0, 1)}}, {{ $child->class_1_name }}</h1>-->
<!--            </div>-->
<!--            <div class="note-p">-->
<!--                <p>-->
<!--                    <span id="note_line">{{ $child->child_note ?? 'Thank you for helping me raise funds! Your support is greatly appreciated.' }}</span>-->
<!--                    <span id="note_input">-->
<!--                        <select name="child_note" id="child_note" >-->
<!--                            <option vlaue="Lorem ipsum Test 1">Lorem ipsum Test 1</option>-->
<!--                            <option vlaue="Lorem ipsum Test 2">Lorem ipsum Test 2</option>-->
<!--                            <option vlaue="Lorem ipsum Test 3">Lorem ipsum Test 3</option>-->
<!--                            <option vlaue="Lorem ipsum Test 4">Lorem ipsum Test 4</option>-->
<!--                        </select>-->
<!--                    </span>-->
                    <!-- <span id="note_input"><input type="text" name="child_note" id="child_note" value="{{ $child->child_note ?? ''}}" placeholder="Write your note here..."></span>  -->
<!--                    <a type="button" id="note_icon"><i class="fa fa-pencil" aria-hidden="true"></i></a>-->
<!--                    <input type="hidden" name="child_id" id="child_id" value="{{ $child->id }}"> -->
<!--                    <span class="blue-btn"><button type="button" id="note_submit">Submit</button></span>-->
<!--                </p>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</section>-->

<!--<section class="transparent-sec">-->
<!--    <div class="container">-->
<!--        <div class="trans-box">-->
<!--            <div class="trans-h">-->
<!--                <h1>{{ $event->event_name }}</h1>-->
<!--            </div>-->
<!--            <div class="trans-p">-->
<!--                {{ $event->fundraising_goal_reason }}-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</section>-->


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
             
            var amount = parseFloat($('#selected_amount').val());
            var total = ((amount/100) * 1.8) + 0.30;
            total += amount; // Add the original amount
            $('#total_donation').val(total.toFixed(2));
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
                $('#selected_amount').val(val);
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
        $('#note_line').show();
        $('#note_input').hide();
        $('#note_submit').hide();
        $('#note_icon').show();

        $('#note_icon').on('click', function() {

            $('#note_line').hide();
            $('#note_input').show();
            $('#note_icon').hide();
            $('#note_submit').show();
            
        });

        $('#note_submit').on('click', function() {
            child_note = $('#child_note').val();
            child_id = $('#child_id').val();
            $.ajax({
                url: '{{ url("update_note")}}',
                type: 'POST',
                data: { child_note: child_note, child_id:child_id, _token: $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    if(response == true){
                        $('#note_line').text(child_note);
                        $('#note_line').show();
                        $('#note_input').hide();
                        $('#note_submit').hide();
                        $('#note_icon').show();
                    }
                },
                error: function(xhr, status, error) {
                    console.log('Error:', error); // Handle errors
                }
            });
        });
    });


    // Set the end date/time for the sale
    var endDate = new Date("{{ $school->fundraising_end_date.' 23:59:59' }}").getTime(); 
    // Update countdown every second
    var timer = setInterval(function() {
        var now = new Date().getTime();
        var distance = endDate - now;

        if (distance < 0) {
            clearInterval(timer);
            $("#countdown").text("Sale Closed!");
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