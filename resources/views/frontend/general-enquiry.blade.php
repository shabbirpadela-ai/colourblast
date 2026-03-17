@extends('frontend.layouts.app')

@section('content')
<style>
    .gField-btn button {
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

    .gField-btn button:hover {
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

<section class="generalForm-sec">
    <div class="container">
        <div class="general-h">
            <h1>
                ENQUIRE ABOUT OUR FUN RUN <br> EVENTS
            </h1>
        </div>
        <div class="generalFormDiv">
            <form action="{{ url('create-general-enquiry')}}" method="POST">
                @csrf
                <div class="gFields">
                    <label for="">Your Name <small>(Required)</small> </label>
                    <input type="text" name="name" id="name" required>
                </div>
                <div class="GField-flex">
                    <div class="gFields">
                        <label for="">Phone</label>
                        <input type="text" name="phone" id="phone">
                    </div>
                    <div class="gFields">
                        <label for="">Email <small>(Required)</small> </label>
                        <input type="email" name="email" id="email">
                    </div>
                </div>
                <div class="gFields">
                    <label for="">Enquiry </label>
                    <textarea name="enquiry" id="enquiry"></textarea>
                </div>
                <div class="gField-btn">
                    <button type="submit">SUBMIT</button>
                </div>
            </form>
        </div>
    </div>
</section>

<section class="brochure-sec brocher-general">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="brochure-text">
                    <h1>Download Our <br>
                        brochure</h1>
                </div>
                <div class="brochure-btn">
                    <a href="">
                        <span>
                            Download
                        </span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none" style="transform: rotateZ(270deg);">
                            <path d="M21.0775 13.9998L16.0002 19.0771L10.9229 13.9998L21.0775 13.9998Z" fill="white"></path>
                        </svg>
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="brochure-img">
                    <img src="{{ asset('/frontend/assets/images/brochure.png')}}" alt="">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="pb-general">
    <div class="container-fluid">
        <div class="row">
            <div class="offset-lg-4 col-lg-8">
                <div class="pb-text">
                    <h1 class="pb-stroke">FUNDRAISE THOUSANDS FOR YOUR SCHOOL or club</h1>
                    <h1 class="pb-yellow">In a single Event!</h1>
                </div>
                <div class="pb-btns">
                    <div class="pb-top">
                        <a href="">BUBBLES & <br> foam cannon</a>
                        <a href="">Colour <br> stations</a>
                    </div>
                    <div class="pb-bottom">
                        <a href="">Obstacle <br> Challenges</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection