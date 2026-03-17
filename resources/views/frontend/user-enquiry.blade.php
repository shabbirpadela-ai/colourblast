@extends('frontend.layouts.app')

@section('content')
<style>
    .Tfield-btn button {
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

    .Tfield-btn button:hover {
    box-shadow: 0 2px 1px 1px #e82c94;
    }
    
    @media screen and (max-width:1950px){
        .supportBanner-sec{
            height: 1050px;
        }
    }

    @media screen and (max-width:1600px){
        .supportBanner-sec{
            height: 800px;
        }
    }
</style>

<section class="supportBanner-sec"></section>

<section class="need-sec">
    <div class="container">
        <div class="need-text">
            <h1>Need Technical Assistance?
            </h1>
            <ul>
                <li>
                    • We recommend using Chrome, Firefox or Safari as your browser. If using other browsers,
                    results may be unpredictable.
                </li>
                <li>
                    • Try clearing your browsing history (data/cache) and restarting your computer or device.
                </li>
                <li>
                    • You may need to allow pop-ups in your browser settings.
                </li>
                <li>
                    • If you need further assistance, please lodge a support request below and our team will
                    reach out to assist you.
                </li>
            </ul>
        </div>
    </div>
</section>

<section class="technicalForm-sec">
    <div class="container">
        <div class="technical-h">
            <h1>
                TECHNICAL ASSISTANCE
                <br> REQUEST
            </h1>
        </div>
        <div class="technicalFormDiv">
            <form action="{{ url('create-user-enquiry')}}" method="POST">
                @csrf
                <div class="Tfields">
                    <label for="">Organisation Name <small>(Required)</small></label>
                    <input type="text" name="org_name" id="org_name" required>
                </div>
                <div class="Tfield-h">
                    <h2>Main Contact
                    </h2>
                </div>
                <div class="Tfield-flex">
                    <div class="Tfields">
                        <label for="">First Name <small>(Required)</small></label>
                        <input type="text" name="first_name" id="first_name" required>
                    </div>
                    <div class="Tfields">
                        <label for="">Last Name <small>(Required)</small></label>
                        <input type="text" name="last_name" id="last_name" required>
                    </div>
                </div>
                <div class="Tfield-flex">
                    <div class="Tfields">
                        <label for="">Phone</label>
                        <input type="text" name="phone" id="phone">
                    </div>
                    <div class="Tfields">
                        <label for="">Email <small>(Required)</small></label>
                        <input type="text" name="email" id="email" required>
                    </div>
                </div>
                <div class="tech-p">
                    <p>If you have already registered, please enter the email address and phone number
                        associated with your registration. This will br allow us to assist you more efficiently.
                    </p>
                </div>
                <div class="Tfield-flex">
                    <div class="Tfields">
                        <label for="">Registered Participant First Name
                        </label>
                        <input type="text" name="reg_first_name" id="reg_first_name">
                    </div>
                    <div class="Tfields">
                        <label for="">Registered Participant Last Name
                        </label>
                        <input type="text" name="reg_last_name" id="reg_last_name">
                    </div>
                </div>
                <div class="Tfield-h">
                    <h2>Technical Assistance Request
                    </h2>
                </div>
                <div class="Tfields">
                    <label for="">Enquiry <small>(Required)</small></label>
                    <textarea name="enquiry" id="enquiry" required></textarea>
                </div>
                <div class="Tfield-btn">
                    <button type="submit">SUBMIT</button>
                </div>
            </form>
        </div>
    </div>
</section>

@endsection