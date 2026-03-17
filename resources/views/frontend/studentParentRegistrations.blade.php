@extends('frontend.layouts.app')



@section('content')
<style>
    .required_error {
        color: red;
        font-size: large;
        display: none;
    }
    p.svga-credit {
        display: none;
    }
    .aim-t-h h1 {
        font-family: 'Fatfrank1';
    }
    .step-h h1{
        font-family: 'Fatfrank1';
    }
    /*.step-form h2{*/
    /*    font-family: Jelle;*/
    /*    font-size: 22px;*/
    /*    text-align: center;*/
    /*    margin-top: 15px;*/
    /*}*/
    .ps-flex select option {
        background-color: #004d67;
    }
</style>

<section class="LR-purple"></section>

<section class="aim-topSec">
    <div class="container">
        <div class="aim-t-h">
            <h1>{{ $school->campaign_name ?? ''}}</h1>
            <h2>PARTICIPANT REGISTRATION PAGE</h2>
        </div>
        <div class="row">
            <div class="registration-info">
                <p>
                    Students are invited to participate in the fun of fundraising and the excitement of one of Australia’s most loved events…<br>
                    A Colour Blast Fun Run!<br><br>
            
                    Your school will host its very own COLOUR BLAST event in 2025<br><br>
            
                    <strong>WHEN:</strong> Wednesday, 3rd of December 2025<br>
                    <strong>WHERE:</strong> Forth Primary School<br>
                    <strong>COST:</strong> FREE<br><br>
            
                    Your student will receive:<br>
                    1. Entry and participation in the Colour Blast Fun Run event on Wednesday, 3rd of December 2025<br>
                    2. A pair of the coolest UV400 Colour Blast sunglasses<br>
                    3. Generous share of Colour Blast non-toxic colour powder<br>
                    4. Multi-colour headband<br>
                    5. Colour Blast participant medallion<br>
                    6. Colour Blast pencil case<br>
                    7. Colour Blast event participation certificate<br>
                    8. A profile on our fundraising platform<br>
                    9. Access to the gift card incentive program<br><br>
            
                    Share the fundraiser's personalised link to gain donations from family and friends.<br><br>
            
                    The more you raise, the more you can spend! For every $20.00 raised, you'll earn $5.00 in gift card credit!<br><br>
            
                    The Fundraise For Schools & Clubs gift card allows you to choose from hundreds of different in-store and online retailers.<br><br>
            
                    Happy Fundraising!!<br><br>
            
                    <strong>FUNDRAISING CLOSES:</strong> Wednesday, 10th of December 2025
                </p>
            </div>

            <div class="col-lg-7">
                <div class="reg-your-child">
                    <h1>REGISTER YOUR CHILDREN</h1>
                </div>
                <div class="tes">
                    <h2>Three Easy Steps!</h2>
                </div>
                <div class="following-steps">
                    <div class="stp-pink">
                        <span>
                            <img src="{{ url('public/frontend/assets/icons/pink-step.png') }}" alt="">
                        </span>
                        <span>
                            Step 1 Registering Parent or Guardian Details
                        </span>
                    </div>
                    <div class="stp-pink">
                        <span>
                            <img src="{{ url('public/frontend/assets/icons/pink-step.png') }}" alt="">
                        </span>
                        <span>
                            Step 2 Participant Details
                        </span>
                    </div>
                    <div class="stp-pink">
                        <span>
                            <img src="{{ url('public/frontend/assets/icons/pink-step.png') }}" alt="">
                        </span>
                        <span>
                            Step 3 Extras and Fundraising Summary
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="steps-box">
                    <div class="steps-div">
                        <label for="">EVENT DATE</label>
                        <input type="text" value="08/12/2025">
                    </div>
                    <div class="steps-div">
                        <label for="">FUNDRAISING CLOSES</label>
                        <input type="text" value="08/12/2025">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



<section class="sp-step-sec">

    <div class="before-step"></div>

    <div class="middle-step">

        <div class="step-h">

            <h1>STEP 1 OF 3</h1>

        </div>

        <div class="step-nav">

            <div class="st-img st-parent active" data-step="0">

                <img src="{{ url('public/frontend/assets/images/st1.png') }}" alt=""><span>Parent</span>

            </div>

            <div class="st-img st-child" data-step="1">

                <img src="{{ url('public/frontend/assets/images/st2.png') }}" alt=""><span>Participant</span>

            </div>

            <div class="st-img st-summary" data-step="2">

                <img src="{{ url('public/frontend/assets/images/st3.png') }}" alt=""><span>Summary</span>

            </div>

        </div>

        <form action="{{ route('parent.child.registration') }}" method="POST" id="registrationForm">

            @csrf

            <div class="step-form  parent-stepForm">
                <input type="hidden" name="type" id="type" value="{{ $page }}">
                @if(isset($hidefields) && $hidefields == 'yes')
                    <div class="ps-input"> 
                        <div class="ps-flex"> 
                            <label for="">Register to Parent or Event organiser</label>  
                        </div> 
                        <div class="ps-flex"> 
                            <select class="c-dropdown dropdown-select" name="registration_organiser" id="registration_organiser" required> 
                                <option value="">Choose</option> 
                                <option value="parent">Parent</option> 
                                <option value="club">Club</option> 
                            </select>
                            <span class="required_error" id="registration_organiser_error">This field is required</span> 
                        </div> 
                    </div>

                    <div class="ps-input">

                        <div class="ps-flex"> 
                            <label for="">Hide profile</label>  
                        </div>

                        <div class="ps-flex"> 
                            <select class="c-dropdown dropdown-select" name="hide_profile" id="hide_profile" required> 
                                <option value="">Choose</option> 
                                <option value="yes">Yes</option> 
                                <option value="no">No</option> 
                            </select>
                            <span class="required_error" id="hide_profile_error">This field is required</span>
                        </div>

                    </div>
                @endif
                
                <h2>Parent Name (Required)</h2>

                <div class="ps-input">

                    <div class="ps-flex">

                        <label for="">First Name <span class="light-text">(Required)</span></label>

                        <input type="text" name="first_name" id="first_name" required value="{{ old('first_name') }}" onkeyup="blockSpecialChars(this)">

                        <span class="required_error" id="first_name_error">This field is required</span>

                    </div>

                    <div class="ps-flex">

                        <label for="">Last Name <span class="light-text">(Required)</span></label>

                        <input type="text" name="last_name" id="last_name" required value="{{ old('last_name') }}" onkeyup="blockSpecialChars(this)">

                        <span class="required_error" id="last_name_error">This field is required</span>

                    </div>

                </div> 
                        
                <div class="ps-flex">

                    <label for="">Email <span class="light-text">(Required)</span></label>

                    <input type="email" name="email" id="email" required value="{{ old('email') }}" onfocus="validateEmail()">

                    <span class="required_error" id="email_error">This field is required</span>

                </div>

                <div class="ps-flex">

                    <label for="">Phone Number <span class="light-text">(Required)</span></label>

                    <input type="number" name="phone" id="phone" required onfocus="validateEmail()" value="{{ old('phone') }}">

                    <span class="required_error" id="phone_error">This field is required</span>

                </div>

                <div class="ps-flex">

                    <label for="">Password</label>

                    <input type="password" name="password" id="password" required value="{{ old('password') }}">

                    <span class="required_error" id="password_error">This field is required</span>



                </div>

                <div class="ps-flex">

                    <label for="">Confirm Password</label>

                    <input type="password" name="password_confirmation" id="password_confirmation" required>

                    <span class="required_error" id="password_confirmation_error">This field is required</span>



                    <input type="hidden" name="school_id" id="school_id" value="{{ $schoolId }}">

                </div>

                <div class="ps-btn">

                    <button type="button" id="step1">NEXT</button>

                </div> 

            </div>

            <div class="step-form children-stepForm" style="display:none">

                <h2>Enter the participants details to create their profile

                </h2>

                <div class="child-menu">

                    <ul class="child-list">

                        <li>

                            <a href="javascript:void(0)" id="list_child_1" class="child-item" data-child-id="1">Participant 1</a>
                            

                        </li>

                    </ul>

                    <!--<div class="addChild-btn">-->

                    <!--    <button type="button" class="global-add-child" id="add_child" data-child-count="1">Add Child</button>-->

                    <!--</div>-->

                </div>

                <div class="row " id="children-blocks"> 

                    <div id="child_1" class="childrens"> 

                        <div class="c-input">

                            <div class="c-flex">

                                <label for="">First</label>

                                <input type="text" name="first_name_1" id="first_name_1" required value="{{ old('first_name_1') }}" onkeyup="blockSpecialChars(this)">

                                <span class="required_error" id="first_name_1_error">This field is required</span>

                            </div>

                            <div class="c-flex">

                                <label for="">Last</label>

                                <input type="text" name="last_name_1" id="last_name_1" required value="{{ old('last_name_1') }}" onkeyup="blockSpecialChars(this)">

                                <span class="required_error" id="last_name_1_error">This field is required</span>

                            </div>

                        </div>

                        <input type="hidden" name="child_entry_fee" id="child_entry_fee" value="{{ $school != null ? $school->child_entry_fee : '' }}">

                        <div class="c-input">
                            @if($classes)
                                @foreach($classes as $key => $class)
                                    @php $key++; @endphp
                                    @if($class)
                                        <div class="c-flex">

                                            <label for="" id="class_label_{{ $key}}_1">Participant 1 Class {{ $key}} </label>

                                            <select class="c-dropdown dropdown-select" name="option_class_{{ $key}}_1" id="option_class_{{ $key}}_1" required>

                                                <option value="">Choose</option> 
                                                @foreach($class as $class_name) 
                                                    <option value="{{ $class_name['id'] }}" {{ old('option_class_' . $key . '_1') == $class_name['id'] ? 'selected' : '' }}>{{ $class_name['fields']}}</option>
                                                @endforeach
                                            </select>

                                            <span class="required_error" id="option_class_{{ $key}}_1_error">This field is required</span> 

                                        </div>
                                    @endif 
                                @endforeach
                            @endif
                        </div>

                        <div class="c-input">

                            <div class="c-flex">

                                <label for="">Fundraising Goal </label>

                                <select class="dropdown-select" name="fundraising_goal_1" id="fundraising_goal_1" required>

                                    <option value="">Choose</option>

                                    <option value="2500" {{ old('fundraising_goal_1') == 2500 ? 'selected' : '' }}>$ 2500.00</option>

                                    <option value="1500" {{ old('fundraising_goal_1') == 1500 ? 'selected' : '' }}>$ 1500.00</option>

                                    <option value="1000" {{ old('fundraising_goal_1') == 1000 ? 'selected' : '' }}>$ 1000.00</option>

                                    <option value="750" {{ old('fundraising_goal_1') == 750 ? 'selected' : '' }}>$ 750.00</option>

                                    <option value="500" {{ old('fundraising_goal_1') == 500 ? 'selected' : '' }}>$ 500.00</option>

                                    <option value="400" {{ old('fundraising_goal_1') == 400 ? 'selected' : '' }}>$ 400.00</option>

                                    <option value="250" {{ old('fundraising_goal_1') == 250 ? 'selected' : '' }}>$ 250.00</option>

                                    <option value="150" {{ old('fundraising_goal_1') == 150 ? 'selected' : '' }}>$ 150.00</option>

                                    <option value="100" {{ old('fundraising_goal_1') == 100 ? 'selected' : '' }}>$ 100.00</option>

                                    <option value="50" {{ old('fundraising_goal_1') == 50 ? 'selected' : '' }}>$ 50.00</option>

                                    <option value="20" {{ old('fundraising_goal_1') == 20 ? 'selected' : '' }}>$ 20.00</option>

                                    <option value="10" {{ old('fundraising_goal_1') == 10 ? 'selected' : '' }}>$ 10.00</option>

                                    <option value="5" {{ old('fundraising_goal_1') == 5 ? 'selected' : '' }}>$ 5.00</option>

                                </select>

                                <span class="required_error" id="fundraising_goal_1_error">This field is required</span> 

                            </div>

                        </div>

                        <div class="row">

                            <!-- Nickname Block -->

                            <div class="nickname-box">

                                <h4>Nickname Required</h4>

                                <span id="nicknameHelpBtn">?</span>



                                <!-- Tooltip -->

                                <div class="nickname-tooltip" id="nicknameTooltip">

                                    Create a nickname if you prefer to use a familiar name, an easier reference, or an alias on your participant’s profile.<br>
                                    <strong>Example alias: Superstar.</strong><br>
                                    The standard naming format is first name and first letter of the last name (e.g. John Smith = John S).
                                    If this standard format is not suitable, you may choose to create a nickname instead.

                                </div>

                            </div>

                            <div class="col-lg-6">

                                <div class="form-check form-check-inline">

                                    <input class="form-check-input nickname_option" data-id="1" type="radio" name="option_1" id="noOption_1" value="no" {{ old('option_1') == 'no' ? 'checked' : 'checked' }}>

                                    <label class="form-check-label" for="noOption">No</label>

                                </div>

                                <div class="form-check form-check-inline">

                                    <input class="form-check-input nickname_option" data-id="1" type="radio" name="option_1" id="yesOption_1" value="yes" {{ old('option_1') == 'yes' ? 'checked' : '' }}>

                                    <label class="form-check-label" for="yesOption">Yes</label>

                                </div>

                            </div>

                            <div class="col-lg-6" id="inputSection_1" style="display: none;">

                                <label for="extraInput" class="form-label">Profile Nickname: The specified nickname will serve as the participant's profile name for their fundraising link. Spaces and special characters are not able to be used in nicknames.</label>

                                <input type="text" class="form-control" name="nickname_1" id="nickname_1" placeholder="Your input here" onkeyup="nickname_verify(1)" value="{{ old('nickname_1') }}">
                                <span class="required_error" id="nickname_error_1">This field is required</span>
                            </div>

                        </div>

                        <div class="container">

                            <div class="row">

                                <div class="col-lg-6">

                                    <label class="choose-avatar d-block">Choose Avatar Option:</label>

                                    <div class="ca-form-check">

                                        <input class="form-check-input avatar_option" data-id="1" type="radio" name="avatarOption_1" id="predefined_1" value="predefined">

                                        <label class="form-check-label" for="predefined">Select from Pre-defined Images</label>

                                    </div>

                                    <div class="ca-form-check">

                                        <input class="form-check-input avatar_option" data-id="1" type="radio" name="avatarOption_1" id="custom_1" value="custom">

                                        <label class="form-check-label" for="custom">Create Custom Avatar</label>

                                    </div>

                                </div>

                            </div>

                            <div id="predefinedSection_1" data-id="1" class="mt-4" style="display: none;">

                                <h5>Select a Pre-defined Image:</h5>

                                <div class="row">

                                    <!-- 9 avatar images in col-lg-2 -->

                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2 mb-3 selected-avatar-div" onclick="selectAvatar(this)">

                                        <img src="{{ url('public/frontend/assets/images/pre1.jpeg')}}" class="border rounded avatar-img selected-avatar">

                                    </div>

                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2 mb-3 mb-3" onclick="selectAvatar(this)">

                                        <img src="{{ url('public/frontend/assets/images/pre2.jpeg')}}" class="border rounded avatar-img">

                                    </div>

                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2 mb-3 mb-3" onclick="selectAvatar(this)">

                                        <img src="{{ url('public/frontend/assets/images/pre3.jpeg')}}" class="border rounded avatar-img">

                                    </div>

                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2 mb-3 mb-3" onclick="selectAvatar(this)">

                                        <img src="{{ url('public/frontend/assets/images/pre4.jpeg')}}" class="border rounded avatar-img">

                                    </div>

                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2 mb-3 mb-3" onclick="selectAvatar(this)">

                                        <img src="{{ url('public/frontend/assets/images/pre5.jpeg')}}" class="border rounded avatar-img">

                                    </div>

                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2 mb-3 mb-3" onclick="selectAvatar(this)">

                                        <img src="{{ url('public/frontend/assets/images/pre6.jpeg')}}" class="border rounded avatar-img">

                                    </div>

                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2 mb-3 mb-3" onclick="selectAvatar(this)">

                                        <img src="{{ url('public/frontend/assets/images/pre7.jpeg')}}" class="border rounded avatar-img">

                                    </div>

                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2 mb-3 mb-3" onclick="selectAvatar(this)">

                                        <img src="{{ url('public/frontend/assets/images/pre8.jpeg')}}" class="border rounded avatar-img">

                                    </div>

                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2 mb-3 mb-3" onclick="selectAvatar(this)">

                                        <img src="{{ url('public/frontend/assets/images/pre9.jpeg')}}" class="border rounded avatar-img">

                                    </div>

                                </div>

                            </div>

                            <!-- Custom Avatar Button Section -->

                            <div id="customSection_1" class="mt-4" style="display: none;">

                                <button type="button" class="cS-btn" onclick="openPopup(event)">Generate Avatar for Participant 1</button>

                            </div>
                            <br>
                            <div id="gen_avatar_1" style="color: white; display:none;">Avatar Generated for <span id="gen_avatar_name_1"></span> <a href="" id="view_avatar_1" target="_blank">View Avatar</a></div>
                            <br><br>
                        </div>

                        <!-- white background -->

                        <div class="white-backBlue">

                            <div class="cb-heading" onclick="toggleContent()">

                                OPTIONAL EXTRAS TO WEAR AT YOUR COLOUR BLAST EVENT
                                <span class="cb-arrow" id="arrow_1">▼</span>
                                <span class="cb-close-btn" onclick="toggleContent(event)" style="display: none;">

                                    <img src="{{ url('public/frontend/assets/icons/x.png') }}" alt="">

                                </span>

                            </div>

                            <div class="cb-container" id="cbContent_1">

                                <div class="wGreen-h">

                                    <p>

                                        A fantastic addition to a participant’s Colour Blast event experience.

                                        Participants can wear these items on event day, and after the event is accomplished.

                                        A truly wonderful keepsake for students.

                                    </p>

                                </div>

                                <!-- T-Shirt Row -->

                                <div class="cb-row">

                                    <div class="cb-left">

                                        <div class="cb-title">$10 COLOUR FRENZY/BLAST TSHIRT : $<span id="shirt_price_1">0</span></div>

                                        <div class="cb-desc">

                                            High-quality print and high-quality material mean purchasers will get good wear out of their Colour Blast T-shirt on event day and beyond. Mixed style of I did the Colour "Frenzy" or I did the Colour "Blast"

                                        </div>

                                        <div class="cb-dropdown" style="display: block;">

                                            <select name="tshirt_size_1" id="tshirt_size_1">

                                                <option value="">Choose</option>

                                                <option value="Size 5" {{ old('tshirt_size_1') == 'Size 5' ? 'selected' : '' }}>Size 5</option>

                                                <option value="Size 7" {{ old('tshirt_size_1') == 'Size 7' ? 'selected' : '' }}>Size 7</option>

                                                <option value="Size 9" {{ old('tshirt_size_1') == 'Size 9' ? 'selected' : '' }}>Size 9</option>

                                                <option value="Size 12" {{ old('tshirt_size_1') == 'Size 12' ? 'selected' : '' }}>Size 12</option>

                                                <option value="Size Xs" {{ old('tshirt_size_1') == 'Size Xs' ? 'selected' : '' }}>Size Xs</option>

                                                <option value="Size S" {{ old('tshirt_size_1') == 'Size S' ? 'selected' : '' }}>Size S</option>

                                                <option value="Size M" {{ old('tshirt_size_1') == 'Size M' ? 'selected' : '' }}>Size M</option>

                                            </select>

                                            <span class="required_error" id="tshirt_size_1_error">This field is required</span>

                                        </div>

                                    </div>

                                    <div class="cb-right">

                                        <img src="{{ url('public/frontend/assets/images/t-shirt.png') }}" class="cb-img" alt="T-Shirt">

                                        <span class="color-trigger">?</span>

                                        <div class="cb-controls">

                                            <button type="button" class="cb-btn" onclick="updateCount('tshirt', -1 , 1)">-</button>

                                            <div class="cb-count" id="tshirtCount_1">0</div>

                                            <button type="button" class="cb-btn" onclick="updateCount('tshirt', 1, 1)">+</button>

                                        </div>

                                    </div>

                                    <!-- Blue Popup -->

                                    <div class="my-color-shirt">

                                        <div class="my-color-content">

                                            <img src="{{ url('public/frontend/assets/images/shirt-pop.png') }}" alt="T-Shirt">

                                        </div>

                                    </div>

                                </div>



                                <!-- Hat Row -->

                                <div class="cb-row">

                                    <div class="cb-left">

                                        <div class="cb-title">$10 COLOUR FRENZY/BLAST BUCKET HAT : $<span id="hat_price_1">0</span></div>

                                        <div class="cb-desc">

                                            High-quality reversible and resizable bucket hat. One size fits all as the clever design allows for toggle resizing. Reversible with dark blue inside for multipurpose wear on event day and beyond! Mixed style of Colour "Frenzy" or Colour "Blast"

                                        </div>



                                        <!-- ✅ Always-visible Dropdown for Hat -->

                                        <!--<div class="cb-dropdown" style="display: block;">-->

                                        <!--    <select name="hat_size_1" id="hat_size_1">-->

                                        <!--        <option value="">Choose</option>-->

                                        <!--        <option value="2" {{ old('hat_size_1') == '2' ? 'selected' : '' }}>2</option>-->

                                        <!--        <option value="3" {{ old('hat_size_1') == '3' ? 'selected' : '' }}>3</option>-->

                                        <!--        <option value="4" {{ old('hat_size_1') == '4' ? 'selected' : '' }}>4</option>-->

                                        <!--    </select>-->

                                        <!--    <span class="required_error" id="hat_size_1_error">This field is required</span>-->

                                        <!--</div>-->

                                    </div>



                                    <div class="cb-right">

                                        <img src="{{ url('public/frontend/assets/images/hat.png') }}" class="cb-img" alt="Hat">

                                        <span class="color-trigger">?</span>

                                        <div class="cb-controls">

                                            <button type="button" class="cb-btn" onclick="updateCount('hat', -1, 1)">-</button>

                                            <div class="cb-count" id="hatCount_1">0</div>

                                            <button type="button" class="cb-btn" onclick="updateCount('hat', 1, 1)">+</button>

                                        </div>

                                    </div><!-- Blue Popup -->

                                    <div class="my-color-shirt">

                                        <div class="my-color-content">

                                            <img src="{{ url('public/frontend/assets/images/hat.png') }}" alt="T-Shirt">

                                        </div>

                                    </div>

                                </div>

                                <div class="lastW-h">

                                    <p>All merchandise orders are delivered to the organisation as part of their bulk product shipment. Distribution of these items is managed at the organisation’s discretion. Please note that campaign merchandise orders are not sent out individually. For specific details on when merchandise will be handed out, we recommend contacting your organisation directly.
                                    </p>

                                </div>

                            </div>

                        </div> 

                    </div> 

                </div>

                <!-- white background end -->

                <div class="total-count">

                    Total:$<span id="total_count">0</span>

                    <input type="hidden" id="total_price_count" name="total_count" value="0">

                    <input type="hidden" id="total_child" name="total_child" value="0">

                </div>
                <div id="child_addition_error" class="required_error" bis_skin_checked="1">Please add child first.</div> 
                <div class="next-back-btn">

                    <button type="button" id="back_step0">Back</button> 
                    
                    <div class="addChild-btn">

                        <button type="button" class="global-add-child" id="add_child" data-child-count="1">Add Child</button>

                    </div>

                    <button type="button" id="step2" data-child-count="1">Next</button>

                </div>

            </div>



            <div class="step-form summary-stepForm" style="display:none">

                <h1>Confirm Details for your <br> Fundraising Pages </h1>

                <div id="summary_append"></div>

                <div class="lets-start">

                    <h2>Let's start fundraising!

                    </h2>

                    <p>
                        Once your registration is complete, you’ll be taken straight to your dashboard where you can begin fundraising immediately.
                        If your school or club has chosen to include an incentive program, you’ll also start accumulating incentive dollars as you fundraise, which can be redeemed for rewards.<br><br>
                        Your dashboard brings everything together in one easy-to-access place. You can log in at any time to monitor fundraising progress, track goals and badges, view incentives earned, and access important resources and event information.
                        Be sure to share your personal fundraising profile link with friends and family to maximise your reach and donations.
                    </p>

                </div>

                <div class="cb-terms-scroll">
                    <h2>DIY Fundraising Pty Ltd</h2>
                    <p><strong>ABN:</strong> 51 641 654 471</p>
                    <p>
                        These Terms of Use govern your access to and use of the website
                        <a href="https://colourblast.com.au" target="_blank">colourblast.com.au</a>
                        (“the Website”), which is owned and operated by DIY Fundraising Pty Ltd
                        (“DIY Fundraising”, “we”, “us”, or “our”).
                    </p>
                    <p>
                        By using this Website, you agree to be bound by these Terms of Use.
                        If you do not agree, you must stop using the Website immediately.
                    </p>
                    <p>
                        By agreeing to these Terms, you also acknowledge you have read and understood our Privacy Policy.
                    </p>
                    <h3>DIY Fundraising Pty Ltd (Colour Blast) – Overview</h3>
                    <p>
                        The Platform is an online fundraising facility operated by DIY Fundraising Pty Ltd (Colour Blast).
                        We act as an agent for participating schools, organisations, and other approved clients
                        (collectively referred to as “Beneficiaries”).
                    </p>
                    <p>
                        Our role is limited to providing the online fundraising platform and associated accounting services.
                        Beneficiaries and registered Users are responsible for the content and communications they create.
                    </p>
                    <p>
                        DIY Fundraising Pty Ltd (Colour Blast) accepts no liability for the actions or omissions of
                        Beneficiaries or Users.
                    </p>
                    <h3>Application of Terms</h3>
                    <p>
                        These Terms apply to all use of the Website and the fundraising services provided through it.
                        Additional event-specific terms (“Event Terms”) may also apply.
                    </p>
                    <h3>Changes to Terms</h3>
                    <p>
                        DIY Fundraising may update these Terms at any time.
                        Continued use of the Website constitutes acceptance of those changes.
                    </p>
                    <h3>External Websites and Links</h3>
                    <p>
                        The Website may include links to third-party websites.
                        DIY Fundraising is not responsible for their content or accuracy.
                    </p>
                    <h3>Lawful Use Only</h3>
                    <p>You must not:</p>
                    <ul>
                        <li>Use the Website for unlawful purposes</li>
                        <li>Interfere with Website functionality or other users</li>
                        <li>Attempt unauthorised access to systems or data</li>
                    </ul>
                    <h3>Communication Features</h3>
                    <p>Prohibited conduct includes:</p>
                    <ul>
                        <li>Harassing or defaming others</li>
                        <li>Uploading offensive or unlawful material</li>
                        <li>Uploading malware or malicious software</li>
                        <li>Using communication tools for scams or advertising</li>
                        <li>Collecting personal data without consent</li>
                    </ul>
                    <h3>User Submissions</h3>
                    <p>
                        DIY Fundraising does not claim ownership of user content.
                        By submitting content, you grant a royalty-free licence for operational use.
                    </p>
                    <h3>Account Responsibility</h3>
                    <ul>
                        <li>You must keep login details secure</li>
                        <li>You must not share credentials</li>
                        <li>You are responsible for all account activity</li>
                    </ul>
                    <h3>Fundraising Pages</h3>
                    <p>
                        Fundraising pages may only be created for registered Beneficiaries.
                        Profile owners have no authority to alter or refund donations.
                    </p>
                    <h3>Intellectual Property</h3>
                    <p>
                        All content on the Website is protected by copyright and intellectual property laws.
                    </p>
                    <h3>Payment Processing & Donations</h3>
                    <p>
                        Payments are processed using PCI-compliant third-party providers.
                        Donations are charged immediately and are generally non-refundable.
                    </p>
                    <p>
                        A processing fee of <strong>1.8% + $0.30</strong> applies to donations.
                        DIY Fundraising charges <strong>5% + GST</strong> for platform services.
                    </p>
                    <h3>Tax Deductibility</h3>
                    <p>
                        Donations may be tax deductible if the Beneficiary is a registered
                        Deductible Gift Recipient (DGR).
                    </p>
                    <h3>Electronic Receipts</h3>
                    <p>
                        Receipts are issued electronically to the email address provided.
                    </p>
                    <h3>Rewards</h3>
                    <ul>
                        <li>Issued digitally</li>
                        <li>Valid for three (3) years</li>
                        <li>Not redeemable for cash</li>
                    </ul>
                    <h3>Governing Law</h3>
                    <p>
                        These Terms are governed by the laws of Australia.
                    </p>
                    <h3>Contact</h3>
                    <p>
                        For questions or concerns, contact
                        <a href="mailto:support@colourblast.com.au">support@colourblast.com.au</a>
                    </p>
                </div>

                <div class="cf-terms-box">

                    <label>

                        <input type="checkbox" id="cfTermsCheckbox">

                        <span class="cf-custom-check"></span>

                        <p>I confirm I have read and accept terms and conditions and privacy policy.</p>

                    </label>

                </div>
                
                
                
                
                

                <div class="total-count">

                    Total:$<span id="total_count_summary">0</span>

                </div>



                <div class="next-back-btn">

                    <button type="button" id="back_step1">Back</button>  
                    <button type="submit" id="form_submit">Submit</button> 

                </div> 

            </div>

        </form>

    </div> 

    <div class="after-step"></div>

</section>



<section class="trouble-sec threeStep-trouble">

    <div class="container">

        <div class="trouble-text threeStep-trouble-text">

            <h1>

                TROUBLE USING OR <br>

                ACCESSING OUR SITE?

            </h1>

            <p>

                • We recommend using Chrome, Firefox or Safari

                as your browser. If using other browsers, results may be unpredictable.</p>

            <p> • Try clearing your browsing history (data/cache) and restarting your computer or device.

                • You may need to allow pop-ups in your browser settings.</p>

            <p> • If you need further assistance, please lodge a support request and our team will reach out

                to assist you.

            </p>

        </div>

        <div class="trouble-btn">

            <a href="">USER SUPPORT</a>

        </div>

    </div>

</section>



<!-- Popup Modal -->

<div id="avatarPopup" class="modal" tabindex="-1" style="display: none;">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content p-3" style="min-width: 128%;">

            <div class="modal-header">

                <h5 class="modal-title">Please create your avatar</h5>

                <button type="button" class="btn-close" onclick="closePopup()"></button>

            </div>

            <div class="modal-body text-center">
                    <div id="svgAvatars"></div>
            </div>

        </div>

    </div>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>



<script>

    $(document).ready(function(){

        

        $("#step1").click(function(){

            

            if($('#first_name').val() != "" && $('#last_name').val() != "" && $('#email').val() != "" && $('#phone').val() != "" && $('#password').val() != "" && $('#password_confirmation').val() != "" && $('#password').val() == $('#password_confirmation').val())

            {

                // Hide the parent step form

                 if($('#password').val().length < 8){
                    $("#password_error").html('Password must be greater or equal to 8 characters.');
                    $("#password_error").show();
                    return false;
                }else{
                    $("#password_error").hide();
                }
                
                $(".parent-stepForm").hide();

                $(".st-parent").removeClass("active");

                // Show the children step form

                $(".st-child").addClass("active");

                $(".children-stepForm").show();

                var entry_fee = $('#child_entry_fee').val() ? parseInt($('#child_entry_fee').val()) : 0;
                $("#total_count").text(parseInt($("#total_count").text()) + entry_fee); 
                $("#total_price_count").val($("#total_count").text());

            }else{

                if($('#first_name').val() == ""){

                    $("#first_name_error").show();

                }else{

                    $("#first_name_error").hide();

                }



                if($('#last_name').val() == ""){

                    $("#last_name_error").show();

                }else{

                    $("#last_name_error").hide();

                }



                if($('#email').val() == ""){

                    $("#email_error").html('This field is required');
                    $("#email_error").show();

                }else{

                    $("#email_error").hide();

                }



                if($('#phone').val() == ""){

                    $("#phone_error").show();

                }else{

                    $("#phone_error").hide();

                }



                if($('#password').val() == ""){

                    $("#password_error").show();

                }else{

                    if($('#password').val().length >= 8){
                        $("#password_error").hide();
                    }else{
                        $("#password_error").html('Password must be greater or equal to 8 characters.');
                    }

                }



                if($('#password_confirmation').val() == ""){

                    $("#password_confirmation_error").show();

                }else{

                    $("#password_confirmation_error").hide();

                }



                if($('#password').val() != "" && $('#password_confirmation').val() &&  $('#password').val() != $('#password_confirmation').val()){

                    $("#password_confirmation_error").text('Passwords do not match');

                    $("#password_confirmation_error").show();

                }else{

                    $("#password_confirmation_error").hide();

                }

            } 

        });



        $("#back_step0").click(function(){
            $(".children-stepForm").hide();
            $(".parent-stepForm").show();
        
            $(".st-child").removeClass("active");
            $(".st-parent").addClass("active");
        });


        $('#step2').click(function() {

            var childCount = $(this).attr('data-child-count');

            // if(childCount > 1){
            //     $('#child_addition_error').show();
            //     return false;
            // }else{
            //     $('#child_addition_error').hide();
            // }

            if(childCount <= 1) {
                if(!childValidation(1))
                    return false; // Validate first child
            }else if(childCount > 1){
                for(var i = 1; i <= parseInt(childCount) - 1; i++) {
                    if(!childValidation(i)){
                        $('#child_'+i+'_error').show();
                        $('html, body').animate({
                            scrollTop: $('.children-stepForm').offset().top
                        }, 2000);
                        return false;
                    }else{
                        $('#child_'+i+'_error').hide();
                    }
                }
            }
            
            // Hide the children step form

            $(".children-stepForm").hide();

            $(".st-child").removeClass("active");

            // Show the summary step form

            $(".summary-stepForm").show();

            $(".st-summary").addClass("active"); 
            
            var price_count = $('#total_price_count').val() ? $('#total_price_count').val() : 0;
            $('#total_count_summary').text(price_count); 

            var pfirstName = $('#first_name').val();

            var plastName = $('#last_name').val();

            var email = $('#email').val();

            var phone = $('#phone').val();

            var eventName = "{{ $school->campaign_name ?? '' }}"; // Assuming this is set in the backend

            let html = `

                <div class="ss-input">

                    <div class="ss-flex">

                        <label for="">Event Name

                        </label>

                        <span class="">${eventName}</span>

                    </div>

                    <div class="ss-flex">

                        <label for="">Parent Name

                        </label>

                        <span class="">${pfirstName} ${plastName}</span>

                    </div>

                </div>

                <div class="ss-input">

                    <div class="ss-flex">

                        <label for="">Parent Email

                        </label>

                        <span class="">${email}</span>

                    </div>

                    <div class="ss-flex">

                        <label for="">Parent Phone

                        </label>

                        <span class="">${phone}</span>

                    </div>

                </div> `; 

            loop_count = childCount == 1 ? 1 : parseInt(childCount) - 1;
            for(var i = 1; i <= loop_count; i++) {


                var firstName = $('#first_name_' + i).val();

                var lastName = $('#last_name_' + i).val();

                var class1_val = $('#option_class_1_'+ i).val()
                var class1 =  typeof class1_val !== 'undefined' ? $('#option_class_1_'+ i +' option:selected' ).text() : '';

                var class2_val = $('#option_class_2_'+ i).val()
                var class2 = typeof class2_val !== 'undefined' ? $('#option_class_2_'+ i +' option:selected' ).text() : '';

                var class3_val = $('#option_class_3_'+ i).val()
                var class3 =  typeof class3_val !== 'undefined' ? $('#option_class_3_'+ i +' option:selected' ).text() : '';

                var class4_val = $('#option_class_4_'+ i).val()
                var class4 = typeof class2_val !== 'undefined' ? $('#option_class_4_'+ i +' option:selected' ).text() : '';

                var fundraisingGoal = $('#fundraising_goal_' + i).val();

                var nickname = $('#nickname_' + i).val();

                var tshirtSize = $('#tshirt_size_' + i).val();

                //var hatSize = $('#hat_size_' + i).val(); 

                $('#total_child').val(i); // Update total child count



                if(firstName != "" && lastName != "" && fundraisingGoal != "")  
                {

                    // Append child details to the summary HTML 

                    html += `

                    <div class="ss-input">

                        <div class="ss-flex">

                            <label for="">Participant ${i} Name

                            </label>

                            <span class="">${firstName} ${lastName}</span>

                        </div>

                        <div class="ss-flex">

                            <label for="">Participant ${i} Class 1

                            </label>

                            <span class="">${class1}</span>

                        </div>

                    </div> 

                    <div class="ss-input">`;

                        if(class2 !== 'undefined' && class2 != '') {

                            html += `<div class="ss-flex">

                                <label for="">Participant ${i} Class 2

                                </label>

                                <span class="">${class2}</span>

                            </div>`;
                        }

                        if(class3 !== 'undefined' && class3 != '') {
                            
                            html += `<div class="ss-flex">

                                <label for="">Participant ${i} Class 3

                                </label>

                                <span class="">${class3}</span>

                            </div>`;
                        }

                    html += `</div>

                    <div class="ss-input">`;


                        if(class4 !== 'undefined' && class4 != '') {
                            
                        html += `<div class="ss-flex">

                                <label for="">Participant ${i} Class 4

                                </label>

                                <span class="">${class4}</span>

                            </div>`;
                        }

                        html += `<div class="ss-flex">

                            <label for="">Profile Title

                            </label>

                            <span class="">${fundraisingGoal}</span>

                        </div>

                    </div>
                    
                    

                    <div class="ss-input">

                        <div class="ss-flex">

                            <label for="">Participant ${i} Nickname

                            </label>

                            <span class="">${nickname}</span>

                        </div>

                        <div class="ss-flex">

                            <label for="">Participant ${i} T-shirt

                            </label>

                            <span class="">${tshirtSize}</span>

                        </div>

                    </div>

                    

                    <div class="ss-input">

                        <div class="ss-flex">

                            <label for="">Participant ${i} Bucket Hat

                            </label>

                            <span class="">${hatSize}</span>

                        </div> 

                    </div>`;

                }

            }



            $("#summary_append").html(html);

            // Show the summary step form

            

        });

        
        $("#back_step1").click(function(){
            $(".summary-stepForm").hide();
            $(".children-stepForm").show();
        
            $(".st-summary").removeClass("active");
            $(".st-child").addClass("active");
            $(".st-parent").removeClass("active");
        });

    });





    function childValidation(index){

        if($('#first_name_'+index).val() == ""){

            $("#first_name_"+ index +"_error").show();

            return false;

        }else{

            $("#first_name_"+ index +"_error").hide();

        }



        if($('#last_name_'+index).val() == ""){

            $("#last_name_"+ index +"_error").show();

            return false;

        }else{

            $("#last_name_"+ index +"_error").hide();

        }



        if($('#option_class_1_'+ index).val() == ""){

            $("#option_class_1_"+ index +"_error").show();

            return false;

        }else{

            $("#option_class_1_"+ index +"_error").hide();

        }



        if($('#option_class_2_'+ index ).val() == ""){

            $("#option_class_2_"+ index +"_error").show();

            return false;

        }else{

            $("#option_class_2_"+ index +"_error").hide();

        }

        if($('#option_class_3_'+ index ).val() == ""){

            $("#option_class_3_"+ index +"_error").show();

            return false;

        }else{

            $("#option_class_3_"+ index +"_error").hide();

        }

        if($('#option_class_4_'+ index ).val() == ""){

            $("#option_class_4_"+ index +"_error").show();

            return false;

        }else{

            $("#option_class_4_"+ index +"_error").hide();

        }



        if($('#fundraising_goal_'+index).val() == ""){

            $("#fundraising_goal_"+ index +"_error").show();

            return false;

        } else{

            $("#fundraising_goal_"+ index +"_error").hide();

        }



        if($('#tshirt_size_'+index).val() == "" && $('#tshirtCount_'+index).text()  > 0){

            $("#tshirt_size_"+ index +"_error").show();

            return false;

        } else{

            $("#tshirt_size_"+ index +"_error").hide();

        }



        // if($('#hat_size_'+index).val() == "" && $('#hatCount_'+index).text() > 0){

        //     $("#hat_size_"+ index +"_error").show();

        //     return false;

        // } else{

        //     $("#hat_size_"+ index +"_error").hide();

        // }



        return true;

    } 



    function addChild(index){ 

        $("#child_"+ index).hide();  

        index = parseInt(index) + 1;

        $('#add_child').attr('data-child-count', index);

        $('#step2').attr('data-child-count', index);

        appendChildBlock(index); 



        const $predefinedSection = $('#predefinedSection_'+index);

        const $customSection = $('#customSection_'+index);

        $('#predefined_'+index).prop('checked', true);

        $predefinedSection.show();

        $customSection.hide(); 

    }





// ----------------- Add Child Button -----------------

$(document).ready(function() {

    $(".global-add-child").on("click", function() {

        var index = parseInt($('#add_child').attr('data-child-count'));

        if(childValidation(index)){

            // Find nearest .child-menu (can be anywhere in document)

            const $this = $(this);

            let $nearestMenu = $this.closest(".child-menu");

            if ($nearestMenu.length === 0) {

                // Find by closest vertical distance if not inside

                let shortestDistance = Infinity;

                let $nearest = null;

                $(".child-menu").each(function() {

                    const dist = Math.abs($(this).offset().top - $this.offset().top);

                    if (dist < shortestDistance) {

                        shortestDistance = dist;

                        $nearest = $(this);

                    }

                });

                $nearestMenu = $nearest;

            }

            if (!$nearestMenu || $nearestMenu.length === 0) return;



            const $list = $nearestMenu.find(".child-list").first();

            if ($list.length === 0) return;



            const currentCount = $list.find("li").length;

            const newChildNumber = currentCount + 1;



            const $li = $(`

                <li >

                    <a href="javascript:void(0)" id="list_child_${newChildNumber}" class="child-item" data-child-id="${newChildNumber}">Child ${newChildNumber}</a>
                    <span id="child_${newChildNumber}_error" class="required_error">Required fields are missing. please check again.</span>
                    <span class="remove-child" data-child-id="${newChildNumber}" title="Remove">×</span>

                </li>

            `);

            $list.append($li);



            updateChildNumbers($list);

            addChild(index);

            if(index > 1){     
                var entry_fee = $('#child_entry_fee').val() ? parseInt($('#child_entry_fee').val()) : 0;
                $("#total_count").text(parseInt($("#total_count").text()) + entry_fee); 
                $("#total_price_count").val($("#total_count").text());
            }
            
            $('html, body').animate({
                scrollTop: $('.children-stepForm').offset().top
            }, 2000);

        }

    });



    $(document).on("click", ".child-item",function() {



        const $this = $(this);

        const childId = $this.data("child-id");

        

        // Show the corresponding child block

        $(".childrens").hide();

        $("#child_" + childId).show();



    });



    // Handle cross remove globally

    $(document).on("click", ".remove-child", function() {

        const $li = $(this).closest("li");

        const $list = $li.parent();

        $li.remove(); 
        updateChildNumbers($list);

        var index = $('#add_child').attr('data-child-count');
        var remove_index = $(this).attr('data-child-id');

        new_index = parseInt(index) - 1;
        $('#step2').attr('data-child-count', new_index);

        $('#add_child').attr('data-child-count', new_index);

        $('#class_label_1_'+index).text('Child '+new_index+' Class 1');
        $('#class_label_2_'+index).text('Child '+new_index+' Class 2');
        $('#class_label_3_'+index).text('Child '+new_index+' Class 3');
        $('#class_label_4_'+index).text('Child '+new_index+' Class 4');

        if($('#tshirtCount_'+remove_index).text() == 1){
            updateCount('tshirt', -1, remove_index)
        }
        if($('#hatCount_'+remove_index).text() == 1){
            updateCount('hat', -1, remove_index)
        }

        if(index > 2){
            var entry_fee = $('#child_entry_fee').val() ? parseInt($('#child_entry_fee').val()) : 0;
            $("#total_count").text(parseInt($("#total_count").text()) - entry_fee); 
            $("#total_price_count").val($("#total_count").text());
        }

        remove_index_pre = parseInt(remove_index) - 1;    
        $('#child_'+remove_index).remove();
        $(".childrens").hide();
        $("#child_"+remove_index_pre).show();

    });



    function updateChildNumbers($list) {

        $list.find("li").each(function(index) {

            $(this).find("a").text(`Child ${index + 1}`);

        });

    }

});



// ----------------- DropDown Selection -----------------

$(function() {

    $(document).on('click', '.c-dropdown', function() {

        const $dropdown = $(this);

        const $select = $dropdown.find('.dropdown-select');

        const $display = $dropdown.find('.dropdown-display');

        const $options = $dropdown.find('.dropdown-option');



        // Open/close dropdown

        $display.on('click', function(e) {

            e.stopPropagation();

            closeAllDropdowns();

            $dropdown.toggleClass('show');

        });



        // Select option

        $options.on('click', function() {

            const value = $(this).text();

            $display.text(value);

            $select.val(value);

            $dropdown.removeClass('show');

        });

    });



    // Close all open dropdowns

    function closeAllDropdowns() {

        $('.c-dropdown').removeClass('show');

    }



    // Close when clicking outside

    $(window).on('click', closeAllDropdowns);

});



// ----------------- Radio Btns Yes No -----------------

$(function() { 

    $(document).on('change', '.nickname_option',function() {

        var index = $(this).attr('data-id');

        const $inputSection = $('#inputSection_' + index);

        if ($(this).is(':checked') && $(this).val() === 'yes') {

            $inputSection.show();

        } else {

            $inputSection.hide();

        }

    });

});



// ----------------- Avatar Img Selection Gender Choose -----------------

$(function() {



    var index = $('#add_child').attr('data-child-count'); // Initialize child count

    const $predefinedRadio = $('#predefined_'+index);

    const $customRadio = $('#custom_'+index);

    const $predefinedSection = $('#predefinedSection_'+index);

    const $customSection = $('#customSection_'+index);

    const $popup = $('#avatarPopup');



    $('#predefined_'+index).prop('checked', true); // Hide predefined section initially

    $predefinedSection.show();

    $customSection.hide(); 



    $(document).on('change', '.avatar_option',function() {

        var index = $(this).attr('data-id');

        const $predefinedSection = $('#predefinedSection_'+index);

        const $customSection = $('#customSection_'+index);

        if ($(this).is(':checked') && $(this).val() === 'predefined') {

            $predefinedSection.show();

            $customSection.hide();

        } else {

            $predefinedSection.hide();

            $customSection.show();

        }

    });





    window.openPopup = function() {

        $popup.show();

    };



    window.closePopup = function() {

        $popup.hide();

    };



    window.selectAvatar = function(div) {

        var index = $(div).closest('[data-id]').attr('data-id');

        $('#predefinedSection_'+index).find('.avatar-img').removeClass('selected-avatar');

        $(div).find('img').addClass('selected-avatar');

        const imgSrc = $(div).find('.selected-avatar').attr('src');

        const $html = $(`

            <input type="hidden" name="avatar_image_${index}" value="${imgSrc}">

        `); 
        $('#predefinedSection_'+index).find('*').removeClass('selected-avatar-div');
        $(div).addClass('selected-avatar-div');
        $('#predefinedSection_'+index).append($html);

    };

});



// ----------------- Nick Name Req Open Input -----------------

$(function() {

    const $helpBtn = $('#nicknameHelpBtn');

    const $tooltip = $('#nicknameTooltip');



    $helpBtn.on('click', function(e) {

        e.stopPropagation();

        $tooltip.toggle();

    });



    // Optional: Hide tooltip if clicked outside

    $(document).on('click', function(e) {

        if (!$(e.target).is($helpBtn) && !$.contains($tooltip[0], e.target)) {

            $tooltip.hide();

        }

    });

});



// ----------------- Shirt Hat Counting -----------------


let tshirtQty = 0;

let hatQty = 0;



function toggleContent(event) {

    if (event) event.stopPropagation();

    var index = $('#add_child').attr('data-child-count');

    const $box = $('#cbContent_'+ index);

    const $arrow = $('#arrow_'+index);

    if ($box.is(":visible")) {

        $box.hide();

        $arrow.text("▼");

    } else {

        $box.show();
        $('.cb-container').show();

        $arrow.text("▲");

    }

}



function updateCount(item, delta, index) {

    if (item === 'tshirt') {

        if($('#tshirtCount_'+index).text() < 1 || delta < 1) {

            tshirtQty = Math.max(0, tshirtQty + delta);

            

            $('#tshirtDropdown').toggle(tshirtQty > 0);

            if(delta > 0) {

                $('#tshirtCount_'+index).text("1");

                $("#shirt_price_"+index).text("10");

                $("#total_count").text(parseInt($("#total_count").text()) + 10);

                $("#total_price_count").val($("#total_count").text());

            } else {

                $('#tshirtCount_'+index).text("0");

                $("#shirt_price_"+index).text("0");

                $("#total_count").text(parseInt($("#total_count").text()) - 10);

                $("#total_price_count").val($("#total_count").text());

            } 

        }

    } else if (item === 'hat') {

        if($('#hatCount_'+index).text() < 1 || delta < 1) {

            hatQty = Math.max(0, hatQty + delta);

            

            if(delta > 0) {

                $('#hatCount_'+index).text("1");

                $("#hat_price_"+index).text("10");

                $("#total_count").text(parseInt($("#total_count").text()) + 10);

                $("#total_price_count").val($("#total_count").text());

            } else {

                $('#hatCount_'+index).text("0");

                $("#hat_price_"+index).text("0");

                $("#total_count").text(parseInt($("#total_count").text()) - 10);

                $("#total_price_count").val($("#total_count").text());

            } 

        }

    }

}



// ----------------- Click ? To Open Popup -----------------

$(function() {

    // Show popup on span click

    $(".color-trigger").on("click", function() {

        const $popup = $(this).closest(".cb-right").next(".my-color-shirt");

        if ($popup.length) {

            $popup.css("display", "flex");

        }

    });



    // Close popup on background click

    $(".my-color-shirt").on("click", function() {

        $(this).hide();

    });



    $(".my-color-content").on("click", function(e) {

        e.stopPropagation();

    });

});





// Suppose you want to append a new child block and replace every "1" in names, ids, and data-id with a dynamic variable (e.g., childIndex).

// Here's a function to do that dynamically with jQuery:



function appendChildBlock(index) {

    // The template HTML as a string (your given HTML, but all 1s replaced with `${index}`)

    let template = `

        <div id="child_${index}" class="childrens"> 

            <div class="c-input">

                <div class="c-flex">

                    <label for="">First</label>

                    <input type="text" name="first_name_${index}" id="first_name_${index}" >

                    <span class="required_error" id="first_name_${index}_error">This field is required</span> 

                </div>

                <div class="c-flex">

                    <label for="">Last</label>

                    <input type="text" name="last_name_${index}" id="last_name_${index}" >

                    <span class="required_error" id="last_name_${index}_error">This field is required</span> 



                </div>

            </div>

            <div class="c-input">
                @if($classes)
                    @foreach($classes as $key => $class)
                        @php $key++; @endphp
                        @if($class)
                            <div class="c-flex">

                                <label for="" id="class_label_{{$key}}_${index}">Child ${index} Class {{ $key}} </label>

                                <select class="c-dropdown dropdown-select" name="option_class_{{ $key}}_${index}" id="option_class_{{ $key}}_${index}">

                                    <option value="">Choose</option> 
                                    @foreach($class as $class_name) 
                                        <option value="{{ $class_name['id'] }}">{{ $class_name['fields']}}</option>
                                    @endforeach
                                </select>

                                <span class="required_error" id="option_class_{{ $key}}_${index}_error">This field is required</span> 

                            </div>
                        @endif 
                    @endforeach
                @endif
            </div>       

            <div class="c-input">

                <div class="c-flex">

                    <label for="">Fundraising Goal </label>

                    <select class="dropdown-select" name="fundraising_goal_${index}" id="fundraising_goal_${index}" >

                        <option value="">Choose</option>

                        <option value="2500">$ 2500</option>

                        <option value="1500">$ 1500</option>

                        <option value="1000">$ 1000</option>

                        <option value="750">$ 750</option>

                        <option value="500">$ 500</option>

                        <option value="400">$ 400</option>

                        <option value="250">$ 250</option>

                        <option value="150">$ 150</option>

                        <option value="100">$ 100</option>

                        <option value="50">$ 50</option>

                        <option value="20">$ 20</option>

                        <option value="10">$ 10</option>

                        <option value="5">$ 5</option>

                    </select>

                    <span class="required_error" id="fundraising_goal_${index}_error">This field is required</span> 

                </div>

            </div>

            <div class="row">

                <!-- Nickname Block -->

                <div class="nickname-box">

                    <h4>Nickname Required</h4>

                    <span id="nicknameHelpBtn_${index}">?</span>

                    <div class="nickname-tooltip" id="nicknameTooltip_${index}">

                        Use if you require a Nickname for media concerns or easier reference.

                    </div>

                </div>

                <div class="col-lg-6">

                    <div class="form-check form-check-inline">

                        <input class="form-check-input nickname_option" data-id="${index}" type="radio" name="option_${index}" id="noOption_${index}" value="no" checked="checked">

                        <label class="form-check-label" for="noOption_${index}">No</label>

                    </div>

                    <div class="form-check form-check-inline">

                        <input class="form-check-input nickname_option" data-id="${index}" type="radio" name="option_${index}" id="yesOption_${index}" value="yes">

                        <label class="form-check-label" for="yesOption_${index}">Yes</label>

                    </div>

                </div>

                <div class="col-lg-6" id="inputSection_${index}" style="display: none;">

                    <label for="nickname_${index}" class="form-label">Profile Nickname: The specified nickname will serve as the participant's profile name for their fundraising link. Spaces and special characters are not able to be used in nicknames.</label>

                    <input type="text" class="form-control" name="nickname_${index}" id="nickname_${index}" placeholder="Your input here" onkeyup="nickname_verify(${index})">
                    <span class="required_error" id="nickname_error_${index}">This field is required</span>
                </div>

            </div>

            <div class="container">

                <div class="row">

                    <div class="col-lg-6">

                        <label class="choose-avatar d-block">Choose Avatar Option:</label>

                        <div class="ca-form-check">

                            <input class="form-check-input avatar_option" data-id="${index}" type="radio" name="avatarOption_${index}" id="predefined_${index}" value="predefined">

                            <label class="form-check-label" for="predefined_${index}">Select from Pre-defined Images</label>

                        </div>

                        <div class="ca-form-check">

                            <input class="form-check-input avatar_option" data-id="${index}" type="radio" name="avatarOption_${index}" id="avatarOption_${index}" value="custom">

                            <label class="form-check-label" for="avatarOption_${index}">Create Custom Avatar</label>

                        </div>

                    </div>

                </div>

                <div id="predefinedSection_${index}" data-id="${index}" class="mt-4" style="display: none;">

                    <h5>Select a Pre-defined Image:</h5>

                    <div class="row">

                        <div class="col-lg-2 mb-3" onclick="selectAvatar(this)">

                            <img src="{{ url('public/frontend/assets/images/pre1.jpeg')}}" class="border rounded avatar-img selected-avatar">

                        </div>

                        <div class="col-lg-2 mb-3" onclick="selectAvatar(this)">

                            <img src="{{ url('public/frontend/assets/images/pre2.jpeg')}}" class="border rounded avatar-img">

                        </div>

                        <div class="col-lg-2 mb-3" onclick="selectAvatar(this)">

                            <img src="{{ url('public/frontend/assets/images/pre3.jpeg')}}" class="border rounded avatar-img">

                        </div>

                        <div class="col-lg-2 mb-3" onclick="selectAvatar(this)">

                            <img src="{{ url('public/frontend/assets/images/pre4.jpeg')}}" class="border rounded avatar-img">

                        </div>

                        <div class="col-lg-2 mb-3" onclick="selectAvatar(this)">

                            <img src="{{ url('public/frontend/assets/images/pre5.jpeg')}}" class="border rounded avatar-img">

                        </div>

                        <div class="col-lg-2 mb-3" onclick="selectAvatar(this)">

                            <img src="{{ url('public/frontend/assets/images/pre6.jpeg')}}" class="border rounded avatar-img">

                        </div>

                        <div class="col-lg-2 mb-3" onclick="selectAvatar(this)">

                            <img src="{{ url('public/frontend/assets/images/pre7.jpeg')}}" class="border rounded avatar-img">

                        </div>

                        <div class="col-lg-2 mb-3" onclick="selectAvatar(this)">

                            <img src="{{ url('public/frontend/assets/images/pre8.jpeg')}}" class="border rounded avatar-img">

                        </div>

                        <div class="col-lg-2 mb-3" onclick="selectAvatar(this)">

                            <img src="{{ url('public/frontend/assets/images/pre9.jpeg')}}" class="border rounded avatar-img">

                        </div>

                    </div>

                </div>

                <div id="customSection_${index}" class="mt-4" style="display: none;">

                    <button type="button" class="cS-btn" onclick="openPopup(event)">Generate Avatar for Child ${index}</button>

                </div>
                <br>
                <div id="gen_avatar_${index}" style="color: white; display:none;">Avatar Generated for <span id="gen_avatar_name_${index}"></span> <a href="" id="view_avatar_${index}" target="_blank">View Avatar</a></div>
                <br><br> 

            </div>

            <!-- white background -->

            <div class="white-backBlue">

                <div class="cb-heading" onclick="toggleContent()">

                    OPTIONAL EXTRAS TO WEAR AT YOUR COLOUR BLAST EVENT
                    <span class="cb-arrow" id="arrow_${index}">▼</span>
                    <span class="cb-close-btn" onclick="toggleContent(event)" style="display: none;">

                        <img src="{{ url('public/frontend/assets/icons/x.png') }}" alt="">

                    </span>

                </div>

                <div class="cb-container" id="cbContent_${index}">

                    <div class="wGreen-h">

                        <p>

                            A fantastic addition to a participant’s Colour Blast event experience.

                            Participants can wear these items on event day, and after the event is accomplished.

                            A truly wonderful keepsake for students.

                        </p>

                    </div>

                    <!-- T-Shirt Row -->

                    <div class="cb-row">

                        <div class="cb-left">

                            <div class="cb-title">$10 COLOUR FRENZY/BLAST TSHIRT : $<span id="shirt_price_${index}">0</span></div>

                            <div class="cb-desc">

                                High-quality print and high-quality material mean purchasers will get good wear out of their Colour Blast T-shirt on event day and beyond. Mixed style of I did the Colour "Frenzy" or I did the Colour "Blast"

                            </div>

                            <div class="cb-dropdown" style="display: block;">

                                <select name="tshirt_size_${index}" id="tshirt_size_${index}" >

                                    <option value="">Choose</option>

                                    <option value="Size 5">Size 5</option>

                                    <option value="Size 7">Size 7</option>

                                    <option value="Size 9">Size 9</option>

                                    <option value="Size 12">Size 12</option>

                                    <option value="Size Xs">Size Xs</option>

                                    <option value="Size S">Size S</option>

                                    <option value="Size M">Size M</option>

                                </select>

                                <span class="required_error" id="tshirt_size_${index}_error">This field is required</span>

                            </div>

                        </div>

                        <div class="cb-right">

                            <img src="{{ url('public/frontend/assets/images/t-shirt.png') }}" class="cb-img" alt="T-Shirt">

                            <span class="color-trigger">?</span>

                            <div class="cb-controls">

                                <button type="button" class="cb-btn" onclick="updateCount('tshirt', -1, ${index})">-</button>

                                <div class="cb-count" id="tshirtCount_${index}">0</div>

                                <button type="button" class="cb-btn" onclick="updateCount('tshirt', 1, ${index})">+</button>

                            </div>

                        </div>

                        <div class="my-color-shirt">

                            <div class="my-color-content">

                                <img src="{{ url('public/frontend/assets/images/shirt-pop.png') }}" alt="T-Shirt">

                            </div>

                        </div>

                    </div>

                    <!-- Hat Row -->

                    <div class="cb-row">

                        <div class="cb-left">

                            <div class="cb-title">$10 COLOUR FRENZY/BLAST BUCKET HAT : $<span id="hat_price_${index}">0</span></div>

                            <div class="cb-desc">

                                High-quality reversible and resizable bucket hat. One size fits all as the clever design allows for toggle resizing. Reversible with dark blue inside for multipurpose wear on event day and beyond! Mixed style of Colour "Frenzy" or Colour "Blast"

                            </div>

                         

                        </div>

                        <div class="cb-right">

                            <img src="{{ url('public/frontend/assets/images/hat.png') }}" class="cb-img" alt="Hat">

                            <span class="color-trigger">?</span>

                            <div class="cb-controls">

                                <button type="button" class="cb-btn" onclick="updateCount('hat', -1, ${index})">-</button>

                                <div class="cb-count" id="hatCount_${index}">0</div>

                                <button type="button" class="cb-btn" onclick="updateCount('hat', 1, ${index})">+</button>

                            </div>

                        </div>

                        <div class="my-color-shirt">

                            <div class="my-color-content">

                                <img src="{{ url('public/frontend/assets/images/hat.png') }}" alt="T-Shirt">

                            </div>

                        </div>

                    </div>

                    <div class="lastW-h">

                        <p>Merchandise order are scheduled for delivery to the organisation in accordance with their bulk product delivery. The distributor process will be at the discretion f the organisation. For more details on when merchandise orders will be distributed, kindly contact for your organisation directly for further assistance

                        </p>

                    </div>

                </div>

            </div> 

        </div>

    `;



    // Replace all ${index} with the actual childIndex value

    // template = template.replace(/${index}/g, childIndex);



    // Now append the block to your container (for example, a div with id="children-blocks")

    $('#children-blocks').append(template);

}


function validateEmail(){

    var email = $('#email').val();
    $.ajax({
        url: '{{ url("email_verify")}}',
        type: 'POST',
        data: { email: email, _token: $('meta[name="csrf-token"]').attr('content') },
        success: function(response) {
            if(response == true){
                $('#email').val('');
                $('#email_error').html('Please enter another email, this email already exists.');
                $('#email_error').show();
            }else{
                $('#email_error').hide();
            }
        },
        error: function(xhr, status, error) {
            console.log('Error:', error); // Handle errors
        }
    });

}

function nickname_verify(index){

    var nickname = $('#nickname_'+index).val();
    $.ajax({
        url: '{{ url("nickname_verify")}}',
        type: 'POST',
        data: { nickname: nickname, _token: $('meta[name="csrf-token"]').attr('content') },
        success: function(response) {
            if(response == true){
                $('#nickname_'+index).val('');
                $('#nickname_error_'+index).html('Please enter another nickname, this one is already exists.');
                $('#nickname_error_'+index).show();
            }else{
                $('#nickname_error_'+index).hide();
            }
        },
        error: function(xhr, status, error) {
            console.log('Error:', error); // Handle errors
        }
    });

}

// Special characters block
function blockSpecialChars(input) {
    input.value = input.value.replace(/[^a-zA-Z\s]/g, '');
}
 
</script>

@endsection
