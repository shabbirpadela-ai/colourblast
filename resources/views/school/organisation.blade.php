@extends('school.layouts.app')

@section('content') 
<style>
    .saint-p{
        font-family: Open Sans;
        font-weight: 700;
        font-size: 20px;
        line-height: 33px;
        text-align: center;
        color: #fff;
        padding: 10px 50px;
    }
    
    section#profileSearchSection {
    margin-top: -300px;
    margin-bottom: 400px;
}
</style>

<style>

    .header-bottom {
        padding-bottom: 550px;
        background: url(https://initialdemo.com/colourBlast/public/frontend/assets/images/banners/headL.png) no-repeat, 
        url(https://initialdemo.com/colourBlast/public/frontend/assets/images/banners/headR.png) no-repeat;
        background-size: 51%;
        background-position: left top, right top;
        position: relative;
        z-index: 1;
        top: -25px;        
    }
    
    #main{
        display: none;
    }
    
    .mainBox-sec{
        margin-bottom: 300px;
        margin-top: -280px;
        position: relative;
        z-index: 20;
    }
    
    .suh-purple_panel {
        background: unset;
        height: unset;
        /*box-shadow: 0px 3px 15px 5px #0000002e;*/
        /*border-radius: 20px;*/
        /*padding: 30px 0;*/
        /*margin-top: 30px;*/
        /*border-top: 6px solid #5c3869;*/
        /*border-bottom: 6px solid #f1e70d;*/
    }
    
    .main_row{
        display: flex;
        justify-content: space-between;
        margin: 20px 35px 0;
    }
 
.suh-fundraising_panel_heading {
       font-size: 30px;
       font-family: 'Fatfrank3';
       color: #000000;
       letter-spacing: 0.1rem;
       line-height: 40px; 
       font-weight: 400;
       text-align: center;
       margin-bottom: unset; 
       border-bottom: unset; 
       padding-bottom: unset; 
}

.fundraising_closes_times .timer_mz .timer .circle {
    position: relative;
    width: 80px;
    height: 80px;
    border: 1px solid #000;
    border-radius: 50px;
}

.fundraising_closes_times .timer_mz .timer {
    display: flex;
    align-items: center;
    justify-content: space-around;
    margin-top: 10px;
    flex-wrap: wrap;
    gap: 10px; 
}

.fundraising_closes_times .timer_mz .timer .circle .count {
     position: relative; 
    z-index: 5;
    font-family: Fatfrank1;
    font-weight: 400 !important;
    font-size: unset;
    text-align: center;
    text-transform: capitalize;
    display: flex;
    flex-direction: column;
    top: unset; 
    left: unset; 
    right: unset;
}

.circle .count span:nth-child(1){
    font-size: 25px;
    color: #f32085;
    position: relative;
    top: 5px;
}

.circle .count span:nth-child(2){
    font-size: 24px;
    color: #000;
    position: relative;
    top: -1px;
}

.counter-btnIcon {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 10px 0px 0px;
    flex-wrap: wrap;
    gap: 25px;
}

.Counter-socialIcons {
    background: unset;
    padding: unset;
    border-radius: unset;
    box-shadow: unset;
}

.Counter-socialIcons i{
    font-size: 40px;
    color: #fff;
    background: #f1e70d;
    padding: 15px;
    border-radius: 50px;
}

.Counter-socialIcons a{
    margin: 0px 10px;
}

.social_share{
    cursor: pointer;
}

.suh-btn-sponsor {
    background: #f32085;
    font-size: 21px;
    padding: 10px 73px;
    border-radius: 40px;
    border: 0;
    font-family: FatFrank3;
    color: white;
    box-shadow: 0px 3px 0px #951251;
    transition: 0.5s all ease;
}

.suh-btn-sponsor:hover {
    box-shadow: 0px 3px 0px #f32085;
    padding: 10px 73px;
}

.sc2-colm-pink {
    height: unset;
    width: unset;
    display: flex;
    align-items: center;
    gap: 20px;
    background: #ffffff;
    box-shadow: 0px 3px 15px 5px #0000002e;
    border-radius: 20px;
    padding: 5px 20px;
    margin-top: 30px;
    border-top: 6px solid #5c3869;
    border-bottom: 6px solid #f1e70d;
}

.sc2-colm-pink .container{
    height: 100%;
}

.steps {
    display: block;
    margin-bottom: 15px;
    margin-top: 30px;
    margin-bottom: 5px;
    margin-top: 15px;
    display: flex;
    align-items: center;
    gap: 25px;
}

.stp-box {
    display: flex;
    flex-direction: column;
    align-items: center;
    width: unset;
    justify-content: center;
    gap: 15px;
}

.stp-img i{
    position: relative;
    top: -8px;
    font-size: 18px;
    color: #ffffff;
    background: #8dc63f;
    border-radius: 50px;
    padding: 10px 10px;
}

.stp-box h1 {
    font-family: 'Fatfrank3';
    font-weight: 400;
    font-size: 35px;
    color: #000;
    margin-top: 0px; 
    text-align: center;
    white-space: nowrap;
}

.stp-p {
    width: unset;
    margin-top: -10px;
}

.stp-p p {
    font-family: Open Sans;
    font-weight: 500;
    font-size: 22px;
    padding: 10px 0px;
    color: #747474;
    margin-bottom: 0;
    text-align: left;
}

.stp-p p span {
    font-weight: 700;
    color: #000;
}

.hmf-back.hmf-first {
    width: unset;
    background: #ffffff;
    box-shadow: 0px 3px 15px 5px #0000002e;
    border-radius: 20px;
    padding: 15px 0 25px;
    margin-top: 20px;
    border-top: 6px solid #5c3869;
    border-bottom: 6px solid #f1e70d;
    margin-bottom: 15px;
}

.hmf-back.hmf-second {
    width: unset;
    background: #ffffff;
    box-shadow: 0px 3px 15px 5px #0000002e;
    border-radius: 20px;
    padding: 15px 0 25px;
    border-top: 6px solid #5c3869;
    border-bottom: 6px solid #f1e70d;
    margin-top: 10px;
}

.hmf-h h1 {
    font-size: 45px;
    font-family: FatFrank1;
    color: #000;
    letter-spacing: 0.1rem;
    line-height: normal;
    -webkit-text-stroke: 0px !important;
    paint-order: unset;
    text-align: center;
    font-weight: 900;
}

.hmf-p p {
    font-family: "Open Sans";
    font-weight: 700;
    color: #747474;
    font-size: 18px;
    text-align: center;
}

.map-form {
    margin: 0 auto;
    max-width: 40.2rem;
    width: 100%;
    position: relative;
    margin-top: 0px;
}

.map-form input {
    width: 100%;
    background-color: #8abe44;
    border-radius: 40px;
    padding: 15px 160px 15px 70px;
    box-sizing: border-box;
    border: 1px solid #8abe44;
    font-size: 1.6rem;
    line-height: 1.3;
    color: #fff;
    outline: 0;
    font-family: "Open Sans", sans-serif;
    font-optical-sizing: auto;
    font-weight: 700;
    font-style: normal;
}

.find-h h1 {
    font-size: 40px;
    font-family: "FatFrank1", sans-serif;
    color: #f1e70d;
    letter-spacing: 0.1rem;
    line-height: normal;
    -webkit-text-stroke: 7px black !important;
    paint-order: stroke fill;
    text-align: center;
    font-weight: 900;
}

.hmf-btn {
    text-align: center;
    margin: 20px 0 45px;
}

.bar-star {
    width: 6%;
    text-align: center;
}

.bar .progress {
    height: 40px;
    border-radius: 50px;
    background: #fff;
    border: 1px solid black;
}

.bar-flex span {
    font-family: Jelle;
    font-weight: 400;
    text-transform: uppercase;
    white-space: nowrap;
    font-size: 15px;
    color: #004355;
}

.cir-img {
    width: 8%;
    text-align: center;
}

.fund-bar {
    display: flex;
    align-items: center;
    margin: 0 35px;
}

.find-h{
    margin-top: 5px;
}

.center-pic img {
    width: 100%;
    border-radius: 20px;
    margin-top: 0px;
    object-fit: cover;
    height: 260px;
    height: 310px;
}

.threeSider-sec{
    margin-top: 30px;
    background: #ffffff;
    box-shadow: 0px 3px 15px 5px #0000002e;
    border-radius: 20px;
    padding: 20px 20px;
}

.recent-purple {
    margin-top: 40px;
    padding: 35px 20px 40px;
    height: 430px;
    background-size: 100% 94%;
}

.rd-yellow {
    margin-top: 20px;
    padding: 35px 20px 40px;
    height: 430px;
    margin-left: 0;
    background-size: 100% 94%;
}

.toggle-purple {
    height: 430px;
    margin-top: 20px;
    padding: 50px 20px 15px;
    background: url(https://initialdemo.com/colourBlast/public/frontend/assets/images/backgrounds/control-panel.png);
    background-repeat: no-repeat;
    background-size: 100% 97%;
}

.prp1-h h1{
    white-space: normal;
}

.prp1-input {
    width: 100%;
}

.rp-h h1 {
    font-size: 35px;
    margin-top: unset;
    font-family: 'Fatfrank1';
    font-weight: 400;
    line-height: unset;
    text-align: center;
    color: #fff;
    margin-bottom: 0;
    border-bottom: 0px;
}

.rd-yellow-h h1 {
    font-size: 35px;
    margin-top: unset;
    font-family: 'Fatfrank1';
    font-weight: 400 !important;
    line-height: 60px;
    text-align: center;
    color: #000;
    margin-bottom: 0;
    border-bottom: 0px;
}

.prp1-h h1 {
    font-size: 35px;
    margin-top: unset;
    font-family: 'Fatfrank1';
    font-weight: 400;
    line-height: 35px;
    text-align: center;
    color: #fff;
    margin-bottom: 10px;
}

.prp1-input .prp1-i1 {
    width: 18%;
}

.TwoBox {
    display: flex;
    gap: 75px;
    align-items: center;
    justify-content: center;
    margin-top: 40px;
    flex-direction: column;
}

.last-sponsor{
    margin-top: 30px;
    background: #ffffff;
    box-shadow: 0px 3px 15px 5px #0000002e;
    border-radius: 20px;
    padding: 30px 20px 45px;
}

.rp-flex input:nth-child(1),
.rp-flex input:nth-child(2){
    padding: 8px 15px;
    line-height: 22px;
    font-size: 18px;
    font-weight: 600;
}

.prp1-input .prp1-i1,
.prp1-input .prp1-i2{
     padding: 8px 15px;
    line-height: 22px;
    font-size: 18px;
    font-weight: 600;  
}

.pink-heading{
    margin-top: 0px;
}

.pink-heading h1 {
    font-family: 'Fatfrank1';
    font-weight: 900;
    font-size: 35px;
    line-height: 40px;
    text-align: center;
    -webkit-text-stroke: 0px !important;
    paint-order: unset;
    color: #000000;
    letter-spacing: unset;
}

.pink-para p {
    font-family: Open Sans;
    font-weight: 700;
    font-size: 18px;
    line-height: 33px;
    text-align: center;
    color: #747474;
    margin: 20px 0 35px;
    padding: 0;
}

.mainBox-Top {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.saint-back {
    background-image: unset;
    background-repeat: unset;
    width: unset;
    background-size: unset;
    height: unset;
    padding: unset;
    margin: unset;
    width: 100%;
}

.saint-p {
    font-family: Open Sans;
    font-weight: 700;
    font-size: 18px;
    line-height: 33px;
    text-align: center;
    color: #000000;
    padding: 15px 10px 15px;
    margin: 0;
}

.log-h-row{
    /*background: #ffffff;*/
    /*box-shadow: 0px 3px 15px 5px #0000002e;*/
    /*border-radius: 20px;*/
    /*padding: 20px 0 10px;*/
    /*border-top: 6px solid #5c3869;*/
    /*border-bottom: 6px solid #f1e70d;*/
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    margin-top: -130px;
}

.log-h-row .saint-back .saint-p{
    padding: 15px 15px;
    background: #ffffff29;
    box-shadow: 0px 0px 8px 2px #6060608f;
    border-radius: 15px;
    outline: 0;
}

.saint-p.saint-bottom{
    padding: 15px 15px;
    background: #ffffff29;
    box-shadow: 0px 0px 8px 2px #6060608f;
    border-radius: 15px;
    outline: 0;
    margin: 10px 0;
}

.center-pic {
    text-align: center;
    margin-top: 10px;
}

.organ-top-img {
    text-align: center;
    margin-top: unset;
    width: 200px;
    height: auto;
    margin-bottom: 5px;
}

.organ-top-img img {
    width: 100%;
}

.logo-heading {
    display: flex;
    align-items: center;
    justify-content: center;
}

.colorPinkBox {
    padding: 25px 0px 25px;
    width: 100%;
}

.colorGreenBox{
    padding: 25px 0px 25px;
    width: 100%;
}

.colorPink-img img, .colorGreen-img img {
    width: 82%;
}

.colorful-arrow {
    padding: 20px;
    position: absolute;
    bottom: -11%;
}

.full-lengthPurple .rp-flex input:nth-child(1){
    width: 145px;
}

    .help-h2{
       text-align: center;
       background: #644783;
       margin: 15px 0;
       border-radius: 15px;
    }
    .help-h2 h2{    
        color: #fff;
        padding: 15px 15px;
    }
    .share-h-btns h2{
        font-size: 30px;
        font-family: 'Fatfrank3';
        color: #000000;
        letter-spacing: 0.1rem;
        line-height: 40px;
        font-weight: 400;
        text-align: center;
    }

@media screen and (max-width:1399px){
    .saint-h h1 {
       font-size: 50px; 
    }
}

@media screen and (max-width:1199px){
    .saint-h h1 {
       font-size: 40px; 
    }
    .saint-p p {
       font-size: 20px; 
    }
}
</style>

<!--MY NEW WORK START-->

<section class="mainBox-sec" id="organisationSection">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="log-h-row">
                    <div class="organ-top-img">
                        <img src="{{ $school->school_logo ?? "" }}" alt="">
                    </div>
                    <div class="saint-back">
                        <div class="saint-h">
                            <h1>{{ $event->event_name }}</h1>
                        </div>
                        <!--<div class="saint-p">-->
                        <!--    {{ $event->fundraising_goal_reason }}-->
                        <!--</div>-->
                        <div class="saint-p">
                            {{ $event->event_name }} is a welcoming and inclusive school community where students are supported to learn, grow, and thrive. We are proud of the strong connections between our students, families, and staff, and the positive environment we create together each day.
                            Our school places a strong focus on student wellbeing, participation, and creating meaningful learning experiences that extend beyond the classroom. Through events like Colour Blast, we encourage students to come together, build confidence, and take pride in contributing to their school community. 
                            Thank you for supporting our school and being part of our fundraising journey.
                        </div>
                        <!--<div class="help-h2">-->
                        <!--    <h2>HELP US FUNDRAISE</h2>-->
                        <!--</div>-->
                        <!--<div class="saint-p">-->
                        <!--    Funds raised through our Colour Blast event will go directly towards supporting initiatives and resources that enhance student learning and wellbeing at {{ $event->event_name }}.-->
                        <!--    The money raised will help to fund improvements and opportunities across the school, including learning resources, student programs, and facilities that benefit all students. These initiatives support a positive school environment and help create engaging, -->
                        <!--    meaningful experiences both inside and outside the classroom.-->
                        <!--</div>-->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--<div class="container">-->
    <!--    <div class="row">-->
    <!--        <div class="col-lg-8">-->
    <!--            <div class="log-h-row">-->
    <!--                <div class="organ-top-img">-->
    <!--                    <img src="{{ $school->school_logo ?? "" }}" alt="">-->
    <!--                </div>-->
    <!--                <div class="saint-back">-->
    <!--                    <div class="saint-h">-->
    <!--                        <h1>{{ $event->event_name }}</h1>-->
    <!--                    </div>-->
    <!--                    <div class="saint-p">-->
    <!--                        {{ $event->fundraising_goal_reason }}-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--        <div class="col-lg-4">-->
    <!--            <div class="center-pic">-->
    <!--                  <img src="{{ asset('frontend/assets/images/center-img.png')}}" alt="">-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="hmf-back hmf-first">
                    <div class="fund-bar">
                        <div class="cir-img">
                            <img src="{{ $school->school_logo ?? "" }}" alt="">
                        </div>
                        <div class="bar-box">
                            <div class="bar-flex">
                                <span>
                                    Funds Raised ${{ $school_donation->funds_raised ?? "" }}
                                </span>
                                <span>
                                    Goal ${{ $event->fundraising_goal ?? "" }}
                                </span>
                            </div>
                            <div class="bar"> 
                                <div class="progress">
                                    @php
                                        $goal = $event != null ? $event->fundraising_goal : 1;
                                        $raised = $school_donation ? $school_donation->funds_raised : 0;
                                        $percentage = $goal > 0 ? round(($raised * 100) / $goal) : 0;
                                    @endphp

                                    <div class="progress-bar"
                                        style="width: {{ $percentage }}%; background-color:#F32085; position: relative; text-align: center; color: white; font-weight: bold;"
                                        role="progressbar"
                                        aria-valuenow="{{ $raised ?? '' }}"
                                        aria-valuemin="0"
                                        aria-valuemax="{{ $goal ?? '' }}">
                                        {{ $percentage }}%
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bar-star">
                            <img src="{{ asset('frontend/assets/images/star-img.png')}}" alt="">
                        </div>
                    </div>
                    <div class="main_row">
                        <div class="fund-clo-time">
                            @if($school->fundraising_end_date <= \Carbon\Carbon::today()->toDateString())
                            <div class="text-center">
                                <h1 class="suh-fundraising_panel_heading organise-time">FUNDRAISING CLOSED</h1>
                            </div>
                            <div class="text-center">
                                <h1 class="suh-fundraising_panel_heading organise-time mt-2">{{ \Carbon\Carbon::parse($school->fundraising_end_date)->format('F j, Y') }}</h1>
                            </div>
                            @else

                            <div class="text-center">
                                <h2 class="suh-fundraising_panel_heading organise-time">FUNDRAISING CLOSES</h2>
                            </div>

                            <div class="fundraising_closes_times organise-close suh-fundraising_closes_times">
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
                        <div class="share-h-btns">
                            <h2>SHARE THIS PAGE</h2>
                            <div class="counter-btnIcon">
                                <div class="Counter-socialIcons">
                                    <a class="social_share" target="_blank" data-school_id="{{ $school->id }}" data-type="facebook" href="http://www.facebook.com/sharer.php?u={{ url('/profile/?'. base64_encode($school->id))}}">
                                        <i class="fa-brands fa-facebook"></i>
                                    </a>
                                    <a class="social_share" target="_blank" data-school_id="{{ $school->id }}" data-type="email" href="mailto:?subject= Fund Page&body=This is the fundpage url : {{ url('/profile/?'. base64_encode($school->id)) }}">
                                        <i class="fa-solid fa-envelope"></i>
                                    </a>
                                    <a class="social_share" id="copyBtn" data-school_id="{{ $school->id }}" data-type="link" data-url="{{ url('/profile/?'. base64_encode($school->id)) }}">
                                        <i class="fa-solid fa-copy"></i>
                                    </a>
                                </div>
                                <!--<a href="{{ url('/sponsor/?id='.base64_encode($school->id))}}"><button class="suh-btn-sponsor">SPONSORS PAGE</button></a>-->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="saint-p saint-bottom">
                    Funds raised through our Colour Blast event will go directly towards supporting initiatives and resources that enhance student learning and wellbeing at {{ $event->event_name }}.
                    The money raised will help to fund improvements and opportunities across the school, including learning resources, student programs, and facilities that benefit all students. These initiatives support a positive school environment and help create engaging, 
                    meaningful experiences both inside and outside the classroom.
                </div>
            </div>
            <div class="col-lg-8">
                <div class="hmf-back hmf-second">
                    <div class="container">
                        <div class="find-h">
                            <h1>FIND A PROFILE AND DONATE
                            </h1>
                        </div>
                        <div class="find-p">
                            <p>Donations are made to the organisation through participant fundraising pages. Search for a participant's profile by typing their profile name into the search bar
                            </p>
                        </div>
                        <form action="{{ route('state_search')}}" class="map-form" method="POST">
                            @csrf
                            <span>

                                <svg width="25" height="25" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">

                                    <path d="M16.0161 13.8129H15.0615L14.7231 13.4867C15.4783 12.6094 16.0302 11.576 16.3394 10.4606C16.6485 9.34507 16.7073 8.17504 16.5115 7.03419C15.9436 3.67502 13.1402 0.992521 9.7569 0.581688C8.56743 0.431209 7.35931 0.554828 6.22497 0.943087C5.09063 1.33135 4.06014 1.97395 3.21236 2.82173C2.36458 3.66952 1.72197 4.7 1.33371 5.83434C0.945453 6.96868 0.821834 8.17681 0.972313 9.36627C1.38315 12.7496 4.06565 15.5529 7.42481 16.1209C8.56566 16.3167 9.73569 16.2579 10.8512 15.9487C11.9667 15.6396 13 15.0877 13.8773 14.3325L14.2036 14.6709V15.6254L19.339 20.7609C19.8344 21.2563 20.644 21.2563 21.1394 20.7609C21.6348 20.2654 21.6348 19.4559 21.1394 18.9604L16.0161 13.8129ZM8.76606 13.8129C5.75731 13.8129 3.32856 11.3842 3.32856 8.37544C3.32856 5.36669 5.75731 2.93794 8.76606 2.93794C11.7748 2.93794 14.2036 5.36669 14.2036 8.37544C14.2036 11.3842 11.7748 13.8129 8.76606 13.8129Z" fill="white" />

                                </svg>

                            </span>

                            <input type="text" id="myInput" name="keyword" value="{{ $keyword ?? '' }}" placeholder="Search for profile...">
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
                <div class="sc2-colm-pink">
                    <div class="row">
                        <div class="col-lg-12">
                                <div class="steps">
                                    <div class="stp-box">
                                        <h1>Step 1</h1>
                                        <div class="stp-img">
                                            <i class="fa-solid fa-magnifying-glass"></i>
                                        </div>
                                    </div>
                                    <div class="stp-p">
                                        <p><span>SEARCH -</span> Use the search function below to find the fundraising profile you wish to donate to. Alternatively, you can ask the fundraiser for their unique profile link.</p>
                                    </div>
                                </div>
                            </div>
                        <div class="col-lg-12">
                                <div class="steps">
                                    <div class="stp-box">
                                        <h1>Step 2</h1>
                                        <div class="stp-img">
                                            <i class="fa-solid fa-dollar-sign"></i>
                                        </div>
                                    </div>
                                    <div class="stp-p">
                                        <p><span>DONATE -</span> Follow the prompts provided to make your donation. Watch as both the profile and the organisations fundraising balance rise closer to their goal. Your support is greatly appreciated!</p>
                                    </div>
                                </div>
                            </div>
                        <div class="col-lg-12">
                                <div class="steps">
                                    <div class="stp-box">
                                        <h1>Step 3</h1>
                                        <div class="stp-img">
                                            <i class="fa-solid fa-hand-holding-dollar"></i>
                                        </div>
                                    </div>
                                    <div class="stp-p">
                                        <p><span>SHARE -</span> Spread the word about the fundraising profile with friends and family via email, social media, or text. The wider the reach, the more funds you could raise for the organisation's fundraising event.</p>
                                    </div>
                                </div>
                            </div>
                    </div>
                </div>
                <div class="recent-purple full-lengthPurple">
                        <div class="rp-h">
                            <h1>
                                RECENT DONATIONS
                            </h1>
                        </div>
                        @for($i =0; $i < 5; $i++)
                           @if(isset($donations[$i]))
                               <div class="rp-flex">
                                   <input type="text" value="${{ $donations[$i]['selected_amount'] }}" readonly>
                                   <input type="text" value="{{ $donations[$i]['first_name'] }} {{ $donations[$i]['last_name'] }}" readonly>
                               </div>
                           @else
                               <div class="rp-flex">
                                   <input type="text" value="$-" readonly>
                                   <input type="text" value="Awaiting Donation" readonly>
                               </div>
                           @endif
                        @endfor 
                    </div>
            </div>
            <div class="col-lg-4">
                <div class="center-pic">
                      <img src="{{ asset('frontend/assets/images/center-img.png')}}" alt="">
                </div>
                <div class="col-lg-12">
                <!--<div class="suh-purple_panel">-->
                <!--    <div class="main_row" style="justify-content:center">-->
                <!--        @if($school->fundraising_end_date <= \Carbon\Carbon::today()->toDateString())-->
                <!--            <div class="text-center">-->
                <!--                <h1 class="suh-fundraising_panel_heading">FUNDRAISING <br> CLOSED</h1>-->
                <!--            </div>-->
                <!--            <div class="text-center">-->
                <!--                <h1 class="suh-fundraising_panel_heading mt-5">{{ \Carbon\Carbon::parse($school->fundraising_end_date)->format('F j, Y') }}</h1>-->
                <!--            </div>-->
                <!--            @else-->

                <!--            <div class="text-center">-->
                <!--                <h2 class="suh-fundraising_panel_heading">FUNDRAISING <br> CLOSES</h2>-->
                <!--            </div>-->

                <!--            <div class="fundraising_closes_times suh-fundraising_closes_times">-->
                <!--                <div class="timer_mz">-->
                <!--                    <div class="timer">-->
                <!--                        <div class="circle">-->
                <!--                            <div class="count"><span id="days"></span> <span>Days</span></div>-->
                <!--                        </div>-->
                <!--                        <div class="circle">-->
                <!--                            <div class="count"><span id="hours"></span> <span>Hrs</span></div>-->
                <!--                        </div>-->
                <!--                    </div>-->
                <!--                    <div class="timer">-->
                <!--                        <div class="circle">-->
                <!--                            <div class="count"><span id="minutes"></span> <span>Min</span></div>-->
                <!--                        </div>-->
                <!--                        <div class="circle">-->
                <!--                            <div class="count"><span id="seconds"></span> <span>Sec</span></div>-->
                <!--                        </div>-->
                <!--                    </div>-->
                <!--                </div>-->

                <!--            </div>-->

                <!--            @endif-->
                <!--            <div class="counter-btnIcon">-->
                <!--                <div class="Counter-socialIcons">-->
                <!--                    <a class="social_share" target="_blank" data-school_id="{{ $school->id }}" data-type="facebook" href="http://www.facebook.com/sharer.php?u={{ url('/profile/?'. base64_encode($school->id))}}">-->
                <!--                        <i class="fa-brands fa-facebook"></i>-->
                <!--                    </a>-->
                <!--                    <a class="social_share" target="_blank" data-school_id="{{ $school->id }}" data-type="email" href="mailto:?subject= Fund Page&body=This is the fundpage url : {{ url('/profile/?'. base64_encode($school->id)) }}">-->
                <!--                        <i class="fa-solid fa-envelope"></i>-->
                <!--                    </a>-->
                <!--                    <a class="social_share" id="copyBtn" data-school_id="{{ $school->id }}" data-type="link" data-url="{{ url('/profile/?'. base64_encode($school->id)) }}">-->
                <!--                        <i class="fa-solid fa-copy"></i>-->
                <!--                    </a>-->
                <!--                </div>-->
                <!--                <a href="{{ url('/sponsor/?id='.base64_encode($school->id))}}"><button class="suh-btn-sponsor">SPONSORS PAGE</button></a>-->
                <!--            </div>-->
                <!--    </div>-->
                <!--</div>-->
                <div class="TwoBox">
                    <div class="colorPinkBox">
                        <div class="colorPink-img">
                            <img src="{{ asset('frontend/assets/images/colorPink-new.png')}}" alt="">
                        </div>
                        <a href="{{ url('/sponsor/?id='.base64_encode($school->id))}}" class="colorful-arrow">
                            <svg width="25" height="28" viewBox="0 0 25 28" fill="none" xmlns="http://www.w3.org/2000/svg" style="fill: inherit;">
                                <path d="M1.05221 25.0664C0.602107 25.5898 0.661572 26.379 1.18502 26.8291C1.70848 27.2792 2.4977 27.2198 2.94779 26.6963L1.05221 25.0664ZM23.7811 1.90621C23.7292 1.2178 23.1291 0.701787 22.4407 0.753656L11.2225 1.59891C10.5341 1.65078 10.0181 2.25089 10.07 2.93929C10.1218 3.6277 10.7219 4.14371 11.4104 4.09184L21.3821 3.34051L22.1334 13.3122C22.1853 14.0006 22.7854 14.5167 23.4738 14.4648C24.1622 14.4129 24.6782 13.8128 24.6264 13.1244L23.7811 1.90621ZM2.94779 26.6963L23.4824 2.8151L21.5868 1.18515L1.05221 25.0664L2.94779 26.6963Z" fill="inherit"></path>
                            </svg>
                        </a>
                    </div>
                    <div class="colorGreenBox">
                        <div class="colorGreen-img">
                            <img src="{{ asset('frontend/assets/images/colorGreen.png')}}" alt="">
                        </div>
                        <a href="{{ url('/student-parent-registrations?school-id='.base64_encode($school->id))}}" class="colorful-arrow">
                            <svg width="25" height="28" viewBox="0 0 25 28" fill="none" xmlns="http://www.w3.org/2000/svg" style="fill: inherit;">
                                <path d="M1.05221 25.0664C0.602107 25.5898 0.661572 26.379 1.18502 26.8291C1.70848 27.2792 2.4977 27.2198 2.94779 26.6963L1.05221 25.0664ZM23.7811 1.90621C23.7292 1.2178 23.1291 0.701787 22.4407 0.753656L11.2225 1.59891C10.5341 1.65078 10.0181 2.25089 10.07 2.93929C10.1218 3.6277 10.7219 4.14371 11.4104 4.09184L21.3821 3.34051L22.1334 13.3122C22.1853 14.0006 22.7854 14.5167 23.4738 14.4648C24.1622 14.4129 24.6782 13.8128 24.6264 13.1244L23.7811 1.90621ZM2.94779 26.6963L23.4824 2.8151L21.5868 1.18515L1.05221 25.0664L2.94779 26.6963Z" fill="inherit"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <!--<div class="col-lg-4">-->
            <!--    <div class="recent-purple">-->
            <!--            <div class="rp-h">-->
            <!--                <h1>-->
            <!--                    RECENT DONATIONS-->
            <!--                </h1>-->
            <!--            </div>-->
            <!--            @for($i =0; $i < 5; $i++)-->
            <!--               @if(isset($donations[$i]))-->
            <!--                   <div class="rp-flex">-->
            <!--                       <input type="text" value="${{ $donations[$i]['selected_amount'] }}" readonly>-->
            <!--                       <input type="text" value="{{ $donations[$i]['first_name'] }} {{ $donations[$i]['last_name'] }}" readonly>-->
            <!--                   </div>-->
            <!--               @else-->
            <!--                   <div class="rp-flex">-->
            <!--                       <input type="text" value="$-" readonly>-->
            <!--                       <input type="text" value="Awaiting Donation" readonly>-->
            <!--                   </div>-->
            <!--               @endif-->
            <!--            @endfor -->
            <!--        </div>-->
            <!--</div>-->
            <div class="col-lg-6">
                <div class="rd-yellow">
                    <div class="rd-yellow-h">
                        <h1>TOP FUNDRAISER</h1>
                    </div> 
                    @for($i =0; $i < 5; $i++)
                        <div class="prp1-input"> 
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
                <div class="toggle-purple">
                    <div class="prp1">
                        <div class="prp1-h">
                            <h1>CLASS AND GROUP LEADER BOARD</h1>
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
    </div>
</section>

<section id="profileSearchSection" style="display:none;">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="hmf-back">
                    <div class="hmf-h">
                        <h1>HELP ME FUNDRAISE
                        </h1>
                    </div>
                    <div class="hmf-p">
                        <p>We are fundraising this year to be able to build a new building for our senior school.
                        </p>
                    </div>
                    <div class="fund-bar">
                        <div class="cir-img">
                            <img src="{{ $school->school_logo ?? "" }}" alt="">
                        </div>
                        <div class="bar-box">
                            <div class="bar-flex">
                                <span>
                                    Funds Raised ${{ $school_donation->funds_raised ?? "" }}
                                </span>
                                <span>
                                    Goal ${{ $event->fundraising_goal ?? "" }}
                                </span>
                            </div>
                            <div class="bar"> 
                                <div class="progress">
                                    @php
                                        $goal = $event != null ? $event->fundraising_goal : 1;
                                        $raised = $school_donation ? $school_donation->funds_raised : 0;
                                        $percentage = $goal > 0 ? round(($raised * 100) / $goal) : 0;
                                    @endphp

                                    <div class="progress-bar"
                                        style="width: {{ $percentage }}%; background-color:#F32085; position: relative; text-align: center; color: white; font-weight: bold;"
                                        role="progressbar"
                                        aria-valuenow="{{ $raised ?? '' }}"
                                        aria-valuemin="0"
                                        aria-valuemax="{{ $goal ?? '' }}">
                                        {{ $percentage }}%
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bar-star">
                            <img src="{{ asset('frontend/assets/images/star-img.png')}}" alt="">
                        </div>
                    </div>
                    <div class="hmf-btn">
                        <a href=""><button>Donate</button></a>
                    </div>
                    <div class="container">
                        <div class="find-h">
                            <h1>FIND A PROFILE AND DONATE
                            </h1>
                        </div>
                        <div class="find-p">
                            <p>Donations are made to the organisation through participant fundraising pages. Search for a participant's profile by typing their profile name into the search bar
                            </p>
                        </div>
                        <form action="{{ route('state_search')}}" class="map-form" method="POST">
                            @csrf
                            <span>

                                <svg width="25" height="25" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">

                                    <path d="M16.0161 13.8129H15.0615L14.7231 13.4867C15.4783 12.6094 16.0302 11.576 16.3394 10.4606C16.6485 9.34507 16.7073 8.17504 16.5115 7.03419C15.9436 3.67502 13.1402 0.992521 9.7569 0.581688C8.56743 0.431209 7.35931 0.554828 6.22497 0.943087C5.09063 1.33135 4.06014 1.97395 3.21236 2.82173C2.36458 3.66952 1.72197 4.7 1.33371 5.83434C0.945453 6.96868 0.821834 8.17681 0.972313 9.36627C1.38315 12.7496 4.06565 15.5529 7.42481 16.1209C8.56566 16.3167 9.73569 16.2579 10.8512 15.9487C11.9667 15.6396 13 15.0877 13.8773 14.3325L14.2036 14.6709V15.6254L19.339 20.7609C19.8344 21.2563 20.644 21.2563 21.1394 20.7609C21.6348 20.2654 21.6348 19.4559 21.1394 18.9604L16.0161 13.8129ZM8.76606 13.8129C5.75731 13.8129 3.32856 11.3842 3.32856 8.37544C3.32856 5.36669 5.75731 2.93794 8.76606 2.93794C11.7748 2.93794 14.2036 5.36669 14.2036 8.37544C14.2036 11.3842 11.7748 13.8129 8.76606 13.8129Z" fill="white" />

                                </svg>

                            </span>

                            <input type="text" id="myInput" name="keyword" value="{{ $keyword ?? '' }}" placeholder="Search for profile...">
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
            </div>
        </div>
    </div>
    
    <script>
                $('.social_share').click(function(){
            
            var school_id = $(this).attr('data-school-id');
            var type = $(this).attr('data-type');
            
            $.ajax({
                url: '{{ route("social_share")}}',
                type: 'POST',
                data: { child_id: child_id, type: type, _token: $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    return true;
                },
                error: function(xhr, status, error) {
                    console.log('Error:', error); // Handle errors
                }
            });
        });
    </script>
</section>
<!--MY NEW WORK END-->

 <!--<div class="last-sponsor">-->
 <!--                      <div class="pink-heading">-->
 <!--                          <h1>-->
 <!--                              CORPORATE SPONSORSHIP-->
 <!--                          </h1>-->
 <!--                      </div>-->
 <!--                      <div class="pink-para">-->
 <!--                          <p>-->
 <!--                              If you are a corporate sponsor looking to donate directly to the organisation and not through a participant, please visit the organisation's sponsor page.-->
 <!--                          </p>-->
 <!--                      </div>-->
 <!--                      <div class="pink-btn">-->
 <!--                          <button>-->
 <!--                              Sponsor Page-->
 <!--                          </button>-->
 <!--                      </div>-->
 <!--                   </div> -->

<main id="main">
<section class="organisation-top">
    <div class="container">
        <div class="organ-top-img">
            <img src="{{ $school->school_logo ?? "" }}" alt="">
        </div>
    </div>
</section>

<section class="saint-sec">
    <div class="container">
        <div class="saint-back">
            <div class="saint-h">
                <h1>{{ $event->event_name }}</h1>
            </div>
            <div class="saint-p">
                {{ $event->fundraising_goal_reason }}
            </div>
        </div>
    </div>
</section>

<section class="hmf-sec">
    <div class="container">
        <div class="hmf-back">
            <div class="hmf-h">
                <h1>HELP ME FUNDRAISE
                </h1>
            </div>
            <div class="hmf-p">
                <p>We are fundraising this year to be able to build a new building for our senior school.
                </p>
            </div>
            <div class="hmf-btn">
                <a href="{{ url('/sponsor/?id='.base64_encode($school->id))}}"><button>Donate</button></a>
            </div>
            <div class="fund-bar">
                <div class="cir-img">
                    <img src="{{ asset('frontend/assets/images/cir-img.png')}}" alt="">
                </div>
                <div class="bar-box">
                    <div class="bar-flex">
                        <span>
                            Funds Raised ${{ $school_donation->funds_raised ?? "" }}
                        </span>
                        <span>
                            Goal ${{ $event->fundraising_goal ?? "" }}
                        </span>
                    </div>
                    <div class="bar">
                        @php
                            $goal = $event != null ? $event->fundraising_goal : 1;
                            $raised = $school_donation ? $school_donation->funds_raised : 0;
                            $percentage = $goal > 0 ? round(($raised * 100) / $goal) : 0;
                        @endphp

                        <div class="progress">
                            <div class="progress-bar"
                                style="width: {{ $percentage }}%; background-color:#F32085; position: relative; text-align: center; color: white; font-weight: bold;"
                                role="progressbar"
                                aria-valuenow="{{ $raised ?? '' }}"
                                aria-valuemin="0"
                                aria-valuemax="{{ $goal ?? '' }}">
                                {{ $percentage }}%
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bar-star">
                    <img src="{{ asset('frontend/assets/images/star-img.png')}}" alt="">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="pinkThreeStep-sec">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="suh-purple_panel">
                    <div class="main_row" style="justify-content:center">
                         @if($school->fundraising_end_date <= \Carbon\Carbon::today()->toDateString())
                            <div class="text-center">
                                <h1 class="suh-fundraising_panel_heading">FUNDRAISING CLOSED</h1>
                            </div>
                            <div class="text-center">
                                <h1 class="suh-fundraising_panel_heading">{{ \Carbon\Carbon::parse($school->fundraising_end_date)->format('F j, Y') }}</h1>
                            </div>
                        @else
                        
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
                                        <div class="count"><span id="days"></span> Days</div>
                                    </div>
                                    <div class="circle">
                                        <svg>
                                            <circle cx="40" cy="40" r="40" class="progress-ring hours-ring" />
                                            <circle cx="40" cy="40" r="40" id="hours-circle" class="circle-element"></circle>
                                        </svg>
                                        <div class="count"><span id="hours"></span> Hrs</div>
                                    </div>
                                    <div class="circle">
                                        <svg>
                                            <circle cx="40" cy="40" r="40" class="progress-ring minutes-ring" />
                                            <circle cx="40" cy="40" r="40" id="minutes-circle" class="circle-element"></circle>
                                        </svg>
                                        <div class="count"><span id="minutes"></span> Min</div>
                                    </div>
                                    <div class="circle">
                                        <svg>
                                            <circle cx="40" cy="40" r="40" class="progress-ring seconds-ring" />
                                            <circle cx="40" cy="40" r="40" id="seconds-circle" class="circle-element"></circle>
                                        </svg>
                                        <div class="count"><span id="seconds"></span> Sec</div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        @endif
                        <div class="w-100"></div>
                        <div class="col-lg-12 suh-share-page">
                            <p> Share Page </p>
                        </div>
                        <div class="fund-social">
                            <a class="social_share" target="_blank" data-school_id="{{ $school->id }}" data-type="facebook" href="http://www.facebook.com/sharer.php?u={{ url('/profile/?'. base64_encode($school->id))}}">
                                <svg width="50" height="51" viewBox="0 0 50 51" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="25" cy="25.5" r="25" fill="#F1E70D" />
                                    <path d="M27.5 27.375H30.625L31.875 22.375H27.5V19.875C27.5 18.5875 27.5 17.375 30 17.375H31.875V13.175C31.4675 13.1213 29.9287 13 28.3037 13C24.91 13 22.5 15.0712 22.5 18.875V22.375H18.75V27.375H22.5V38H27.5V27.375Z" fill="black" />
                                </svg>
                            </a>

                            <a class="social_share" target="_blank" data-school_id="{{ $school->id }}" data-type="email" href="mailto:?subject= Fund Page&body=This is the fundpage url : {{ url('/profile/?'. base64_encode($school->id)) }}">
                                <svg width="50" height="51" viewBox="0 0 50 51" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="25" cy="25.5" r="25" fill="#F1E70D" />
                                    <path d="M15.6693 34.8327C15.0276 34.8327 14.4785 34.6044 14.0219 34.1478C13.5654 33.6913 13.3367 33.1418 13.3359 32.4993V18.4993C13.3359 17.8577 13.5646 17.3086 14.0219 16.852C14.4793 16.3955 15.0284 16.1668 15.6693 16.166H34.3359C34.9776 16.166 35.5271 16.3947 35.9844 16.852C36.4418 17.3093 36.67 17.8585 36.6693 18.4993V32.4993C36.6693 33.141 36.441 33.6905 35.9844 34.1478C35.5279 34.6052 34.9784 34.8335 34.3359 34.8327H15.6693ZM25.0026 26.666L15.6693 20.8327V32.4993H34.3359V20.8327L25.0026 26.666ZM25.0026 24.3327L34.3359 18.4993H15.6693L25.0026 24.3327ZM15.6693 20.8327V18.4993V32.4993V20.8327Z" fill="black" />
                                </svg>
                            </a>

                            <a class="social_share" id="copyBtn" data-school_id="{{ $school->id }}" data-type="link" data-url="{{ url('/profile/?'. base64_encode($school->id)) }}">
                                <svg width="50" height="51" viewBox="0 0 50 51" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="25" cy="25.5" r="25" fill="#F1E70D" />
                                    <path d="M36.25 21.675C36.237 21.5602 36.2118 21.447 36.175 21.3375V21.225C36.1149 21.0965 36.0347 20.9783 35.9375 20.875L28.4375 13.375C28.3342 13.2778 28.216 13.1976 28.0875 13.1375C28.0502 13.1322 28.0123 13.1322 27.975 13.1375C27.848 13.0647 27.7078 13.0179 27.5625 13H22.5C21.5054 13 20.5516 13.3951 19.8483 14.0983C19.1451 14.8016 18.75 15.7554 18.75 16.75V18H17.5C16.5054 18 15.5516 18.3951 14.8483 19.0983C14.1451 19.8016 13.75 20.7554 13.75 21.75V34.25C13.75 35.2446 14.1451 36.1984 14.8483 36.9017C15.5516 37.6049 16.5054 38 17.5 38H27.5C28.4946 38 29.4484 37.6049 30.1517 36.9017C30.8549 36.1984 31.25 35.2446 31.25 34.25V33H32.5C33.4946 33 34.4484 32.6049 35.1517 31.9017C35.8549 31.1984 36.25 30.2446 36.25 29.25V21.75V21.675ZM28.75 17.2625L31.9875 20.5H30C29.6685 20.5 29.3505 20.3683 29.1161 20.1339C28.8817 19.8995 28.75 19.5815 28.75 19.25V17.2625ZM28.75 34.25C28.75 34.5815 28.6183 34.8995 28.3839 35.1339C28.1495 35.3683 27.8315 35.5 27.5 35.5H17.5C17.1685 35.5 16.8505 35.3683 16.6161 35.1339C16.3817 34.8995 16.25 34.5815 16.25 34.25V21.75C16.25 21.4185 16.3817 21.1005 16.6161 20.8661C16.8505 20.6317 17.1685 20.5 17.5 20.5H18.75V29.25C18.75 30.2446 19.1451 31.1984 19.8483 31.9017C20.5516 32.6049 21.5054 33 22.5 33H28.75V34.25ZM33.75 29.25C33.75 29.5815 33.6183 29.8995 33.3839 30.1339C33.1495 30.3683 32.8315 30.5 32.5 30.5H22.5C22.1685 30.5 21.8505 30.3683 21.6161 30.1339C21.3817 29.8995 21.25 29.5815 21.25 29.25V16.75C21.25 16.4185 21.3817 16.1005 21.6161 15.8661C21.8505 15.6317 22.1685 15.5 22.5 15.5H26.25V19.25C26.25 20.2446 26.6451 21.1984 27.3483 21.9017C28.0516 22.6049 29.0054 23 30 23H33.75V29.25Z" fill="black" />
                                </svg>
                            </a>
                        </div>
                        <div class="col-lg-12 d-flex justify-content-center mt-5">
                            <button class="suh-btn-sponsor">SPONSORS PAGE</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="sc2-colm-pink">
                    <div class="steps">
                        <div class="stp-box">
                            <h1>Step 1</h1>
                            <div class="stp-img">
                                <img src="{{ asset('frontend/assets/icons/sc2-1.png')}}" alt="">
                            </div>
                        </div>
                        <div class="stp-p">
                            <p><span>SEARCH -</span> Use the search function below to find the fundraising profile you wish to donate to. Alternatively, you can ask the fundraiser for their unique profile link.</p>
                        </div>
                    </div>
                    <div class="steps">
                        <div class="stp-box">
                            <h1>Step 2</h1>
                            <div class="stp-img">
                                <img src="{{ asset('frontend/assets/icons/sc2-2.png')}}" alt="">
                            </div>
                        </div>
                        <div class="stp-p">
                            <p><span>SEARCH -</span> Use the search function below to find the fundraising profile you wish to donate to. Alternatively, you can ask the fundraiser for their unique profile link.</p>
                        </div>
                    </div>
                    <div class="steps">
                        <div class="stp-box">
                            <h1>Step 3</h1>
                            <div class="stp-img">
                                <img src="{{ asset('frontend/assets/icons/sc2-3.png')}}" alt="">
                            </div>
                        </div>
                        <div class="stp-p">
                            <p><span>SEARCH -</span> Use the search function below to find the fundraising profile you wish to donate to. Alternatively, you can ask the fundraiser for their unique profile link.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="centerPic-sec">
    <div class="container">
        <div class="center-pic">
            <img src="{{ asset('frontend/assets/images/center-img.png')}}" alt="">
        </div>
    </div>
</section>

<section class="find-sec">
    <div class="container">
        <div class="find-h">
            <h1>FIND A PROFILE AND DONATE
            </h1>
        </div>
        <div class="find-p">
            <p>Donations are made to the organisation through participant fundraising pages. Search for a participant's profile by typing their profile name into the search bar
            </p>
        </div>
        <form action="{{ route('state_search')}}" class="map-form" method="POST">
            @csrf
                <span>

                    <svg width="25" height="25" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">

                        <path d="M16.0161 13.8129H15.0615L14.7231 13.4867C15.4783 12.6094 16.0302 11.576 16.3394 10.4606C16.6485 9.34507 16.7073 8.17504 16.5115 7.03419C15.9436 3.67502 13.1402 0.992521 9.7569 0.581688C8.56743 0.431209 7.35931 0.554828 6.22497 0.943087C5.09063 1.33135 4.06014 1.97395 3.21236 2.82173C2.36458 3.66952 1.72197 4.7 1.33371 5.83434C0.945453 6.96868 0.821834 8.17681 0.972313 9.36627C1.38315 12.7496 4.06565 15.5529 7.42481 16.1209C8.56566 16.3167 9.73569 16.2579 10.8512 15.9487C11.9667 15.6396 13 15.0877 13.8773 14.3325L14.2036 14.6709V15.6254L19.339 20.7609C19.8344 21.2563 20.644 21.2563 21.1394 20.7609C21.6348 20.2654 21.6348 19.4559 21.1394 18.9604L16.0161 13.8129ZM8.76606 13.8129C5.75731 13.8129 3.32856 11.3842 3.32856 8.37544C3.32856 5.36669 5.75731 2.93794 8.76606 2.93794C11.7748 2.93794 14.2036 5.36669 14.2036 8.37544C14.2036 11.3842 11.7748 13.8129 8.76606 13.8129Z" fill="white" />

                    </svg>

                </span>

                <input type="text" id="myInput"  name="keyword" value="{{ $keyword ?? '' }}" placeholder="Search for profile...">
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
</section>

<section class="purpYellow-sec">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="recent-purple">
                    <div class="rp-h">
                        <h1>
                            RECENT DONATIONS
                        </h1>
                    </div>
                    @for($i =0; $i < 5; $i++)
                        @if(isset($sponsors[$i]))
                            <div class="rp-flex">
                                <input type="text" value="${{ $sponsors[$i]['sponsor_fee'] }}" readonly> 
                                <input type="text" value="{{ $sponsors[$i]['first_name'] }} {{ $sponsors[$i]['last_name'] }}" readonly>
                            </div>
                        @else
                            <div class="rp-flex">
                                <input type="text" value="$-" readonly>
                                <input type="text" value="Awaiting Donation" readonly>
                            </div>
                        @endif 
                    @endfor 
                 
                </div>
            </div>
            <div class="col-lg-6">
                <div class="rd-yellow">
                    <div class="rd-yellow-h">
                        <h1>RECENT DONATIONS</h1>
                    </div>
                    @for($i =0; $i < 5; $i++)
                        @if(isset($donations[$i]))
                            <div class="rp-flex">
                                <input type="text" value="${{ $donations[$i]['selected_amount'] }}" readonly> 
                                <input type="text" value="{{ $donations[$i]['first_name'] }} {{ $donations[$i]['last_name'] }}" readonly>
                            </div>
                        @else
                            <div class="rp-flex">
                                <input type="text" value="$-" readonly>
                                <input type="text" value="Awaiting Donation" readonly>
                            </div>
                        @endif 
                    @endfor 
                </div>
            </div>
        </div>
    </div>
</section>

<section class="togg-sec">
    <div class="container">
        <div class="row togg-row">
            <div class="col-lg-8">
                <div class="tgg-h">
                    <h1>Here Is The Table</h1>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="toggle-container">
                    <input type="checkbox" id="toggleBtn" hidden>
                    <label for="toggleBtn" class="toggle-switch"></label>
                </div>
            </div>
        </div>
    </div>
    <div id="toggleDiv">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="toggle-purple">
                        <div class="prp1">
                            <div class="prp1-h">
                                <h1>CLASS AND GROUP LEADER BOARD</h1>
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
        <div class="container container-table-2">
            <div class="row">
                <div class="col-lg-12">
                    <div class="toggle-purple">
                        <div class="prp1">
                            <div class="prp1-h">
                                <h1>FUNDRAISER LEADER BOARD</h1>
                            </div>
                            <div class="prp1-lists">
                                @for($i =0; $i < 5; $i++)
                                    @if(isset($class_donations[$i]))
                                        <div class="prp1-input">
                                            <input class="prp1-i1" type="text" value="${{ $class_donations[$i]->total_amount }}" readonly>  
                                            <input class="prp1-i2" type="text" value="{{ $class_donations[$i]->first_name }} {{ substr( $class_donations[$i]->last_name, 0, 1) }}, {{ $class_donations[$i]->class_name }} " readonly>
                                        </div>
                                    @else
                                        <div class="prp1-input">
                                            <input class="prp1-i1" type="text" value="$-" readonly>
                                            <input class="prp1-i2" type="text" value="Awaiting Donation" readonly> 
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
</section>

<section class="help-sec">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="help-heading-img">
                    <img src="{{ asset('frontend/assets/images/help.png')}}" alt="">
                </div>
            </div>
            <div class="col-lg-6"></div>
        </div>
    </div>
</section>

<section class="downPink-sec">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="pink-heading">
                    <h1>
                        CORPORATE SPONSORSHIP
                    </h1>
                </div>
                <div class="pink-para">
                    <p>
                        If you are a corporate sponsor looking to donate directly to the organisation and not through a participant, please visit the organisation's sponsor page.
                    </p>
                </div>
                <div class="pink-btn">
                    <button>
                        Sponsor Page
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="colorful-sec">
    <div class="container">
        <div class="TwoBox">
            <div class="colorPinkBox">
                <div class="colorPink-img">
                    <img src="{{ asset('frontend/assets/images/colorPink.png')}}" alt="">
                </div>
                <a href="" class="colorful-arrow">
                    <svg width="25" height="28" viewBox="0 0 25 28" fill="none" xmlns="http://www.w3.org/2000/svg" style="fill: inherit;">
                        <path d="M1.05221 25.0664C0.602107 25.5898 0.661572 26.379 1.18502 26.8291C1.70848 27.2792 2.4977 27.2198 2.94779 26.6963L1.05221 25.0664ZM23.7811 1.90621C23.7292 1.2178 23.1291 0.701787 22.4407 0.753656L11.2225 1.59891C10.5341 1.65078 10.0181 2.25089 10.07 2.93929C10.1218 3.6277 10.7219 4.14371 11.4104 4.09184L21.3821 3.34051L22.1334 13.3122C22.1853 14.0006 22.7854 14.5167 23.4738 14.4648C24.1622 14.4129 24.6782 13.8128 24.6264 13.1244L23.7811 1.90621ZM2.94779 26.6963L23.4824 2.8151L21.5868 1.18515L1.05221 25.0664L2.94779 26.6963Z" fill="inherit"></path>
                    </svg>
                </a>
            </div>
            <div class="colorGreenBox">
                <div class="colorGreen-img">
                    <img src="{{ asset('frontend/assets/images/colorGreen.png')}}" alt="">
                </div>
                <a href="" class="colorful-arrow">
                    <svg width="25" height="28" viewBox="0 0 25 28" fill="none" xmlns="http://www.w3.org/2000/svg" style="fill: inherit;">
                        <path d="M1.05221 25.0664C0.602107 25.5898 0.661572 26.379 1.18502 26.8291C1.70848 27.2792 2.4977 27.2198 2.94779 26.6963L1.05221 25.0664ZM23.7811 1.90621C23.7292 1.2178 23.1291 0.701787 22.4407 0.753656L11.2225 1.59891C10.5341 1.65078 10.0181 2.25089 10.07 2.93929C10.1218 3.6277 10.7219 4.14371 11.4104 4.09184L21.3821 3.34051L22.1334 13.3122C22.1853 14.0006 22.7854 14.5167 23.4738 14.4648C24.1622 14.4129 24.6782 13.8128 24.6264 13.1244L23.7811 1.90621ZM2.94779 26.6963L23.4824 2.8151L21.5868 1.18515L1.05221 25.0664L2.94779 26.6963Z" fill="inherit"></path>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>
</main>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const path = window.location.pathname; // page ka URL path
  const org = document.getElementById("organisationSection");
  const search = document.getElementById("profileSearchSection");

  if (path.includes("profile_search")) {
    // agar URL /profile_search se aaya hai
    org.style.display = "none";
    search.style.display = "block";
  } else {
    // agar URL /organisation se aaya hai
    org.style.display = "block";
    search.style.display = "none";
  }
});
</script>


<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script>
    document.getElementById("toggleBtn").addEventListener("change", function() {
        document.getElementById("toggleDiv").style.display = this.checked ? "block" : "none";
    });

    $(document).ready(function() {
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

        $('#copyBtn').click(function () {
            var link = $('#copyBtn').attr('data-url');
            // Create a temporary input to copy
            var tempInput = $("<input>");
            $("body").append(tempInput);
            tempInput.val(link).select();
            document.execCommand("copy");
            tempInput.remove();

        });


        $('.social_share').click(function(){
            
            var school_id = $(this).attr('data-school-id');
            var type = $(this).attr('data-type');
            
            $.ajax({
                url: '{{ route("social_share")}}',
                type: 'POST',
                data: { child_id: child_id, type: type, _token: $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    return true;
                },
                error: function(xhr, status, error) {
                    console.log('Error:', error); // Handle errors
                }
            });
        });
    }); 

    $(document).ready(function() {
        $('#myUL').hide();

        // function myFunction() {
        // Show the list

        $('#myInput').keyup(function() {
            $('#myUL').show();

            // Loop through all list items
            let filter = $('#myInput').val(); // or any source of your filter string

            $('#myUL li').each(function() {
                let txtValue = $(this).find('a').text();

                if (txtValue.toLowerCase().includes(filter.toLowerCase())) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });
            // Hide list when clicking outside
    $(document).click(function(event) {
        if (!$(event.target).closest('#myInput, #myUL').length) {
            $('#myUL').hide();
        }
    });

    });
</script>
@endsection