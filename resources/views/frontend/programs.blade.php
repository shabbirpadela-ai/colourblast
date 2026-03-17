@extends('frontend.layouts.app')

@section('content')
<style>
    .diy-fun-bottomText h1 {
    -webkit-text-stroke: 5px #fff;
}
@media screen and (max-width:1950px){
        .programBanner-sec{
            height: 1050px;
        }
    }

    @media screen and (max-width:1600px){
        .programBanner-sec{
            height: 800px;
        }
    }
    /*.footer-sec{*/
    /*        margin-top: 400px;*/
    /*}*/
</style>

<section class="programBanner-sec">
</section>

<section class="get-colour-sec">
    <div class="container">
        <div class="prog-event-h">
            <h1>GET COLOUR FUL WITH COLOUR BLAST!</h1>
        </div>
        <div class="diy-text">
            <p>
                A Colour Blast event promotes physical activity, fosters community and camaraderie, creates
                fun-ﬁlled moments, brings smiles, and spreads a blast of colourful happiness to its participants.
                Colour Blast provide a diverse range of dynamic fundraising strategies that can seamlessly complement your event.
            </p>
        </div>
    </div>
</section>

<section class="prog-option-sec">
    <div class="container">
        <div class="prog-event-h">
            <h1>Event Types
            </h1>
        </div>
        <div class="row">
            <div class="col-lg-4">
                <div class="DIY">
                    <div class="diy-img">
                        <img src="{{ url('/public/frontend/assets/images/event1-new.png')}}" alt="">
                    </div>
                    <div class="diy-text">
                        <p>
                            Embrace the freedom and make it your own! Our DIY event option allows you to bring your event vision
                            to life and personalise every aspect of the experience. By hosting a DIY Colour Blast event, you have
                            complete control to design and customise each element according to your vision and preferences. This option
                            is suitable for schools and clubs of all sizes, accommodating both small and large organisations. You have
                            the flexibility to customise the event according to the size and needs of your school or club
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="DIY">
                    <div class="diy-img">
                        <img src="{{ asset('frontend/assets/images/event2-new.png')}}" alt="">
                    </div>
                    <div class="diy-text">
                        <p>
                            Experience the best of both worlds with our DIY Colour Blast Event + Equipment. Enjoy the freedom of
                            designing and customising your event while we take care of providing the necessary equipment. Let your
                            creativity shine and create unforgettable memories with this perfect blend of freedom and convenience.
                        </p>
                        <p class="diy-bottomText">
                            *Equipment hire bookings are subject to location and availability. Minimum numbers apply.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="DIY">
                    <div class="diy-img">
                        <img src="{{ asset('frontend/assets/images/event3-new.png')}}" alt="">
                    </div>
                    <div class="diy-text">
                        <p>
                            Delve into the ultimate Colour Blast experience with a Hosted Colour Blast Event. Offering the highest
                            level of convenience and inclusions, a hosted event relieves the burden of laborious tasks for busy P&C
                            coordinators, principals, teachers, volunteers, and parents. Rely on our dedicated team to host your
                            entire event seamlessly from start to finish. This exclusive program offers comprehensive support and
                            an extensive event kit that guarantees an enjoyable experience.
                        </p>
                        <p class="diy-bottomText">
                            *Hosted event bookings are subject to location and availability. Minimum numbers apply
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="green-box-sec">
    <div class="container">
        <div class="prog-event-h">
            <h1>Event Options
            </h1>
        </div>
        <div class="row">
            <div class="col-lg-4">
                <div class="DIY">
                    <div class="diy-img">
                        <img src="{{ url('/public/frontend/assets/images/diy5.png')}}" alt="">
                    </div>
                    <div class="diy-text">
                        <p>
                            Fundraising enables schools and clubs to go beyond their basic budgets. It provides the
                            financial means to enhance education, enrich programs, improve facilities, support students,
                            foster community engagement, and promote special initiatives that benefit the entire school
                            or club community. By hosting a Colour Blast event, you unlock the potential of a
                            powerful fundraising tool that can generate substantial funds for your school or club
                            while ensuring an atmosphere brimming with joy and excitement for all participants.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="DIY">
                    <div class="diy-img">
                        <img src="{{ url('/public/frontend/assets/images/eventbottom-new.png')}}" alt="">
                    </div>
                    <div class="diy-text">
                        <p>
                            If fundraising isn't your preference, we have an alternative option that guarantees a fun-filled
                            day for your school or club. Our event-only package allows you to enjoy all the exciting aspects
                            of our Colour Blast events without the fundraising component. It's a fantastic opportunity to create
                            lasting memories and experience a day full of joy and laughter.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="optionBlueText">
                    <h1>
                        Our team are dedicated to providing comprehensive instruction and unwavering support for your colour blast event.
                    </h1>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="offset-lg-4 col-lg-8">
                <div class="theGreenBox">
                    <h2>
                        Pair any colour blast event with a <br> fundraising campaign or simply enjoy it as a <br> standalone event.
                    </h2>
                    <h1>THE CHOICE IS YOURS!</h1>
                </div>
            </div>
        </div>
    </div>
</section>

<!--<section class="FunRun-sec" id="diySec">-->
<!--    <div class="container-fluid">-->
<!--        <div class="row">-->
<!--            <div class="col-lg-5">-->
<!--                <div class="fun-img">-->
<!--                    <img src="{{ url('/public/frontend/assets/images/funblast1.png')}}" alt="">-->
<!--                </div>-->
<!--                <div class="fun-box">-->
<!--                    <h1>DIY EVENT PACKAGES <br> ON OFFER</h1>-->
<!--                    <h2>Standard DIY <br> Premium DIY</h2>-->
<!--                </div>-->
<!--            </div>-->
<!--            <div class="col-lg-7">-->
<!--                <div class="diy-fun-text">-->
<!--                    <h2>DIY <br> FUN RUN EVENT</h2>-->
<!--                    <h1 class="diy-yellow">-->
<!--                        HAVE A BLAST WITH A DO IT YOURSELF COLOUR BLAST EVENT!-->
<!--                    </h1>-->
<!--                    <p>-->
<!--                        Unleash your creativity and personalise every aspect of your Colour Blast event.-->
<!--                        Whether you're organising a school gathering or a club event, our flexible DIY-->
<!--                        program caters to organisations of all sizes. You have the choice to host your-->
<!--                        DIY event as a standalone experience or explore the option of incorporating a fundraising-->
<!--                        program.-->
<!--                        <br><br>-->
<!--                        Enjoy the freedom to choose the perfect date that fits your schedule, ensuring maximum participation-->
<!--                        and a truly memorable experience.-->
<!--                        <br><br>-->
<!--                        Prepare for an explosion of colours and the creation of memories that will be talked-->
<!--                        about for years to come!-->
<!--                    </p>-->
<!--                </div>-->
<!--                <div class="diy-fun-ul">-->
<!--                    <ul>-->
<!--                        <li>-->
<!--                            <img src="{{ url('/public/frontend/assets/icons/tick.png')}}" alt="">-->
<!--                            <span>Enjoy the flexibility of choosing your desired event date</span>-->
<!--                        </li>-->
<!--                        <li>-->
<!--                            <img src="{{ url('/public/frontend/assets/icons/tick.png')}}" alt="">-->
<!--                            <span>Embrace the ability to design the track exactly as you envision</span>-->
<!--                        </li>-->
<!--                        <li>-->
<!--                            <img src="{{ url('/public/frontend/assets/icons/tick.png')}}" alt="">-->
<!--                            <span>Take control and host the event according to your preferences</span>-->
<!--                        </li>-->
<!--                    </ul>-->
<!--                </div>-->
<!--                <div class="diy-fun-bottomText">-->
<!--                    <h1>Do It Your Way!-->
<!--                    </h1>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</section>-->

<section class="newFunRun-sec" id="diySec">
    <div class="container">
        <div class="row">
            <div class="col-lg-5">
                <div class="nfr1-img">
                    <img src="{{ url('/public/frontend/assets/images/event1-new.png')}}" alt="">
                </div>
            </div>
            <div class="col-lg-7">
                <div class="e2-box">
                    <h2>WHAT IS A DIY COLOUR BLAST EVENT?</h2>
                    <p>
                        Unleash your creativity and personalise every aspect of your Colour Blast fun run event. Whether you're organising a school celebration or a club activity, our ﬂexible DIY program is designed to suit organisations of all sizes.
                        <br><br>
                        Choose from our two DIY event package options and host your Colour Blast fun run on a date that suits you, giving you the flexibility to maximise participation and create a memorable experience for your community.
                        <br><br>
                        Host your DIY Colour Blast as a standalone event, or choose to include a fundraising program to raise money for your school or organisation. 
                    </p>
                </div>
            </div>
        </div>
        <div class="hb-box">
            <div class="hb-h">
                <h1>HAVE A BLAST</h1>
                <h3>WITH A DO-IT-YOURSELF COLOUR BLAST  EVENT</h3>
            </div>
            <div class="row">
                <div class="col-lg-5">
                    <div class="diy-new-box">
                        <h2>DIY EVENT PACKAGES ON OFFER</h2>
                        <div class="diy-flex">
                            <div class="dnb-img">
                                <img src="{{ url('/public/frontend/assets/images/logo/Logo.png')}}" alt="">
                            </div>
                            <div class="spy-h">
                                <h3>Standard DIY <br> Premium DIY</h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="diy-fun-ul">
                        <ul>
                            <li>
                                <img src="{{ url('/public/frontend/assets/icons/tick.png')}}" alt="">
                                <span>Enjoy the flexibility of choosing your desired event date</span>
                            </li>
                            <li>
                                <img src="{{ url('/public/frontend/assets/icons/tick.png')}}" alt="">
                                <span>Embrace the ability to design the track exactly as you envision</span>
                            </li>
                            <li>
                                <img src="{{ url('/public/frontend/assets/icons/tick.png')}}" alt="">
                                <span>Take control and host the event according to your preferences</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="row cd-row">
                <div class="col-lg-4">
                    <div class="fr-btn">
                        <a href="{{ url('/event-enquiry')}}" class="{{ Request::is('event-enquiry') ? 'active' : '' }}"><button>CONTACT US</button></a>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="do-h">
                        <h1>DO IT YOUR WAY!</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="eh-new-sec">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <div class="new-eh-img">
                    <div class="nei1">
                        <img src="{{ url('/public/frontend/assets/images/event2-new.png')}}" alt="">
                    </div>
                    <div class="nei2">
                       <img src="{{ url('/public/frontend/assets/images/eh-vertical.png')}}" alt="">
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="diy-ehPart">
                    <div class="ehPart-h">
                        <h1>DIY FUN RUN EVENT</h1>
                        <h2><span>+</span> EQUIPMENT HIRE</h2>
                    </div>
                    <div class="eh-box1">
                        <h2>TAKE YOUR DIY COLOUR BLAST TO THE NEXT LEVEL!</h2>
                        <p>Incorporating additional equipment into your event will add excitement, boost involvement, 
                           sustain participant interest, and encourage the use of various motor skills. Participants will 
                           have a blast as they walk, run, jump, crawl, climb, dip, duck and dive through our dynamic and 
                           thrilling obstacles. 
                        </p>
                    </div>
                    <div class="eh-box2">
                        <h2>FUN & EASY!</h2>
                        <p>Our Equipment Hire Package allows event organisers to enhance their DIY Colour Blast experience while 
                           significantly reducing the workload involved in sourcing, organising, risk assessing, managing, or building 
                           comparable equipment.
                           <br>
                           The DIY component of this offering gives organisers the freedom to organise, manage, 
                           host, and run their event day, while teaming it with our exciting range of equipment and obstacles. 
                           This addition elevates the excitement, fun, and overall experience of a Colour Blast event.
                        </p>
                    </div>
                </div>
                <div class="ehPart-down">
                    <div class="eh-flex">
                        <div class="eh-img">
                            <img src="{{ url('/public/frontend/assets/images/eh-horizontal.png')}}" alt="">
                        </div>
                        <div class="eh-btn">
                            <a href="{{ url('/event-enquiry')}}" class="{{ Request::is('event-enquiry') ? 'active' : '' }}"><button>REQUEST INFO</button></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="new-hosted">
    <div class="container">
        <div class="new-hosted-grid">
            <div class="new-hg1">
                <div class="new-hg-h">
                    <h1>HOSTED COLOUR BLAST EVENT</h1>
                </div>
                <div class="nbox-p">
                    <p>Are you seeking to provide students a fun-ﬁlled day without the added burden of the setup, facilitation, and pack-down?

                        We understand how hectic life can get! Whether you're a P&C coordinator, school principal, teacher, volunteer or parent, organising fundraising events alongside your already busy schedule can present signiﬁcant challenges.

                        Experience the ultimate convenience as we take care of hosting your entire event for you.

                        With thousands of events delivered (yes, you read that right, thousands!) our team are highly experienced in facilitating school based hosted events.

                        Our dedicated team will handle all the speciﬁcs and provide a comprehensive event kit that guarantees enjoyment.</p>
                </div>
                <div class="new-hg-h-blue">
                    <h1>OUR TEAM HANDLE THE ENTIRE <br> EVENT DAY FOR YOU!</h1>
                </div>
                <div class="nbox-li">
                    <ul>
                        <li><strong>Event day schedule -</strong> Using our expertise, we work with you to structure a well planned event day that ensures a smooth and seamless flow.
                        </li>
                        <li><strong>Product pack sorting & delivery -</strong> Our team organise all product packs into classes for you, making distribution on the day simple and efficient.
                        </li>
                        <li><strong>Event & equipment set up -</strong> Let us handle the heavy lifting. Our team sets up the entire event and all required equipment for you.
                        </li>
                        <li><strong>Track layout -</strong> Our team constructs a safe and engaging track, complete with fun obstacles and colour stations for students to enjoy.
                        </li>
                        <li><strong>Safety briefing, equipment monitoring and risk management -</strong> Safety is our number one priority. With extensive experience delivering school events, we ensure safety is maintained at all times while keeping the day fun and engaging.
                        </li>
                        <li><strong>Event hosting, warm-ups & games -</strong> Our team creates an energetic and welcoming atmosphere, guiding students through interactive warm-ups and games to get them excited and ready for the fun run.
                        </li>
                        <li><strong>Full event facilitation -</strong> We confidently manage and coordinate students, teaching staff, P&C members, and volunteers while overseeing all aspects of event operations throughout the day.
                        </li>
                        <li><strong>Event & equipment pack down -</strong> Once your colourful day has come to an end, our team will take care of the full event and equipment pack down.
                        </li>
                        <strong>PLUS MORE!!</strong>
                    </ul>
                </div>
                <div class="new-hg-h-blue">
                    <h1>WE BRING OUR ENTIRE EVENT KIT!</h1>
                </div>
                <div class="nbox-li">
                    <ul>
                        <li>Foam cannon & bubble station - named the MOST loved addition to a Colour Blast fun run. Participants will thoroughly enjoy gliding through a field of bubbly brilliance
                        </li>
                        <li>Obstacles - interactive & non-interactive
                        </li>
                        <li>Music speakers around the track - adds to the fun vibe!
                        </li>
                        <li>Colour stations, marquees, tables, AV equipment, presenters stage, PLUS MORE!</li>
                    </ul>
                </div>
                <div class="diy-fun-ul diy-n">
                    <ul>
                        <li>
                            <img src="{{ url('/public/frontend/assets/icons/tick.png')}}" alt="">
                            <span>The Easiest event option for organisers</span>
                        </li>
                        <li>
                            <img src="{{ url('/public/frontend/assets/icons/tick.png')}}" alt="">
                            <span>Interactive and non-interactive obstacle options</span>
                        </li>
                        <li>
                            <img src="{{ url('/public/frontend/assets/icons/tick.png')}}" alt="">
                            <span>Full comprehensive event insurance cover </span>
                        </li>
                        <li>
                            <img src="{{ url('/public/frontend/assets/icons/tick.png')}}" alt="">
                            <span>Positive WWCC and blue cards</span>
                        </li>
                        <li>
                            <img src="{{ url('/public/frontend/assets/icons/tick.png')}}" alt="">
                            <span>Constant support </span>
                        </li>
                    </ul>
                </div>
                <div class="new-hg-btn">
                    <a href="{{ url('/event-enquiry')}}" class="{{ Request::is('event-enquiry') ? 'active' : '' }}"><button>CONTACT US </button></a>
                </div>
            </div>
            <div class="new-hg2">
                <div class="new-hg-hosted-img">
                    <img src="{{ url('/public/frontend/assets/images/event3-new.png')}}" alt="">
                </div>
                <div class="vert1-img">
                    <img src="{{ url('/public/frontend/assets/images/hg-ver1.png')}}" alt="">
                </div>
                <div class="vert2-img">
                    <img src="{{ url('/public/frontend/assets/images/hg-ver2.png')}}" alt="">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="new-incentive-sec">
    <div class="container">
        <div class="cbe-h-bottom">
            <h1>COLOUR BLAST EVENT</h1>
        </div>
        <div class="row">
            <div class="col-lg-5">
                <div class="add-a-img">
                    <img src="{{ url('/public/frontend/assets/images/diy5.png')}}" alt="">
                </div>
            </div>
            <div class="col-lg-7">
                <div class="cbe-fund-h">
                    <h2><span>+</span>FUNDRAISING</h2>
                </div>
                <div class="cbe-p">
                    <p>
                        Organisations can elect to fundraise with or without incentive rewards, allowing their approach to align with specific goals and the preferences of their community.
                        <br>
                        This flexibility empowers organisations to have a fundraising strategy that maximises participation, engagement, and overall fundraising success.
                        <br>
                        We prioritise meaningful outcomes by avoiding unnecessary or wasteful inclusions and instead redirect more funds straight back into your fundraising efforts to strengthen results.
                    </p>
                </div>
                <div class="cbe-left-h">
                    <h4>
                        “With the highest return <br> percentages in the industry, we <br> are proud of the measurable <br> difference our approach <br> continues to make for schools <br> and clubs”
                    </h4>
                    <h6>Sarah - Colour Blast Crew</h6>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="inc-new-box1">
                    <div class="inc-h-new">
                        <h1>INCENTIVE PROGRAM</h1>
                    </div>
                    <div class="inc-h3-new">
                        <h3>REWARDS FUNDRAISING - GIFT CARD CREDIT INCENTIVE 70/25/5</h3>
                    </div>
                    <div class="inc-p-new">
                        <p>
                            Our Rewards Fundraising Program gives fundraisers the opportunity to earn gift card credits for their fundraising efforts. For organisations seeking a more meaningful and valuable alternative to disposable toy rewards, this option delivers lasting value.
                            <br><br>
                            Fundraise for Schools and Clubs gift card credits can be redeemed at hundreds of online & in-store retailers, giving participants a wide range of choice. With the flexibility to select from an extensive selection of retailers, fundraisers can use their earned credits on items they genuinely value.
                            <br><br>
                            This added incentive encourages higher participation and motivation, helping fundraisers maximise their efforts and achieve greater fundraising success, benefiting both the individual & the organisation.
                        </p>
                    </div>
                    <div class="inc-threeimg">
                        <div class="inc-img1">
                            <img src="{{ url('/public/frontend/assets/images/opt3-new.png')}}" alt="">
                        </div>
                        <div class="inc-img2">
                            <img src="{{ url('/public/frontend/assets/images/opt2-new.png')}}" alt="">
                        </div>
                        <div class="inc-img3">
                            <img src="{{ url('/public/frontend/assets/images/insentive2.png')}}" alt="">
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="inc-new-box2">
                    <div class="inc-h-new2">
                        <h1>FUNDRAISING ONLY</h1>
                    </div>
                    <div class="inc-h3-new2">
                        <h3>SUPREME FUNDRAISING - 95/5</h3>
                    </div>
                    <div class="inc-p-new2">
                        <p>
                            If your organisation’s primary focus is fundraising, and you prefer not to include the incentive rewards, we are thrilled to provide a fundraising program to align with this objective.
                            <br>
                            Our Supreme Fundraising option allows organisations to prioritise the primary goal for fundraising and encourage participants to channel their efforts and energy towards this goal. This approach ensures that your fundraising efforts yield maximum benefits and create an impactful fundraising outcome.
                        </p>
                    </div>
                </div>
                <div class="insen-twoimg">
                    <div class="insen-twoimg1">
                        <img src="{{ url('/public/frontend/assets/images/insentive-pink.png')}}" alt="">
                    </div>
                    <div class="insen-twoimg2">
                        <img src="{{ url('/public/frontend/assets/images/insentive3.png')}}" alt="">
                    </div>
                </div>
            </div>
            <div class="blue-big-btn">
                <a href="{{ url('/online-safety')}}" class="{{ Request::is('online-safety') ? 'active' : '' }}"><button>LEARN ABOUT OUR FUNDRAISING PLATFORM</button></a>
            </div>
        </div>
    </div>
</section>


<!--<section class="hire-sec">-->
<!--    <div class="container">-->
<!--        <div class="hire-text">-->
<!--            <h1>EVENT + HIRE PACKAGES</h1>-->
<!--            <h2>TAKE YOUR DIY COLOUR BLAST FUN RUN TO THE NEXT LEVEL</h2>-->
<!--            <p>-->
<!--                Incorporating additional equipment into your event will add excitement, boost involvement,-->
<!--                sustain participant interest, and encourage the use of various motor skills. Participants-->
<!--                will have a blast as they walk, run, jump, crawl, climb, dip, duck and dive through our dynamic-->
<!--                and thrilling obstacles.-->
<!--            </p>-->
<!--            <img src="{{ url('/public/frontend/assets/images/hire.png')}}" alt="">-->
<!--        </div>-->
<!--        <div class="row">-->
<!--            <div class="col-lg-5">-->
<!--                <div class="hire-box">-->
<!--                    <h1>equipment Hire-->
<!--                    </h1>-->
<!--                    <p>-->
<!--                        Our equipment hire package will allow event organisers to enhance their participant's-->
<!--                        Colour Blast experience whilst lessening their workload in sourcing, organising, managing-->
<!--                        or even building comparable inclusions in our equipment hire package.-->
<!--                        <br>-->
<!--                        Our superb range of obstacles will heighten the excitement, fun and thrill of your Colour-->
<!--                        Blast event. Participants can climb, crawl, dip, duck, dive and dodge their way through-->
<!--                        our crawl net, mattress run and over-under obstacles.-->
<!--                        <br>-->
<!--                        Our equipment hire package includes everything you need to enhance your DIY Colour Blast track!-->
<!--                    </p>-->
<!--                </div>-->
<!--            </div>-->
<!--            <div class="col-lg-5">-->
<!--                <div class="hire-box">-->
<!--                    <h1>Hire A Host-->
<!--                    </h1>-->
<!--                    <p>-->
<!--                        osting an event can be challenging! Organising 100s of participants, conducting games, warm-ups,-->
<!--                        managing risks, maintaining event functionality, and liaising with key people are just a few-->
<!--                        tasks an event host does on the event day.-->
<!--                        <br>-->
<!--                        We recognise this can be a difficult task!-->
<!--                        <br>-->
<!--                        Our hire a host package is designed to take the pressure off the event co-ordinators, school-->
<!--                        staff and club directors. Our team specialise in event hosting. We have hosted 100s of Colour-->
<!--                        Blast events in the public and school sectors. You can have full confidence that your event day is safe with us!-->
<!--                    </p>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</section>-->

<!--<section class="hireBlue-sec" id="equipmentSec">-->
<!--    <div class="container">-->
<!--        <div class="row">-->
<!--            <div class="col-lg-6">-->
<!--                <div class="hireBlue-text">-->
<!--                    <p>On top of the DIY Colour Blast inclusions, organisations who add-->
<!--                        our equipment hire package to their fundraising program will receive-->
<!--                        a blue card registered, Colour Blast team member who will handle:-->
<!--                    </p>-->
<!--                    <ul>-->
<!--                        <li>• Equipment delivery</li>-->
<!--                        <li>• Equipment set up</li>-->
<!--                        <li>• Equipment pack down</li>-->
<!--                    </ul>-->

<!--                    <h4>EQUIPMENT HIRE PACKAGE INCLUSIONS:-->
<!--                    </h4>-->
<!--                    <ul>-->
<!--                        <li>• Inflatable Obstacle 1 - Over Under Climb</li>-->
<!--                        <li>• Inflatable Obstacle 2 - Mattress Run</li>-->
<!--                        <li>• Inflatable Obstacle 3 - Cargo Crawl</li>-->
<!--                        <li>• 5 Colour Station Flags – One for every colour</li>-->
<!--                        <li>• Start and finish line flags – Two flags for your start line</li>-->
<!--                        <li>• Music Speakers – Four speakers with cords</li>-->
<!--                        <li>• PA speaker – Powerful PA system with stand and cords</li>-->
<!--                        <li>• Microphones – Two wireless microphones, receivers and cords</li>-->
<!--                        <li>• Track Markers – To mark out your track</li>-->
<!--                        <li>• Jumping Sacks – 8 sacks for jumping sack races, so much fun!</li>-->
<!--                    </ul>-->
<!--                    <h4>EQUIPMENT HIRE PACKAGE INCLUSIONS:-->
<!--                    </h4>-->
<!--                    <p>On top of the DIY Colour Blast inclusions, organisations who add our host hire-->
<!--                        package to their fundraising program will receive a blue card registered-->
<!--                        host who will handle:-->
<!--                    </p>-->
<!--                </div>-->
<!--            </div>-->
<!--            <div class="col-lg-6">-->
<!--                <div class="hirePackage">-->
<!--                    <h1>HIRE PACKAGE</h1>-->
<!--                    <h2>INCLUSION</h2>-->
<!--                </div>-->
<!--                <div class="hireBlue-img">-->
<!--                    <img src="{{ url('/public/frontend/assets/images/hireBlue.png')}}" alt="">-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--        <div class="hireBlue-bottomList">-->
<!--            <ul>-->
<!--                <li>• Event structure – the host will work with you before your event day to ensure your schedule is functional</li>-->
<!--                <li>• Facilitating games and warm-ups – our hosts are experienced and qualified in this area</li>-->
<!--                <li>• Maintaining engagement – our hosts specialise in working with children and young adults</li>-->
<!--                <li>• Managing Risks – our hosts are knowledgeable about potential risks and have the foresight and know-how to manage those risks</li>-->
<!--                <li>• Liaising with staff, students and organisers – our hosts are proactive, forward-thinking and can communicate-->
<!--                    effectively to the relevant and required people</li>-->
<!--                <li>• Provide hints and tips – our team have done this 100s of times! We know everything there is to know about Colour Blast events</li>-->
<!--            </ul>-->
<!--        </div>-->
<!--    </div>-->
<!--</section>-->

<!--<section class="hosted-sec" id="hostedSec">-->
<!--    <div class="container">-->
<!--        <div class="row">-->
<!--            <div class="col-lg-4">-->
<!--                <div class="hosted-p">-->
<!--                    <p>Are you seeking to provide students and members of your-->
<!--                        school a fun-filled day without the added burden of setup,-->
<!--                        facilitation, and pack-down?-->
<!--                    </p>-->
<!--                    <p>We understand how hectic life can get! Whether you're a P&C-->
<!--                        coordinator, school principal, teacher, volunteer or parent,-->
<!--                        organising fundraising events alongside your already busy schedule-->
<!--                        can present significant challenges.-->
<!--                    </p>-->
<!--                    <p>Experience the ultimate convenience as we take care of hosting your-->
<!--                        entire event for you. Our dedicated team will handle all the specifics-->
<!--                    </p>-->
<!--                </div>-->
<!--                <div class="hosted-LorenImg">-->
<!--                    <img src="{{ url('/public/frontend/assets/images/hostedloren.png')}}" alt="">-->
<!--                </div>-->
<!--            </div>-->
<!--            <div class="col-lg-8">-->
<!--                <div class="hosted-text">-->
<!--                    <h1>Hosted events-->
<!--                    </h1>-->
<!--                    <h2>The Ultimate colour blast-->
<!--                        <br>-->
<!--                        event experience!-->
<!--                    </h2>-->
<!--                </div>-->
<!--                <div class="hosted-8-text">-->
<!--                    <h3>We Bring our entire Event Kit!-->
<!--                    </h3>-->
<!--                    <p>-->
<!--                        On top of the list of inclusions in the equipment hire and-->
<!--                        host hire packages, our HOSTED events also include:-->
<!--                    </p>-->
<!--                    <ul>-->
<!--                        <li><strong>Foam cannon & bubble station</strong> - Named the 'most loved' addition to Colour Blast-->
<!--                            fun run events, our bubble machine is sure to bring smiles that go ear to ear.-->
<!--                            Participants will thoroughly enjoy gliding through the field of bubbly brillianc.-->
<!--                        </li>-->
<!--                        <li><strong>More music speakers around the tracke</strong> - the kids LOVE this! It adds to the atmosphere of the event.-->
<!--                        </li>-->
<!--                        <li><strong>Foam cannon & bubble station</strong> - Named the 'most loved' addition to Colour Blast-->
<!--                            fun run events, our bubble machine is sure to bring smiles that go ear to ear.-->
<!--                            Participants will thoroughly enjoy gliding through the field of bubbly brillianc.-->
<!--                        </li>-->
<!--                        <li><strong>Extra inflatable obstacles</strong> - to add even more fun to the track.-->
<!--                        </li>-->
<!--                        <li><strong>Extra event materials</strong> - presenters stage, marquees, more extensive AV equipment, larger-->
<!--                            colour station and start/finish line flags, plus MORE-->
<!--                        </li>-->
<!--                    </ul>-->
<!--                </div>-->
<!--                <div class="hosted-8-text bottomHost">-->
<!--                    <h3>COLOUR BLAST TAKES CARE OF EVERYTHING!-->
<!--                    </h3>-->
<!--                    <ul>-->
<!--                        <li><strong>Foam cannon & bubble station</strong> - Named the 'most loved' addition to Colour Blast-->
<!--                            fun run events, our bubble machine is sure to bring smiles that go ear to ear.-->
<!--                            Participants will thoroughly enjoy gliding through the field of bubbly brillianc.-->
<!--                        </li>-->
<!--                        <li><strong>More music speakers around the tracke</strong> - the kids LOVE this! It adds to the atmosphere of the event.-->
<!--                        </li>-->
<!--                        <li><strong>Foam cannon & bubble station</strong> - Named the 'most loved' addition to Colour Blast-->
<!--                            fun run events, our bubble machine is sure to bring smiles that go ear to ear.-->
<!--                            Participants will thoroughly enjoy gliding through the field of bubbly brillianc.-->
<!--                        </li>-->
<!--                        <li><strong>Extra inflatable obstacles</strong> - to add even more fun to the track.-->
<!--                        </li>-->
<!--                        <li><strong>Extra event materials</strong> - presenters stage, marquees, more extensive AV equipment, larger-->
<!--                            colour station and start/finish line flags, plus MORE-->
<!--                        </li>-->
<!--                    </ul>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--    <div class="container bottom-video">-->
<!--<iframe-->
<!--    width="1260"-->
<!--    height="700"-->
<!--    frameborder="0"-->
<!--    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"-->
<!--    allowfullscreen-->
<!--    srcdoc="-->
<!--        <style>-->
<!--            *{padding:0;margin:0;overflow:hidden}-->
<!--            html,body{height:100%}-->
<!--            img,span{position:absolute;width:100%;height:100%;top:0;left:0}-->
<!--            span{-->
<!--                background:url('https://img.icons8.com/ios-filled/100/ffffff/play--v1.png')-->
<!--                center center no-repeat;-->
<!--                background-size:100px;-->
<!--                height: unset;-->
<!--            }-->
<!--        </style>-->
<!--        <a href='https://www.youtube.com/embed/I01kIPjSCRg?autoplay=1'>-->
<!--            <img src='{{ url('/public/frontend/assets/images/video-images/program.png') }}' alt='Video thumbnail'>-->
<!--            <span></span>-->
<!--        </a>-->
<!--    ">-->
<!--</iframe>-->



<!--    </div>-->
<!--</section>-->

<!--<section class="multiImg-sec">-->
<!--    <div class="color-main-img">-->
<!--        <img src="{{ url('/public/frontend/assets/images/colorful-img.png')}}" alt="">-->
<!--    </div>-->
<!--</section>-->

<section class="fund-option-sec">
    <div class="container">
        <!--<div class="fundOpt-text">-->
        <!--    <h1>FUNDRAISING OPTIONS-->
        <!--    </h1>-->
        <!--    <p>-->
        <!--        Fundraise for Schools and Clubs allows organisations to choose between two fundraising options.-->
        <!--        Organisations have the choice to fundraise with or without incentive rewards, allowing them to align-->
        <!--        their approach with their specific goals and the preferences of their participants. This customisation-->
        <!--        empowers organisations to create a fundraising strategy that is tailored to their needs, maximising-->
        <!--        participant engagement and overall success. We prioritise impactful contributions, steering clear of-->
        <!--        unnecessary and wasteful inclusions. Instead, we redirect those funds directly back into your pocket to-->
        <!--        enhance the effectiveness of your fundraising efforts. With the highest percentages in the industry, we-->
        <!--        take pride in the significant difference our approach has made.-->
        <!--    </p>-->
        <!--</div>-->
        <div class="container-fluid">
            <!--<div class="row mb-5">-->
            <!--    <div class="col-lg-7">-->
            <!--        <div class="insentive-box">-->
            <!--            <div class="incentive-h">-->
            <!--                <h1>incentive Program-->
            <!--                </h1>-->
            <!--            </div>-->
            <!--            <div class="insen-text">-->
            <!--                <h3>Incentive Program-->
            <!--                </h3>-->
            <!--                <p>-->
            <!--                    Fundraise for Schools and Clubs offer fundraisers the opportunity to earn gift card credits for-->
            <!--                    their efforts. If you're looking for a superior, more valuable alternative to a disposable toy reward,-->
            <!--                    this option is perfect for you. Fundraise For Schools and Clubs gift card credit can be redeemed at-->
            <!--                    hundreds of online and in-store retailers, offering participants a wide range of choices. With the-->
            <!--                    flexibility to select from an extensive range of retailers, fundraisers can use their earned credits-->
            <!--                    to treat themselves to something they truly value. This added incentive motivates fundraisers to maximise-->
            <!--                    their efforts and achieve even more fundraising success, benefiting both the organisation and the individual.-->
            <!--                </p>-->
            <!--            </div>-->
            <!--            <div class="insen-pics">-->
            <!--                <div class="insen-img">-->
            <!--                    <img src="{{ url('/public/frontend/assets/images/insentive1.png')}}" alt="">-->
            <!--                </div>-->
            <!--                <div class="insen-img">-->
            <!--                    <img src="{{ url('/public/frontend/assets/images/insentive2.png')}}" alt="">-->
            <!--                </div>-->
            <!--            </div>-->
            <!--        </div>-->
            <!--    </div>-->
            <!--    <div class="col-lg-5">-->
            <!--        <div class="insentive-box">-->
            <!--            <div class="incentive-h ins-h2">-->
            <!--                <h1>fundraising <br> Only-->
            <!--                </h1>-->
            <!--            </div>-->
            <!--            <div class="insen-text">-->
            <!--                <h3>SUPREME FUNDRAISING-->
            <!--                </h3>-->
            <!--                <p>-->
            <!--                    If your organisation’s primary focus is fundraising, and you prefer not to include the incentive rewards,-->
            <!--                    we are thrilled to provide a fundraising program to align with this objective. Our Supreme Fundraising option-->
            <!--                    allows organisations to prioritise the primary goal for fundraising and encourage participants to channel their-->
            <!--                    efforts and energy towards this goal. This approach ensures that your fundraising efforts yield maximum benefits-->
            <!--                    and create an impactful fundraising outcome.-->
            <!--                </p>-->
            <!--            </div>-->
            <!--            <div class="insen-img3">-->
            <!--                <img src="{{ url('/public/frontend/assets/images/insentive-pink.png')}}" alt="">-->
            <!--            </div>-->
            <!--            <div class="insen-img4">-->
            <!--                <img src="{{ url('/public/frontend/assets/images/insentive3.png')}}" alt="">-->
            <!--            </div>-->
            <!--        </div>-->
            <!--    </div>-->
            <!--</div>-->
            <div class="row mt-5">
                <div class="col-lg-4">
                    <div class="event-bottomIMG event-bottomIMG-pr">
                        <img src="{{ url('/public/frontend/assets/images/eventbottom-new.png')}}" alt="">
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="e-bottom-h e-bottom-program">
                        <h1>
                            Not Looking to Fundraise?
                        </h1>
                        <p>
                            If fundraising isn't your preference, we have an alternative option that guarantees a fun-filled day for your school or club. Our event-only package allows you to enjoy all the exciting aspects of our Colour Blast events without the fundraising component. It's a fantastic opportunity to create lasting memories and experience a day full of joy and laughter.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection