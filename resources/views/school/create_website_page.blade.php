@extends('school.layouts.app')


@section('content')

<style>
    .dropdown-select {
        font-family: sans-serif;
        width: 100%;
        border: 1px solid white;
        border-radius: 50px;
        background: #634583;
        padding: 10px 20px;
        color: #fff;
        font-weight: 700;
        font-size: 18px;
    }

    select option {
        background-color: #634583;
    }
    
    .white-bg{
        background: #ffffff;
        box-shadow: 0px 0px 7px 3px #bfbfbf6e;
        border-radius: 20px !important;
        padding: 10px 40px;
        border: 0;
        margin: 0px 90px;
        margin-bottom: 300px;
        margin-top: 50px;
    }
    
    .longEvent-sec{
        padding: 0px 0 54px;
    }
    
    /* new addition */
    
    .lE-h h1 {
        margin-bottom: 40px;
    }
    
    .lE-new-fields {
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
    }

    .lE-box {
        /*display: flex;*/
        /*align-items: center;*/
        /*justify-content: space-between;*/
        /*gap: 15px;*/
        /*margin-bottom: 15px;*/
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
    }
    
    .lE-div {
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
    
    .lE-div label {
        font-size: 20px;
        width: 100%;
        text-align: center;
        margin: 0;
        color: #634583;
        padding: 0 10px;
        font-family: "Open Sans", sans-serif;
        font-weight: 800;
        height: 55px;
    }
    
    .lE-div input {
        width: 100%;
        border: 0;
        margin-top: 15px;
        text-align: center;
        border-radius: 50px;
        background: #e92e94;
        color: white;
        padding: 5px 0;
        font-weight: 600;
        font-size: 16px;
        padding-right: 10px;
    }
    
    .lE-div input[type="date"]{
        cursor: pointer;
    }
    
    .lE-div select {
        width: 100%;
        border: 0;
        margin-top: 15px;
        text-align: center;
        border-radius: 50px;
        background: #e92e94;
        color: white;
        padding: 5px 35px 5px 15px;
        font-weight: 600;
        font-size: 16px;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        background-image: url("data:image/svg+xml;utf8,<svg fill='white' height='20' viewBox='0 0 24 24' width='20' xmlns='http://www.w3.org/2000/svg'><path d='M7 10l5 5 5-5z'/></svg>");
        background-repeat: no-repeat;
        background-position: right 7px center;
        background-size: 24px;
    }
    .IE-updateBtn{
        text-align: center;
    }
    .IE-updateBtn button{
        background-color: #ff228c;
        color: white;
        font-weight: bold;    
        padding: 10px 20px;
        border-radius: 50px;
        text-transform: uppercase;
        font-size: 22px;
        border: 0;
        width: 200px;
    }
    .IE-updateBtn button:hover {
        background-color: #db0d70;
    }
    
     .goal-quick-buttons{
    display:flex;
    flex-wrap:wrap;
    gap:10px;
    margin: 10px 0 12px;
  }
  .goal-btn{
    border: 2px solid #5b3b7a;
    background: #ffffff;
    color: #5b3b7a;
    padding: 8px 14px;
    border-radius: 999px;
    font-weight: 700;
    font-size: 14px;
    line-height: 1;
    cursor: pointer;
    transition: 0.15s ease-in-out;
  }
  .goal-btn:hover{
    background:#5b3b7a;
    color:#fff;
    transform: translateY(-1px);
  }
  .goal-btn.active{
    background:#5b3b7a;
    color:#fff;
    box-shadow: 0 6px 16px rgba(91,59,122,0.25);
  }
  .header-bottom {
     display: none !important;
  }
</style>
<section class="all-region-sec">
    <div class="container">
        <h1 class="st-h" title="Create Website"></h1>
    </div>
</section>

<div class="white-bg">
    <form action="{{ route('organisation_events.store') }}" method="POST" enctype="multipart/form-data">
@csrf
    <section class="east-sec">
        <div class="container">
            <div class="east-h">
                <h1>{{ $event->event_name ?? '' }}</h1>
            </div>
            <div class="east-text">
                <p>
                    Kindly fill out the information below to set up your organisation’s dashboard and website.
                </p>
            </div>
            <div class="east-form">
                    <div class="eastForm-fields">
                        <h2>Event Name</h2>
                        <p>This is the main title for your event. Example: Lorena Primary Colour Blast Fundraiser or St. Matthews Colour Blast Fun Run 2023</p>
                        <input type="text" name="event_name" value="{{ $event->event_name ?? '' }}">
                        <input type="hidden" name="school_id" value="{{ $school->id }}">
                        <input type="hidden" name="event_id" value="{{ $event->id ?? '' }}">
                    </div>
                    <div class="eastForm-fields">
                        <h2>URL</h2>
                        <p>Create a URL for your organisation. For example, enter ‘saintlaurensprimary’ and it will appear <span>www.colourblast.com.au/saintlaurensprimary</span> (please enter without spaces, commas or special characters. The URL will not work if you include spaces, commas or special characters.</p>
                        <input
                          type="text"
                          name="url"
                          id="orgUrl"
                          value="{{ optional($event)->url ?  ltrim($event->url, '/') : 'https://colourblast.com.au/' }}"
                          autocomplete="off"
                          inputmode="latin"
                          spellcheck="false"
                          required="required"
                        />
                    </div>
                    <div class="eastForm-fields">
                        <h2>Fundrasing Goal </h2>
                        <p>Enter the campaign fundraising goal in dollars (e.g., $15,000). 
                        This can be edited at anytime so if you wish to increase this goal simply re enter the desired 
                        amount in the below field and click update.</p>
                        <div class="goal-quick-buttons" role="group" aria-label="Quick fundraising goals">
                          <button type="button" class="goal-btn" data-amount="5000">$5,000</button>
                          <button type="button" class="goal-btn" data-amount="10000">$10,000</button>
                          <button type="button" class="goal-btn" data-amount="15000">$15,000</button>
                          <button type="button" class="goal-btn" data-amount="20000">$20,000</button>
                          <button type="button" class="goal-btn" data-amount="25000">$25,000</button>
                        </div>
    
                        <input
                          type="text"
                          name="fundraising_goal"
                          id="numberOnly"
                          value="{{ $event->fundraising_goal ?? '' }}"
                          inputmode="numeric"
                          autocomplete="off"
                        >
                    </div>

                    <div class="eastForm-fields">
                        <h2>About Your Organisation
                        </h2>
                        <p>Provide a brief description of your organisation and the purpose of the event.
                        </p>
                        <textarea name="about_organisation" id="editor" rows="20">{{ $event->about_organisation ?? '' }}</textarea>
                        <script>
                            // ClassicEditor
                            //     .create(document.querySelector('#editor'))
                            //     .catch(error => {
                            //         console.error(error);
                            //     });
                            // CKEDITOR.replace('about_organisation');
                            ClassicEditor
                            .create(document.querySelector('#editor'))
                            .then(editor => {
                              editor.editing.view.change(writer => {
                                const root = editor.editing.view.document.getRoot();
                                writer.setStyle('background-color', '#634583', root); // BG color
                                writer.setStyle('color', '#fff', root); // Text color
                              });
                            });
                        </script>
                    </div>

                    <div class="eastForm-fields">
                        <h2>Fundraising Goal - Why Are Entrants Fundraising
                        </h2>
                        <p>Give donors insight into the purpose of your fundraising by providing an explanation of your fundraising goals. Transparency about the cause or project creates a connection with potential donors, allowing them to understand and support your initiative more effectively.
                        </p>
                        <textarea name="fundraising_goal_reason" type="text" placeholder="We are fundraising to acquire additional resources for the kindergarten, enhance the outdoor plant boxes, and purchase more sports equipment.">Example: {{ $event->fundraising_goal_reason ?? ''}}</textarea>
                    </div>
            </div>
        </div>
    </section>

    <section class="cl/gr-sec">
        <div class="container">
            <div class="clGr-h">
                <h1>Class / Group Coding & Lists
                </h1>
            </div>
            <div class="clGr-text">
                <p><strong><u>How to Enter Participant Information (Important)</u></strong></p>
                <p>To ensure accurate reports, participant details must be entered correctly at the setup stage. 
                Information entered here will be shown as selectable options during parent registration.</p>
                <p><strong><u>Class / Group Sets</u></strong></p>
                <ul>
                    <li>• You can choose 1 to 3 class or group sets.</li>
                    <li>• Examples include: Year, Grade, Teacher, Room number, Class name, or Sports House.</li>
                </ul>
                <p><strong><u>Visibility (Showing during registration & showing on fundraising pages)</u></strong></p>
                <ul>
                    <li>• You can choose which sets are visible to the public (shown with the profile title on participant fundraising pages) and which are hidden.</li>
                    <li>• All fields entered will still appear in reports, even if hidden from fundraising pages.</li>
                </ul>
                <p><strong><u>Fundraising Page Naming Conventions</u></strong></p>
                <ul>
                    <li>• As per cyber safety and security policies, the standard profile naming convention is the first name and first initial of the last name (e.g., Lauren B).</li>
                    <li>• Participants/parents can assign a nickname for their student if they prefer. This does not impact the organisation's reports.</li>
                    <li>• Including class or group details helps donors find the correct participant, especially when multiple participants have similar names.</li>
                    <li>• We suggest showing one or two class/group details (from the 3 sets) alongside the standard naming convention.</li>
                </ul>
                <p><strong><u>Examples</u></strong></p>
                <ul>
                    <li><strong><u>• Standard naming + ONE class/group set:</u></strong> Lauren B, Year 1</li>
                    <li><strong><u>• Standard naming + TWO class/group sets:</u></strong> Lauren B, Year 1, Blue Sports House</li>
                </ul>
                <p><strong><u>Please enter your class/group lists below.</u></strong></p>
            </div>
        </div>
        <div class="container">
            <div class="example-img">
                <img src="{{ asset('frontend/assets/images/set-example.png')}}">
            </div>
        </div>
        <div class="container my-5">
            <div class="row" id="setsRow"> 
                <!-- @if($classes)
                    @foreach($classes as $key => $class)
                        @php $key++; @endphp
                        @if($class)
                            <div class="col-lg-4" id="col-{{ $key }}">
                                <div class="set-box">
                                    <div class="set-header" bis_skin_checked="1">
                                        Set @if($key == 1) A @elseif($key == 2) B @elseif($key == 3) C @elseif($key == 4) D @endif
                                    </div>
                                    <div class="show-dure" bis_skin_checked="1">
                                        <div class="mb-2" bis_skin_checked="1">
                                            <small>Classes / Group</small>
                                        </div>
                                        @if($class) 
                                            <div bis_skin_checked="1">
                                                <strong>Show During Registration?</strong><br>
                                                <label><input type="radio" name="reg-{{ $key }}" value="yes" {{ $class[0]['show_during_registration'] == 'yes' ? 'checked' : '' }}> Yes</label>
                                                <label><input type="radio" name="reg-{{ $key }}" value="no" {{ $class[0]['show_during_registration'] == 'no' ? 'checked' : '' }}> No</label>
                                            </div>
                                            <div class="mt-2" bis_skin_checked="1">
                                                <strong>Show On Fundraising Pages?</strong><br>
                                                <label><input type="radio" name="fund-{{ $key }}" value="yes" {{ $class[0]['show_during_registration'] == 'yes' ? 'checked' : '' }}> Yes</label>
                                                <label><input type="radio" name="fund-{{ $key }}" value="no" {{ $class[0]['show_during_registration'] == 'no' ? 'checked' : '' }}> No</label>
                                            </div>
                                            <div id="classList-{{ $key }}" class="mt-3" bis_skin_checked="1">
                                                @foreach($class as $k => $c)
                                                    <label>{{ $k+1 }}. Name</label>
                                                    <input type="text" name="class_name_{{ $key }}[]" class="input-box" value="{{ $c['fields']}}" placeholder="Class Name">
                                                    <input type="hidden" name="class_id_{{ $key }}[]" class="input-box" value="{{ $c['id']}}" placeholder="Class Name">
                                                @endforeach
                                            </div> 
                                        @endif 
                                        <button class="mt-2 setFieldAdd" type="button" onclick="addClassField({{ $key }})">Add Another Class</button>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                    <div class="col-lg-4" id="col-{{ count($classes) + 1 }}" bis_skin_checked="1">
                        <div class="d-flex justify-content-center align-items-start " bis_skin_checked="1">
                            <button class="set-header as-btn" type="button" onclick="addNewSet()">Add Another Set</button>
                        </div>
                    </div>
                @endif -->
                <div class="col-lg-4" id="col-1"></div>
                <div class="col-lg-4" id="col-2"></div>
                <div class="col-lg-4" id="col-3"></div>
            </div>
            <input type="hidden" name="set_count"  id="set_count" value="1">
        </div>
        <div class="container">
            <!--<div class="clGr2-text">-->
            <!--    <p>-->
            <!--        Please Note: As per our cyber safety and security policies, the standard profile naming process is the first name and first initial of the last name (e.g., Lauren F). Participants/parents can opt to assign a nickname for their student if they prefer. This assignment does not impact the organisation's reports.-->
            <!--    </p>-->
            <!--</div>-->
            <div class="gst-h">
                <h1>Are you registered for GST?
                </h1>
            </div>
            <div class="gst-p">
                <p>
                    If your organisation is registered for GST, we will provide you with an invoice upon settlement that can be used to claim the GST portion. Please note that GST applies exclusively to the 5% platform fee.
                </p>
            </div>
            <div class="gst-radio" >
                <div>
                    <label><input type="radio" name="reg_for_gst" value="yes" {{ ($event != null && $event->gst_registered == 'yes') || ($school != null &&  $school->registered_for_gst == 'yes') ? 'checked' : ''}}> Yes</label>
                    <label><input type="radio" name="reg_for_gst" value="no" {{ ($event != null && $event->gst_registered && $event->gst_registered == 'no') || ($school != null &&  $school->registered_for_gst == 'yes') ? 'checked' :''}}> No</label>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="bank-h">
                <h1>Bank Details
                </h1>
            </div>
            <div class="bank-p">
                <p>
                    Please provide the relevant bank details for the entity receiving the funds raised. Please ensure these details match your <a href="">ORGANISATION FORM</a> for smooth settlement processing
                </p>
            </div>
            <div class="bank-field">
                <div class="bank-input">
                    <div class="bank-flex">
                        <label for="">Bank Name
                        </label>
                        <input type="text" name="bank_name" id="bank_name" value="{{ $event->bank_name ?? '' }}">
                    </div>
                    <div class="bank-flex">
                        <label for="">Account Name
                        </label>
                        <input type="text" name="account_name" id="account_name" value="{{ $event->account_name ?? '' }}">
                    </div>
                </div>
                <div class="bank-input">
                    <div class="bank-flex">
                        <label for="">BSB Number </label>
                        <input type="text" name="bsb_number" id="bsb_number" value="{{ $event->bsb_number ?? '' }}">
                    </div>
                    <div class="bank-flex">
                        <label for="">Account Number
                        </label>
                        <input type="text" name="account_number" id="account_number" value="{{ $event->account_number ?? '' }}">
                    </div>
                </div>
                 <div class="bank-h ABN">
                    <h1>ABN
                    </h1>
                </div>
                <div class="bank-input-p">
                    <p> If applicable, provide the ABN Number and Crios Code. Leave blank if not needed. Please ensure match your <a href="">ORGANISATION FORM</a> </p>
                </div>
                <div class="bank-input">
                    <div class="bank-flex">
                        <label for="">ABN Number </label>
                        <input type="text" name="abn_number" id="abn_number" value="{{ $event->abn_number ?? '' }}">
                    </div>
                    <div class="bank-flex">
                        <label for="">Crios Code</label>
                        <input type="text" name="crios_code" id="crios_code" value="{{ $event->crios_code ?? '' }}">
                    </div>
                </div>
                <div class="bank-input">
                    <div class="bank-flex">
                        <label for="dgr_status">DGR Active Status (DGR Accepting – ABN)</label>
                        <select id="dgr_status" name="dgr_status">
                          <option value="">Select</option>
                          <option value="yes">Yes</option>
                          <option value="no">No</option>
                        </select>
                    </div>
                    <div class="bank-flex">
                        <label for="abn">ABN *</label>
                        <input type="text" id="abn" name="abn" required>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="webI-h">
                <h1>
                    Website Images
                </h1>
            </div>

            <!--<div class="row text-center mb-4">-->
            <!--    <div class="col-lg-6">-->
                    
            <!--    </div>-->
            <!--    <div class="col-lg-6">-->
                    
            <!--    </div>-->
            <!--</div>-->

            <div class="row align-items-center">
                <!-- Logo Section -->
                <div class="col-lg-6 text-center">
                    <h2 class="up-h"><strong>LOGO</strong></h2>
                    <div class="img-preview-box img-pr-box1 mb-3">
                        <img src="{{ $event != null ? $event->logo_path : '' }}" id="logoPreview" class="img-fluid rounded" alt="Logo Preview" />
                    </div>
                    <input type="file" name="logoUpload"  id="logoUpload" accept="image/*" hidden onchange="previewImage(event, 'logoPreview')">
                    <label for="logoUpload" class="upload-btn">Upload file</label>
                </div>

                <!-- Hero Section -->
                <div class="col-lg-6 text-center mt-4 mt-lg-0">
                    <h2 class="up-h"><strong>HERO IMAGE</strong></h2>
                    <div class="img-preview-box mb-3">
                        <img src="{{ $event != null ? $event->hero_image_path : '' }}" id="heroPreview" class="img-fluid rounded" alt="Hero Preview" />
                    </div>
                    <input type="file" name="hero_image_path" id="heroUpload" accept="image/*" hidden onchange="previewImage(event, 'heroPreview')">
                    <label for="heroUpload" class="upload-btn">Upload file</label>
                </div>
            </div>
        </div>
    </section>

    <!--<section class="longEvent-sec">-->
    <!--    <div class="container">-->
    <!--        <div class="lE-h">-->
    <!--            <h1>Event Details-->
    <!--            </h1>-->
    <!--        </div>-->
    <!--        <div class="lE-field">-->
    <!--            <div class="lE-input">-->
    <!--                <div class="lE-flex">-->
    <!--                    <label for="">Event Type </label>-->
    <!--                    <select class="c-dropdown dropdown-select" id="event_type" name="event_type">-->
    <!--                        <option value="">Please select</option>-->

    <!--                        <option value="DIY Fun Run" {{ ($event != null && $event->event_type == 'DIY Fun Run') || ($school != null && $school->event_type == 'DIY Fun Run')  ? 'selected' : '' }}>DIY Fun Run</option>-->

    <!--                        <option value="Equipment Hire Fun Run" {{ ($event != null && $event->event_type == 'Equipment Hire Fun Run') || ($school != null && $school->event_type == 'Equipment Hire Fun Run')  ? 'selected' : '' }}>Equipment Hire Fun Run</option>-->

    <!--                        <option value="Hosted Fun Run" {{ ($event != null && $event->event_type == 'Hosted Fun Run') || ($school != null && $school->event_type == 'Hosted Fun Run')  ? 'selected' : '' }}>Hosted Fun Run</option>-->

    <!--                        <option value="Product Fundraiser" {{ ($event != null && $event->event_type == 'Product Fundraiser') || ($school != null && $school->event_type == 'Product Fundraiser')  ? 'selected' : '' }}>Product Fundraiser</option>-->

    <!--                        <option value="Event Fundraiser" {{ ($event != null && $event->event_type == 'Event Fundraiser') || ($school != null && $school->event_type == 'Event Fundraiser')  ? 'selected' : '' }}>Event Fundraiser</option> -->

    <!--                    </select>-->
    <!--                </div>-->
    <!--                <div class="lE-flex">-->
    <!--                    <label for="">Fundraising </label>-->
    <!--                    <select class="c-dropdown dropdown-select" id="fundraising" name="fundraising">-->
    <!--                        <option value="">Please select</option>-->
    <!--                        <option value="Standard Fundraising" {{ ($event != null && $event->fundraising == 'Standard Fundraising') || ($school != null && $school->fundraising == 'Standard Fundraising')  ? 'selected' : '' }}>Standard Fundraising</option>-->
    <!--                        <option value="Premium Fundraising" {{ ($event != null && $event->Premium == 'Premium Fundraising') || ($school != null && $school->fundraising == 'Premium Fundraising')  ? 'selected' : '' }}>Premium Fundraising</option>-->
    <!--                        <option value="Event Fundraising" {{ ($event != null && $event->Premium == 'Event Fundraising') || ($school != null && $school->fundraising == 'Event Fundraising')  ? 'selected' : '' }}>Event Fundraising</option>-->
    <!--                    </select> -->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="lE-input">-->
    <!--                <div class="lE-flex">-->
    <!--                    <label for="">Fundraising & Incentive Program Choice-->
    <!--                    </label>-->
    <!--                    <select class="c-dropdown dropdown-select" id="fundraising_incentive_program" name="fundraising_incentive_program">-->
    <!--                        <option value="">Please select</option>-->
    <!--                        <option value="Yes" {{ ($event != null && $event->fundraising_incentive_program == 'Yes') || ($school != null && $school->incentives == 'Yes')  ? 'selected' : '' }}>Yes</option>-->
    <!--                        <option value="No" {{ ($event != null && $event->fundraising_incentive_program == 'No') || ($school != null && $school->incentive == 'No')  ? 'selected' : '' }}>No</option>-->
    <!--                    </select> -->
    <!--                </div>-->
    <!--                <div class="lE-flex">-->
    <!--                    <label for="">Fundraising Split-->
    <!--                    </label>-->
    <!--                    <input type="text" name="fundraising_split" id="fundraising_split" value="{{ $event != null && $event->fundraising_split ? $event->fundraising_split : $school->fundraising_split ?? '' }}">-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="lE-input">-->
    <!--                <div class="lE-flex">-->
    <!--                    <label for="">Event Date-->
    <!--                    </label>-->
    <!--                    <input type="date" name="event_date" id="event_date" value="{{ $event != null && $event->event_date ? $event->event_date : $school->event_date ?? '' }}">-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="lE-input">-->
    <!--                <div class="lE-flex">-->
    <!--                    <label for="">Colour Blast Cost (Set by Colour Blast)-->
    <!--                    </label>-->
    <!--                    <input type="text" name="colour_blast_cost" id="colour_blast_cost" value="{{ $event != null &&  $event->colour_blast_cost ?  $event->colour_blast_cost : $school->colour_blast_fee ?? '' }}">-->
    <!--                </div>-->
    <!--                <div class="lE-flex">-->
    <!--                    <label for="">Participant Entry Fee (Set by Organisation)-->
    <!--                    </label>-->
    <!--                    <input type="text" name="participant_entry_fee" id="participant_entry_fee" value="{{ $event != null &&  $event->participant_entry_fee ? $event->participant_entry_fee : $school->child_entry_fee ?? '' }}">-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="lE-input">-->
    <!--                <div class="lE-flex">-->
    <!--                    <label for="">Registration Fundraising Amt (per participant)-->
    <!--                    </label>-->
    <!--                    <input type="text" name="registration_fundraising_amt" id="registration_fundraising_amt" value="{{ $event->registration_fundraising_amt ?? '' }}">-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="lE-input">-->
    <!--                <div class="lE-flex">-->
    <!--                    <label for="">Total Participant Fee-->
    <!--                    </label>-->
    <!--                    <input type="text" name="total_participant_fee" id="total_participant_fee" value="{{ $event->total_participant_fee ?? '' }}">-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="lE-input">-->
    <!--                <div class="lE-flex">-->
    <!--                    <label for="">Charge Method-->
    <!--                    </label>-->
    <!--                    <input type="text" name="charge_method" id="charge_method" value="{{ $event->charge_method ?? '' }}">-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="lE-input">-->
    <!--                <div class="lE-flex">-->
    <!--                    <label for="">Registration Start Date-->
    <!--                    </label>-->
    <!--                    <input type="date" name="registration_start_date" id="registration_start_date" value="{{ $event != null && $event->registration_start_date ? $event->registration_start_date : $school->registration_start_date ?? '' }}">-->
    <!--                </div>-->
    <!--                <div class="lE-flex">-->
    <!--                    <label for="">Registration Close Date-->
    <!--                    </label>-->
    <!--                    <input type="date" name="registration_close_date" id="registration_close_date" value="{{ $event != null && $event->registration_close_date ? $event->registration_close_date : $school->registration_end_date ?? '' }}">-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="lE-input">-->
    <!--                <div class="lE-flex">-->
    <!--                    <label for="">Organisation Registration End Date-->
    <!--                    </label>-->
    <!--                    <input type="date" name="organisation_registration_end_date" id="organisation_registration_end_date" value="{{ $event != null && $event->organisation_registration_end_date ? $event->organisation_registration_end_date : $school->registration_rego_end_date ?? '' }}">-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="lE-input">-->
    <!--                <div class="lE-flex">-->
    <!--                    <label for="">Fundraising Start Date-->
    <!--                    </label>-->
    <!--                    <input type="date" name=fundraising_start_date" id="fundraising_start_date" value="{{ $event->fundraising_start_date ?? '' }}">-->
    <!--                </div>-->
    <!--                <div class="lE-flex">-->
    <!--                    <label for="">Fundraising End Date-->
    <!--                    </label>-->
    <!--                    <input type="date" name="fundraising_end_date" id="fundraising_end_date" value="{{ $event != null && $event->fundraising_end_date ? $event->fundraising_end_date : $school->fundraising_end_date ?? '' }}">-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="lE-input">-->
    <!--                <div class="lE-flex">-->
    <!--                    <label for="">Incentives Issued Date-->
    <!--                    </label>-->
    <!--                    <input type="date" name="incentives_issued_date" id="incentives_issued_date" value="{{ $event->incentives_issued_date ?? '' }}">-->
    <!--                </div>-->
    <!--                <div class="lE-flex">-->
    <!--                    <label for="">Fundraising Settlement Due Date-->
    <!--                    </label>-->
    <!--                    <input type="date" name="fundraising_settlement_due_date" id="fundraising_settlement_due_date" value="{{ $event != null &&  $event->fundraising_settlement_due_date ? $event->fundraising_settlement_due_date : $school->Fundraising_settlement_due_date ?? '' }}">-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="lE-input">-->
    <!--                <div class="lE-flex">-->
    <!--                    <label for="">Merchandise Choice-->
    <!--                    </label>-->
    <!--                    <select class="c-dropdown dropdown-select" id="merchandise_choice" name="merchandise_choice">-->
    <!--                        <option value="">Please select</option>-->
    <!--                        <option value="Yes" {{ ($event != null && $event->merchandise_choice == 'Yes') || ($school != null && $school->merchandise == 'Yes')  ? 'selected' : '' }}>Yes</option>-->
    <!--                        <option value="No" {{ ($event != null && $event->merchandise_choice == 'No') || ($school != null && $school->merchandise == 'No')  ? 'selected' : '' }}>No</option>-->
    <!--                    </select>-->
    <!--                </div>-->
    <!--                <div class="lE-flex">-->
    <!--                    <label for="">Merchandise Change/Order Close Date-->
    <!--                    </label>-->
    <!--                    <input type="date" name="merchandise_order_close_date" id="merchandise_order_close_date" value="{{ $event != null && $event->merchandise_order_close_date ? $event->merchandise_order_close_date : $school->merch_order_end_date ?? '' }}">-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="lE-input">-->
    <!--                <div class="lE-flex">-->
    <!--                    <label for="">Total Number Participants-->
    <!--                    </label>-->
    <!--                    <input type="text" readonly name="total_number_participants" id="total_number_participants" value="{{ $event->total_number_participants ?? '' }}">-->
    <!--                </div>-->
    <!--                <div class="lE-flex">-->
    <!--                    <label for="">Offline Registrations-->
    <!--                    </label>-->
    <!--                    <input type="text" readonlyname="offline_registrations" id="offline_registrations" value="{{ $event->offline_registrations ?? '' }}">-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="lE-input">-->
    <!--                <div class="lE-flex">-->
    <!--                    <label for="">Sponsored Entrants - Registered to School-->
    <!--                    </label>-->
    <!--                    <input type="text" readonly name="sponsored_entrants_school" id="sponsored_entrants_school" value="{{ $event->sponsored_entrants_school ?? '' }}">-->
    <!--                </div>-->
    <!--                <div class="lE-flex">-->
    <!--                    <label for="">Sponsored Entrants - Registered to Parents-->
    <!--                    </label>-->
    <!--                    <input type="text" readonly name="sponsored_entrants_parents" id="sponsored_entrants_parents" value="{{ $event->sponsored_entrants_parents ?? '' }}">-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="lE-input">-->
    <!--                <div class="lE-flex">-->
    <!--                    <label for="">Refunded Participant's-->
    <!--                    </label>-->
    <!--                    <input type="text" readonly name="refunded_participants" id="refunded_participants" value="{{ $event->refunded_participants ?? '' }}">-->
    <!--                </div>-->
    <!--                <div class="lE-flex">-->
    <!--                    <label for="">Total Refunded Donations-->
    <!--                    </label>-->
    <!--                    <input type="text" readonly name="total_refunded_donations" id="total_refunded_donations" value="{{ $event->total_refunded_donations ?? '' }}">-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="lE-input">-->
    <!--                <div class="lE-flex">-->
    <!--                    <label for="">Total Donations-->
    <!--                    </label>-->
    <!--                    <input type="text" readonly name="total_donations" id="total_donations" value="{{ $event->total_donations ?? '' }}">-->
    <!--                </div>-->
    <!--                <div class="lE-flex">-->
    <!--                    <label for="">Average Donation Amount-->
    <!--                    </label>-->
    <!--                    <input type="text" readonly name="average_donation_amount" id="average_donation_amount" value="{{ $event->average_donation_amount ?? '' }}">-->
    <!--                </div>-->
    <!--            </div>-->

                                
    <!--        </div>-->
    <!--        <button type="submit" class="upload-btn">Submit</button> -->
    <!--    </div>-->
    <!--</section>-->

<section class="longEvent-sec">
    <div class="container">
        <div class="lE-h">
            <h1>Event Details Overview
            </h1>
        </div>
        <div class="lE-new-fields">
            <div class="lE-box">
                <div class="lE-div">
                    <label for="">Event Type </label>
                    <select class="c-dropdown dropdown-select" id="event_type" name="event_type">
                        <option value="">Please select</option>
        
                        <option value="DIY Fun Run" {{ ($event != null && $event->event_type == 'DIY Fun Run') || ($school != null && $school->event_type == 'DIY Fun Run')  ? 'selected' : '' }}>DIY Fun Run</option>
        
                        <option value="Equipment Hire Fun Run" {{ ($event != null && $event->event_type == 'Equipment Hire Fun Run') || ($school != null && $school->event_type == 'Equipment Hire Fun Run')  ? 'selected' : '' }}>Equipment Hire Fun Run</option>
        
                        <option value="Hosted Fun Run" {{ ($event != null && $event->event_type == 'Hosted Fun Run') || ($school != null && $school->event_type == 'Hosted Fun Run')  ? 'selected' : '' }}>Hosted Fun Run</option>
        
                        <option value="Product Fundraiser" {{ ($event != null && $event->event_type == 'Product Fundraiser') || ($school != null && $school->event_type == 'Product Fundraiser')  ? 'selected' : '' }}>Product Fundraiser</option>
        
                        <option value="Event Fundraiser" {{ ($event != null && $event->event_type == 'Event Fundraiser') || ($school != null && $school->event_type == 'Event Fundraiser')  ? 'selected' : '' }}>Event Fundraiser</option>
        
                    </select>
                </div>
                <div class="lE-div">
                    <label for="">Fundraising </label>
                    <select class="c-dropdown dropdown-select" id="fundraising" name="fundraising">
                        <option value="">Please select</option>
                        <option value="Standard Fundraising" {{ ($event != null && $event->fundraising == 'Standard Fundraising') || ($school != null && $school->fundraising == 'Standard Fundraising')  ? 'selected' : '' }}>Standard Fundraising</option>
                        <option value="Premium Fundraising" {{ ($event != null && $event->Premium == 'Premium Fundraising') || ($school != null && $school->fundraising == 'Premium Fundraising')  ? 'selected' : '' }}>Premium Fundraising</option>
                        <option value="Event Fundraising" {{ ($event != null && $event->Premium == 'Event Fundraising') || ($school != null && $school->fundraising == 'Event Fundraising')  ? 'selected' : '' }}>Event Fundraising</option>
                    </select>
                </div>
                <div class="lE-div">
                    <label for="">Fundraising & Incentive Program Choice
                    </label>
                    <select class="c-dropdown dropdown-select" id="fundraising_incentive_program" name="fundraising_incentive_program">
                        <option value="">Please select</option>
                        <option value="Yes" {{ ($event != null && $event->fundraising_incentive_program == 'Yes') || ($school != null && $school->incentives == 'Yes')  ? 'selected' : '' }}>Yes</option>
                        <option value="No" {{ ($event != null && $event->fundraising_incentive_program == 'No') || ($school != null && $school->incentive == 'No')  ? 'selected' : '' }}>No</option>
                    </select>
                </div>
                <div class="lE-div">
                    <label for="">Fundraising Split
                    </label>
                    <input type="text" name="fundraising_split" id="fundraising_split" value="{{ $event != null && $event->fundraising_split ? $event->fundraising_split : $school->fundraising_split ?? '' }}">
                </div>
                <div class="lE-div">
                    <label for="">Event Date
                    </label>
                    <input type="date" name="event_date" id="event_date" value="{{ $event != null && $event->event_date ? $event->event_date : $school->event_date ?? '' }}">
                </div>
                <div class="lE-div">
                    <label for="">Colour Blast Cost (Set by Colour Blast)
                    </label>
                    <input type="text" name="colour_blast_cost" id="colour_blast_cost" value="{{ $event != null &&  $event->colour_blast_cost ?  $event->colour_blast_cost : $school->colour_blast_fee ?? '' }}">
                </div>
                <div class="lE-div">
                    <label for="">Participant Entry Fee (Set by Organisation)
                    </label>
                    <input type="text" name="participant_entry_fee" id="participant_entry_fee" value="{{ $event != null &&  $event->participant_entry_fee ? $event->participant_entry_fee : $school->child_entry_fee ?? '' }}">
                </div>
                <div class="lE-div">
                    <label for="">Registration Fundraising Amt (per participant)
                    </label>
                    <input type="text" name="registration_fundraising_amt" id="registration_fundraising_amt" value="{{ $event->registration_fundraising_amt ?? '' }}">
                </div>
                <div class="lE-div">
                    <label for="">Total Participant Fee
                    </label>
                    <input type="text" name="total_participant_fee" id="total_participant_fee" value="{{ $event->total_participant_fee ?? '' }}">
                </div>
                <div class="lE-div">
                    <label for="">Charge Method
                    </label>
                    <input type="text" name="charge_method" id="charge_method" value="{{ $event->charge_method ?? '' }}">
                </div>
                <div class="lE-div">
                    <label for="">Registration Start Date
                    </label>
                    <input type="date" name="registration_start_date" id="registration_start_date" value="{{ $event != null && $event->registration_start_date ? $event->registration_start_date : $school->registration_start_date ?? '' }}">
                </div>
                <div class="lE-div">
                    <label for="">Registration Close Date
                    </label>
                    <input type="date" name="registration_close_date" id="registration_close_date" value="{{ $event != null && $event->registration_close_date ? $event->registration_close_date : $school->registration_end_date ?? '' }}">
                </div>
                <div class="lE-div">
                    <label for="">Organisation Registration End Date
                    </label>
                    <input type="date" name="organisation_registration_end_date" id="organisation_registration_end_date" value="{{ $event != null && $event->organisation_registration_end_date ? $event->organisation_registration_end_date : $school->registration_rego_end_date ?? '' }}">
                </div>
                <div class="lE-div">
                    <label for="">Fundraising Start Date
                    </label>
                    <input type="date" name=fundraising_start_date" id="fundraising_start_date" value="{{ $event->fundraising_start_date ?? '' }}">
                </div>
                <div class="lE-div">
                    <label for="">Fundraising End Date
                    </label>
                    <input type="date" name="fundraising_end_date" id="fundraising_end_date" value="{{ $event != null && $event->fundraising_end_date ? $event->fundraising_end_date : $school->fundraising_end_date ?? '' }}">
                </div>
                <div class="lE-div">
                    <label for="">Incentives Issued Date
                    </label>
                    <input type="date" name="incentives_issued_date" id="incentives_issued_date" value="{{ $event->incentives_issued_date ?? '' }}">
                </div>
                <div class="lE-div">
                    <label for="">Fundraising Settlement Due Date
                    </label>
                    <input type="date" name="fundraising_settlement_due_date" id="fundraising_settlement_due_date" value="{{ $event != null &&  $event->fundraising_settlement_due_date ? $event->fundraising_settlement_due_date : $school->Fundraising_settlement_due_date ?? '' }}">
                </div>
                <div class="lE-div">
                    <label for="">Merchandise Choice
                    </label>
                    <select class="c-dropdown dropdown-select" id="merchandise_choice" name="merchandise_choice">
                        <option value="">Please select</option>
                        <option value="Yes" {{ ($event != null && $event->merchandise_choice == 'Yes') || ($school != null && $school->merchandise == 'Yes')  ? 'selected' : '' }}>Yes</option>
                        <option value="No" {{ ($event != null && $event->merchandise_choice == 'No') || ($school != null && $school->merchandise == 'No')  ? 'selected' : '' }}>No</option>
                    </select>
                </div>
                <div class="lE-div">
                    <label for="">Merchandise Change/Order Close Date
                    </label>
                    <input type="date" name="merchandise_order_close_date" id="merchandise_order_close_date" value="{{ $event != null && $event->merchandise_order_close_date ? $event->merchandise_order_close_date : $school->merch_order_end_date ?? '' }}">
                </div>
                <div class="lE-div">
                    <label for="">Total Number Participants
                    </label>
                    <input type="text" readonly name="total_number_participants" id="total_number_participants" value="{{ $event->total_number_participants ?? '' }}0">
                </div>
                <div class="lE-div">
                    <label for="">Offline Registrations
                    </label>
                    <input type="text" readonlyname="offline_registrations" id="offline_registrations" value="{{ $event->offline_registrations ?? '' }}0">
                </div>
                <div class="lE-div">
                    <label for="">Sponsored Entrants - Registered to School
                    </label>
                    <input type="text" readonly name="sponsored_entrants_school" id="sponsored_entrants_school" value="{{ $event->sponsored_entrants_school ?? '' }}0">
                </div>
                <div class="lE-div">
                    <label for="">Sponsored Entrants - Registered to Parents
                    </label>
                    <input type="text" readonly name="sponsored_entrants_parents" id="sponsored_entrants_parents" value="{{ $event->sponsored_entrants_parents ?? '' }}0">
                </div>
                <div class="lE-div">
                    <label for="">Refunded Participant's
                    </label>
                    <input type="text" readonly name="refunded_participants" id="refunded_participants" value="{{ $event->refunded_participants ?? '' }}0">
                </div>
                <div class="lE-div">
                    <label for="">Total Refunded Donations
                    </label>
                    <input type="text" readonly name="total_refunded_donations" id="total_refunded_donations" value="{{ $event->total_refunded_donations ?? '' }}0">
                </div>
                <div class="lE-div">
                    <label for="">Total Donations
                    </label>
                    <input type="text" readonly name="total_donations" id="total_donations" value="{{ $event->total_donations ?? '' }}0">
                </div>
                <div class="lE-div">
                    <label for="">Average Donation Amount
                    </label>
                    <input type="text" readonly name="average_donation_amount" id="average_donation_amount" value="{{ $event->average_donation_amount ?? '' }}0">
                </div>
            </div>
            <div class="IE-updateBtn">
                <button>Update</button>
            </div>
        </div>
    </div>
</section>    
    
    

</form>
</div>
<!-- Blue Editor Js -->
<script>
     
    function toggleDropdown() {
        const dropdown = document.getElementById('dropdownContent');
        dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const dropdown = document.getElementById('dropdownContent');
        if(dropdown){
            if (!event.target.closest('.dropdown')) {
                dropdown.style.display = 'none';
            }
        }
    });

    // Close warning bar on "Click here" link
    const btn = document.getElementById('clickToClose');
    if (btn) {
        btn.addEventListener('click', function(event) {
            event.preventDefault();
            document.getElementById('warningBar').style.display = 'none';
        });
    }
</script>

<!-- Add Sets Js -->
<script>
    let setCount = 1;
    let nextCol = 2;

    // if(isset($classes) && count($classes) == 0){
         
        window.onload = function() {
            document.getElementById("col-1").innerHTML = generateSetHTML(1, 1);
            placeAddButton();
        };
    // }

    function placeAddButton() {
        const btnHtml = `
      <div class="d-flex justify-content-center align-items-start ">
        <button class="set-header as-btn" type="button" onclick="addNewSet()">Add Another Set</button>
      </div>
    `;
        if (nextCol <= 3) {
            document.getElementById("col-" + nextCol).innerHTML = btnHtml;
        }
    }

    function addNewSet() {
        const currentBtnCol = document.getElementById("col-" + nextCol);
        const currentColNum = nextCol;

        setCount++;
        // currentBtnCol.innerHTML = generateSetHTML(setCount, currentColNum);
        currentBtnCol.innerHTML = generateSetHTML(currentColNum, currentColNum);
        document.getElementById("set_count").value = nextCol;

        nextCol++;
        placeAddButton();

    }

    function removeSet(setId, colNum) {
        document.getElementById("col-" + colNum).innerHTML = "";
        nextCol = colNum;
        setCount--;
        document.getElementById("set_count").value = setCount;

        placeAddButton();
        renumberSets();
    }
    
    function renumberSets() {
    const cols = [1, 2, 3];
    let num = 1;

        cols.forEach(col => {
            const box = document.querySelector(`#col-${col} .set-box`);
            if (box) {
                box.querySelector(".set-header").childNodes[0].nodeValue =
                    `Set ${String.fromCharCode(64 + num)} `;
                num++;
            }
        });
    }


    // function addClassField(setId) {
    //     const list = document.getElementById(`classList-${setId}`);
    //     const count = list.querySelectorAll(".input-box").length + 1;
    //     const div = document.createElement("div");
    //     div.innerHTML = `
    //   <label>${count}. Name</label>
    //   <input type="text" name="class_name_${setId}[]"  class="input-box" placeholder="Class Name">
    // `;
    //     list.appendChild(div);
    // }
    
    function addClassField(setId) {
    const list = document.getElementById(`classList-${setId}`);
    const count = list.querySelectorAll(".class-item").length + 1;

    const div = document.createElement("div");
    div.classList.add("class-item");
    div.style.position = "relative";

    div.innerHTML = `
        <label>${count}. Name</label>
        <input type="text" name="class_name_${setId}[]" class="input-box" placeholder="Class Name">

        <span class="remove-class" style="
            cursor:pointer;
            font-size:22px;
            color:#ff0066;
            position:absolute;
            right:0;
            top:0;
        ">&times;</span>
    `;

    div.querySelector(".remove-class").onclick = function () {
        div.remove();
    };

    list.appendChild(div);
}


    function generateSetHTML(setId, colNum) {
        return `
      <div class="set-box">
        <div class="set-header">
          Set ${String.fromCharCode(64 + setId)}
          ${setId > 1 ? `<span class="remove-set" onclick="removeSet(${setId}, ${colNum})">&times;</span>` : ''}
        </div>
        <div class="show-dure">
        <div class="mb-2">
          <small>Classes / Group</small>
        </div>
        <div>
          <strong>Show During Registration?</strong><br>
          <label><input type="radio" name="reg-${setId}" value="yes" checked> Yes</label>
          <label><input type="radio" name="reg-${setId}" value="no"> No</label>
        </div>
        <div class="mt-2">
          <strong>Show On Fundraising Pages?</strong><br>
          <label><input type="radio" name="fund-${setId}" value="yes" checked> Yes</label>
          <label><input type="radio" name="fund-${setId}" value="no"> No</label>
        </div>
        <div id="classList-${setId}" class="mt-3">
            <div class="class-item">
              <label>1. Name</label>
              <input type="text" name="class_name_${setId}[]" class="input-box" placeholder="Class Name">
            </div>
        </div>
        <button class="mt-2 setFieldAdd" type="button" onclick="addClassField(${setId})">Add Another Class</button>
        </div>
      </div>
    `;
    }
</script>

<!-- Upload Img -->
<script>
    function previewImage(event, previewId) {
        const reader = new FileReader();
        reader.onload = function() {
            document.getElementById(previewId).src = reader.result;
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
<script>
document.getElementById('numberOnly').addEventListener('keypress', function (e) {
  if (!/[0-9]/.test(e.key)) {
    e.preventDefault(); // stop typing special chars
  }
});

(function () {
  const input = document.getElementById('orgUrl');
  if (!input) return;

  const prefix = 'https://colourblast.com.au/';

  function stripAnyPrefix(v) {
    // if user pasted full URL, remove it (any http/https + optional www)
    return String(v).replace(/^https?:\/\/(www\.)?colourblast\.com\.au\/?/i, '');
  }

  function sanitizeSlug(slug) {
    // remove spaces and special characters: allow only a-z, 0-9, and hyphen
    return String(slug)
      .toLowerCase()
      .replace(/\s+/g, '')
      .replace(/[^a-z0-9-]/g, '');
  }

  function fixValueAndCaret() {
    const caret = input.selectionStart || 0;

    // Always enforce prefix
    let val = input.value || '';
    if (!val.startsWith(prefix)) {
      val = prefix + stripAnyPrefix(val);
    }

    // sanitize only the slug part
    const slug = sanitizeSlug(val.slice(prefix.length));
    input.value = prefix + slug;

    // prevent caret going inside prefix
    const newPos = Math.max(prefix.length, caret);
    input.setSelectionRange(newPos, newPos);
  }

  // Initial fix (page load)
  if (!input.value) input.value = prefix;
  fixValueAndCaret();

  input.addEventListener('keydown', function (e) {
    const start = input.selectionStart || 0;
    const end = input.selectionEnd || 0;

    // Block deleting/changing prefix
    const touchingPrefix = start < prefix.length || end < prefix.length;

    // Allow navigation keys
    const allowedKeys = ['ArrowLeft','ArrowRight','ArrowUp','ArrowDown','Tab','Shift','Control','Alt','Meta','Home','End'];
    if (allowedKeys.includes(e.key)) return;

    if (touchingPrefix && (e.key === 'Backspace' || e.key === 'Delete')) {
      e.preventDefault();
      input.setSelectionRange(prefix.length, prefix.length);
      return;
    }

    // If user tries to type while caret is in prefix, move caret
    if (touchingPrefix && e.key.length === 1) {
      e.preventDefault();
      input.setSelectionRange(prefix.length, prefix.length);
    }
  });

  input.addEventListener('focus', function () {
    if ((input.selectionStart || 0) < prefix.length) {
      input.setSelectionRange(prefix.length, prefix.length);
    }
  });

  input.addEventListener('input', function () {
    fixValueAndCaret();
  });

  input.addEventListener('paste', function () {
    setTimeout(fixValueAndCaret, 0);
  });

  // If you want to STORE ONLY SLUG in DB:
  // uncomment this block
  /*
  const form = input.closest('form');
  if (form) {
    form.addEventListener('submit', function () {
      fixValueAndCaret();
      input.value = input.value.slice(prefix.length); // save only slug
    });
  }
  */
})();

(function () {
  const input = document.getElementById('numberOnly');
  if (!input) return;

  const btns = document.querySelectorAll('.goal-btn');

  function formatAmount(n){
    // "10000.00" style like your screenshot
    return Number(n).toFixed(2);
  }

  btns.forEach(btn => {
    btn.addEventListener('click', () => {
      const amount = btn.getAttribute('data-amount');
      input.value = formatAmount(amount);
      input.dispatchEvent(new Event('input', { bubbles: true }));

      // active state
      btns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      input.focus();
    });
  });

  // OPTIONAL: allow only numbers and dot (still editable)
  input.addEventListener('input', function () {
    // keep digits + dot only
    const v = this.value.replace(/[^0-9.]/g, '');
    if (v !== this.value) this.value = v;
  });
})();

</script>

@endsection