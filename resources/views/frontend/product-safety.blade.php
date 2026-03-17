@extends('frontend.layouts.app')

@section('content')
/*<style>*/
/*    @media screen and (max-width:1950px){*/
/*        .productBanner-sec{*/
/*            height: 1050px;*/
/*        }*/
/*    }*/

/*    @media screen and (max-width:1600px){*/
/*        .productBanner-sec{*/
/*            height: 800px;*/
/*        }*/
/*    }*/
/*</style>*/

<section class="productBanner-sec">
</section>

<section class="productSafe-sec">
    <div class="container">
        <div class="prodSafe-text">
            <h1>ARE OUR PRODUCT <br> SAFE?</h1>
            <p>
                Absolutely! To date, across both Colour Frenzy and Colour Blast events, we have made over
                500,000 people colourful. That's over half a million happy, walking rainbows!
                We prioritise providing products that are safe for use at events right across Australia. 
                Our colour powder is made from high quality cornstarch and vegetable-derived 
                colourants, resulting in a naturally gluten-free blend. The formula is non-flammable, 
                non-toxic, and free from harsh chemicals, heavy metals, and other harmful substances. 
                Our foam fluid is also designed with safety in mind. It is water-based, non-toxic, 
                biodegradable, pH-balanced, and gentle on skin, surfaces, and grass. 
            </p>
        </div>
    </div>
</section>

<section class="childBox-sec">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                <div class="child-img">
                    <img src="{{ asset('/frontend/assets/images/child1.png')}}" alt="">
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                <div class="child-img">
                    <img src="{{ asset('/frontend/assets/images/child2.png')}}" alt="">
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                <div class="child-img">
                    <img src="{{ asset('/frontend/assets/images/child3.png')}}" alt="">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="work-sec">
    <div class="container">
        <div class="work-text">
            <h1>ENVIRONMENTALLY RESPONSIBLE</h1>
            <p>
                Our colours are created from simple, plant-based ingredients, 
                offering a gentler and more environmentally conscious option. These natural blends 
                break down safely and avoid the issues linked with synthetic powders. Chemical 
                based colours often include artificial dyes and additives that may irritate the skin 
                and contribute to environmental strain. Once washed away, these substances can 
                enter waterways and soil, affecting vegetation, wildlife, and the stability of local 
                ecosystems. Our products are a safer choice for people, and a kinder choice for the 
                planet. 
            </p>
        </div>
        <div class="row img-row">
            <div class="col-lg-4">
                <div class="heart-img heart-one">
                    <img src="{{asset('/frontend/assets/images/heart1.png')}}" alt="">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="heart-img heart-two">
                    <img src="{{asset('/frontend/assets/images/heart2.png')}}" alt="">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="heart-img heart-three">
                    <img src="{{asset('/frontend/assets/images/heart3.png')}}" alt="">
                </div>
            </div>
        </div>
        <!--<div class="future-text">-->
        <!--    <h1>Future Goals-->
        <!--    </h1>-->
        <!--    <p>-->
        <!--        Plant with Passion Program: Fundraise for Schools and Clubs will partner with ECOLOGI to power our-->
        <!--        Plant with Passion Program. This initiative will allow donors, fundraisers, schools, and clubs the-->
        <!--        option to plant a tree upon registration or donation.-->
        <!--        <br><br>-->
        <!--        We believe that tree planting is an engaging and environmentally friendly activity that contributes to-->
        <!--        the betterment of our planet. Trees offer numerous sustainable benefits, providing social, environmental,-->
        <!--        and economic advantages for years to come. We are excited to launch this program and provide schools and-->
        <!--        clubs with an opportunity to-->
        <!--        incorporate tree planting into their fundraising efforts.-->
        <!--        <br><br>-->
        <!--        At Colour Blast and Fundraise for Schools and Clubs, we are committed to making a positive impact on the environment.-->
        <!--        By hosting green events, reducing plastic usage, and promoting tree planting initiatives, we strive to create a-->
        <!--        sustainable future for generations to come.-->
        <!--    </p>-->
        <!--</div>-->
    </div>
</section>

<section class="brochure2-sec bro-safe">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="brochure-text">
                    <h1>Download Our <br>
                        brochure</h1>
                </div>
                <div class="brochure-btn">
                    <a href="https://colourblast.com.au/funruneventsandfundraisingbrochure/" target="_blank">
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
                    <img src="{{asset('/frontend/assets/images/brochure.png')}}" alt="">
                </div>
            </div>
        </div>
    </div>
</section>
@endsection