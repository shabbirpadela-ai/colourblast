@extends('frontend.layouts.app')

@section('content')
<style>
    .Efield-btn button {
    position: relative;
    text-decoration: none;
    display: inline-block;
    vertical-align: middle;
    border-radius: 121px 121px 121px 121px;
    box-shadow: 0 2px 1px 1px #b40056;
    background: linear-gradient(370deg, #9b0659 0, #e82c94 7%);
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

.Efield-btn button:hover {
    box-shadow: 0 2px 1px 1px #e82c94;
}
</style>

<style>
    .EField-btn button {
    position: relative;
    text-decoration: none;
    display: inline-block;
    vertical-align: middle;
    border-radius: 121px 121px 121px 121px;
    box-shadow: 0 2px 1px 1px #b40056;
    background: linear-gradient(370deg, #9b0659 0, #e82c94 7%);
    color: #fff !important;
    padding: 8px 40px;
    font-family: "Open Sans", sans-serif;
    font-optical-sizing: auto;
    font-size: 23px;
    font-weight: 800;
    letter-spacing: 0;
    transition: 0.2s;
    }

    .EField-btn button:hover {
    box-shadow: 0 2px 1px 1px #e82c94;
    }
    @media screen and (max-width:1950px){
        .generalBanner-sec{
            height: 1050px;
        }
    }

    @media screen and (max-width:1600px){
        .generalBanner-sec{
            height: 800px;
        }
    }
</style>

<section class="generalBanner-sec">
</section>

<section class="general2-sec">
    <div class="container">
        <div class="gen2-text">
            <h1>LET’S GET COLOURFUL!
            </h1>
            <p>
                Contact us today to discuss your options and explore the fantastic opportunities we have available.
                Let's work together to create a colourful, enjoyable, and successful fundraising experience.
            </p>
        </div>
    </div>
</section>

<section class="eventForm-sec">
    <div class="container">
        <div class="general-h">
            <h1>
                ENQUIRE ABOUT OUR FUN RUN <br> EVENTS
            </h1>
        </div>
        <div class="eventFormDiv">
            <form action="{{ url('create-event-enquiry')}}" method="POST">
                @csrf
                <div class="Efield-flex">
                    <div class="Efields">
                        <label for="">School Club/Name <small>(Required)</small></label>
                        <input type="text" name="school_name" id="school_name" required>
                    </div>
                    <div class="Efields">
                        <label for="">Organisation Type <small>(Required)</small></label>
                        <select name="organisation_type" id="organisation_type" required>
                            <option value="">Select</option>
                            <option value="School">School</option>
                            <option value="Club">Club</option>
                        </select>
                    </div>
                </div>
                <div class="Efield-flex">
                    <div class="Efields">
                        <label for="">Number of Participants <small>(Required)</small></label>
                         <input     type="number"     name="no_of_participants"     id="no_of_participants"     value="{{ old('no_of_participants', 1) }}"     min="1"    required>
                        
                    </div>
                    <div class="Efields">
                        <label for="">Year Levels <small>(Required)</small></label>
                        <select name="year_level" id="year_level" required>
                            <option value="">Select</option>
                            <option value="Primary School" {{ old('year_level') == 'Primary School' ? 'selected' : '' }}>Primary School</option>
                                <option value="High School" {{ old('year_level') == 'High School' ? 'selected' : '' }} >High School</option>
                                <option value="Combined Primary & High School" {{ old('year_level') == 'Combined Primary & High School' ? 'selected' : '' }} >Combined Primary & High School</option>
                                <option value="Mixed – Club / Community Group" {{ old('year_level') == 'Mixed – Club / Community Group' ? 'selected' : '' }} >Mixed – Club / Community Group</option>
                        </select>
                    </div>
                </div>
                <div class="Efield-locate">
                    <h2>Location</h2>
                </div>
                <div class="Efields">
                    <label for="">School/Club Address<small>(Required)</small></label>
                    <input type="text" name="address" id="address" required>
                </div>
                <!--<div class="Efields">-->
                <!--    <label for="">Street Address </label>-->
                <!--    <input type="text" name="street" id="street">-->
                <!--</div>-->
                <div class="Efields">
                    <label for="">City</label>
                    <input type="text" name="city" id="city">
                </div>
                <div class="Efields">
                    <label for="">State / Province / Region</label>
                    <input type="text" name="state" id="state">
                </div>
                <div class="Efield-locate">
                    <h2>Main Contact
                    </h2>
                </div>
                <div class="Efield-flex">
                    <div class="Efields">
                        <label for="">First Name <small>(Required)</small></label>
                        <input type="text" name="first_name" id="first_name" required>
                    </div>
                    <div class="Efields">
                        <label for="">Last Name <small>(Required)</small></label>
                        <input type="text" name="last_name" id="last_name">
                    </div>
                </div>
                <div class="Efield-flex">
                    <div class="Efields">
                        <label for="">Phone</label>
                        <input type="text" name="phone" id="Phphoneone">
                    </div>
                    <div class="Efields">
                        <label for="">Email <small>(Required)</small></label>
                        <input type="email" name="email" id="email">
                    </div>
                </div>
                <div class="Efields role">
                    <label for="">Role in the Organisation?</label>
                    <input type="text" name="org_role" id="org_role" placeholder="E.G School Principal P&C Member, Club Owner Etc.">
                </div>
                <div class="Efield-locate">
                    <h2>How can we help?
                    </h2>
                </div>
                <div class="Efields">
                    <label for="">Enquiry <small>(Required)</small></label>
                    <textarea name="enquiry" id="enquiry" required></textarea>
                </div>
                <div class="Efield-btn">
                    <button type="submit">SUBMIT</button>
                </div>
            </form>
        </div>
    </div>
</section>

<!--<section class="brochure-sec brocher-general">-->
<!--    <div class="container">-->
<!--        <div class="row">-->
<!--            <div class="col-lg-6">-->
<!--                <div class="brochure-text">-->
<!--                    <h1>Download Our <br>-->
<!--                        brochure</h1>-->
<!--                </div>-->
<!--                <div class="brochure-btn">-->
<!--                    <a href="">-->
<!--                        <span>-->
<!--                            Download-->
<!--                        </span>-->
<!--                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none" style="transform: rotateZ(270deg);">-->
<!--                            <path d="M21.0775 13.9998L16.0002 19.0771L10.9229 13.9998L21.0775 13.9998Z" fill="white"></path>-->
<!--                        </svg>-->
<!--                    </a>-->
<!--                </div>-->
<!--            </div>-->
<!--            <div class="col-lg-6">-->
<!--                <div class="brochure-img">-->
<!--                    <img src="{{ asset('/frontend/assets/images/brochure.png')}}" alt="">-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</section>-->

<!--<section class="pb-general">-->
<!--    <div class="container-fluid">-->
<!--        <div class="row">-->
<!--            <div class="offset-lg-4 col-lg-8">-->
<!--                <div class="pb-text">-->
<!--                    <h1 class="pb-stroke">FUNDRAISE THOUSANDS FOR YOUR SCHOOL or club</h1>-->
<!--                    <h1 class="pb-yellow">In a single Event!</h1>-->
<!--                </div>-->
<!--                <div class="pb-btns">-->
<!--                    <div class="pb-top">-->
<!--                        <a>BUBBLES & <br> foam cannon</a>-->
<!--                        <a>Colour <br> stations</a>-->
<!--                    </div>-->
<!--                    <div class="pb-bottom">-->
<!--                        <a>Obstacle <br> Challenges</a>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</section>-->

@endsection