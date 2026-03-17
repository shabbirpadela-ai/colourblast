@extends('admin.layouts.app')

@section('content')     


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
                      <div class="form-group">
                        <label for="Campaign Name">Campaign Name</label>
                        <input value="{{ $school->campaign_name ?? '' }}" type="text" class="form-control" id="campaign_name" name="campaign_name" placeholder="Name">
                      </div>
                      <div class="row">
                        <div class="col-6">
                          <div class="form-group">
                            <label for="exampleInputEmail3">Registration Start Date <span class="required">*</span></label>
                            <input value="{{ $school->registration_start_date ?? '' }}"  type="date" class="form-control" id="registration_start_date" name="registration_start_date" placeholder="Registration Start Date" required="required">
                          </div>
                        </div>
                        <div class="col-6">
                          <div class="form-group">
                            <label for="exampleInputPassword4">Parent Registration End Date <span class="required">*</span></label>
                            <input value="{{ $school->registration_end_date ?? '' }}"  type="date" class="form-control" id="registration_end_date" name="registration_end_date" placeholder="Password" required="required">
                          </div> 
                        </div> 
                      </div>

                      <div class="row">
                        <div class="col-6">
                          <div class="form-group">
                            <label for="exampleInputEmail3">Organisation Rego End Date <span class="required">*</span></label>
                            <input value="{{ $school->registration_rego_end_date ?? '' }}"  type="date" class="form-control" id="registration_rego_end_date" name="registration_rego_end_date" placeholder="Organisation Rego End Date" required="required">
                          </div>
                        </div>
                        <div class="col-6">
                          <div class="form-group">
                            <label for="exampleInputPassword4">Fundraising End Date <span class="required">*</span></label>
                            <input value="{{ $school->fundraising_end_date ?? '' }}"  type="date" class="form-control" id="fundraising_end_date" name="fundraising_end_date" placeholder="Fundraising End Date" required="required">
                          </div> 
                        </div> 
                      </div>

                      <div class="row">
                        <div class="col-6">
                          <div class="form-group">
                            <label for="exampleInputEmail3">Event Date <span class="required">*</span></label>
                            <input value="{{ $school->event_date ?? '' }}"  type="date" class="form-control" id="event_date" name="event_date" placeholder="Event Date" required="required">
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
                            <input value="{{ $school->fundraising_split ?? '' }}"  type="date" class="form-control" id="fundraising_split" name="fundraising_split" placeholder="Event Date" required="required">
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
                            <input value="{{ $school->child_entry_fee ?? '' }}"  type="number" class="form-control" id="child_entry_fee" name="child_entry_fee" placeholder="0">
                          </div>
                        </div>
                        <div class="col-6">
                          <div class="form-group">
                            <label for="exampleInputPassword4">Colour Blast Fee</label>
                            <input value="{{ $school->colour_blast_fee ?? '' }}"  type="number" class="form-control" id="colour_blast_fee" name="colour_blast_fee"placeholder="$0">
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
                            <input value="{{ $school->merch_order_end_date ?? '' }}"  type="date" class="form-control" id="merch_order_end_date" name="merch_order_end_date" placeholder="Merch Order End Date" required="required">
                          </div> 
                        </div> 
                      </div>

                      <div class="row">
                        <div class="col-6">
                          <div class="form-group">
                            <label for="exampleInputEmail3">Total Funds Raised</label>
                            <input value="{{ $school->total_funds_raised ?? '' }}"  type="number" class="form-control" id="total_funds_raised" name="total_funds_raised" placeholder="$0">
                          </div>
                        </div>
                        <div class="col-6">
                          <div class="form-group">
                            <label for="exampleInputPassword4">Total Profiles</label>
                            <input value="{{ $school->total_profiles ?? '' }}"  type="number" class="form-control" id="total_profiles" name="total_profiles" placeholder="0">
                          </div> 
                        </div> 
                      </div>

                      <div class="row">
                        <div class="col-6">
                          <div class="form-group">
                            <label for="exampleInputEmail3">Total Revenue Registration and Merch</label>
                            <input value="{{ $school->total_revenue_registration_and_merch ?? '' }}"  type="number" class="form-control" id="total_revenue_registration_and_merch" name="total_revenue_registration_and_merch" placeholder="$0">
                          </div>
                        </div>
                        <div class="col-6">
                          <div class="form-group">
                            <label for="exampleInputPassword4">Total Revenue Donations</label>
                            <input value="{{ $school->total_revenue_donations ?? '' }}"  type="number" class="form-control" id="total_revenue_donations" name="total_revenue_donations" placeholder="$0">
                          </div> 
                        </div> 
                      </div>

                      <div class="form-group">
                        <label for="Event_Information">Event Information</label>
                        <textarea class="form-control" row="5" id="event_information" name="event_information">{{ $school->event_information ?? '' }}</textarea>
                      </div>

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
                            <input value="{{ $school->incentives_end_date ?? '' }}"  type="date" class="form-control" id="incentives_end_date"  name="incentives_end_date"required="required">
                          </div> 
                        </div> 
                      </div>

                      <div class="row">
                        <div class="col-6">
                          <div class="form-group">
                            <label for="exampleInputPassword4">Fundraising</label>
                            <select class="form-control" id="fundraising" name="fundraising">
                              <option>Please select</option>
                              <option value="Standard Fundraising" {{ $school->fundraising == 'Standard Fundraising' ? 'selected' : '' }}>Standard Fundraising</option>
                              <option value="Premium Fundraising" {{ $school->fundraising == 'Yes' ? 'Premium Fundraising' : '' }}>Premium Fundraising</option>
                              <option value="Event Fundraising" {{ $school->fundraising == 'Yes' ? 'Event Fundraising' : '' }}>Event Fundraising</option>
                            </select>
                          </div> 
                        </div>
                        <div class="col-6">
                          <div class="form-group">
                            <label for="exampleInputPassword4">Colour Blast Invoice</label>
                            <input value="{{ $school->colour_blast_invoice ?? '' }}"  type="number" class="form-control" id="colour_blast_invoice" name="colour_blast_invoice" placeholder="$0">
                          </div> 
                        </div> 
                      </div>

                      <div class="row">
                        <div class="col-6">
                          <div class="form-group">
                            <label for="exampleInputEmail3">School Contact Name</label>
                            <input value="{{ $school->school_contact_name ?? '' }}"  type="text" class="form-control" id="school_contact_name" name="school_contact_name" placeholder="School Contact Name">
                          </div>
                        </div>
                        <div class="col-6">
                          <div class="form-group">
                            <label for="exampleInputPassword4">School Contact Email <span class="required">*</span></label>
                            <input value="{{ $school->school_contact_email ?? '' }}"  type="email" class="form-control" id="school_contact_email" name="school_contact_email" placeholder="School Contact Email" required="required">
                          </div> 
                        </div> 
                      </div>

                      <div class="row">
                        <div class="col-6">
                          <div class="form-group">
                            <label for="exampleInputPassword4">School Contact Mobile</label>
                            <input value="{{ $school->school_contact_mobile ?? '' }}"  type="text" class="form-control" id="school_contact_mobile" name="school_contact_mobile" placeholder="School Contact Mobile">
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
                            <input type="file" name="fundraising_certificate" class="file-upload-default">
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
                            <label>School logo</label>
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

                      <div class="row">
                        <div class="col-6">
                          <div class="form-group">
                            <label for="exampleInputPassword4">School State </label>
                            <select class="form-control" id="school_state" name="school_state"> 
                              <option value="">Select the state</option>
                              <option value="south-aus">South Australia</option>
                              <option value="west-aus">Western Australia</option>
                              <option value="north-territory" >Northern Territory</option>
                              <option value="queenslands">Queensland</option>
                              <option value="new-south-wales">New South Wales</option>
                              <option value="victoria">Victoria</option>
                              <option value="tasmania">Tasmania</option>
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
                            <input value="{{ $school->Fundraising_settlement_due_date ?? '' }}"  type="date" class="form-control" id="Fundraising_settlement_due_date" name="Fundraising_settlement_due_date">
                          </div> 
                        </div> 
                      </div>
                        <input value="{{ $school->id ?? '' }}"  type="hidden" class="form-control" name="id">

                      <button type="submit" class="btn btn-primary me-2">Update</button>
                      <button class="btn btn-light">Cancel</button>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
@endsection