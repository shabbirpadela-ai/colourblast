<?php

namespace App\Http\Controllers;

use App\Models\OrganisationEvent;
use App\Models\OrganisationEventGroup;
use App\Models\School;
use Illuminate\Http\Request;

class OrganisationEventController extends Controller
{
    public function index()
    {
        $events = OrganisationEvent::with('groups')->paginate(10);
        return view('organisation_events.index', compact('events'));
    }

    public function create(Request $request)
    {
        $schoolId = $request->query('school-id');
        $school = School::find(base64_decode($schoolId));
        $event = OrganisationEvent::where('school_id',base64_decode($schoolId))->first();
        $classes_exist = OrganisationEventGroup::where('school_id', base64_decode($schoolId))
                ->select('set_label')
                ->distinct() 
                ->get()
                ->toArray(); 
        $classes = array();
        foreach($classes_exist as $key=>$class){ 
            $classes[$key] = OrganisationEventGroup::where(['school_id' => base64_decode($schoolId),'set_label' => $class['set_label'],'show_during_registration' => 'yes'])->get()->toArray();
        }
        // dd($classes);
        return view('school.create_website_page', compact('school','event','classes'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $data = $request->validate([
            'event_name' => 'required|string|max:255',
            // 'url' => 'required|string|max:255|unique:organisation_events',
            // 'fundraising_goal' => 'nullable|numeric',
            // 'about_organisation' => 'nullable|string',
            // 'fundraising_goal_reason' => 'nullable|string',
            // Add validation for other fields as needed
        ]);

        if($request->input('event_id')){
            $event = OrganisationEvent::find($request->input('event_id'));
        }else{
            $event = new OrganisationEvent();
        }
        // dd($event);
        $event->school_id = $request->input('school_id');
        $event->event_name = $request->input('event_name');
        $event->url = $request->input('url');
        $event->fundraising_goal = $request->input('fundraising_goal'); 
        $event->about_organisation = $request->input('about_organisation');
        $event->fundraising_goal_reason = $request->input('fundraising_goal_reason');
        $event->gst_registered = $request->input('reg_for_gst');
        $event->bank_name = $request->input('bank_name');
        $event->account_name = $request->input('account_name');
        $event->bsb_number = $request->input('bsb_number');
        $event->account_number = $request->input('account_number');
        $event->abn_number = $request->input('abn_number');
        $event->crios_code = $request->input('crios_code'); 
        $event->event_type = $request->input('event_type');
        $event->fundraising = $request->input('fundraising');
        $event->fundraising_incentive_program = $request->input('fundraising_incentive_program');
        $event->fundraising_split = $request->input('fundraising_split');
        $event->event_date = $request->input('event_date');
        $event->colour_blast_cost = $request->input('colour_blast_cost');
        $event->participant_entry_fee = $request->input('participant_entry_fee');
        $event->registration_fundraising_amt = $request->input('registration_fundraising_amt');
        $event->total_participant_fee = $request->input('total_participant_fee');
        $event->charge_method = $request->input('charge_method');
        $event->registration_start_date = $request->input('registration_start_date');
        $event->registration_close_date = $request->input('registration_close_date');
        $event->organisation_registration_end_date = $request->input('organisation_registration_end_date');
        $event->fundraising_start_date = $request->input('fundraising_start_date');
        $event->fundraising_end_date = $request->input('fundraising_end_date');
        $event->incentives_issued_date = $request->input('incentives_issued_date');
        $event->fundraising_settlement_due_date = $request->input('fundraising_settlement_due_date');
        $event->merchandise_choice = $request->input('merchandise_choice');
        $event->merchandise_order_close_date = $request->input('merchandise_order_close_date');
        $event->total_number_participants = $request->input('total_number_participants');
        $event->offline_registrations = $request->input('offline_registrations');
        $event->sponsored_entrants_school = $request->input('sponsored_entrants_school');
        $event->sponsored_entrants_parents = $request->input('sponsored_entrants_parents');
        $event->refunded_participants = $request->input('refunded_participants');
        $event->total_refunded_donations = $request->input('total_refunded_donations');
        $event->total_donations = $request->input('total_donations');
        $event->average_donation_amount = $request->input('average_donation_amount');

        if(isset($request->logoUpload)){
            $fileName = time().'.'.$request->logoUpload->extension();
            $request->logoUpload->move(public_path('logos'), $fileName);
            $event->logo_path  = url('public/logos').'/'.$fileName;
        }

        if(isset($request->hero_image_path)){
            $fileName = time().'.'.$request->hero_image_path->extension();
            $request->hero_image_path->move(public_path('hero_images'), $fileName);
            $event->hero_image_path  = url('public/hero_images').'/'.$fileName;
        } 

        if($event->save()){
            
            $school = School::find($request->input('school_id'));
            $school->event_type = $request->input('event_type');
            $school->fundraising = $request->input('fundraising');
            $school->fundraising_split = $request->input('fundraising_split');
            $school->event_date = $request->input('event_date');
            $school->colour_blast_invoice = $request->input('colour_blast_cost');
            $school->registration_start_date = $request->input('registration_start_date');
            $school->registration_end_date = $request->input('registration_close_date');
            $school->registration_rego_end_date = $request->input('organisation_registration_end_date'); 
            $school->fundraising_end_date = $request->input('fundraising_end_date'); 
            $school->Fundraising_settlement_due_date = $request->input('fundraising_settlement_due_date');
            $school->merchandise = $request->input('merchandise_choice');
            $school->merch_order_end_date = $request->input('merchandise_order_close_date');
            $school->total_profiles = $request->input('total_number_participants');
            $school->total_revenue_donations = $request->input('total_donations');
            $school->registered_for_gst = $request->input('reg_for_gst');
            $school->school_logo = $event->logo_path ?? '';
            $school->save();

            $set_count = $request->input('set_count');
            for($i = 1; $i <= $set_count; $i++){

                for($j = 0; $j < Count($request->input('class_name_'.$i)); $j++){
                    $eventgroup = new OrganisationEventGroup();

                    $eventgroup->organisation_event_id = $event->id;
                    $eventgroup->school_id = $request->input('school_id');
                    $eventgroup->set_label = "Class_". $i;
                    $eventgroup->fields = $request->input('class_name_'.$i)[$j];
                    $eventgroup->show_during_registration = $request->input('reg-'.$i) ?? "no";
                    $eventgroup->show_on_fundraising_pages = $request->input('fund-'.$i) ?? "no";
                    $eventgroup->save();
                }
            }
            return redirect()->route('dashboard')->with('success', 'Event created!');
        }

        return redirect()->route('dashboard')->with('success', 'Event created!');
    }

    public function show($id)
    {
        $event = OrganisationEvent::with('groups')->findOrFail($id);
        return view('organisation_events.show', compact('event'));
    }

    public function edit($id)
    {
        $event = OrganisationEvent::with('groups')->findOrFail($id);
        return view('organisation_events.edit', compact('event'));
    }

    public function update(Request $request, $id)
    {
        // dd('edit');
        $event = OrganisationEvent::findOrFail($id);
        $data = $request->validate([
            'event_name' => 'required|string|max:255',
            'url' => "required|string|max:255|unique:organisation_events,url,$id",
            'fundraising_goal' => 'nullable|numeric',
            'about_organisation' => 'nullable|string',
            'fundraising_goal_reason' => 'nullable|string',
        ]);
        // handle images
        if ($request->hasFile('logo_path')) {
            $data['logo_path'] = $request->file('logo_path')->store('logos');
        }
        if ($request->hasFile('hero_image_path')) {
            $data['hero_image_path'] = $request->file('hero_image_path')->store('hero_images');
        }
        $event->update($data);

        // Optional: update groups logic

        return redirect()->route('organisation_events.index')->with('success', 'Event updated!');
    }

    public function destroy($id)
    {
        $event = OrganisationEvent::findOrFail($id);
        $event->delete();
        return redirect()->route('organisation_events.index')->with('success', 'Event deleted!');
    }
}