@extends('parent.layouts.app')

@section('content')

<style>
    .header-bottom-parent {
        height:500px;
    }
    .new-register-receipt {
        margin-bottom: 320px;
    }
    .topLogo-eventsec {
       margin-top: -270px;
    }
    .pTop{
        display: flex;
        justify-content: center;
        align-items: center;
        position: relative;
        z-index: 10;
    }
    .top-logo{
        padding: unset;
        width: 30%;
    } 
    .top-logo img{
        width: 80%;
    }
    .required_error {
        color: red;
        font-size: large;
        display: none;
    }
    a {
        text-decoration : none;
    }
    .lineGreen,
    .linePink,
    .lineBlue,
    .linePurple,
    .lineYellow{
        width: 100%;
    }
    .sTest-h h2 {
        margin-bottom: 43px;
    }
    .nav {
       display: flex;
       justify-content: center;
       align-items: center;
       margin-top: 100px;
    }
    .content {
      display: none;
      text-align: center;
      font-size: 20px;
      padding: 30px;
      border-radius: 8px;
      margin-bottom: 300px;
    }
    .content.active {
      display: block;
    }
    .nav2{
        padding: 0px 0;
        background-image: url(https://initialdemo.com/colourBlast/public/frontend/assets/images/backgrounds/note-back.png);
        background-repeat: no-repeat;
        width: 85%;
        padding: 15px 30px 15px;
        background-size: 100% 100%;
        margin: 40px auto 0;
        position: relative;
        z-index: 20;
    }
    .nav2 button{
        border: 0;
        border-radius: 0px;
        font-size: 20px;
        font-family: 'FatFrank1';
        color: #fff;
        line-height: 0px;
        background: unset;
        margin: 0 5px;
    }
   .nav2 button:hover{
       background: transparent;
   }
   .nav2 button.active{
       color: #f1e70d;
       background: transparent;
   }
   .nav2 a{
      border: 0;
      border-radius: 0px;
      font-size: 20px;
      font-family: 'FatFrank1';
      color: #fff;
      line-height: 0px;
      background: unset;
      margin: 0 8px;
    }
   .nav2 a:hover{
       background: transparent;
   }
   .nav2 a.active{
       color: #f1e70d;
       background: transparent;
   }
   .trouble-sec.content{
       padding: 260px 0 280px;
       margin-bottom: unset;
   }
</style>

<section class="header-bottom-parent">
</section>

<div class="parent-Top-container container">
    <div class="topLogo-eventsec">
        <div class="row">
            <div class="col-lg-6">
                <div class="pTop parentTopdash">
                    <div class="top-logo parent-dashTop">
                        <img src="{{ $school->school_logo }}" alt="">
                    </div>
                    <div class="top-heading parent-dashTopheading text-center">
                        <h1>PARENT <br> DASHBOARD</h1>
                        <a href="{{ url('organisation?id='. base64_encode($school->id) ) }}"><button>School Main Fundraising</button></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="new-eventsec">
                    <div class="container">
                        <div class="ed-bgrd">
                            <div class="ed-input">
                                <div class="ed-flex">
                                    <div class="ed-field">
                                        <input type="text" value="Event Name:" disabled>
                                    </div>
                                    <div class="ed-field ed-blue">
                                        <input type="text" value="{{ $event != null ? $event->event_name : ''}}" disabled>
                                    </div>
                                </div>
                                <div class="ed-flex">
                                    <div class="ed-field">
                                        <input type="text" value="Event Date:" disabled>
                                    </div>
                                    <div class="ed-field ed-blue">
                                        <input type="text" value="{{ $event != null ? \Carbon\Carbon::parse($event->event_date)->format('d/m/Y') : ''}}" disabled>
                                    </div>
                                </div>
                                <div class="ed-flex">
                                    <div class="ed-field">
                                        <input type="text" value="Registration Close Date:" disabled>
                                    </div>
                                    <div class="ed-field ed-blue">
                                        <input type="text" value="{{ $event != null ? \Carbon\Carbon::parse($event->registration_close_date)->format('d/m/Y'): '' }}" disabled>
                                    </div>
                                </div>
                                <div class="ed-flex">
                                    <div class="ed-field">
                                        <input type="text" value="Fundraising Close Date:" disabled>
                                    </div>
                                    <div class="ed-field ed-blue">
                                        <input type="text" value="{{ $event != null ? \Carbon\Carbon::parse($event->merchandise_order_close_date)->format('d/m/Y') : '' }}" disabled>
                                    </div>
                                </div>
                                <div class="ed-flex">
                                    <div class="ed-field">
                                        <input type="text" value="Merchandise Order Close Date:" disabled>
                                    </div>
                                    <div class="ed-field ed-blue">
                                        <input type="text" value="{{ $event != null ? \Carbon\Carbon::parse($event->merchandise_order_close_date)->format('d/m/Y') : '' }}" disabled>
                                    </div>
                                </div>
                            </div>
                            <!--<a href="{{ route('corporate') }}">Corporate Page</a>-->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="new-register-receipt">
    <div class="container nrr-container">
        <div class="row">
            <div class="col-lg-6">
                <div class="container nrr-col-container">
                    <div class="ed-bgrd">
                        <div class="ed-h">
                            <h1>
                                REGISTERING PARENT OR GUARDIAN DETAILS
                            </h1>
                        </div>
                        <div class="ed-input">
                            <div class="ed-flex">
                                <div class="ed-field">
                                    <input type="text" value="First Name:" disabled>
                                </div>
                                <div class="ed-field ed-blue eb-new">
                                    <input type="text" value="{{ $parent->first_name }}" disabled>
                                </div>
                            </div>
                            <div class="ed-flex">
                                <div class="ed-field">
                                    <input type="text" value="Last Name:" disabled>
                                </div>
                                <div class="ed-field ed-blue eb-new">
                                    <input type="text" value="{{ $parent->last_name }}" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="ed-input">
                            <div class="ed-flex">
                                <div class="ed-field">
                                    <input type="text" value="Email:" disabled>
                                </div>
                                <div class="ed-field ed-blue eb-new">
                                    <input type="text" value="{{ $parent->email }}" disabled>
                                </div>
                            </div>
                            <div class="ed-flex">
                                <div class="ed-field">
                                    <input type="text" value="Phone:" disabled>
                                </div>
                                <div class="ed-field ed-blue eb-new">
                                    <input type="text" value="{{ $parent->phone }} " disabled>
                                </div>
                            </div>
                        </div>
                        <div class="ed-btn">
                            <button onclick="openModal()">Edit</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                 <div class="container nrr-col-container">
                    <div class="ed3-bgrd">
                        <div class="ed3-h">
                            <h1>
                                RESOURCES
                            </h1>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="ed3-inputs">
                                    <div class="ed3-field">
                                        <input type="text" value="View Receipt" readonly unselectable="on" onmousedown="return false;" style="user-select: none; pointer-events: none;">
                                        <button>Download</button>
                                    </div>
                                    <div class="ed3-field">
                                        <input type="text" value="FAQ’S" readonly unselectable="on" onmousedown="return false;" style="user-select: none; pointer-events: none;">
                                        <a href="{{ url('/faq')}}"><button>Page</button></a>
                                    </div>
                                    <div class="ed3-field">
                                        <input type="text" value="Event Flyer" readonly unselectable="on" onmousedown="return false;" style="user-select: none; pointer-events: none;">
                                        <button>Download</button>
                                    </div>
                                    <div class="ed3-field">
                                        <input type="text" value="Gift Card List" readonly unselectable="on" onmousedown="return false;" style="user-select: none; pointer-events: none;">
                                        <button disabled>Download</button>
                                    </div>
                                </div>
                            </div>
                            <!--<div class="col-lg-2">-->
                            <!--    <div class="ed3-inputs">-->
                            <!--        <div class="ed3-btns">-->
                            <!--            <a href="{{ route('invoice') }}" target="_blank"><button>RECEIPT</button></a>-->
                            <!--        </div>-->
                            <!--        <div class="ed3-btns">-->
                            <!--            <a href="{{ route('parent-faqs') }}" target="_blank"><button>FAQ’s</button></a>-->
                            <!--        </div>-->
                            <!--        <div class="ed3-btns">-->
                            <!--            <a href="{{ $school->event_flyer ?? "" }}" target="_blank"><button>LETTER</button></a>-->
                            <!--        </div>-->
                            <!--    </div>-->
                            <!--</div>-->
                            <div class="col-lg-6">
                                <div class="ed3-inputs">
                                    <div class="ed3-field">
                                        <input type="text" value="User Support" readonly unselectable="on" onmousedown="return false;" style="user-select: none; pointer-events: none;">
                                        <a href="{{ url('/user-enquiry')}}"><button>Page</button></a>
                                    </div>
                                    <div class="ed3-field">
                                        <input type="text" value="Sponsorship Form" readonly unselectable="on" onmousedown="return false;" style="user-select: none; pointer-events: none;">
                                        <button>Download</button>
                                    </div>
                                    <div class="ed3-field">
                                        <input type="text" value="Change Password" readonly unselectable="on" onmousedown="return false;" style="user-select: none; pointer-events: none;">
                                        <button>Change</button>
                                    </div>
                                    <div class="ed3-field">
                                        <input type="text" value="Add a Participant" readonly unselectable="on" onmousedown="return false;" style="user-select: none; pointer-events: none;">
                                        <button>Add</button>
                                    </div>
                                </div>
                            </div>
                            <!--<div class="col-lg-2">-->
                            <!--    <div class="ed3-inputs">-->
                            <!--        <div class="ed3-btns">-->
                            <!--            <button onclick="openModal()">UPDATE</button>-->
                            <!--        </div>-->
                            <!--        <div class="ed3-btns">-->
                            <!--            <button onclick="openPasswordModal()">CHANGE</button>-->
                            <!--        </div>-->
                            <!--        <div class="ed3-btns">-->
                            <!--            <button>ADD</button>-->
                            <!--        </div>-->
                            <!--    </div>-->
                            <!--</div>-->
                        </div>
                    </div>
                </div>
                <!-- Password Popup Modal -->
                <div class="password-modal-overlay" id="passwordModal">
                    <div class="password-modal-box">
                        <form class="password_update" method="POST" action="{{ route('password_update') }}">
                        @csrf
                            <button type="button" class="password-close-btn" onclick="closePasswordModal()">✕</button>
                            <h2 class="password-modal-title">EDIT PARENT DETAILS</h2>
            
                            <div class="password-modal-content">
                                <div class="password-field">
                                    <label>Old Password</label>
                                    <input type="password" id="old_password" name="old_password" placeholder="Old Password" required/>
                                    <span class="required_error" id="old_password_error">This field is required</span>
                                </div>
                                <div class="password-field">
                                    <label>New Password</label>
                                    <input type="hidden" name="email" value="{{ $parent->email }}"/>
                                    <input type="password" id="password" name="password" placeholder="New Password" required/>
                                    <span class="required_error" id="password_error">This field is required</span>
                                </div>
                                <div class="password-field wide">
                                    <label>Confirm Password</label>
                                    <input type="password" id="password-confirm" placeholder="Confirm Password" name="password_confirmation" required/>
                                    <span class="required_error" id="password-confirm_error">This field is required</span>
                                </div>
                            </div>
            
                            <button class="password-update-btn" >Update</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="greyTop-h">
                <h1>REGISTERED PARTICIPANTS(1)
                </h1>
            </div>
        </div>
        <div class="row flow-row">
            <div class="col-lg-4 dynamic-card">
                <div class="container">
                    <section class="greenOwl-sec">
                    <div class="container">
                        @if($childs)
                            <div class="row"> 
                                <div class="col-lg-12 text-center">
                                   <div class="bigImage-twofields">
                                        <div id="big-image">
                                            <img src="{{ $first_child->avatar ?? '' }}" alt="Selected">
                                        </div>
                                        <div class="noAndbtn">
                                            <div class="big-image-down" id="child_name">{{ $first_child->first_name ?? "" }} {{ $first_child->last_name ?? "" }}</div>
                                            <button class="edit-btn pageid-open-btn">EDIT</button>
                                        </div>
                                    </div>
                                    
                                </div>
                                <div class="col-lg-12">
                                    <div class="owl-carousel owl-theme">
                                        @foreach($childs as $child)
                                            <div class="item" data-child-id="{{ $child->id ?? "" }}" 
                                            data-child-name="{{ $child->first_name ?? '' }} {{ $child->last_name ?? '' }}"  
                                            data-child-fname="{{ $child->first_name ?? '' }}" 
                                            data-child-lname="{{ $child->last_name ?? '' }}" 
                                            data-child-class_1="{{ $child->class_1_name ?? '' }}"
                                            data-child-class_2="{{ $child->class_2_name ?? '' }}"
                                            data-child-class_3="{{ $child->class_3_name ?? '' }}"
                                            data-child-class_4="{{ $child->class_4_name ?? '' }}"
                                            data-child-nickname="{{ $child->nickname ?? '' }}"
                                            data-child-fundraising_goal="{{ $child->fundraising_goal ?? '' }}"
                                            data-child-tshirt_size="{{ $child->tshirt_size ?? '' }}"
                                            data-child-hat_size="{{ $child->hat_size ?? '' }}"
                                            data-child-funds_raised="{{ $child->funds_raised ?? '' }}"
                                            data-child-facebook_count="{{ $child->facebook_count ?? '' }}"
                                            data-child-email_count="{{ $child->email_count ?? '' }}"
                                            data-child-link_count="{{ $child->link_count ?? '' }}"
                                            data-child-donation_count="{{ $child->donation_count ?? '' }}" 
                                            data-full="{{ $child->avatar ?? '' }}"
                                            data-child_profile_url="{{ $child->child_profile_url ?? '' }}"  >
            
                                                <!--<img src="{{ $child->avatar ?? '' }}" />-->
                                                <!--{{ $child->first_name ?? "" }} {{ $child->last_name ?? "" }}-->
                                            </div>
                                        @endforeach
                                    </div>
            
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
            
                                    <form>
                                        <div class="owl-form">
                                            <label class="form-label">Profile Name</label>
                                            <input type="text" class="owl-form-control" id="name" value="{{ $first_child->first_name ?? '' }} {{ $first_child->last_name ?? '' }}">
                                        </div>
                                        <div class="owl-form-row">
                                            <div class="owl-form-group">
                                                <label class="form-label">First Name</label>
                                                <input type="text" class="owl-form-control" id="fname" value="{{ $first_child->first_name ?? '' }}">
                                            </div>
                                            <div class="owl-form-group">
                                                <label class="form-label">Last Name</label>
                                                <input type="text" class="owl-form-control" id="lname" value="{{ $first_child->last_name ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="owl-form-row">
                                            <div class="owl-form-group">
                                                <label class="form-label">Class/Group 1</label>
                                                <input type="text" class="owl-form-control" id="class_1" value="{{ $first_child->class_1_name ?? '' }}">
                                            </div>
                                            <div class="owl-form-group">
                                                <label class="form-label">Nickname</label>
                                                <input type="text" class="owl-form-control" id="nickname" value="{{ $first_child->nickname ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="owl-form-row">
                                            <div class="owl-form-group">
                                                <label class="form-label">Class/Group 2</label>
                                                <input type="text" class="owl-form-control" id="class_2" value="{{ collect([$first_child->class_2_name, $first_child->class_3_name, $first_child->class_4_name])->filter()->implode(' - ') }}">
                                            </div>
                                            <div class="owl-form-group">
                                                <label class="form-label">FUNDRAISING GOAL</label>
                                                <input type="text" class="owl-form-control" id="fundraising_goal" value="${{ $first_child->fundraising_goal ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="owl-form-row">
                                            <div class="owl-form-group">
                                                <label class="form-label">T-Shirt</label>
                                                <input type="text" class="owl-form-control" id="" value="Size 12">
                                            </div>
                                            <div class="owl-form-group">
                                                <label class="form-label">Bucket Hat</label>
                                                <input type="text" class="owl-form-control" id="" value="Yes">
                                            </div>
                                        </div>
                                    </form>
                                    <div class="formBottom-btns">
                                        <a href="{{ url('/profile/?'.$school->campaign_name.'/'.$first_child->child_profile_url)}}"><button class="pd1">DONATE NOW</button></a>
                                        <a href="{{ route('parentDashboardMore') }}"><button class="pd2">PARTICIPANT DASHBOARD</button></a>
                                    </div>
                                    <div class="share-newdesign">
                                        <h2>Share Profile</h2>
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
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </section>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="content" id="grey-section">
   @if($first_child != null)
   <div class="grey-section">
      <div class="">
    <section class="mo-sec">
        <div class="container">
            <div class="mo-back">
                <div class="mo-h">
                    <h1>MERCHANDISE ORDER
                    </h1>
                </div>
                <form method="POST" action="{{ route('updateChild') }}">
                    @csrf
                    @if($school->merch_order_end_date <= \Carbon\Carbon::today()->toDateString() || ($first_child->tshirt_size == null && $first_child->hat_size == null)) 
                        @php   
                            $disable = "disabled=disabled"; 
                        @endphp
                    @endif
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="sTest-h">
                                <h2><span id="merch_fname">{{ $first_child->first_name ?? "" }}</span> <br> <span id="merch_lname">{{ $first_child->last_name ?? "" }}</span></h2>
                            </div>
                            <div class="size-btn">
                                <button {{ $disable ?? "" }}>CHANGE SIZE</button>
                                <input type="hidden" name="child_id" id="child_id_merch" value="{{ $first_child->id ?? '' }}">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="size-inputs">
                                <label for="">T-Shirt</label> 
                                <select class="c-dropdown dropdown-select" name="tshirt_size" id="tshirt_size" {{ $disable ?? "" }}>
                                    <option value="">Choose</option>
                                    <option value="Size 5" {{ isset($first_child->tshirt_size) && $first_child->tshirt_size == 'Size 5' ? 'selected=selected' : "" }}>Size 5</option>
                                    <option value="Size 7" {{ isset($first_child->tshirt_size) && $first_child->tshirt_size == 'Size 7' ? 'selected=selected' : "" }}>Size 7</option>
                                    <option value="Size 9" {{ isset($first_child->tshirt_size) && $first_child->tshirt_size == 'Size 9' ? 'selected=selected' : "" }}>Size 9</option>
                                    <option value="Size 12" {{ isset($first_child->tshirt_size) && $first_child->tshirt_size == 'Size 12' ? 'selected=selected' : "" }}>Size 12</option>
                                    <option value="Size Xs" {{ isset($first_child->tshirt_size) && $first_child->tshirt_size == 'Size Xs' ? 'selected=selected' : "" }}>Size Xs</option>
                                    <option value="Size S" {{ isset($first_child->tshirt_size) && $first_child->tshirt_size == 'Size S' ? 'selected=selected' : "" }}>Size S</option>
                                    <option value="Size M" {{ isset($first_child->tshirt_size) && $first_child->tshirt_size == 'Size M' ? 'selected=selected' : "" }}>Size M</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="size-inputs">
                                <label for="">Bucket Hat</label>
                                <select class="c-dropdown dropdown-select" name="hat_size" id="hat_size" {{ $disable ?? "" }}> 
                                    <option value="">Choose</option> 
                                    <option value="2" {{ isset($first_child->hat_size) && $first_child->hat_size == '2' ? 'selected=selected' : "" }}>2</option> 
                                    <option value="3" {{ isset($first_child->hat_size) && $first_child->hat_size == '3' ? 'selected=selected' : "" }}>3</option> 
                                    <option value="4" {{ isset($first_child->hat_size) && $first_child->hat_size == '4' ? 'selected=selected' : "" }}>4</option> 
                                </select>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
    <section class="sallyPurple-sec">
        <div class="container">
            <div class="sallyPurple-back">
                <div class="sallyPurple-h">
                    <h1 id="purple_name">{{ $first_child->first_name ?? '' }} {{ $first_child->last_name ?? '' }}</h1>
                </div>
                <div class="sallyPurple-text">
                    <p>
                        We are fundraising this year to be able to build a new building for our senior school.
                    </p>
                </div>
                <div class="sallyPurple-btn">
                    <a id="profile_url" href="{{ url('/profile/?'.$school->campaign_name.'/'.$first_child->child_profile_url)}}"><button>PROFILE PAGE</button></a>
                </div>
                <div class="fund-bar">
                    <div class="cir-img">
                        <img id="profile_page_image" src="{{ $first_child->avatar ?? '' }}" alt="">
                    </div>
                    <div class="bar-box">
                        <div class="bar-flex">
                            <span>
                                Funds Raised $<span id="child_raised">{{ $first_child->funds_raised ?? '' }}</span>
                            </span>
                            <span>
                                Goal $<span id="child_goal">{{ $first_child->fundraising_goal ?? '' }}</span>
                            </span>
                        </div>
                        <div class="bar">
                            <div class="progress">
                                <div class="progress-bar" style="width: {{ $first_child->fundraising_goal > 0 ? ($first_child->funds_raised * 100) / $first_child->fundraising_goal : $first_child->funds_raised }}%; background-color:#F32085" role="progressbar" aria-valuenow="{{ $first_child->funds_raised ?? '' }}" aria-valuemin="0" aria-valuemax="{{ $first_child->fundraising_goal ?? '' }}"></div>
                            </div>
                        </div>
                    </div>
                    <div class="bar-star">
                        <img src="{{ asset('frontend/assets/icons/star.png')}}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
   </div>
</div>

<!--<section class="trouble-sec content" id="trouble-sec">-->
<!--    <div class="container">-->
<!--        <div class="trouble-text">-->
<!--            <h1>-->
<!--                TROUBLE USING OR <br>-->
<!--                ACCESSING OUR SITE?-->
<!--            </h1>-->
<!--            <p>-->
<!--                • We recommend using Chrome, Firefox or Safari-->
<!--                as your browser. If using other browsers, results may be unpredictable.</p>-->
<!--            <p> • Try clearing your browsing history (data/cache) and restarting your computer or device.-->
<!--                • You may need to allow pop-ups in your browser settings.</p>-->
<!--            <p> • If you need further assistance, please lodge a support request and our team will reach out-->
<!--                to assist you.-->
<!--            </p>-->
<!--        </div>-->
<!--        <div class="trouble-btn">-->
<!--            <a href="">USER SUPPORT</a>-->
<!--        </div>-->
<!--    </div>-->
<!--</section>-->

<!-- Popup Modal -->
<div class="modal-overlay" id="modal">
    <div class="modal-box">
        <form method="POST" action="{{ route('parentUpdate') }}">
            @csrf
            <button type="button" class="close-btn" onclick="closeModal()">✕</button>
            <h2 class="modal-t">EDIT PARTICIPANT DETAILS</h2>

            <div class="modal-content">
                <div class="popup-input">
                    <div class="field">
                        <label>Participant First Name</label>
                        <input type="text" id="first_name" name="first_name" value="{{ $parent->first_name }}" />
                    </div>
                    <div class="field">
                        <label>Participant Last Name</label>
                        <input type="text" id="last_name" name="last_name" value="{{ $parent->last_name }}" />
                    </div>
                </div>
                <div class="popup-input">
                    <div class="field">
                        <label>Participant Phone</label>
                        <input type="text" id="phone" name="phone" value="{{ $parent->phone }}" />
                    </div>
                    <div class="field">
                        <label>Participant Email</label>
                        <input type="email" id="email" name="email" value="{{ $parent->email }}" readonly/>
                        <input type="hidden" id="parent_id" name="parent_id" value="{{ $parent->id }}" />
                    </div>
                </div>
                <div class="popup-input">
                    <div class="field">
                        <label>Old Password</label>
                        <input type="password" id="" name="" value="" />
                    </div>
                    <div class="field">
                        <label>New Password</label>
                        <input type="password" id="" name="" value="" />
                        <input type="hidden" id="" name="" value="" />
                    </div>
                </div>
                <div class="popup-input">
                    <div class="field">
                        <label>Confirm Password</label>
                        <input type="password" id="" name="" value="" />
                    </div>
                </div>
            </div>

            <div class="update-btn">
                <button type="submit">Update</button>
            </div>
        </form>
    </div>
</div>

@endif
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $('.password-update-btn').click(function(e){
        e.preventDefault();
        if($('#old_password').val() == ""){
            $('#old_password_error').show();
            return false;
        }else{
            if($('#old_password').val().length >= 8){
                $('#old_password_error').hide();
            }else{
                $('#old_password_error').text('Password must be 8 characters');
                $('#old_password_error').show();
                return false;
            }
        }

        if($('#password').val() == ""){
            $('#password_error').show();
            return false;
        }else{
            if($('#password').val().length >= 8){
                $('#password_error').hide();
            }else{
                $('#password_error').text('Password must be 8 characters');
                $('#password_error').show();
                return false;
            }
        }

        if($('#password-confirm').val() == ""){
            $('#password-confirm_error').show();
            return false;
        }else{
            if($('#password-confirm').val().length >= 8){
                $('#password-confirm_error').hide();
            }else{
                $('#password-confirm_error').text('Password must be 8 characters');
                $('#password-confirm_error').show();
                return false;
            }
        }

        if($('#password').val() == $('#old_password').val()){
            $('#password_error').text('The new password cannot be the same as the old password.');
            $('#password_error').show();
            return false;
        }else{
            $('#password-confirm_error').hide();
        }
        
        if($('#password').val() != $('#password-confirm').val()){
            $('#password-confirm_error').text('Passwords do not match');
            $('#password-confirm_error').show();
            return false;
        }else{
            $('#password-confirm_error').hide();
        }

        var old_password = $('#old_password').val();
        $.ajax({
            url: '{{ url("password_verify")}}',
            type: 'POST',
            data: { old_password: old_password, _token: $('meta[name="csrf-token"]').attr('content') },
            success: function(response) {
                if(response == true){
                    $('.password_update').submit();
                }
            },
            error: function(xhr, status, error) {
                console.log('Error:', error); // Handle errors
            }
        });
    });
    
    
    $(document).ready(function() {
        $('.owl-carousel').owlCarousel({
            items: '{{ $childs->count() < 4 ? $childs->count() : 4 }}',
            loop: true,
            margin: 10,
            nav: false, 
            dots: true, 
            autoplay: false,
            autoplayTimeout: 3000,
            responsive: {
                0: {
                    items: 2
                },
                768: {
                    items: '{{ $childs->count() < 3 ? $childs->count() : 3 }}'
                },
                992: {
                    items: '{{ $childs->count() < 4 ? $childs->count() : 4 }}'
                }
            }
        });

        // Change big image on click
        $('.owl-carousel .item').click(function() {
            let fullImg = $(this).attr('data-full');
            let id = $(this).attr('data-child-id');
            let name = $(this).attr('data-child-name');
            let fname = $(this).attr('data-child-fname');
            let lname = $(this).attr('data-child-lname');
            let class_1 = $(this).attr('data-child-class_1');
            let class_2 = $(this).attr('data-child-class_2'); 
            let class_3 = $(this).attr('data-child-class_3'); 
            let class_4 = $(this).attr('data-child-class_4'); 
            let nickname = $(this).attr('data-child-nickname');
            let fundraising_goal = $(this).attr('data-child-fundraising_goal');
            let tshirt_size = $(this).attr('data-child-tshirt_size');
            let hat_size = $(this).attr('data-child-hat_size');
            let funds_raised = $(this).attr('data-child-funds_raised');
            let facebook_count = $(this).attr('data-child-facebook_count');
            let email_count = $(this).attr('data-child-email_count');
            let link_count = $(this).attr('data-child-link_count');
            let donation_count = $(this).attr('data-child-donation_count');
            let child_profile_url = $(this).attr('data-child_profile_url');
            
            $('#big-image img').attr('src', fullImg);
            $('#child_name').text(name);
            
            $('#name').val(name);
            $('#fname').val(fname);
            $('#lname').val(lname);
            $('#class_1').val(class_1);
            $('#class_2').val(class_2 +' - '+ class_3 +' - '+ class_4);
            $('#nickname').val(nickname);
            $('#fundraising_goal').val(fundraising_goal); 

            $('#fundraising_goal_input').val(fundraising_goal);
            $('#child_id_input').val(id);

            $('#merch_fname').text(fname);
            $('#merch_lname').text(lname); 

            $('#purple_name').text(name);
            let url = '{{ url("/profile/?") }}' + '{{ $school->campaign_name }}' + '/' + child_profile_url;
            $('#profile_url').attr('href', url);
            $('#profile_page_image').attr('src', fullImg);

            $('#donation_name').text(name);

            $('#tshirt_size option').prop('selected', false);
            $('#hat_size option').prop('selected', false);
            $('#child_id_merch').val(id);
            $('#tshirt_size').val(tshirt_size);
            $('#hat_size').val(hat_size);
            
            if(hat_size == '' && tshirt_size == ''){ 
                $('#tshirt_size').prop('disabled', true);
                $('#hat_size').prop('disabled', true);
                $('.suh-btn-pink').prop('disabled', true);
            }else if(tshirt_size == ''){
                $('#tshirt_size').prop('disabled', true);
            } else if(hat_size == ''){ 
                $('#hat_size').prop('disabled', true);
            }
            
            $('#child_raised').text(funds_raised);
            $('#child_goal').text(fundraising_goal);
            $('.progress-bar').attr('aria-valuenow', funds_raised);
            $('.progress-bar').attr('aria-valuemax', fundraising_goal);
            $('.progress-bar').css('width', (funds_raised * 100) / fundraising_goal + '%');


            $('#facebook_count').css('opacity', facebook_count > 0 ? '1' : '0.2');
            $('#email_count').css('opacity', email_count > 0 ? '1' : '0.2');
            $('#link_count').css('opacity', link_count > 0 ? '1' : '0.2');


            $('#goal_25').css('opacity', (funds_raised * 100) / fundraising_goal == 25 ? '1' : '0.2');
            $('#goal_50').css('opacity', (funds_raised * 100) / fundraising_goal == 50 ? '1' : '0.2');
            $('#goal_75').css('opacity', (funds_raised * 100) / fundraising_goal == 75 ? '1' : '0.2');
            $('#goal_100').css('opacity', (funds_raised * 100) / fundraising_goal == 100 ? '1' : '0.2');
            $('#donations_10').css('opacity', donation_count == 10 ? '1' : '0.2');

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
            
            var child_id = $(this).attr('data-child-id');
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
</script>

@endsection