@extends('frontend.layouts.app')

@section('content')
<style>
    .cyber-btns button{
        font-family: 'FatFrank1';
    }
    /*@media screen and (max-width:1950px){*/
    /*    .onlineBanner-sec{*/
    /*        height: 1050px;*/
    /*    }*/
    /*}*/

    /*@media screen and (max-width:1600px){*/
    /*    .onlineBanner-sec{*/
    /*        height: 800px;*/
    /*    }*/
    /*}*/
</style>

<section class="onlineBanner-sec">
    <div class="container">
        <h1 class="op-h" title="ONLINE PLATFORM"></h1>
    </div>
</section>


<section class="new-discover-sec">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="new-discover">
                    <div class="new-discoverBlue-h">
                        <h2>DISCOVER THE CONVENIENCE OF OUR
                            ONLINE FUNDRAISING PLATFORM
                        </h2>
                    </div>
                    <div class="new-discoverBlue-p">
                        <p>
                            Our platform is designed to simplify the registration and fundraising process for your Colour Blast event. With a user-friendly interface and efficient features, it allows you to easily host, manage, monitor, and track registrations and fundraising activity in one place.
                            The platform offers flexible functionality to support both fundraising and non-fundraising events. We prioritise online safety and strictly adhere to cyber safety, security, and privacy standards, ensuring a secure and reliable experience for schools, clubs, parents, members, students, and donors.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="new-discover-img">
                    <img src="{{asset('/frontend/assets/images/new-gain-img.png')}}" alt="">
                </div>
            </div>
        </div>
        <div class="gain-h">
            <h1>GAINING DONATIONS IS SIMPLE</h1>
        </div>
        <div class="gain-p">
            <p>
                Fundraisers can easily share their unique online links with friends and family, allowing supporters to donate, follow their progress and watch their fundraising totals grow in real time.
            </p>
        </div>
    </div>
</section>

<section class="cyber-sec">
    <div class="container">
        <!--<div class="cyber-text">-->
        <!--    <h1>-->
        <!--        Cyber Safe-->
        <!--        <br>-->
        <!--        Online plateform-->
        <!--    </h1>-->
        <!--    <p>-->
        <!--        Fundraise For Schools and Clubs has achieved the highest level of cyber security compliance-->
        <!--        possible. Outperforming other nationally consistent risk assessment methods, UPGUARD-->
        <!--        stands as the leading national standard in information security, cyber security,-->
        <!--        cyber safety and privacy protection.-->
        <!--    </p>-->
        <!--</div>-->
        <div class="cyber-img">
            <img src="{{asset('/frontend/assets/images/cyber.png')}}" alt="">
        </div>
    </div>
</section>

<!--<section class="discover-sec">-->
<!--    <div class="container">-->
<!--        <div class="row">-->
<!--            <div class="col-lg-4">-->
<!--                <div class="discover-img">-->
<!--                    <img src="{{asset('/frontend/assets/images/discover.png')}}" alt="">-->
<!--                </div>-->
<!--            </div>-->
<!--            <div class="col-lg-8">-->
<!--                <div class="discover-h">-->
<!--                    <h1>-->
<!--                        Discover the convenience <br>-->
<!--                        of our online plateform-->
<!--                    </h1>-->
<!--                </div>-->
<!--                <div class="discover-p">-->
<!--                    <p>-->
<!--                        Our platform is designed to simplify the registration and fundraising process-->
<!--                        for your Colour Blast event. Its user-friendly interface and efficient features-->
<!--                        allow you to easily host, manage, monitor, and track registrations and fundraising-->
<!--                        activities.-->
<!--                        <br>-->
<!--                        Our platform offers versatile functionality that caters for both fundraising and non-fundraising-->
<!--                        scenarios. We prioritise online safety and adhere to cyber safety, security and privacy standards,-->
<!--                        ensuring a secure and reliable experience for schools, clubs, parents, members, students, and donors.-->
<!--                    </p>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</section>-->

<!--<section class="gain-sec">-->
<!--    <div class="container">-->
<!--        <div class="gain-text">-->
<!--            <h1>GAINING DONATIONS <br>-->
<!--                IS SIMPLE-->
<!--            </h1>-->
<!--            <p>-->
<!--                Fundraisers have the ability to easily share their online links with friends and family,-->
<!--                allowing them to witness the continuous growth of their fundraising totals.-->
<!--            </p>-->
<!--        </div>-->
<!--    </div>-->
<!--</section>-->

<section class="orgGreen-sec">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="orgGreen-text">
                    <h1>
                        ORGANISERS DASHBOARD
                    </h1>
                    <p>
                        Monitor, track, and manage all registered participants, fundraising activities,
                        incentive orders, and resources in one convenient location.
                    </p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="orgGreen-img">
                    <img src="{{asset('/frontend/assets/images/orgGreen.png')}}" alt="">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="fundraiser-sec">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <div class="fundraiser-img">
                    <img src="{{asset('/frontend/assets/images/fundraiser-img.png')}}" alt="">
                </div>
            </div>
            <div class="col-lg-8">
                <div class="fundraiser-text">
                    <h1>Fundraiser DASHBOARD
                    </h1>
                    <p>
                        We strive to make fundraising a rewarding journey for participants, empowring them
                        to reach their mislestones, earn achievements badges, and strive for higher-value incentives
                        and increased fund raised.
                    </p>
                </div>
                <!--<div class="fundraiser-btn">-->
                <!--    <a href="">See More</a>-->
                <!--</div>-->
            </div>
        </div>
    </div>
</section>

<section class="seamless-sec">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="seamless-text">
                    <h1>
                        SEAMLESS REGISTRATION
                    </h1>
                    <p>
                        No need for additional apps or systems! Our platform streamlines everything from
                        registrations to fundraising, all within a single, easy to follow process.
                    </p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="seamless-img">
                    <img src="{{asset('/frontend/assets/images/seamless.png')}}" alt="">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="efficient-sec">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <div class="efficient-img">
                    <img src="{{asset('/frontend/assets/images/efficient.png')}}" alt="">
                </div>
            </div>
            <div class="col-lg-8">
                <div class="efficient-text">
                    <h1>EFFICIENT FUNDRAISING
                    </h1>
                    <p>
                        Be dynamic with your fundraising! Our platform provides a range of options
                        beyond just the peer-to-peer fundraising method.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="incentivePink-sec">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="incentivePink-text">
                    <h1>
                        INCENTIVE TRACKING
                    </h1>
                    <p>
                        With our REWARDS incentive program, the more funds raised, the more gift card credit is earned.
                        Fundraisers can track their growing incentive balances and look forward to spending their gift
                        card credit at their favourite retailer. We have hundreds of in-store and online retailers to
                        choose from! See our huge range here https://colourblast.com.au/parent-faqs/
                    </p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="incentivePink-img">
                    <img src="{{asset('/frontend/assets/images/incentivePink.png')}}" alt="">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="automated-sec">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <div class="automated-img">
                    <img src="{{asset('/frontend/assets/images/automated.png')}}" alt="">
                </div>
            </div>
            <div class="col-lg-8">
                <div class="automated-text">
                    <h1>AUTOMATED REMINDERS
                    </h1>
                    <p>
                        Getting donations is exciting! Fundraisers are alerted of new donations, reminded of
                        their goals and motivated by the fundraising event countdowns!
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="extensive-sec">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="extensive-text">
                    <h1>
                        EXTENSIVE REPORTING
                    </h1>
                    <p>
                        Developed by a teacher and club owner, our platform guarantees the reports you
                        need for your school or club event. Our comprehensive reporting is tailored to
                        the needs of schools and clubs. Access detailed data and information with just
                        a click—our reporting is the most extensive in the industry!
                    </p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="extensive-img">
                    <img src="{{asset('/frontend/assets/images/extensive.png')}}" alt="">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="flexible-sec">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <div class="flexible-img">
                    <img src="{{asset('/frontend/assets/images/flexible.png')}}" alt="">
                </div>
            </div>
            <div class="col-lg-8">
                <div class="flexible-text">
                    <h1>FLEXIBLE FUNCTIONALITY
                    </h1>
                    <p>
                        We’re not restricted by the limitations of overarching platform owners.
                        Our dynamic program is continually evolving to meet the needs of school
                        and club events. With the most flexible functionality in the industry, we
                        adapt to requirements seamlessly.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="australia-sec">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="australia-text">
                    <h1>
                        AUSTRALIAN OWNED
                    </h1>
                    <p>
                        We are proudly Australian-owned and operated. We follow strict Australian policies
                        and laws to ensure your safety, privacy and security.
                    </p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="australia-img">
                    <img src="{{asset('/frontend/assets/images/australia.png')}}" alt="">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="safeSecure-sec">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <div class="safeSecure-img">
                    <img src="{{asset('/frontend/assets/images/safeSecure.png')}}" alt="">
                </div>
            </div>
            <div class="col-lg-8">
                <div class="safeSecure-text">
                    <h1>SAFE AND SECURE
                    </h1>
                    <p>
                        We have attained the highest level of national cybersecurity compliance and are now
                        gaining international recognition. We adhere to the strictest Australian standards and
                        policies for cyber safety, and our UPGUARD certification stands as proof of our commitment.
                    </p>
                </div>
                <div class="safeSecure-btn">
                    <a href="{{ url('/event-enquiry')}}" class="{{ Request::is('event-enquiry') ? 'active' : '' }}"><button>Contact Us</button></a>
                </div>
            </div>
        </div>
    </div>
</section>

<!--<section class="brochure-sec Online_broch">-->
<!--    <div class="container">-->
<!--        <div class="row">-->
<!--            <div class="col-lg-6">-->
<!--                <div class="brochure-text">-->
<!--                    <h1>Download Our <br>-->
<!--                        brochure</h1>-->
<!--                </div>-->
<!--                <div class="brochure-btn">-->
<!--                    <a href="https://colourblast.com.au/funruneventsandfundraisingbrochure/" target="_blank">-->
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
<!--                    <img src="{{asset('/frontend/assets/images/brochure.png')}}" alt="">-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</section>-->

<section class="trouble-sec">
    <div class="container">
        <div class="trouble-text">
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
            <a href="{{ url('/user-enquiry')}}">USER SUPPORT</a>
        </div>
    </div>
</section>
@endsection