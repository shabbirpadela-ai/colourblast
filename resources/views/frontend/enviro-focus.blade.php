@extends('frontend.layouts.app')

@section('content')

<section class="environmental-sec"></section>

<section class="prSafe-sec">
    <div class="container">
        <div class="prSafe-h">
            <h1>ARE OUR PRODUCTS SAFE?
            </h1>
            <p>Absolutely! We assure you that our products are safe and environmentally friendly. Out formulas are gluten-free, allergen-free, and pose minimal respiratory hazards. For more information or to view our Material Data Safety Sheets (MSDS) please see the links below.
            </p>

            <ul>
                <li>*If you have any further questions please email us at support@colourblast.com.au
                </li>
            </ul>
        </div>
    </div>
</section>

<section class="brochure2-sec">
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
                    <img src="{{ url('public/frontend/assets/images/brochure.png')}}" alt="">
                </div>
            </div>
        </div>
    </div>
</section>

@endsection