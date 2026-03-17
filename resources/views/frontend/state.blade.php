@extends('frontend.layouts.app')

<!-- Swiper CSS --> 
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

@section('content')
<style>
    .st-h{
        font-family: 'Fatfrank1';
    }
    @media screen and (max-width:1950px){
        .all-region-sec{
            height: 450px;
        }
    }

    @media screen and (max-width:1600px){
        .all-region-sec{
            height: 370px;
        }
    }

/* Mobile compact mode */
@media (max-width: 680px) {
    .region-carousel .swiper-slide {
        padding: 10px;
        max-height: 400px;
    }

    .region-carousel .swiper-slide p {
        font-size: 13px;
    }

    .region-carousel .reg-reg {
        width: 100%;
        text-align: center;
    }
}

.need-help a {
    margin-top: 0px;
}

.swiper-slide-next {
    pointer-events: auto !important;
}

</style>



<section class="all-region-sec">

    <div class="container">

        <h1 class="st-h state-st" title="Register A Particpant"></h1>

    </div>

</section>



<section class="map-sec">

    <div class="container">

        <div class="find-h">

            <h1>

                Find Your Organisation

            </h1>

        </div>

    </div>


    @include('frontend.layouts.map') 


    <div class="region-sec">

        <!--<div class="container">-->

        <!--    <div class="region-wrapper">-->

        <!--        <div class="region-carousel">-->

        <!--            @if($schools)-->

        <!--                @foreach($schools as $school)-->

        <!--                    <div>-->

        <!--                        @if($school->registration_end_date <= \Carbon\Carbon::today()->toDateString())-->

        <!--                            <a href="{{ url('registration-time?school-id='. base64_encode($school->id) ) }}">-->

        <!--                                <div class="slickImg-div"><img src="{{ $school->school_logo }}" alt=""></div>-->

        <!--                            </a>-->

        <!--                            <p>{{ $school->campaign_name }}</p>-->

        <!--                            <a href="{{ url('registration-time?school-id='. base64_encode($school->id) ) }}" class="reg-reg">-->

        <!--                                <span>REGISTER</span>-->

        <!--                            </a>-->

        <!--                        @else-->

        <!--                            <a href="{{ url('student-parent-registrations?school-id='. base64_encode($school->id) ) }}">-->

        <!--                                <div class="slickImg-div"><img src="{{ $school->school_logo  ?? $school->logo_path }}" alt=""></div>-->

        <!--                            </a>-->

        <!--                            <p></p>-->

        <!--                            <a href="{{ url('student-parent-registrations?school-id='. base64_encode($school->id) ) }}" class="reg-reg">-->

        <!--                                <span>REGISTER</span>-->

        <!--                            </a>-->

        <!--                        @endif-->

        <!--                    </div>-->

        <!--                @endforeach-->

        <!--            @endif -->

        <!--        </div>-->
                

        <!--    </div>-->

        <!--</div>-->
        
        <div class="container">
    <div class="region-wrapper swiper">
        <!-- Swiper wrapper -->

        <div class="region-carousel swiper-wrapper">
            <!-- Swiper track -->

            @if($schools)
                @foreach($schools as $school)
                    <div class="swiper-slide swiper-map">

                        @if($school->registration_end_date <= \Carbon\Carbon::today()->toDateString())
                            <a href="{{ url('registration-time?school-id=' . base64_encode($school->id)) }}">
                                <div class="slickImg-div">
                                    <img src="{{ $school->school_logo }}" alt="">
                                </div>
                            </a>

                            <p>{{ $school->campaign_name }}</p>

                            <a href="{{ url('registration-time?school-id=' . base64_encode($school->id)) }}" class="reg-reg">
                                <span>REGISTER</span>
                            </a>
                        @else
                            <a href="{{ url('student-parent-registrations?school-id=' . base64_encode($school->id)) }}">
                                <div class="slickImg-div">
                                    <img src="{{ $school->school_logo ?? $school->logo_path }}" alt="">
                                </div>
                            </a>

                            <p class="state-p"></p>

                            <a href="{{ url('student-parent-registrations?school-id=' . base64_encode($school->id)) }}" class="reg-reg">
                                <span>REGISTER</span>
                            </a>
                        @endif

                    </div>
                @endforeach
            @endif

        </div>

        <!-- Navigation buttons -->
        <div class="swiper-button-prev region-prev"></div>
        <div class="swiper-button-next region-next"></div>
    </div>
</div>


    </div>

    <span class="need-help">

        <a href="{{ url('/user-enquiry')}}">NEED HELP?</a>

    </span>

</section>


<!-- Swiper JS --> <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const regionSwiper = new Swiper('.region-wrapper', {
        loop: true,

        slidesPerView: 1,
        spaceBetween: 16,

        centeredSlides: true,
        centerInsufficientSlides: true,

        navigation: {
            nextEl: '.region-next',
            prevEl: '.region-prev',
        },
        breakpoints: {
            768: {
                slidesPerView: 2,
                centeredSlides: false,
                spaceBetween: 24
            },
            1100: {
                slidesPerView: 3,
                centeredSlides: false,
                spaceBetween: 32
            }
        }
    });
});


</script>



// <script>

//     $(document).ready(function() {

//         $('.region-carousel').slick({

//             slidesToShow: 5,

//             slidesToScroll: 1,

//             infinite: false,

//             dots: false,

//             arrows: false,

//             centerMode: false,

//             draggable: true,

//             speed: 500,

//             cssEase: 'ease',

//             // autoplay: true,

//             // autoplaySpeed: 2000,

//         });

//     });

// </script>



@endsection

