@extends('frontend.layouts.app')

@section('content')
<style>
    @media screen and (max-width:1950px){
      .aboutBanner-sec{
          height: 880px;
      }
}

@media screen and (max-width:1600px){
    .aboutBanner-sec{
          height: 800px;
      }
}
</style>

<section class="aboutBanner-sec">
</section>

<section class="threeImg-sec">
    <div class="container">
        <div class="three-text">
            <p>In 2017, a Queensland family had a brilliant idea: to host a
                fun run to encourage physical activity, community engagement
                and raise funds to support animal rescues. This idea sparked the
                beginning of Colour Frenzy, a vibrant and joyful colour fun run event.
            </p>
            <p>
                As Colour Frenzy evolved, it became a cherished experience for families,
                brimming with fun, excitement, and the purpose of raising funds for important
                initiatives. Initially focused on promoting physical activity and supporting animal
                rescues, the concept expanded to include dedicated events for schools and clubs due to
                overwhelming popularity.
            </p>
        </div>
        <div class="row">
            <div class="col-lg-4">
                <div class="three-img">
                    <img src="{{ asset('/frontend/assets/images/three1.png')}}" alt="">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="three-img">
                    <img src="{{ asset('/frontend/assets/images/three2.png')}}" alt="">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="three-img">
                    <img src="{{ asset('/frontend/assets/images/three3.png')}}" alt="">
                </div>
            </div>
        </div>
        <div class="three-text2">
            <p>The demand for Colour Frenzy events in schools and clubs soared to new heights,
                necessitating the separation of these sectors from public events. A dedicated
                initiative called Colour Blast was created in response to this demand. Recognising
                educational institutions and community organisation’s distinct requirements and goals,
                Colour Blast offers specialised events and fundraising strategies tailored specifically
                for schools and clubs.
            </p>
            <p>
                In response to overwhelmingly positive feedback, we further enhanced the support
                provided to schools and clubs by introducing "Fundraise for Schools and Clubs."
            </p>
        </div>
    </div>
</section>

<section class="blueFundrise-sec">
    <div class="container">
        <div class="blurFund-img">
            <img src="{{ asset('/frontend/assets/images/blue-center.png')}}" alt="">
        </div>
        <div class="blueFund-text">
            <p>
                Fundraise for Schools and Clubs are the creator of a unique multifunctional
                fundraising platform that stands apart in the industry as the main host of all
                fundraising programs offered.
            </p>
            <p>
                This one-of-a-kind platform was meticulously developed by individuals with firsthand
                experience as past teachers, members of parent-teacher committees, and club owners.
                Their deep understanding of the specific needs and challenges faced by schools and clubs
                has enabled them to create a fundraising platform that caters to the essential requirements
                of educational institutions and community organisations.
            </p>
            <p>
                Fundraise for Schools and Clubs serves as the hub for all fundraising Colour Blast initiatives,
                offering a comprehensive range of tools and functionalities. It provides a centralised platform where
                schools and clubs can access all the necessary resources and features to conduct successful fundraising
                campaigns.
            </p>
            <p>
                With Fundraise for Schools and Clubs, schools and clubs can create personalised fundraising campaigns,
                set goals, track progress, and effectively communicate with their community. The platform is designed
                to streamline the fundraising experience, making it more efficient, effective, and tailored to the
                unique requirements of each school and club.
            </p>
        </div>
    </div>
</section>
@endsection