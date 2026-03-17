@extends('school.layouts.app')

@section('content')

<style>
    .header-bottom {
    padding-bottom: 350px;
    background: url(https://initialdemo.com/colourBlast/public/frontend/assets/images/banners/headL.png) no-repeat, url(https://initialdemo.com/colourBlast/public/frontend/assets/images/banners/headR.png) no-repeat;
    background-size: 51%;
    background-position: left top, right top;
    position: relative;
    z-index: 1;
    top: -25px;
    }
    
    .campaign-data {
      margin: 0 200px;
      display: block;
    }
    
    .camp-part {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 5px;
    }
    
    .camp-part h4 {
      color: #004d67;
      margin: 5px 0;
      font-size: 22px;
      font-weight: 600;
      font-family: "FatFrank1", sans-serif;
    }
    
    .camp-part {
      border-bottom: 2px solid #000000;
    }
    
    .camp-part.camp-border {
      border-bottom: 6px solid #03aad6;
      border-radius: 2px;
    }
    
    .cE-box {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
    }
    
    .cE-div {
      display: flex;
      flex-direction: column;
      align-items: center;
      background: #ffffff;
      box-shadow: 0px 0px 7px 3px #bfbfbf6e;
      border-radius: 20px;
      padding: 20px 10px;
      margin-bottom: 20px;
      width: 100%;
      border-left: 4px solid #634583;
    }
    
    .cE-div label {
      font-size: 20px;
      width: 100%;
      text-align: center;
      margin: 0;
      color: #634583;
      padding: 0 10px;
      font-family: "Open Sans", sans-serif;
      font-weight: 800;
      height: 68px;
    }
    
    .cE-div input {
      width: 100%;
      border: 0;
      margin-top: 15px;
      text-align: center;
      border-radius: 50px;
      background: #e92e94;
      color: white;
      padding: 5px 0;
      font-weight: 700;
      font-size: 17px;
    }
    
    .campEvent-sec {
        padding: 100px 0 0;
    }

</style>

<section class="campaign-sec">
    <div class="container">
        <div class="comp-h">
            <h1>CAMPAIGN SUMMARY</h1>
        </div>
        <div class="campaign-data">
            <!--<div class="camp-req">-->
            <!--    <h4>Registration Fundraising:</h4>-->
            <!--    <h4>Peer to Peer Fundraising:</h4>-->
            <!--    <h4>Event Fundraising:</h4>-->
            <!--    <h4>Fundraising Incentives:</h4>-->
            <!--    <h4>Administration:</h4>-->
            <!--    <h4>GST Component:</h4>-->
            <!--    <h4>Registration Fee Sponsorship:</h4>-->
            <!--    <h4>Offline Registration:</h4>-->
            <!--    <h4>Sponsored Entrants:</h4>-->
            <!--    <h4>Offline Donations:</h4>-->
            <!--    <h4>Colour Blast Invoice:</h4>-->
            <!--    <h4>Fundraising Settlement:</h4>-->
            <!--    <h4>[Bank Charge Back:</h4>-->
            <!--</div>-->
            <!--<div class="camp-price">  -->
            <!--    <h4>${{ number_format($registration_fundraising,2) ?? 0}}</h4>-->
            <!--    <h4>${{ number_format($donations,2) ?? 0 }}</h4>-->
            <!--    <h4>${{ number_format($event_fundraising,2) ?? 0 }}</h4>-->
            <!--    <h4>${{ number_format($fundraising_incentives,2) ?? 0 }}</h4>-->
            <!--    <h4>${{ number_format($administration,2) ?? 0 }}</h4>-->
            <!--    <h4>${{ number_format($gst_component,2) ?? 0 }}</h4>-->
            <!--    <h4>-${{ number_format($registration_fee_sponsorship,2)}}</h4>-->
            <!--    <h4>-${{ number_format($offline_registration,2)}}</h4>-->
            <!--    <h4>-${{ number_format($sponsor_etrants,2)}}</h4>-->
            <!--    <h4>-${{ number_format($offline_donations,2)}}</h4>  -->
            <!--    <h4>-${{ number_format($colour_blast_invoice,2) ?? 0 }}</h4> -->
            <!--    <h4>${{ number_format($fundraising_settlement,2) ?? 0 }}</h4> -->
            <!--    <h4>-$0.00]</h4> -->
            <!--</div>-->
            <div class="camp-line">
                <div class="camp-part">
                    <h4>Registration Fundraising:</h4>
                    <h4>${{ number_format($registration_fundraising,2) ?? 0}}</h4>
                </div>
                <div class="camp-part camp-border">
                    <h4>Peer to Peer Fundraising:</h4>
                    <h4>${{ number_format($donations,2) ?? 0 }}</h4>
                </div>
                <div class="camp-part">
                    <h4>Event Fundraising:</h4>
                    <h4>${{ number_format($event_fundraising,2) ?? 0 }}</h4>
                </div>
                <div class="camp-part">
                    <h4>Fundraising Incentives:</h4>
                    <h4>${{ number_format($fundraising_incentives,2) ?? 0 }}</h4>
                </div>
                <div class="camp-part camp-border">
                    <h4>Administration:</h4>
                    <h4>${{ number_format($administration,2) ?? 0 }}</h4>
                </div>
                <div class="camp-part">
                    <h4>GST Component:</h4>
                    <h4>${{ number_format($gst_component,2) ?? 0 }}</h4>
                </div>
                <div class="camp-part">
                    <h4>Registration Fee Sponsorship:</h4>
                    <h4>-${{ number_format($registration_fee_sponsorship,2)}}</h4>
                </div>
                <div class="camp-part">
                    <h4>Offline Registration:</h4>
                    <h4>-${{ number_format($offline_registration,2)}}</h4>
                </div>
                <div class="camp-part camp-border">
                    <h4>Sponsored Entrants:</h4>
                    <h4>-${{ number_format($sponsor_etrants,2)}}</h4>
                </div>
                <div class="camp-part">
                    <h4>Offline Donations:</h4>
                    <h4>-${{ number_format($offline_donations,2)}}</h4>  
                </div>
                <div class="camp-part">
                    <h4>Colour Blast Invoice:</h4>
                    <h4>-${{ number_format($colour_blast_invoice,2) ?? 0 }}</h4> 
                </div>
                <div class="camp-part">
                    <h4>Fundraising Settlement:</h4>
                    <h4>${{ number_format($fundraising_settlement,2) ?? 0 }}</h4> 
                </div>
                <div class="camp-part">
                    <h4>Bank Charge Back:</h4>
                    <h4>-$0.00]</h4>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="campEvent-sec">
    <div class="container">
        <div class="campEvent-h">
            <h1>Event Details
            </h1>
        </div>
        <!--<div class="cE-fields">-->
        <!--    <div class="campEvent-input">-->
        <!--        <div class="campEvent-flex">-->
        <!--            <label for="">Event Name-->
        <!--            </label>-->
        <!--            <input type="text" name="" id="" value="{{ $website->event_name ?? '' }}">-->
        <!--        </div>-->
        <!--        <div class="campEvent-flex">-->
        <!--            <label for="">URL Name(please enter without spacial char and space)-->
        <!--            </label>-->
        <!--            <input type="text" name="" id="" value="{{ $website->url ?? '' }}">-->
        <!--        </div>-->
        <!--    </div>-->
        <!--    <div class="campEvent-input">-->
        <!--        <div class="campEvent-flex">-->
        <!--            <label for="">Event Type-->
        <!--            </label>-->
        <!--            <input type="text" name="" id="" value="{{ $website->event_type ?? '' }}">-->
        <!--        </div>-->
        <!--        <div class="campEvent-flex">-->
        <!--            <label for="">Fundraising</label>-->
        <!--            <input type="text" name="" id="" value="{{ $website->fundraising ?? '' }}">-->
        <!--        </div>-->
        <!--    </div>-->
        <!--    <div class="campEvent-input">-->
        <!--        <div class="campEvent-flex">-->
        <!--            <label for="">Fundraising Goal </label>-->
        <!--            <input type="text" name="" id="" value="{{ $website->fundraising_goal ?? '' }}">-->
        <!--        </div>-->
        <!--        <div class="campEvent-flex">-->
        <!--            <label for="">Fundraising & Incentive Program Choice-->
        <!--            </label>-->
        <!--            <input type="text" name="" id="" value="{{ $website->fundraising_incentive_program ?? '' }}">-->
        <!--        </div>-->
        <!--    </div>-->
        <!--    <div class="campEvent-input">-->
        <!--        <div class="campEvent-flex">-->
        <!--            <label for="">Fundraising Split-->
        <!--            </label>-->
        <!--            <input type="text" name="" id="" value="{{ $website->fundraising_split ?? '' }}">-->
        <!--        </div>-->
        <!--        <div class="campEvent-flex">-->
        <!--            <label for="">Event Date-->
        <!--            </label>-->
        <!--            <input type="text" name="" id="" value="{{ $website->event_date ?? '' }}">-->
        <!--        </div>-->
        <!--    </div>-->
        <!--    <div class="campEvent-input">-->
        <!--        <div class="campEvent-flex">-->
        <!--            <label for="">Colour Blast Cost (Set by Colour Blast)-->
        <!--            </label>-->
        <!--            <input type="text" name="" id="" value="${{ $website->colour_blast_cost ?? '' }}">-->
        <!--        </div>-->
        <!--        <div class="campEvent-flex">-->
        <!--            <label for="">Participant Entry Fee (Set by Organisation)-->
        <!--            </label>-->
        <!--            <input type="text" name="" id="" value="${{ $website->participant_entry_fee ?? '' }}">-->
        <!--        </div>-->
        <!--    </div>-->
        <!--    <div class="campEvent-input">-->
        <!--        <div class="campEvent-flex">-->
        <!--            <label for="">Total Participant Fee-->
        <!--            </label>-->
        <!--            <input type="text" name="" id="" value="${{ $website->total_participant_fee ?? '' }}">-->
        <!--        </div>-->
        <!--        <div class="campEvent-flex">-->
        <!--            <label for="">Registration Fundraising Amt (per participant)-->
        <!--            </label>-->
        <!--            <input type="text" name="" id="" value="-${{ $website->registration_fundraising_amt ?? '' }}">-->
        <!--        </div>-->
        <!--    </div>-->
        <!--    <div class="campEvent-input">-->
        <!--        <div class="campEvent-flex">-->
        <!--            <label for="">Colour Blast Invoice-->
        <!--            </label>-->
        <!--            <input type="text" name="" id="" value="-${{ $website->colour_blast_cost ?? '' }}">-->
        <!--        </div>-->
        <!--        <div class="campEvent-flex">-->
        <!--            <label for="">Charge Method-->
        <!--            </label>-->
        <!--            <input type="text" name="" id="" value="{{ $website->charge_method ?? '' }}">-->
        <!--        </div>-->
        <!--    </div>-->
        <!--    <div class="campEvent-input">-->
        <!--        <div class="campEvent-flex">-->
        <!--            <label for="">Registration Start Date-->
        <!--            </label>-->
        <!--            <input type="text" name="" id="" value="{{ $website->registration_start_date ?? '' }}">-->
        <!--        </div>-->
        <!--        <div class="campEvent-flex">-->
        <!--            <label for="">Registration Close Date-->
        <!--            </label>-->
        <!--            <input type="text" name="" id="" value="{{ $website->registration_close_date ?? '' }}">-->
        <!--        </div>-->
        <!--    </div>-->
        <!--    <div class="campEvent-input">-->
        <!--        <div class="campEvent-flex">-->
        <!--            <label for="">Organisation Registration End Date-->
        <!--            </label>-->
        <!--            <input type="text" name="" id="" value="{{ $website->organisation_registration_end_date ?? '' }}">-->
        <!--        </div>-->
        <!--        <div class="campEvent-flex">-->
        <!--            <label for="">Fundraising Start Date-->
        <!--            </label>-->
        <!--            <input type="text" name="" id="" value="{{ $website->fundraising_start_date ?? '' }}">-->
        <!--        </div>-->
        <!--    </div>-->
        <!--    <div class="campEvent-input">-->
        <!--        <div class="campEvent-flex">-->
        <!--            <label for="">Fundraising End Date-->
        <!--            </label>-->
        <!--            <input type="text" name="" id="" value="{{ $website->fundraising_end_date ?? '' }}">-->
        <!--        </div>-->
        <!--        <div class="campEvent-flex">-->
        <!--            <label for="">Product order Shipping Date-->
        <!--            </label>-->
        <!--            <input type="text" name="" id="" value="{{ $website->fundraising_split ?? '' }}">-->
        <!--        </div>-->
        <!--    </div>-->
        <!--    <div class="campEvent-input">-->
        <!--        <div class="campEvent-flex">-->
        <!--            <label for="">Incentives Issued Date-->
        <!--            </label>-->
        <!--            <input type="text" name="" id="" value="{{ $website->incentives_issued_date ?? '' }}">-->
        <!--        </div>-->
        <!--        <div class="campEvent-flex">-->
        <!--            <label for="">Fundraising Settlement Due Date-->
        <!--            </label>-->
        <!--            <input type="text" name="" id="" value="{{ $website->fundraising_settlement_due_date ?? '' }}">-->
        <!--        </div>-->
        <!--    </div>-->
        <!--    <div class="campEvent-input">-->
        <!--        <div class="campEvent-flex">-->
        <!--            <label for="">Merchandise Choice-->
        <!--            </label>-->
        <!--            <input type="text" name="" id="" value="{{ $website->merchandise_choice ?? '' }}">-->
        <!--        </div>-->
        <!--        <div class="campEvent-flex">-->
        <!--            <label for="">Merchandise Change/Order Close Date-->
        <!--            </label>-->
        <!--            <input type="text" name="" id="" value="{{ $website->merchandise_order_close_date ?? '' }}">-->
        <!--        </div>-->
        <!--    </div>-->
        <!--    <div class="campEvent-input">-->
        <!--        <div class="campEvent-flex">-->
        <!--            <label for="">Total Number Participants-->
        <!--            </label>-->
        <!--            <input type="text" name="" id="" value="{{ $website->total_number_participants ?? '' }}">-->
        <!--        </div>-->
        <!--        <div class="campEvent-flex">-->
        <!--            <label for="">Offline Registrations-->
        <!--            </label>-->
        <!--            <input type="text" name="" id="" value="{{ $website->total_number_participants ?? '' }}">-->
        <!--        </div>-->
        <!--    </div>-->
        <!--    <div class="campEvent-input">-->
        <!--        <div class="campEvent-flex">-->
        <!--            <label for="">Sponsored Entrants - Registered to School-->
        <!--            </label>-->
        <!--            <input type="text" name="" id="" value="{{ $website->sponsored_entrants_school ?? '' }}">-->
        <!--        </div>-->
        <!--        <div class="campEvent-flex">-->
        <!--            <label for="">Sponsored Entrants - Registered to Parents-->
        <!--            </label>-->
        <!--            <input type="text" name="" id="" value="{{ $website->sponsored_entrants_parents ?? '' }}">-->
        <!--        </div>-->
        <!--    </div>-->
        <!--    <div class="campEvent-input">-->
        <!--        <div class="campEvent-flex">-->
        <!--            <label for="">Refunded Participant's-->
        <!--            </label>-->
        <!--            <input type="text" name="" id="" value="{{ $website->refunded_participants ?? '' }}">-->
        <!--        </div>-->
        <!--        <div class="campEvent-flex">-->
        <!--            <label for="">Total Refunded Donations-->
        <!--            </label>-->
        <!--            <input type="text" name="" id="" value="${{ $website->total_refunded_donations ?? '' }}">-->
        <!--        </div>-->
        <!--    </div>-->
        <!--    <div class="campEvent-input">-->
        <!--        <div class="campEvent-flex">-->
        <!--            <label for="">Total Donations-->
        <!--            </label>-->
        <!--            <input type="text" name="" id="" value="{{ $website->total_donations ?? '' }}">-->
        <!--        </div>-->
        <!--        <div class="campEvent-flex">-->
        <!--            <label for="">Average Donation Amount-->
        <!--            </label>-->
        <!--            <input type="text" name="" id="" value="${{ $website->average_donation_amount ?? '' }}">-->
        <!--        </div>-->
        <!--    </div>-->
        <!--    <div class="campEvent-input">-->
        <!--        <div class="campEvent-flex">-->
        <!--            <label for="">Registered for GST-->
        <!--            </label>-->
        <!--            <input type="text" name="" id="" value="{{ $website->gst_registered ?? '' }}">-->
        <!--        </div>-->
        <!--        <div class="campEvent-flex">-->
        <!--            <label for="">ABN Number-->
        <!--            </label>-->
        <!--            <input type="text" name="" id="" value="{{ $website->abn_number ?? '' }}">-->
        <!--        </div>-->
        <!--    </div>-->
        <!--    <div class="campEvent-input">-->
        <!--        <div class="campEvent-flex">-->
        <!--            <label for="">Account Name-->
        <!--            </label>-->
        <!--            <input type="text" name="" id="" value="{{ $website->account_name ?? '' }}">-->
        <!--        </div>-->
        <!--        <div class="campEvent-flex">-->
        <!--            <label for="">Bank Name-->
        <!--            </label>-->
        <!--            <input type="text" name="" id="" value="{{ $website->bank_name ?? '' }}">-->
        <!--        </div>-->
        <!--    </div>-->
        <!--    <div class="campEvent-input">-->
        <!--        <div class="campEvent-flex">-->
        <!--            <label for="">BSB:-->
        <!--            </label>-->
        <!--            <input type="text" name="" id="" value="{{ $website->bsb_number ?? '' }}">-->
        <!--        </div>-->
        <!--        <div class="campEvent-flex">-->
        <!--            <label for="">Account Number-->
        <!--            </label>-->
        <!--            <input type="text" name="" id="" value="{{ $website->account_number ?? '' }}">-->
        <!--        </div>-->
        <!--    </div>-->
        <!--</div>-->
        <div class="cE-new-fields">
            <div class="cE-box">
                <div class="cE-div">
                    <label for="">Event Name</label>
                    <input type="text" value="{{ $website->event_name ?? '' }}">
                </div>
                <div class="cE-div">
                    <label for="">URL Name(please enter without spacial char and space)</label>
                    <input type="text" value="{{ $website->url ?? '' }}">
                </div>
                <div class="cE-div">
                    <label for="">Event Type
                    </label>
                    <input type="text" value="{{ $website->event_type ?? '' }}">
                </div>
                <div class="cE-div">
                    <label for="">Fundraising
                    </label>
                    <input type="text" value="{{ $website->fundraising ?? '' }}">
                </div>
                <div class="cE-div">
                    <label for="">Fundraising Goal
                    </label>
                    <input type="text" value="{{ $website->fundraising_goal ?? '' }}">
                </div>
                <div class="cE-div">
                    <label for="">Fundraising & Incentive Program Choice
                    </label>
                    <input type="text" value="{{ $website->fundraising_incentive_program ?? '' }}">
                </div>
                <div class="cE-div">
                    <label for="">Fundraising Split
                    </label>
                    <input type="text" value="{{ $website->fundraising_split ?? '' }}">
                </div>
                <div class="cE-div">
                    <label for="">Event Date
                    </label>
                    <input type="text" value="{{ $website->event_date ?? '' }}">
                </div>
                <div class="cE-div">
                    <label for="">Colour Blast Cost (Set by Colour Blast)
                    </label>
                    <input type="text" value="${{ $website->colour_blast_cost ?? '' }}">
                </div>
                <div class="cE-div">
                    <label for="">Participant Entry Fee (Set by Organisation)
                    </label>
                    <input type="text" value="${{ $website->participant_entry_fee ?? '' }}">
                </div>
                <div class="cE-div">
                    <label for="">Total Participant Fee
                    </label>
                    <input type="text" value="${{ $website->total_participant_fee ?? '' }}">
                </div>
                <div class="cE-div">
                    <label for="">Registration Fundraising Amt (per participant)
                    </label>
                    <input type="text" value="-${{ $website->registration_fundraising_amt ?? '' }}">
                </div>
                <div class="cE-div">
                    <label for="">Colour Blast Invoice
                    </label>
                    <input type="text" value="-${{ $website->colour_blast_cost ?? '' }}">
                </div>
                <div class="cE-div">
                    <label for="">Charge Method
                    </label>
                    <input type="text" value="{{ $website->charge_method ?? '' }}">
                </div>
                <div class="cE-div">
                    <label for="">Registration Start Date
                    </label>
                    <input type="text" value="{{ $website->registration_start_date ?? '' }}">
                </div>
                <div class="cE-div">
                    <label for="">Registration Close Date
                    </label>
                    <input type="text" value="{{ $website->registration_close_date ?? '' }}">
                </div>
                <div class="cE-div">
                    <label for="">Organisation Registration End Date
                    </label>
                    <!--<input type="text" value="$website->organisation_registration_end_date ?? '' }}">-->
                    <input type="text" value="-">
                </div>
                <div class="cE-div">
                    <label for="">Fundraising Start Date
                    </label>
                    <input type="text" value="{{ $website->fundraising_start_date ?? '' }}">
                </div>
                <div class="cE-div">
                    <label for="">Fundraising End Date
                    </label>
                    <input type="text" value="{{ $website->fundraising_end_date ?? '' }}">
                </div>
                <div class="cE-div">
                    <label for="">Product order Shipping Date
                    </label>
                    <input type="text" value="{{ $website->fundraising_split ?? '' }}">
                </div>
                <div class="cE-div">
                    <label for="">Incentives Issued Date
                    </label>
                    <input type="text" value="{{ $website->incentives_issued_date ?? '' }}">
                </div>
                <div class="cE-div">
                    <label for="">Fundraising Settlement Due Date
                    </label>
                    <input type="text" value="{{ $website->fundraising_settlement_due_date ?? '' }}">
                </div>
                <div class="cE-div">
                    <label for="">Merchandise Choice
                    </label>
                    <input type="text" value="{{ $website->merchandise_choice ?? '' }}">
                </div>
                <div class="cE-div">
                    <label for="">Merchandise Change/Order Close Date
                    </label>
                    <input type="text" value="{{ $website->merchandise_order_close_date ?? '' }}">
                </div>
                <div class="cE-div">
                    <label for="">Total Number Participants
                    </label>
                    <!--<input type="text" value="{{ $website->total_number_participants ?? '' }}">-->
                    <input type="text" value="-">
                </div>
                <div class="cE-div">
                    <label for="">Offline Registrations
                    </label>
                    <!--<input type="text" value="{{ $website->total_number_participants ?? '' }}">-->
                    <input type="text" value="-">
                </div>
                <div class="cE-div">
                    <label for="">Sponsored Entrants - Registered to School
                    </label>
                    <!--<input type="text" value="{{ $website->sponsored_entrants_school ?? '' }}">-->
                    <input type="text" value="-">
                </div>
                <div class="cE-div">
                    <label for="">Sponsored Entrants - Registered to Parents
                    </label>
                    <!--<input type="text" value="{{ $website->sponsored_entrants_parents ?? '' }}">-->
                    <input type="text" value="-">
                </div>
                <div class="cE-div">
                    <label for="">Refunded Participant's
                    </label>
                    <!--<input type="text" value="{{ $website->refunded_participants ?? '' }}">-->
                    <input type="text" value="-">
                </div>
                <div class="cE-div">
                    <label for="">Total Refunded Donations
                    </label>
                    <input type="text" value="${{ $website->total_refunded_donations ?? '' }}">
                </div>
                <div class="cE-div">
                    <label for="">Total Donations
                    </label>
                    <!--<input type="text" value="{{ $website->total_donations ?? '' }}">-->
                    <input type="text" value="-">
                </div>
                <div class="cE-div">
                    <label for="">Average Donation Amount
                    </label>
                    <input type="text" value="${{ $website->average_donation_amount ?? '' }}">
                </div>
                <div class="cE-div">
                    <label for="">Registered for GST
                    </label>
                    <input type="text" value="{{ $website->gst_registered ?? '' }}">
                </div>
                <div class="cE-div">
                    <label for="">ABN Number
                    </label>
                    <input type="text" value="{{ $website->abn_number ?? '' }}">
                </div>
                <div class="cE-div">
                    <label for="">Account Name
                    </label>
                    <input type="text" value="{{ $website->account_name ?? '' }}">
                </div>
                <div class="cE-div">
                    <label for="">Bank Name
                    </label>
                    <input type="text" value="{{ $website->bank_name ?? '' }}">
                </div>
                <div class="cE-div">
                    <label for="">BSB:
                    </label>
                    <input type="text" value="{{ $website->bsb_number ?? '' }}">
                </div>
                <div class="cE-div">
                    <label for="">Account Number
                    </label>
                    <input type="text" value="{{ $website->account_number ?? '' }}">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="overview-sec">
    <div class="container">
        <div class="overview-h">
            <h1>
                EVENT + FUNDRAISING OVERVIEW
            </h1>
        </div>
        <div class="overview-text">
            <p>COLOUR BLAST EVENT TYPES
            </p>
            <p>1. DIY
            </p>
            <p>2. DIY + EQUIPMENT
            </p>
            <p>3. HOSTED
                <br><br>
                All Colour Blast events can be held as a stand-alone event (we call this an ‘event only’) or paired with a fundraising program.
                <br><br>
                FUNDRAISING PROGRAM OPTIONS
                <br><br>
            </p>
            <p>• 70% of funds raised are directed to the school or club for the chosen fundraising initiative.
            </p>
            <p>• 25% of the funds raised pay for the incentive gift cards. (For every $20 a participant raises, they get $5 back in gift card credit)
            </p>
            <p>• 5% (+GST) admin fee - covers the use of the platform, advertising material costs, and our staff to propel, manage and settle your fundraiser.
                <br><br>
                SUPREME FUNDRAISING – NO REWARDS (NO INCENTIVE PROGRAM)
            </p>
            <p>• 95% of funds raised are directed to the school or club for the chosen fundraising initiative.
            </p>
            <p>• 5% (+GST) admin fee - covers the use of the platform, advertising material costs, and our staff to propel, manage and settle your fundraiser.
            </p>
        </div>

        <div class="breakdown-h">
            <h1>CAMPAIGN SUMMARY BREAKDOWN
            </h1>
        </div>
        <div class="breakdown-text">
            <p>REGISTRATION FUNDRAISING
                If your organisation has opted to fundraise through registrations and either added a positive dollar figure on top of the Colour Blast fee or has opted to charge a fee for the purpose of fundraising, the collected amount will be reflected here if an additional amount is charged on top of the Colour Blast fee.
                For example, if the Premium DIY Pack costs $10 per child, and the organisation charges $12 per participant, the remaining $2 will be added as a positive (+) to the fundraising total.(The relevant fundraising program percentages will still apply)</p>
            <p>PEER TO PEER FUNDRAISING<br>
                Donations generated from your participants' fundraising profiles and the sponsorships acquired through your organisation's Colour Blast fundraising website page will be displayed here.</p>
            <p>EVENT FUNDRAISING:<br>
                The percentage of funds raised that are directed to the organisation.<br>
                The percentage depends on the chosen fundraising program:<br>
                • Fundraising + Rewards (Gift Card Incentives) = 70%<br>
                • Supreme Fundraising – No Incentives = 95%<br>
                If the organisation has chosen to purchase additional items from the funds raised or sponsor participants, the corresponding amounts will be deducted accordingly. For example, if Saint Lauren's Primary School sponsors 10 children at $10 each and their event fundraising total is $5,000, the sponsorship amount of $100 will be subtracted from the total, making the total $4,900.
            </p>
            <p>FUNDRAISING REWARDS GIFT CARD INCENTIVE PROGRAM
                Incentives can be significant in motivating fundraisers and increasing the overall funds raised.
                Incentives can be significant in motivating fundraisers and increasing the overall funds raised. 25% of the funds raised are allocated to acquiring gift cards, which serve as rewards for fundraisers. For every $20.00 raised, fundraisers earn $5.00 in gift card credit. These credits can be redeemed at over 500 in-store and online retailers and are valid for 3 years. Eligible fundraisers receive their gift card credit via email within 14 days of fundraising closing. For any inquiries regarding gift cards, please contact support@colourblast.com.au</p>
            <p>COSTS & ADMINISTRATION<br>
                While we strive to minimise fees and charges, certain costs are necessary to provide our services and products. These include but are not limited to hosting fees, website fees, printing, management, incentive processing, and staff wages. The administration fee covers these expenses.</p>
            <p>GST (GOODS & SERVICES TAX) COMPONENT<br>
                As per regulatory requirements, we apply GST to our goods and services. GST applies to the products (goods) and administration (services) associated with our fundraising services. GST is charged to our 5% administration fee for fundraising services. For example, if Saint Lauren's Organisation chooses the Brilliant Blast Premium DIY + Rewards program and raises $10,000, the distribution would be as follows:
            </p>
            <p>70% ($7,000) goes directly to the organisation or club's fundraising initiative.<br>
                25% ($2,500) is allocated to acquiring incentive gift cards.<br>
                5% ($500) covers administration fees.<br>
                The GST on the administration fee would amount to $50, which is deducted from the event fundraising total ($7,000 - $50 = $6,950)<br>
                If the receiving entity is eligible to claim the GST component, we can provide an invoice showing the GST component of ‘less funds dispersed’. Using this invoice, the entity can claim the GST component back. If you require further clarification, please contact your campaign manager.</p>
            <p>REGISTRATION FEE SPONSORSHIP<br>
                If the organisation has agreed to sponsor each participant a specific amount using the funds raised, the sponsorship amount will be deducted from the event fundraising. Example: if the Premium DIY Pack costs $10 per child, but the organisation only charges $5 per participant, the remaining $5 will be subtracted from the event fundraising and sit under this section: ‘registration fee sponsorship’.
            </p>
            <p>SPONSORED ENTRANTS<br>If the organisation has agreed to sponsor a participant in FULL (total amount) using the funds raised, the sponsorship amount will be deducted from the event fundraising and shown here.
            </p>
            <p>OFFLINE DONATIONS
                <br>Offline donations are donations received directly by the organisation outside our fundraising/donation platform. These donations can be digital (online payment, bank transfers, etc.) or physical (cash). The total amount of offline donations will be deducted from the event fundraising, as the organisation is responsible for handling these funds and the offline donation process through the organisation dashboard.
                <br>For example: Sally Brown is not able to access the internet to donate via the online fundraising platform. Instead, she brings $100 cash to the organisation's office as he wishes to make an offline donation. The organisation accepts the $100 cash and tracks it with the offline donation function.
                The organisation registers the offline donation to Sally in the manage profile section of the organisation dashboard, and the donation is logged to the donation totals for both the organisation and the individual.
            </p>
            <p>COLOUR BLAST INVOICE
                <br>If an invoice is relevant to the campaign, its total will show on the ‘Colour Blast Invoice’ line of the campaign summary. Invoices are issued if payment is required for products or services.
            </p>
            <p>FUNDRAISING SETTLEMENT
                <br>After calculating the above-listed items, we will provide a fundraising summary within the specified timeframe outlining the final payout figure.
            </p>
            <p>BANK CHARGEBACK
                <br>What is a chargeback? A chargeback is like a refund, where a transaction made on a debit or credit card is reversed. It happens when the cardholder/donor disputes the payment, claiming it was invalid or unauthorised. A chargeback could also occur if a donor cancels their card. Any pending transactions on the cancelled card are reversed to the donor.
                As per our terms and conditions, in an active campaign (fundraising open), if a donor actions a chargeback of their donation, the chargeback amount/donation amount will be deducted from the total funds raised.
                In an inactive campaign (fundraising closed), if a donor actions a chargeback of their donation, the chargeback amount/donation amount will be charged to and payable by the entity/organisation that received the donations.
                Chargeback periods vary between financial institutions but range from 120-540 days following the initial transaction.
                Chargebacks are detailed in the donation report.
                Chargebacks are rare but can still happen.
                Should you have further questions regarding chargebacks, please contact your campaign manager.
            </p>
        </div>
    </div>
</section>

@endsection