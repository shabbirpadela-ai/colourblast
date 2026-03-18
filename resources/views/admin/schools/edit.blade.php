@extends('admin.layouts.app')

@section('content')     
<style>
  .required_error {
    color: red;
    font-size: smaller;
  }
  select.form-control {
    color: black;
  }
</style>

@php
  // Default templates (Scenario A)
  $defaultTemplates = [
    'offline_sponsorship_form' => 'https://colourblast.com.au/wp-content/uploads/2022/07/SCHOOL-SPONSOR-FORM.pdf',
    'event_flyer' => 'https://colourblast.com.au/wp-content/uploads/2024/02/SUPREME-EVENT-FLYER-2024.pdf',
    'parent_letter_temp' => 'https://colourblast.com.au/wp-content/uploads/2024/06/Take-Home-Letter-Template-V3.docx',
    'school_poster_1_a4' => 'https://colourblast.com.au/wp-content/uploads/2023/05/A4-CLUBS-POSTER-1-1.pdf',
    'school_poster_1_a3' => 'https://colourblast.com.au/wp-content/uploads/2023/05/A3-CLUBS-POSTER-1.pdf',
    'school_poster_2_a4' => 'https://colourblast.com.au/wp-content/uploads/2023/05/A4-CLUBS-POSTER-2.pdf',
    'school_poster_2_a3' => 'https://colourblast.com.au/wp-content/uploads/2023/05/A3-CLUBS-POSTER-2.pdf',
    'sm_image_1' => 'https://colourblast.com.au/wp-content/uploads/2025/05/CLUBS-SOCIAL-1.jpg',
    'sm_image_2' => 'https://colourblast.com.au/wp-content/uploads/2024/08/CLUBS-SOCIAL-2.jpg',
    'sm_cover_photo' => 'https://colourblast.com.au/wp-content/uploads/2024/08/CLUBS-HEADER.jpg',
    'hf_digital_certificate' => 'https://colourblast.com.au/wp-content/uploads/2024/02/Highest-Fundraiser.pdf',
    'fundraising_certificate' => 'https://colourblast.com.au/wp-content/uploads/2022/07/Fundraise-For-Schools-and-Clubs-Participation-Award.pdf',
  ];

  // Works for stored full URL or local path
  $fileUrl = function ($path) {
    if (empty($path)) return null;
    return preg_match('/^https?:\/\//i', $path) ? $path : asset($path);
  };

  // helper to show current+default
  $renderFileLinks = function ($currentPath, $defaultUrl) use ($fileUrl) {
    $currentUrl = $fileUrl($currentPath);
    $html = '';
    if ($currentUrl) {
      $html .= '<small class="d-block mb-1">Current: <a href="'.$currentUrl.'" target="_blank">View file</a></small>';
    }
    if (!empty($defaultUrl)) {
      $html .= '<small class="d-block mb-2">Default: <a href="'.$defaultUrl.'" target="_blank">View template</a></small>';
    }
    return $html;
  };
@endphp

<div class="content-wrapper">
  <div class="row"> 
    <div class="col-12 grid-margin stretch-card">
      <div class="card">
        <div class="card-body">
          <h4 class="card-title">Edit School</h4> 

          @session('success')
            <div class="alert alert-success" role="alert"> 
              {{ $value }}
            </div>
          @endsession

          <form class="forms-sample" method="POST" action="{{ url('admin/school/update') }}" enctype="multipart/form-data">
            @csrf

            {{-- ===== TOP: SCHOOL DASHBOARD (School Main Page is dashboard) ===== --}}
            <div class="row">
              <div class="col-12">
                <div class="form-group">
                  <label>School Dashboard</label>
                  <div class="border rounded p-3">
                    <div class="row">
                      <div class="col-6">
                        <label>School Main Page</label><br>
                        <a href="{{ url('organisation?id='. base64_encode($school->id)) }}" target="_blank">Open School Main Page</a>
                      </div>

                      <div class="col-6">
                        <label>School Logo</label>
                        
                        @php $logoUrl = $fileUrl($school->school_logo ?? null); @endphp

@if($logoUrl)
  <div class="mt-2">
    <small class="d-block mb-1">Current Logo Preview:</small>
    <a href="{{ $logoUrl }}" target="_blank">
      <img
        src="{{ $logoUrl }}"
        alt="School Logo"
        style="max-height:120px; max-width:100%; border:1px solid #ddd; padding:4px; border-radius:4px;"
      >
    </a>
  </div>
@endif

                        <input type="file" name="school_logo" class="file-upload-default">
                        <div class="input-group col-xs-12">
                          <input type="text" class="form-control file-upload-info" disabled placeholder="Add File">
                          <span class="input-group-append">
                            <button class="file-upload-browse btn btn-primary" type="button">Add Image</button>
                          </span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            {{-- ===== /TOP: SCHOOL DASHBOARD ===== --}}

            <div class="form-group">
              <label for="Campaign Name">School Name</label>
              <input value="{{ $school->campaign_name ?? '' }}" type="text" class="form-control" id="campaign_name" name="campaign_name" placeholder="Name">
            </div>

            <div class="form-group">
              <label for="event_name">Event Name</label>
              <input type="text" class="form-control" id="event_name" name="event_name" placeholder="Event Name" value="{{ $organisationEvent->event_name ?? '' }}">
            </div>

            {{-- ======= YOUR ORIGINAL FIELDS (UNCHANGED) ======= --}}
            <div class="row">
              <div class="col-6">
                <div class="form-group">
                  <label for="exampleInputEmail3">Registration Start Date <span class="required">*</span></label>
                  <input value="{{ $school->registration_start_date ?? '' }}" type="date" class="form-control" id="registration_start_date" name="registration_start_date" placeholder="Registration Start Date" required="required">
                </div>
              </div>

              <div class="col-6">
                <div class="form-group">
                  <label for="exampleInputPassword4">Parent Registration End Date <span class="required">*</span></label>
                  <input value="{{ $school->registration_end_date ?? '' }}" type="date" class="form-control" id="registration_end_date" name="registration_end_date" placeholder="Password" required="required">
                </div> 
              </div> 
            </div>

            <div class="row">
              <div class="col-6">
                <div class="form-group">
                  <label for="exampleInputEmail3">Organisation Rego End Date <span class="required">*</span></label>
                  <input value="{{ $school->registration_rego_end_date ?? '' }}" type="date" class="form-control" id="registration_rego_end_date" name="registration_rego_end_date" placeholder="Organisation Rego End Date" required="required">
                </div>
              </div>

              <div class="col-6">
                <div class="form-group">
                  <label for="exampleInputPassword4">Fundraising End Date <span class="required">*</span></label>
                  <input value="{{ $school->fundraising_end_date ?? '' }}" type="date" class="form-control" id="fundraising_end_date" name="fundraising_end_date" placeholder="Fundraising End Date" required="required">
                </div> 
              </div> 
            </div>

            <div class="row">
              <div class="col-6">
                <div class="form-group">
                  <label for="exampleInputEmail3">Event Date <span class="required">*</span></label>
                  <input value="{{ $school->event_date ?? '' }}" type="date" class="form-control" id="event_date" name="event_date" placeholder="Event Date" required="required">
                </div>
              </div>

              <div class="col-6">
                <div class="form-group">
                  <label for="exampleInputPassword4">Event type </label>
                  <select class="form-control" id="event_type" name="event_type">
                    <option value="">Please select</option>
                    <option value="DIY Fun Run" {{ $school->event_type == 'DIY Fun Run' ? 'selected' : '' }}>DIY Fun Run</option>
                    <option value="Equipment Hire Fun Run" {{ $school->event_type == 'Equipment Hire Fun Run' ? 'selected' : '' }}>Equipment Hire Fun Run</option>
                    <option value="Hosted Fun Run" {{ $school->event_type == 'Hosted Fun Run' ? 'selected' : '' }}>Hosted Fun Run</option>
                    <option value="Product Fundraiser" {{ $school->event_type == 'Product Fundraiser' ? 'selected' : '' }}>Product Fundraiser</option>
                    <option value="Event Fundraiser" {{ $school->event_type == 'Event Fundraiser' ? 'selected' : '' }}>Event Fundraiser</option> 
                  </select>
                </div> 
              </div> 
            </div> 

            <div class="row">
              <div class="col-6">
                <div class="form-group">
                  <label for="exampleInputPassword4">Bank Details </label>
                  <select class="form-control" id="bank_details" name="bank_details">
                    <option>Please select</option>
                    {{-- kept as-is from your code --}}
                    <option value="Yes" {{ $school->event_type == 'Yes' ? 'selected' : '' }}>Yes</option>
                    <option value="No" {{ $school->event_type == 'No' ? 'selected' : '' }}>No</option>
                  </select>
                </div> 
              </div>

              <div class="col-6">
                <div class="form-group">
                  <label for="exampleInputPassword4">Fundraising Event</label>
                  <select class="form-control" id="fundraising_event" name="fundraising_event">
                    <option>Please select</option>
                    <option value="Yes" {{ $school->fundraising_event == 'Yes' ? 'selected' : '' }}>Yes</option>
                    <option value="No" {{ $school->fundraising_event == 'No' ? 'selected' : '' }}>No</option>
                  </select>
                </div> 
              </div> 
            </div>

            <div class="row">
              <div class="col-6">
                <div class="form-group">
                  <label for="exampleInputPassword4">Fundraising Split </label>
                  @php
                    if($school->fundraising_split) {
                      $splits = explode('/', $school->fundraising_split);
                    } else {
                      $splits = [0, 0, 0];
                    }
                  @endphp
                  <div class="d-flex justify-content-between" style="gap:10px;">
                    <input type="number" class="form-control" id="fundraising_split_1" name="fundraising_split_1" placeholder="Split 1" required="required" value="{{ $splits[0] ?? '0' }}">
                    <input type="number" class="form-control" id="fundraising_split_2" name="fundraising_split_2" placeholder="Split 2" required="required" value="{{ $splits[1] ?? '0' }}">
                    <input type="number" class="form-control" id="fundraising_split_3" name="fundraising_split_3" placeholder="Split 3" required="required" value="{{ $splits[2] ?? '0' }}">
                  </div> 
                  <span class="required_error" id="fundraising_split_error"></span> 
                </div> 
              </div>

              <div class="col-6">
                <div class="form-group">
                  <label for="exampleInputPassword4">Are you registered for GST</label>
                  <select class="form-control" id="registered_for_gst" name="registered_for_gst">
                    <option>Please select</option>
                    <option value="Yes" {{ $school->registered_for_gst == 'Yes' ? 'selected' : '' }}>Yes</option>
                    <option value="No" {{ $school->registered_for_gst == 'No' ? 'selected' : '' }}>No</option>
                  </select>
                </div> 
              </div> 
            </div>

            <div class="row">
              <div class="col-6">
                <div class="form-group">
                  <label for="exampleInputEmail3">Child Entry Fee</label>
                  <input value="{{ $school->child_entry_fee ?? '' }}" type="number" class="form-control" id="child_entry_fee" name="child_entry_fee" placeholder="0">
                </div>
              </div>

              <div class="col-6">
                <div class="form-group">
                  <label for="exampleInputPassword4">Colour Blast Fee</label>
                  <input value="{{ $school->colour_blast_fee ?? '' }}" type="number" class="form-control" id="colour_blast_fee" name="colour_blast_fee" placeholder="$0">
                </div> 
              </div> 
            </div>

            <div class="row">
              <div class="col-6">
                <div class="form-group">
                  <label for="exampleInputPassword4">Merchandise</label>
                  <select class="form-control" id="merchandise" name="merchandise">
                    <option>Please select</option>
                    <option value="Yes" {{ $school->merchandise == 'Yes' ? 'selected' : '' }}>Yes</option>
                    <option value="No" {{ $school->merchandise == 'No' ? 'selected' : '' }}>No</option>
                  </select>
                </div> 
              </div>

              <div class="col-6">
                <div class="form-group">
                  <label for="exampleInputPassword4">Merch Order End Date  <span class="required">*</span></label>
                  <input value="{{ $school->merch_order_end_date ?? '' }}" type="date" class="form-control" id="merch_order_end_date" name="merch_order_end_date" placeholder="Merch Order End Date" required="required">
                </div> 
              </div> 
            </div>

            <div class="row">
              <div class="col-6">
                <div class="form-group">
                  <label for="exampleInputEmail3">Total Funds Raised</label>
                  <input readonly value="{{ $school->total_funds_raised ?? '' }}" type="number" class="form-control" id="total_funds_raised" name="total_funds_raised" placeholder="$0">
                </div>
              </div>

              <div class="col-6">
                <div class="form-group">
                  <label for="exampleInputPassword4">Total Profiles</label>
                  <input value="{{ $school->total_profiles ?? '' }}" readonly type="number" class="form-control" id="total_profiles" name="total_profiles" placeholder="0">
                </div> 
              </div> 
            </div>

            <div class="row">
              <div class="col-6">
                <div class="form-group">
                  <label for="exampleInputEmail3">Total Revenue Registration and Merch</label>
                  <input readonly value="{{ $school->total_revenue_registration_and_merch ?? '' }}" type="number" class="form-control" id="total_revenue_registration_and_merch" name="total_revenue_registration_and_merch" placeholder="$0">
                </div>
              </div>

              <div class="col-6">
                <div class="form-group">
                  <label for="exampleInputPassword4">Total Revenue Donations</label>
                  <input readonly value="{{ $school->total_revenue_donations ?? '' }}" type="number" class="form-control" id="total_revenue_donations" name="total_revenue_donations" placeholder="$0">
                </div> 
              </div> 
            </div>

            <div class="form-group">
              <label for="Event_Information">Event Information</label>
              <textarea class="form-control" row="5" id="event_information" name="event_information">{{ $school->event_information ?? '' }}</textarea>
            </div>

            {{-- Incentives --}}
            <div class="row">
              <div class="col-6">
                <div class="form-group">
                  <label for="exampleInputPassword4">Incentives</label>
                  <select class="form-control" id="incentives" name="incentives">
                    <option>Please select</option>
                    <option value="Yes" {{ $school->incentives == 'Yes' ? 'selected' : '' }}>Yes</option>
                    <option value="No" {{ $school->incentives == 'No' ? 'selected' : '' }}>No</option>
                  </select>
                </div> 
              </div>

              <div class="col-6">
                <div class="form-group">
                  <label for="exampleInputPassword4">Incentive End Date <span class="required">*</span></label>
                  <input value="{{ $school->incentives_end_date ?? '' }}" type="date" class="form-control" id="incentives_end_date" name="incentives_end_date" required="required">
                </div> 
              </div> 
            </div>

            {{-- Fundraising + Colour Blast Invoice --}}
            <div class="row">
              <div class="col-6">
                <div class="form-group">
                  <label for="exampleInputPassword4">Fundraising</label>
                  <select class="form-control" id="fundraising" name="fundraising">
                    <option>Please select</option>
                    <option value="Standard Fundraising" {{ $school->fundraising == 'Standard Fundraising' ? 'selected' : '' }}>Standard Fundraising</option>
                    <option value="Premium Fundraising" {{ $school->fundraising == 'Premium Fundraising' ? 'selected' : '' }}>Premium Fundraising</option>
                    <option value="Event Fundraising" {{ $school->fundraising == 'Event Fundraising' ? 'selected' : '' }}>Event Fundraising</option>
                  </select>
                </div> 
              </div>

              <div class="col-6">
                <div class="form-group">
                  <label for="exampleInputPassword4">Colour Blast Invoice</label>
                  <input value="{{ $school->colour_blast_invoice ?? '' }}" type="number" class="form-control" id="colour_blast_invoice" name="colour_blast_invoice" placeholder="$0">
                </div> 
              </div> 
            </div>

            {{-- School Contact --}}
            <div class="row">
              <div class="col-6">
                <div class="form-group">
                  <label for="exampleInputEmail3">School Contact Name</label>
                  <input value="{{ $school->school_contact_name ?? '' }}" type="text" class="form-control" id="school_contact_name" name="school_contact_name" placeholder="School Contact Name">
                </div>
              </div>

              <div class="col-6">
                <div class="form-group">
                  <label for="exampleInputPassword4">School Contact Email <span class="required">*</span></label>
                  <input value="{{ $school->school_contact_email ?? '' }}" type="email" class="form-control" id="school_contact_email" name="school_contact_email" placeholder="School Contact Email" required="required">
                  <input value="{{ $school->school_contact_email ?? '' }}" type="hidden" class="form-control" id="pre_school_contact_email" name="pre_school_contact_email" placeholder="School Contact Email" required="required">
                </div> 
              </div> 
            </div>

            <div class="row">
              <div class="col-6">
                <div class="form-group">
                  <label for="exampleInputPassword4">School Contact Mobile</label>
                  <input value="{{ $school->school_contact_mobile ?? '' }}" type="text" class="form-control" id="school_contact_mobile" name="school_contact_mobile" placeholder="School Contact Mobile">
                </div> 
              </div>

              <div class="col-6">
                <div class="form-group">
                  <label for="exampleInputPassword4">Leader Board</label>
                  <select class="form-control" id="Leader_board" name="Leader_board">
                    <option value="">Please select</option>
                    <option value="Yes" {{ $school->Leader_board == 'Yes' ? 'selected' : '' }}>Yes</option>
                    <option value="No" {{ $school->Leader_board == 'No' ? 'selected' : '' }}>No</option>
                  </select>
                </div> 
              </div> 
            </div>

            <div class="row">
              <div class="col-6">
                <div class="form-group">
                  <label for="exampleInputPassword4">Leader Board - Class Donations</label>
                  <select class="form-control" id="Leader_board_class_donations" name="Leader_board_class_donations">
                    <option value="">Please select</option>
                    <option value="Yes" {{ $school->Leader_board_class_donations == 'Yes' ? 'selected' : '' }}>Yes</option>
                    <option value="No" {{ $school->Leader_board_class_donations == 'No' ? 'selected' : '' }}>No</option>
                  </select>
                </div> 
              </div>

              <div class="col-6">
                <div class="form-group">
                  <label>Offline sponsorship form</label>
                  {!! $renderFileLinks($school->offline_sponsorship_form ?? null, $defaultTemplates['offline_sponsorship_form'] ?? null) !!}

                  <input type="file" name="offline_sponsorship_form" class="file-upload-default">
                  <div class="input-group col-xs-12">
                    <input type="text" class="form-control file-upload-info" disabled placeholder="Add File">
                    <span class="input-group-append">
                      <button class="file-upload-browse btn btn-primary" type="button">Add File</button>
                    </span>
                  </div>
                </div> 
              </div> 
            </div>

            <div class="row">
              <div class="col-6">
                <div class="form-group">
                  <label>Event flyer and FAQ’s</label>
                  {!! $renderFileLinks($school->event_flyer ?? null, $defaultTemplates['event_flyer'] ?? null) !!}

                  <input type="file" name="event_flyer" class="file-upload-default">
                  <div class="input-group col-xs-12">
                    <input type="text" class="form-control file-upload-info" disabled placeholder="Add File">
                    <span class="input-group-append">
                      <button class="file-upload-browse btn btn-primary" type="button">Add File</button>
                    </span>
                  </div>
                </div> 
              </div>

              <div class="col-6">
                <div class="form-group">
                  <label>Parent Take home letter Template</label>
                  {!! $renderFileLinks($school->parent_letter_temp ?? null, $defaultTemplates['parent_letter_temp'] ?? null) !!}

                  <input type="file" name="parent_letter_temp" class="file-upload-default">
                  <div class="input-group col-xs-12">
                    <input type="text" class="form-control file-upload-info" disabled placeholder="Add File">
                    <span class="input-group-append">
                      <button class="file-upload-browse btn btn-primary" type="button">Add File</button>
                    </span>
                  </div>
                </div> 
              </div> 
            </div>

            <div class="row">
              <div class="col-6">
                <div class="form-group">
                  <label>School Poster 1 A4</label>
                  {!! $renderFileLinks($school->school_poster_1_a4 ?? null, $defaultTemplates['school_poster_1_a4'] ?? null) !!}

                  <input type="file" name="school_poster_1_a4" class="file-upload-default">
                  <div class="input-group col-xs-12">
                    <input type="text" class="form-control file-upload-info" disabled placeholder="Add File">
                    <span class="input-group-append">
                      <button class="file-upload-browse btn btn-primary" type="button">Add File</button>
                    </span>
                  </div>
                </div> 
              </div>

              <div class="col-6">
                <div class="form-group">
                  <label>School Poster 1 A3</label>
                  {!! $renderFileLinks($school->school_poster_1_a3 ?? null, $defaultTemplates['school_poster_1_a3'] ?? null) !!}

                  <input type="file" name="school_poster_1_a3" class="file-upload-default">
                  <div class="input-group col-xs-12">
                    <input type="text" class="form-control file-upload-info" disabled placeholder="Add File">
                    <span class="input-group-append">
                      <button class="file-upload-browse btn btn-primary" type="button">Add File</button>
                    </span>
                  </div>
                </div> 
              </div> 
            </div>

            <div class="row">
              <div class="col-6">
                <div class="form-group">
                  <label>School Poster 2 A4</label>
                  {!! $renderFileLinks($school->school_poster_2_a4 ?? null, $defaultTemplates['school_poster_2_a4'] ?? null) !!}

                  <input type="file" name="school_poster_2_a4" class="file-upload-default">
                  <div class="input-group col-xs-12">
                    <input type="text" class="form-control file-upload-info" disabled placeholder="Add File">
                    <span class="input-group-append">
                      <button class="file-upload-browse btn btn-primary" type="button">Add File</button>
                    </span>
                  </div>
                </div> 
              </div>

              <div class="col-6">
                <div class="form-group">
                  <label>School Poster 2 A3</label>
                  {!! $renderFileLinks($school->school_poster_2_a3 ?? null, $defaultTemplates['school_poster_2_a3'] ?? null) !!}

                  <input type="file" name="school_poster_2_a3" class="file-upload-default">
                  <div class="input-group col-xs-12">
                    <input type="text" class="form-control file-upload-info" disabled placeholder="Add File">
                    <span class="input-group-append">
                      <button class="file-upload-browse btn btn-primary" type="button">Add File</button>
                    </span>
                  </div>
                </div> 
              </div> 
            </div>

            <div class="row">
              <div class="col-6">
                <div class="form-group">
                  <label>Social Media Image 1</label>
                  {!! $renderFileLinks($school->sm_image_1 ?? null, $defaultTemplates['sm_image_1'] ?? null) !!}

                  <input type="file" name="sm_image_1" class="file-upload-default">
                  <div class="input-group col-xs-12">
                    <input type="text" class="form-control file-upload-info" disabled placeholder="Add File">
                    <span class="input-group-append">
                      <button class="file-upload-browse btn btn-primary" type="button">Add Image</button>
                    </span>
                  </div>
                </div> 
              </div>

              <div class="col-6">
                <div class="form-group">
                  <label>Social Media Image 2</label>
                  {!! $renderFileLinks($school->sm_image_2 ?? null, $defaultTemplates['sm_image_2'] ?? null) !!}

                  <input type="file" name="sm_image_2" class="file-upload-default">
                  <div class="input-group col-xs-12">
                    <input type="text" class="form-control file-upload-info" disabled placeholder="Add File">
                    <span class="input-group-append">
                      <button class="file-upload-browse btn btn-primary" type="button">Add Image</button>
                    </span>
                  </div>
                </div> 
              </div> 
            </div>

            <div class="row">
              <div class="col-6">
                <div class="form-group">
                  <label>Social Media Cover Photo</label>
                  {!! $renderFileLinks($school->sm_cover_photo ?? null, $defaultTemplates['sm_cover_photo'] ?? null) !!}

                  <input type="file" name="sm_cover_photo" class="file-upload-default">
                  <div class="input-group col-xs-12">
                    <input type="text" class="form-control file-upload-info" disabled placeholder="Add File">
                    <span class="input-group-append">
                      <button class="file-upload-browse btn btn-primary" type="button">Add Image</button>
                    </span>
                  </div>
                </div> 
              </div>

              <div class="col-6">
                <div class="form-group">
                  <label>Highest Fundraiser Digital Certificate</label>
                  {!! $renderFileLinks($school->hf_digital_certificate ?? null, $defaultTemplates['hf_digital_certificate'] ?? null) !!}

                  <input type="file" name="hf_digital_certificate" class="file-upload-default">
                  <div class="input-group col-xs-12">
                    <input type="text" class="form-control file-upload-info" disabled placeholder="Add File">
                    <span class="input-group-append">
                      <button class="file-upload-browse btn btn-primary" type="button">Add File</button>
                    </span>
                  </div>
                </div> 
              </div> 
            </div>

            <div class="row">
              <div class="col-6">
                <div class="form-group">
                  <label>Fundraising Certificate</label>
                  {!! $renderFileLinks($school->fundraising_certificate ?? null, $defaultTemplates['fundraising_certificate'] ?? null) !!}

                  <input type="file" name="fundraising_certificate" class="file-upload-default">
                  <div class="input-group col-xs-12">
                    <input type="text" class="form-control file-upload-info" disabled placeholder="Add File">
                    <span class="input-group-append">
                      <button class="file-upload-browse btn btn-primary" type="button">Add File</button>
                    </span>
                  </div>
                </div> 
              </div>
            </div>

            {{-- Removed bottom "School logo" block (it is now in School Dashboard section) --}}
 <div class="row">

  <div class="col-6">
    <div class="form-group">
      <label>Organisation Form Link</label>
      <input
        type="text"
        class="form-control"
        id="organisation_form_link"
        name="organisation_form_link"
        placeholder="https://..."
        value="{{ $school->organisation_form_link ?? '' }}"
      >
    </div>
  </div>

  <div class="col-6">
    <div class="form-group">
      <label>DGR Active Status - DGR Accepting <span class="required">*</span></label>
      <select class="form-control" id="dgr_accepting" name="dgr_accepting" required="required">
        <option value="">Please select</option>
        <option value="Yes" {{ ($school->dgr_accepting ?? '') == 'Yes' ? 'selected' : '' }}>Yes</option>
        <option value="No"  {{ ($school->dgr_accepting ?? '') == 'No' ? 'selected' : '' }}>No</option>
      </select>
    </div>
  </div>

</div>

<div class="row">

  <div class="col-6">
    <div class="form-group">
      <label>Legal Entity Name - As per ABN lookup <span class="required">*</span></label>
      <input
        type="text"
        class="form-control"
        id="beneficiary_name_ato_lookup"
        name="beneficiary_name_ato_lookup"
        placeholder="Legal entity name"
        required="required"
        value="{{ $school->beneficiary_name_ato_lookup ?? '' }}"
      >
    </div>
  </div>

  <div class="col-6">
    <div class="form-group">
      <label>Change profile</label>
      <select class="form-control" id="change_profile" name="change_profile">
        <option value="">Please select</option>
        <option value="On"  {{ ($school->change_profile ?? '') == 'On' ? 'selected' : '' }}>On</option>
        <option value="Off" {{ ($school->change_profile ?? '') == 'Off' ? 'selected' : '' }}>Off</option>
      </select>
    </div>
  </div>

</div>

            <div class="row">
              <div class="col-6">
                <div class="form-group">
                  <label for="exampleInputPassword4">School State </label>
                  <select class="form-control" id="school_state" name="school_state"> 
                    <option value="">Select the state</option>
                    <option value="south-aus" {{ $school->school_state == 'south-aus' ? 'selected' : '' }}>South Australia</option>
                    <option value="west-aus" {{ $school->school_state == 'west-aus' ? 'selected' : '' }}>Western Australia</option>
                    <option value="north-territory" {{ $school->school_state == 'north-territory' ? 'selected' : '' }}>Northern Territory</option>
                    <option value="queenslands" {{ $school->school_state == 'queenslands' ? 'selected' : '' }}>Queensland</option>
                    <option value="new-south-wales" {{ $school->school_state == 'new-south-wales' ? 'selected' : '' }}>New South Wales</option>
                    <option value="victoria" {{ $school->school_state == 'victoria' ? 'selected' : '' }}>Victoria</option>
                    <option value="tasmania" {{ $school->school_state == 'tasmania' ? 'selected' : '' }}>Tasmania</option>
                    <option value="australian-capital-territory" {{ $school->school_state == 'australian-capital-territory' ? 'selected' : '' }}>Australian Capital Territory</option>
                  </select>
                </div> 
              </div>

              <div class="col-6">
                <div class="form-group">
                  <label for="exampleInputPassword4">Sponsor page</label>
                  <select class="form-control" id="sponsor_page" name="sponsor_page">
                    <option>Please select</option>
                    <option value="Yes" {{ $school->sponsor_page == 'Yes' ? 'selected' : '' }}>Yes</option>
                    <option value="No" {{ $school->sponsor_page == 'No' ? 'selected' : '' }}>No</option>
                  </select>
                </div> 
              </div> 
            </div>

            <div class="row">
              <div class="col-6">
                <div class="form-group">
                  <label for="exampleInputPassword4">Fundraising Settlement Due Date</label>
                  <input value="{{ $school->Fundraising_settlement_due_date ?? '' }}" type="date" class="form-control" id="Fundraising_settlement_due_date" name="Fundraising_settlement_due_date">
                </div> 
              </div> 
            </div>

            <input value="{{ $school->id ?? '' }}" type="hidden" class="form-control" name="id">

            <button type="submit" class="btn btn-primary me-2">Update</button>
            <button class="btn btn-light">Cancel</button>
          </form>

        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script>
 $(document).ready(function() {
   $('#fundraising_split_1, #fundraising_split_2, #fundraising_split_3').on('keyup click', function() {
     var val1 = parseFloat($('#fundraising_split_1').val()) || 0;
     var val2 = parseFloat($('#fundraising_split_2').val()) || 0;
     var val3 = parseFloat($('#fundraising_split_3').val()) || 0;
     var total = val1 + val2 + val3;

     if(total != 100) {
       $('#fundraising_split_error').html('The total of the splits cannot less or exceed 100%. Please adjust the values.');
       $('.me-2').prop('disabled', true);
     } else {
       $('#fundraising_split_error').html('');
       $('.me-2').prop('disabled', false);
     }
   });
  });
</script>

{{-- CKEditor (No API key) --}}
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script>
  CKEDITOR.replace('event_information', { allowedContent: true });
</script>

@endsection