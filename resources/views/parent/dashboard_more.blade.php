@extends('parent.layouts.app')

@section('content')

<style>
     .header-bottom-parent {
        height:500px;
    }
    .unique-goal-board h3{
        text-transform: uppercase;
    }
    .footer-sec {
        z-index: 0;
    }
</style>

<section class="header-bottom-parent">
</section>
<!--=================================================================================================================-->

<section class="new-pageSec">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <section class="greenOwl-sec">
                    <div class="container">
                        @if($childs)
                            <div class="row newpage-col"> 
                                <div class="col-lg-4">
                                   <div class="bigImage-pd-page">
                                        <div id="big-image">
                                            <img src="{{ $first_child->avatar ?? '' }}" alt="Selected">
                                        </div>
                                        <div class="fourbtns-newpage">
                                            <div>
                                                <button class="edit-btn pageid-open-btn">Edit</button>
                                                <a href="{{ url('/profile/?'.$school->campaign_name.'/'.$first_child->child_profile_url)}}"><button class="">Profile Page</button></a>
                                            </div>
                                            <div>
                                                <button class="">Change Size</button>
                                                <button class="">Size Guide</button>
                                            </div>
                                        </div>
                                    </div>
                                    
                                </div>
                                <div class="col-lg-8">
                                    <!-- Page ID Popup -->
                                    <div class="pageid-popup" style="display: none;">
                                        <div class="pageid-popup-overlay"></div>
                                        <div class="pageid-popup-content">
                                            <button class="pageid-popup-close">&times;</button>
                                            <h2 class="pageid-popup-heading">Edit Participant Details</h2>
                                            <form method="POST" action="{{ route('updateChild') }}">
                                                @csrf
                                                <div class="pageid-popup-box">
                                                    <div class="participant-popup">
                                                        <div class="pp-pFlex">
                                                            <div class="pp-field">
                                                                <label>Parent First Name</label>
                                                                <input type="" name="" id="" value="" class="" />
                                                            </div>
                                                            <div class="pp-field">
                                                                <label>Parent Last Name</label>
                                                                <input type="" name="" id="" value="" class="" />
                                                            </div>
                                                        </div>
                                                        <div class="pp-pFlex">
                                                            <div class="pp-field">
                                                                <label>Fundraiser Nickname</label>
                                                                <input type="" name="" id="" value="" class="" />
                                                            </div>
                                                            <div class="pp-field">
                                                                <label>Class/Group 1</label>
                                                                <input type="" name="" id="" value="" class="" />
                                                            </div>
                                                        </div>
                                                        <div class="pp-pFlex">
                                                            <div class="pp-field">
                                                                <label>Class/Group 2</label>
                                                                <input type="" name="" id="" value="" class="" />
                                                            </div>
                                                            <div class="pp-field">
                                                                <label>Fundraising Goal</label>
                                                                <input type="text" name="fundraising_goal" id="fundraising_goal_input" value="{{ $first_child->fundraising_goal ?? '' }}" class="pageid-popup-input" />
                                                                <input type="hidden" name="child_id" id="child_id_input" value="{{ $first_child->id ?? '' }}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <button class="pageid-popup-update" type="submit">UPDATE</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
            
                                    <form class="owl-form-newpage">
                                        <div class="owl-form-row">
                                            <!--<div class="owl-form-group">-->
                                            <!--    <label class="form-label">Profile Name</label>-->
                                            <!--    <input type="text" class="owl-form-control" id="name" value="{{ $first_child->first_name ?? '' }} {{ $first_child->last_name ?? '' }}">-->
                                            <!--</div>-->
                                            <div class="owl-form-group">
                                                <label class="form-label">First Name<i class="fa-solid fa-pen-to-square pageid-open-btn"></i></label>
                                                <input type="text" class="owl-form-control" id="fname" value="{{ $first_child->first_name ?? '' }}">
                                            </div>
                                            <div class="owl-form-group">
                                                <label class="form-label">Last Name<i class="fa-solid fa-pen-to-square pageid-open-btn"></i></label>
                                                <input type="text" class="owl-form-control" id="lname" value="{{ $first_child->last_name ?? '' }}">
                                            </div>
                                            <div class="owl-form-group">
                                                <label class="form-label">Nick name<i class="fa-solid fa-pen-to-square pageid-open-btn"></i></label>
                                                <input type="text" class="owl-form-control" id="nickname" value="{{ $first_child->nickname ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="owl-form-row">
                                            <div class="owl-form-group">
                                                <label class="form-label">Class/Group 1<i class="fa-solid fa-pen-to-square pageid-open-btn"></i></label>
                                                <input type="text" class="owl-form-control" id="class_1" value="{{ $first_child->class_1_name ?? '' }}">
                                            </div>
                                            <div class="owl-form-group">
                                                <label class="form-label">Class/Group 2<i class="fa-solid fa-pen-to-square pageid-open-btn"></i></label>
                                                <input type="text" class="owl-form-control" id="class_2" value="{{ $first_child->class_2_name ?? '' }} - {{ $first_child->class_3_name ?? '' }} - {{ $first_child->class_4_name ?? '' }}">
                                            </div>
                                            <div class="owl-form-group">
                                                <label class="form-label">Class/Group 3<i class="fa-solid fa-pen-to-square pageid-open-btn"></i></label>
                                                <input type="text" class="owl-form-control" id="" value="--">
                                            </div>
                                        </div>
                                        <div class="owl-form-row">
                                            <!--<div class="owl-form-group">-->
                                            <!--    <label class="form-label">FUNDRAISING GOAL</label>-->
                                            <!--    <input type="text" class="owl-form-control" id="fundraising_goal" value="${{ $first_child->fundraising_goal ?? '' }}">-->
                                            <!--</div>-->
                                            <div class="owl-form-group">
                                                <label class="form-label">Class/Group 4<i class="fa-solid fa-pen-to-square pageid-open-btn"></i></label>
                                                <input type="text" class="owl-form-control" id="" value="--">
                                            </div>
                                            <div class="owl-form-group">
                                                <label class="form-label">T-Shirt<i class="fa-solid fa-pen-to-square pageid-open-btn"></i></label>
                                                <input type="text" class="owl-form-control" id="" value="Size 12">
                                            </div>
                                            <div class="owl-form-group">
                                                <label class="form-label">Bucket Hat<i class="fa-solid fa-pen-to-square pageid-open-btn"></i></label>
                                                <input type="text" class="owl-form-control" id="" value="Yes">
                                            </div>
                                        </div>
                                        <div class="owl-form-row totalLast-newpage">
                                            <div class="owl-form-group">
                                                <label class="form-label">Profile Name</label>
                                                <input type="text" class="owl-form-control" value="{{ $first_child->first_name ?? '' }} {{ $first_child->class_1_name ?? '' }} {{ $first_child->class_3_name ?? '' }}">
                                            </div>
                                            <div class="owl-form-group final-size">
                                                <label class="form-label">T-Shirt</label>
                                                <input type="text" class="owl-form-control" id="" value="Size 12">
                                            </div>
                                        </div>
                                    </form>
                                   
                                </div>
                                <div class="col-lg-12">
                                    <div class="board-container">
                                        <!-- Class Fundraising Leaderboard -->
                                        <div class="unique-class-board">
                                            <h3>CLASS FUNDRAISING LEADERBOARD</h3>
                                            @for($i = 0; $i < 5; $i++)
                                                <div class="unique-class-bar">
                                                    @if(isset($class_donations[$i]))
                                                        <span>{{ $class_donations[$i]->class_name ?? 'Class' }}</span>
                                                        <div class="unique-class-progress">
                                                            <div class="unique-class-progress-fill class{{ $i+1 }}"></div>
                                                        </div>
                                                        <span>${{ $class_donations[$i]->total_amount ?? '-' }}</span>
                                                    @else
                                                        <span>Awaiting</span>
                                                        <div class="unique-class-progress">
                                                            <div class="unique-class-progress-fill class{{ $i+1 }}"></div>
                                                        </div>
                                                        <span>$-</span>
                                                    @endif
                                                </div>
                                            @endfor
                                        </div>
                                    
                                        <!-- Individual Leaderboard -->
                                        <div class="unique-ind-board">
                                            <h3>INDIVIDUAL <br> LEADERBOARD</h3>
                                            @for($i = 0; $i < 5; $i++)
                                                <div class="unique-ind-bar">
                                                    @if(isset($fundraiser_donations[$i]))
                                                        <span>
                                                            {{ $fundraiser_donations[$i]->first_name ?? '' }}
                                                            {{ substr($fundraiser_donations[$i]->last_name ?? '', 0, 1) }},
                                                            {{ $fundraiser_donations[$i]->class_name ?? 'Class' }}
                                                        </span>
                                                        <div class="unique-ind-progress">
                                                            <div class="unique-ind-progress-fill ind{{ $i+1 }}"></div>
                                                        </div>
                                                        <span>${{ $fundraiser_donations[$i]->total_amount ?? '-' }}</span>
                                                    @else
                                                        <span>Awaiting</span>
                                                        <div class="unique-ind-progress">
                                                            <div class="unique-ind-progress-fill ind{{ $i+1 }}"></div>
                                                        </div>
                                                        <span>$-</span>
                                                    @endif
                                                </div>
                                            @endfor
                                        </div>
                                    </div>
                                    <div class="unique-goal-board">
                                        <h3>{{ $first_child->first_name ?? '' }} {{ $first_child->last_name ?? '' }}'s FUND RAISING</h3>
                                        <div class="circle-and-donation">
                                            <div class="goal-one">
                                                <div class="goal-info">
                                                  <div class="goal-labels">
                                                      <label>Donations Received</label>
                                                      <input class="" type="text" name="" id="child_raised" value="${{ $first_child->funds_raised ?? '-' }}" readonly>
                                                  </div>
                                                  <div class="goal-labels">
                                                      <label>Donations to hit Goal</label>
                                                      <input class="" type="text" name="" id="child_goal" value="${{ $first_child->fundraising_goal ?? '' }}">
                                                  </div>
                                                </div>
                                                <div class="goal-labels2">
                                                    <label>Gift Card Credit</label>
                                                    <input class="" type="text" name="" id="" value="-">
                                                </div>
                                                <div class="goal-buttons">
                                                    <div>
                                                        <a href="{{ url('/sponsor/?id='.base64_encode($school->id))}}"><button class="donate">Make a Donation</button></a>
                                                        <a href="{{ url('/faq')}}"><button class="faqs">Incentive FAQs</button></a>
                                                    </div>
                                                    <div class="gb-pro-btn">
                                                        <a href="{{ url('/profile/?'.$school->campaign_name.'/'.$first_child->child_profile_url)}}"><button class="profile">{{ $first_child->first_name ?? '' }} {{ $first_child->last_name ?? '' }} Profile Page</button></a>
                                                         <!--<a href="{{ url('/sponsor/?id='.base64_encode($school->id))}}"><button class="sponsor">SPONSOR TO SCHOOL</button></a>-->
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="circleWrap">
                                            <div class="circleImage">
                                              <img src="{{ $first_child->avatar ?? '' }}" alt="Selected">
                                            </div>
                                            <div class="circleProgress">
                                                <svg class="progressSvg" width="160" height="160">
                                                  <circle class="progressBg" cx="80" cy="80" r="70" />
                                                  <circle class="progressFill" cx="80" cy="80" r="70" />
                                                </svg>
                                                <div class="progressLabel">0%</div>
                                            </div>
                                          </div>
                                        </div>
                                    </div>                 
                                </div>
                            </div>
                        @endif
                    </div>
                </section>
                <section class="inc-sec">
                    <div class="container">
                        <div class="inc-back">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="inc-h">
                                        <h1>Incentive Stars
                                        </h1>
                                    </div>
                                    <div class="inc-p">
                                        <p>Fundraisers are highly appreciated and rewarded for their efforts. The value of the gift card credit increases as the funds raised reach higher milestones.
                                        </p>
                                    </div>
                                    <div class="incBtm-p">
                                        <p>Gift card credit will be emailed to the email <br> address you have registered with by <strong>10/04/2026</strong>
                                        </p>
                                    </div>
                                    <div class="inc-read">
                                        <!--<a href="">Read More</a>-->
                                        <a href="javascript:void(0)" id="readMoreBtn">Read More</a>
                                    </div>
                                    
                                    <!-- Popup -->
                                    <div class="read-popup" id="readPopup">
                                        <div class="read-popup-overlay"></div>
                                        <div class="read-popup-box">
                                            <span class="read-popup-close">&times;</span>
                                            <p>
                                                Fundraisers are highly appreciated and in our rewards fundraising program, are rewarded for their efforts.
                                                The value of the gift card credit increases as the funds raised reach higher milestones. Here's a breakdown
                                                of how it all works:<br><br>
                                    
                                                <strong>First Star:</strong> When you raise $20.00, you earn your first star and receive a $5.00 gift card credit<br>
                                                <strong>Second Star:</strong> Upon reaching $40.00 in total funds raised, you earn your second star and are rewarded with a $10.00 gift card.<br>
                                                <strong>Additional Stars:</strong> For every subsequent $20.00 you raise, you earn another star and receive an additional $5.00 in gift card credit.<br><br>
                                    
                                                As you continue to raise more money, you earn more incentive stars, unlocking even greater rewards for your dedication and hard work.
                                                By the date advertised on your dashboard, your gift card credit will be delivered to the email address you registered with.
                                                The gift card credit can be used at hundreds of online and in-store retailers.
                                            </p>
                                        </div>
                                    </div>
                                    
                                    <div class="inc-starsLine">
                                        <div class="stars">
                                            <img src="{{ asset('frontend/assets/images/star-fill.png')}}" alt="">
                                        </div>
                                        <div class="stars">
                                            <img src="{{ asset('frontend/assets/images/star-fill.png')}}" alt="">
                                        </div>
                                        <div class="stars stars-low">
                                            <img src="{{ asset('frontend/assets/images/star-fill.png')}}" alt="">
                                        </div>
                                        <div class="stars stars-low">
                                            <img src="{{ asset('frontend/assets/images/star-fill.png')}}" alt="">
                                        </div>
                                        <div class="stars stars-low">
                                            <img src="{{ asset('frontend/assets/images/star-fill.png')}}" alt="">
                                        </div>
                                    </div>
                                    <div class="incBtm-h">
                                        <h1>Gift Card Credit <br> Earned <span>$</span>20.00
                                        </h1>
                                    </div>
                                    
                                </div>
                                <div class="col-lg-6">
                                    <div class="incBtm-img">
                                        <img src="{{ asset('frontend/assets/images/inc-btm.png')}}" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
            <div class="col-lg-4">
                <section class="badges-sec">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="badges-pink">
                                    @if($school->fundraising_end_date <= \Carbon\Carbon::today()->toDateString())
                                    <div class="fundCloseDate-h">
                                        <div class="bg-h">
                                            <h1>FUNDRAISING CLOSED</h1>
                                        </div>
                                        <div class="bg-h">
                                            <h1>{{ \Carbon\Carbon::parse($school->fundraising_end_date)->format('F j, Y') }}</h1>
                                        </div>
                                    </div>
                                    @else
                                        <div class="bg-h">
                                            <h1>FUNDRAISING CLOSES
                                            </h1>
                                        </div>
                                        <div class="timer_mz">
                                            <div class="timer">
                                                <div class="circle">
                                                    <svg>
                                                        <circle cx="40" cy="40" r="40" class="progress-ring days-ring"></circle>
                                                        <circle cx="40" cy="40" r="40" id="days-circle" class="circle-element"></circle>
                                                    </svg>
                                                    <div class="count"><span id="days"></span><br> Days</div>
                                                </div>
                                                <div class="circle">
                                                    <svg>
                                                        <circle cx="40" cy="40" r="40" class="progress-ring hours-ring"></circle>
                                                        <circle cx="40" cy="40" r="40" id="hours-circle" class="circle-element"></circle>
                                                    </svg>
                                                    <div class="count"><span id="hours"></span><br> Hrs</div>
                                                </div>
                                                <div class="circle">
                                                    <svg>
                                                        <circle cx="40" cy="40" r="40" class="progress-ring minutes-ring"></circle>
                                                        <circle cx="40" cy="40" r="40" id="minutes-circle" class="circle-element"></circle>
                                                    </svg>
                                                    <div class="count"><span id="minutes"></span><br> Min</div>
                                                </div>
                                                <div class="circle">
                                                    <svg>
                                                        <circle cx="40" cy="40" r="40" class="progress-ring seconds-ring"></circle>
                                                        <circle cx="40" cy="40" r="40" id="seconds-circle" class="circle-element"></circle>
                                                    </svg>
                                                    <div class="count"><span id="seconds"></span><br> Sec</div>
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="bgPink-share">
                                                    <h3>SHARE THIS PAGE</h3>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="socials">
                                                    <span>
                                                        <a class="social_share" target="_blank" data-child-id="{{ $first_child->id }}" data-type="facebook" href="http://www.facebook.com/sharer.php?u={{ url('/profile/?'. $school->campaign_name.'/'.$first_child->child_profile_url)}}">
                                                            <svg width="50" height="51" viewBox="0 0 50 51" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <circle cx="25" cy="25.5" r="25" fill="#F1E70D" />
                                                                <path d="M27.5 27.375H30.625L31.875 22.375H27.5V19.875C27.5 18.5875 27.5 17.375 30 17.375H31.875V13.175C31.4675 13.1213 29.9287 13 28.3037 13C24.91 13 22.5 15.0712 22.5 18.875V22.375H18.75V27.375H22.5V38H27.5V27.375Z" fill="black" />
                                                            </svg>
                                                        </a>
                                                    </span>
                                                    <span>
                                                        <a class="social_share" target="_blank" data-child-id="{{ $first_child->id }}" data-type="email" href="mailto:?subject= Fund Page&body=This is the fundpage url : {{ url('/profile/?'. $school->campaign_name.'/'.$first_child->child_profile_url) }}">
                                                            <svg width="50" height="51" viewBox="0 0 50 51" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <circle cx="25" cy="25.5" r="25" fill="#F1E70D" />
                                                                <path d="M15.6693 34.8327C15.0276 34.8327 14.4785 34.6044 14.0219 34.1478C13.5654 33.6913 13.3367 33.1418 13.3359 32.4993V18.4993C13.3359 17.8577 13.5646 17.3086 14.0219 16.852C14.4793 16.3955 15.0284 16.1668 15.6693 16.166H34.3359C34.9776 16.166 35.5271 16.3947 35.9844 16.852C36.4418 17.3093 36.67 17.8585 36.6693 18.4993V32.4993C36.6693 33.141 36.441 33.6905 35.9844 34.1478C35.5279 34.6052 34.9784 34.8335 34.3359 34.8327H15.6693ZM25.0026 26.666L15.6693 20.8327V32.4993H34.3359V20.8327L25.0026 26.666ZM25.0026 24.3327L34.3359 18.4993H15.6693L25.0026 24.3327ZM15.6693 20.8327V18.4993V32.4993V20.8327Z" fill="black" />
                                                            </svg>
                                                        </a>
                                                    </span>
                                                    <span>
                                                        <a class="social_share" id="copyBtn" data-child-id="{{ $first_child->id }}" data-type="link" data-url="{{ url('/profile/?'. $school->campaign_name.'/'.$first_child->child_profile_url) }}">
                                                            <svg width="50" height="51" viewBox="0 0 50 51" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <circle cx="25" cy="25.5" r="25" fill="#F1E70D" />
                                                                <path d="M36.25 21.675C36.237 21.5602 36.2118 21.447 36.175 21.3375V21.225C36.1149 21.0965 36.0347 20.9783 35.9375 20.875L28.4375 13.375C28.3342 13.2778 28.216 13.1976 28.0875 13.1375C28.0502 13.1322 28.0123 13.1322 27.975 13.1375C27.848 13.0647 27.7078 13.0179 27.5625 13H22.5C21.5054 13 20.5516 13.3951 19.8483 14.0983C19.1451 14.8016 18.75 15.7554 18.75 16.75V18H17.5C16.5054 18 15.5516 18.3951 14.8483 19.0983C14.1451 19.8016 13.75 20.7554 13.75 21.75V34.25C13.75 35.2446 14.1451 36.1984 14.8483 36.9017C15.5516 37.6049 16.5054 38 17.5 38H27.5C28.4946 38 29.4484 37.6049 30.1517 36.9017C30.8549 36.1984 31.25 35.2446 31.25 34.25V33H32.5C33.4946 33 34.4484 32.6049 35.1517 31.9017C35.8549 31.1984 36.25 30.2446 36.25 29.25V21.75V21.675ZM28.75 17.2625L31.9875 20.5H30C29.6685 20.5 29.3505 20.3683 29.1161 20.1339C28.8817 19.8995 28.75 19.5815 28.75 19.25V17.2625ZM28.75 34.25C28.75 34.5815 28.6183 34.8995 28.3839 35.1339C28.1495 35.3683 27.8315 35.5 27.5 35.5H17.5C17.1685 35.5 16.8505 35.3683 16.6161 35.1339C16.3817 34.8995 16.25 34.5815 16.25 34.25V21.75C16.25 21.4185 16.3817 21.1005 16.6161 20.8661C16.8505 20.6317 17.1685 20.5 17.5 20.5H18.75V29.25C18.75 30.2446 19.1451 31.1984 19.8483 31.9017C20.5516 32.6049 21.5054 33 22.5 33H28.75V34.25ZM33.75 29.25C33.75 29.5815 33.6183 29.8995 33.3839 30.1339C33.1495 30.3683 32.8315 30.5 32.5 30.5H22.5C22.1685 30.5 21.8505 30.3683 21.6161 30.1339C21.3817 29.8995 21.25 29.5815 21.25 29.25V16.75C21.25 16.4185 21.3817 16.1005 21.6161 15.8661C21.8505 15.6317 22.1685 15.5 22.5 15.5H26.25V19.25C26.25 20.2446 26.6451 21.1984 27.3483 21.9017C28.0516 22.6049 29.0054 23 30 23H33.75V29.25Z" fill="black" />
                                                            </svg>
                                                        </a>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    <div class="blueBox">
                                        <div class="bb-h">
                                            <h2>RECENT DONATIONS TO <span id="donation_name">{{ $first_child->first_name ?? '' }} {{ $first_child->last_name ?? '' }}</span>
                                            </h2>
                                        </div>
                                        @for($i=0 ; $i < 3 ; $i++)
                                            @if(isset($donations[$i]))
                                                <div class="bb-inputs" style="margin-bottom: 10px;">
                                                    <input type="text" value="${{ $donations[$i]['selected_amount'] }}" readonly>
                                                    @if($donations[$i]['is_anonymous'] == 1)
                                                        <input type="text" value="Anonymous" readonly>
                                                    @else
                                                        <input type="text" value="{{ $donations[$i]['first_name'] }} {{ $donations[$i]['last_name'] }}" readonly>
                                                    @endif
                                                </div> 
                                            @else
                                                <div class="bb-inputs" style="margin-bottom: 10px;">
                                                    <input type="text" value="$-">
                                                    <input type="text" value="Awaiting Donation">
                                                </div>
                                            </a>
                                            @endif
                                        @endfor  
                                        <div class="bb-btn">
                                            <button>Donation List</button>
                                        </div>
                                    </div> 
                                </div>
                            </div>
                            <div class="col-lg-12">
                    <div class="badges-green">
                        <div class="bg-h">
                            <h1>BADGES EARNT</h1>
                        </div>
                        <div class="bgs-tick row">
                            <div class="badges col-lg-4">
                                <div class="bgs-inner">
                                    <div class="bg-img">
                                        @php $fb_opacity = $first_child->facebook_count > 0 ? 'opacity: 1;' : 'opacity: 0.2;' @endphp
                                        <img id="facebook_count"  style="{{ $fb_opacity ?? ''}}" src="{{ asset('frontend/assets/images/tick.png')}}" alt="">
                                    </div>
                                        <span>Shared Profile on Facebook</span>
                                </div>
                            </div>
                            <div class="badges col-lg-4">
                                <div class="bgs-inner">
                                    <div class="bg-img">
                                        @php $email_opacity = $first_child->email_count > 0 ? 'opacity: 1;' : 'opacity: 0.2;' @endphp
                                        <img id="email_count"  style="{{ $email_opacity ?? ''}}" src="{{ asset('frontend/assets/images/tick.png')}}" alt="">
                                    </div>
                                        <span>Shared Profile on Email
                                        </span>
                                </div>
                            </div>
                            <div class="badges col-lg-4">
                                <div class="bgs-inner">
                                    <div class="bg-img">
                                        @php $link_opacity = $first_child->link_count > 0 ? 'opacity: 1;' : 'opacity: 0.2;' @endphp
                                        <img id="link_count" style="{{ $link_opacity ?? '' }}" src="{{ asset('frontend/assets/images/tick.png')}}" alt="">
                                    </div>
                                        <span>Shared Profile Link
                                        </span>
                                </div>
                            </div>
                        </div>
                        <div class="bgs-list row">
                            <div class="badges col-lg-4">
                                <div class="bgs-inner">
                                    <div class="bg-img">
                                        @php $goal_percent = $first_child->fundraising_goal > 0 ? (($first_child->funds_raised * 100) / $first_child->fundraising_goal) : $first_child->funds_raised @endphp
                                        <img id="goal_25" style="opacity: {{ $goal_percent >= 25 ? 1 : 0.2 }};" src="{{ asset('frontend/assets/images/bdg1.png')}}" alt="">
                                    </div>
                                        <span>25% Of Fundraising Goal Reached
                                        </span>
                                </div>
                            </div>
                            <div class="badges col-lg-4">
                                <div class="bgs-inner">
                                    <div class="bg-img">
                                        <img id="goal_50" style="opacity: {{ $goal_percent >= 50 ? 1 : 0.2 }};" src="{{ asset('frontend/assets/images/bdg2.png')}}" alt="">
                                    </div>
                                        <span>50% Of Fundraising Goal Reached
                                        </span>
                                </div>
                            </div>
                            <div class="badges col-lg-4">
                                <div class="bgs-inner">
                                    <div class="bg-img">
                                        <img id="goal_75" style="opacity: {{ $goal_percent >= 75 ? 1 : 0.2 }};" src="{{ asset('frontend/assets/images/bdg3.png')}}" alt="">
                                    </div>
                                        <span>75% Of Fundraising Goal Reached
                                        </span>
                                </div>
                            </div>
                        </div>
                        <div class="bgs-list row">
                            <div class="badges col-lg-4">
                                <div class="bgs-inner">
                                    <div class="bg-img">
                                        <img id="goal_100" style="opacity: {{ $goal_percent >= 100 ? 1 : 0.2 }};" src="{{ asset('frontend/assets/images/bdg4.png')}}" alt="">
                                    </div>
                                        <span>100% Of Fundraising Goal Reached
                                        </span>
                                </div>
                            </div>
                            <div class="badges col-lg-4">
                                <div class="bgs-inner">
                                    <div class="bg-img">
                                        <img id="donations_10" style="opacity: {{ $first_child->donation_count == 10 ? 1 : 0.2 }} ;" src="{{ asset('frontend/assets/images/bdg5.png')}}" alt="">
                                    </div>
                                        <span>10 Donations Received
                                        </span>
                                </div>
                            </div>
                            <div class="badges col-lg-4">
                                <div class="bgs-inner">
                                    <div class="bg-img">
                                        <img style="opacity: 0.2;" src="{{ asset('frontend/assets/images/bdg6.png')}}" alt="">
                                    </div>
                                        <span>Highest Fundraiser
                                        </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                        </div>
                    </div>
                </section>
                <div class="newpage-purple">
                    <div class="pTop newpage-pTop">
                        <div class="top-logo">
                            <img src="{{ $school->school_logo }}" alt="">
                        </div>
                        <div class="top-heading text-center">
                            <h1>{{ $event->event_name }}</h1>
                        </div>
                    </div>
                    <div class="newpage-schoolMain">
                        <a href="{{ url('organisation?id='. base64_encode($school->id) ) }}"><button>School Main Fundraising</button></a>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</section>

<!--=================================================================================================================-->

<script>
function updateProgress(fundsRaised, goal) {
  const circle = document.querySelector('.progressFill');
  const label = document.querySelector('.progressLabel');
  const radius = 70;
  const circumference = 2 * Math.PI * radius;

  circle.style.strokeDasharray = circumference;

  let percent = 0;
  if (goal > 0) {
    percent = Math.round((fundsRaised / goal) * 100);
  }

  const offset = circumference - (percent / 100) * circumference;
  circle.style.strokeDashoffset = offset;

  label.textContent = percent + '%';
}

updateProgress(
  {{ $first_child->funds_raised ?? 0 }},
  {{ $first_child->fundraising_goal ?? 0 }}
);


// Read more Popup
document.getElementById("readMoreBtn").onclick = function () {
    document.getElementById("readPopup").style.display = "block";
};

document.querySelector(".read-popup-close").onclick = function () {
    document.getElementById("readPopup").style.display = "none";
};

document.querySelector(".read-popup-overlay").onclick = function () {
    document.getElementById("readPopup").style.display = "none";
};
</script>

@endsection