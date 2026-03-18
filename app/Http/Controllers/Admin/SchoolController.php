<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\School;
use App\Models\User;
use App\Models\SchoolForm;
use App\Models\Child;
use App\Models\OrganisationEvent;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class SchoolController extends Controller
{
    public function __construct()
    {
        if (!auth('admin')->check()) {
            return redirect()->route('admin.login'); // or abort(403);
        }
    }

    private function generateEventUrl(School $school): string
    {
        return Str::slug(($school->campaign_name ?? 'school') . '-' . $school->id);
    }

    private function defaultTemplates(): array
    {
        return [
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
    }

    private function fileFields(): array
    {
        return [
            'offline_sponsorship_form',
            'event_flyer',
            'parent_letter_temp',
            'school_poster_1_a4',
            'school_poster_1_a3',
            'school_poster_2_a4',
            'school_poster_2_a3',
            'sm_image_1',
            'sm_image_2',
            'sm_cover_photo',
            'hf_digital_certificate',
            'fundraising_certificate',
            'school_logo',
        ];
    }

    private function uploadFileIfPresent(Request $request, string $field): ?string
    {
        if (!$request->hasFile($field)) {
            return null;
        }

        $file = $request->file($field);

        // avoid overwrite: add field name in filename
        $fileName = time() . '_' . $field . '.' . $file->extension();
        $file->move(public_path('school_uploads'), $fileName);

        return url('public/school_uploads') . '/' . $fileName;
    }

    private function applyFileDefaultsOnCreate(School $school, Request $request): void
    {
        $defaults = $this->defaultTemplates();

        foreach ($this->fileFields() as $field) {
            $uploadedUrl = $this->uploadFileIfPresent($request, $field);

            if ($uploadedUrl) {
                $school->{$field} = $uploadedUrl;
                continue;
            }

            // Scenario A: if not uploaded, store default URL (only if available)
            if (!empty($defaults[$field] ?? null)) {
                $school->{$field} = $defaults[$field];
            }
            // else: leave null (e.g. school_logo has no default)
        }
    }

    private function applyFileUpdatesOnEdit(School $school, Request $request): void
    {
        // On edit: if uploaded -> replace, else keep existing DB value
        foreach ($this->fileFields() as $field) {
            $uploadedUrl = $this->uploadFileIfPresent($request, $field);
            if ($uploadedUrl) {
                $school->{$field} = $uploadedUrl;
            }
        }
    }

    public function index()
    {
        $perPage = 10;
        $schools = School::latest()->paginate($perPage);

        return view('admin.schools.index', compact('schools'))
            ->with('i', (request()->input('page', 1) - 1) * $perPage);
    }

    public function create(Request $request)
    {
        if(!$request->isMethod('post')){
            // Pass defaults so create view can show "Default: View template"
            $defaultTemplates = $this->defaultTemplates();
            return view('admin.schools.create', compact('defaultTemplates'));
        }

        $validator = Validator::make($request->all(), [
            'campaign_name' => 'required',
            'registration_start_date' => 'required',
            'registration_end_date' => 'required',
            'registration_rego_end_date' => 'required',
            'fundraising_end_date' => 'required',
            'event_date' => 'required',
            'event_type' => 'required',
            'bank_details' => 'required',
            'fundraising_event' => 'required',
            'fundraising_split_1' => 'required',
            'fundraising_split_2' => 'required',
            'fundraising_split_3' => 'required',
            'registered_for_gst' => 'required',
            'child_entry_fee' => 'required',
            'colour_blast_fee' => 'required',
            'merchandise' => 'required',
            'merch_order_end_date' => 'required',
            'incentives' => 'required',
            'incentives_end_date' => 'required',
            'fundraising' => 'required',
            'colour_blast_invoice' => 'required',
            'school_contact_name' => 'required',
            'school_contact_email' => 'required|email|unique:users,email',
            'school_contact_mobile' => 'required',
            'Leader_board' => 'required',
            'Leader_board_class_donations' => 'required',
            'school_state' => 'required',
            'sponsor_page' => 'required',
            'Fundraising_settlement_due_date' => 'required',

            // new fields (add to view + db)
            'organisation_form_link' => 'nullable|string',
            'dgr_accepting' => 'nullable|string',
            'beneficiary_name_ato_lookup' => 'nullable|string',
            'change_profile' => 'nullable|string',
            'event_name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $school = new School();
        $school->campaign_name = $request->input('campaign_name');
        $school->registration_start_date = $request->input('registration_start_date');
        $school->registration_end_date = $request->input('registration_end_date');
        $school->registration_rego_end_date = $request->input('registration_rego_end_date');
        $school->fundraising_end_date = $request->input('fundraising_end_date');
        $school->event_date = $request->input('event_date');
        $school->event_type = $request->input('event_type');
        $school->bank_details = $request->input('bank_details');
        $school->fundraising_event = $request->input('fundraising_event');
        $school->fundraising_split = $request->input('fundraising_split_1').'/'.$request->input('fundraising_split_2').'/'.$request->input('fundraising_split_3');
        $school->registered_for_gst = $request->input('registered_for_gst');
        $school->child_entry_fee = $request->input('child_entry_fee');
        $school->colour_blast_fee = $request->input('colour_blast_fee');
        $school->merchandise = $request->input('merchandise');
        $school->merch_order_end_date = $request->input('merch_order_end_date');
        $school->total_funds_raised = $request->input('total_funds_raised');
        $school->total_profiles = $request->input('total_profiles');
        $school->total_revenue_registration_and_merch = $request->input('total_revenue_registration_and_merch');
        $school->total_revenue_donations = $request->input('total_revenue_donations');
        $school->event_information = $request->input('event_information');
        $school->incentives = $request->input('incentives');
        $school->incentives_end_date = $request->input('incentives_end_date');
        $school->fundraising = $request->input('fundraising');
        $school->colour_blast_invoice = $request->input('colour_blast_invoice');
        $school->school_contact_name = $request->input('school_contact_name');
        $school->school_contact_email = $request->input('school_contact_email');
        $school->school_contact_mobile = $request->input('school_contact_mobile');
        $school->Leader_board = $request->input('Leader_board');
        $school->Leader_board_class_donations = $request->input('Leader_board_class_donations');
        $school->school_state = $request->input('school_state');
        $school->sponsor_page = $request->input('sponsor_page');
        $school->Fundraising_settlement_due_date = $request->input('Fundraising_settlement_due_date');

        // new fields
        $school->organisation_form_link = $request->input('organisation_form_link');
        $school->dgr_accepting = $request->input('dgr_accepting');
        $school->beneficiary_name_ato_lookup = $request->input('beneficiary_name_ato_lookup');
        $school->change_profile = $request->input('change_profile');

        // Scenario A defaults
        $this->applyFileDefaultsOnCreate($school, $request);

        if($school->save()){
            // Save event_name to organisation_events
            $orgEvent = new OrganisationEvent();
            $orgEvent->school_id = $school->id;
            $orgEvent->event_name = $request->input('event_name');
            $orgEvent->url = $this->generateEventUrl($school);
            $orgEvent->save();

            $user = new User();
            $user->name = $request->input('school_contact_name');
            $user->email = $request->input('school_contact_email');
            $user->password = Hash::make('12345678');
            $user->role = 'school';

            if($user->save()){
                $child = new Child();
                $child->first_name = 'Sponsor';
                $child->last_name = 'Page';
                $child->parent_id = 0;
                $child->school_id = $school->id;
                $child->is_active = 0;
                $child->child_profile_url = 'Sponsor'.$school->id;

                if($child->save()){
                    return redirect('/admin/school/list')->with('success', 'School submitted Successfully.');
                }
            }
        }
    }

    public function edit($id)
    {
        $school = School::find($id);
        $organisationEvent = OrganisationEvent::where('school_id', $id)->first();

        // Pass defaults so edit view can show "Default: View template"
        $defaultTemplates = $this->defaultTemplates();

        return view('admin.schools.edit', compact('school', 'defaultTemplates', 'organisationEvent'));
    }

    public function update(Request $request)
    {
        $school = School::findOrFail($request->id);

        $school->campaign_name = $request->input('campaign_name');
        $school->registration_start_date = $request->input('registration_start_date');
        $school->registration_end_date = $request->input('registration_end_date');
        $school->registration_rego_end_date = $request->input('registration_rego_end_date');
        $school->fundraising_end_date = $request->input('fundraising_end_date');
        $school->event_date = $request->input('event_date');
        $school->event_type = $request->input('event_type');
        $school->bank_details = $request->input('bank_details');
        $school->fundraising_event = $request->input('fundraising_event');
        $school->fundraising_split = $request->input('fundraising_split_1').'/'.$request->input('fundraising_split_2').'/'.$request->input('fundraising_split_3');
        $school->registered_for_gst = $request->input('registered_for_gst');
        $school->child_entry_fee = $request->input('child_entry_fee');
        $school->colour_blast_fee = $request->input('colour_blast_fee');
        $school->merchandise = $request->input('merchandise');
        $school->merch_order_end_date = $request->input('merch_order_end_date');
        $school->total_funds_raised = $request->input('total_funds_raised');
        $school->total_profiles = $request->input('total_profiles');
        $school->total_revenue_registration_and_merch = $request->input('total_revenue_registration_and_merch');
        $school->total_revenue_donations = $request->input('total_revenue_donations');
        $school->event_information = $request->input('event_information');
        $school->incentives = $request->input('incentives');
        $school->incentives_end_date = $request->input('incentives_end_date');
        $school->fundraising = $request->input('fundraising');
        $school->colour_blast_invoice = $request->input('colour_blast_invoice');
        $school->school_contact_name = $request->input('school_contact_name');
        $school->school_contact_email = $request->input('school_contact_email');
        $school->school_contact_mobile = $request->input('school_contact_mobile');
        $school->Leader_board = $request->input('Leader_board');
        $school->Leader_board_class_donations = $request->input('Leader_board_class_donations');
        $school->school_state = $request->input('school_state');
        $school->sponsor_page = $request->input('sponsor_page');
        $school->Fundraising_settlement_due_date = $request->input('Fundraising_settlement_due_date');

        // new fields
        $school->organisation_form_link = $request->input('organisation_form_link');
        $school->dgr_accepting = $request->input('dgr_accepting');
        $school->beneficiary_name_ato_lookup = $request->input('beneficiary_name_ato_lookup');
        $school->change_profile = $request->input('change_profile');

        // Only replace files when a new file is uploaded
        $this->applyFileUpdatesOnEdit($school, $request);

        if($school->save()){
            // Update event_name in organisation_events
            $orgEvent = OrganisationEvent::where('school_id', $school->id)->first();
            if ($orgEvent) {
                $orgEvent->event_name = $request->input('event_name') ?? '';
                $orgEvent->save();
            } else {
                $newOrgEvent = new OrganisationEvent();
                $newOrgEvent->school_id = $school->id;
                $newOrgEvent->event_name = $request->input('event_name') ?? '';
                $newOrgEvent->url = $this->generateEventUrl($school);
                $newOrgEvent->save();
            }

            $user = User::where('email', $request->pre_school_contact_email)->first();
            if ($user) {
                $user->name = $request->input('school_contact_name');
                $user->email = $request->input('school_contact_email');
                $user->save();
            }

            return redirect('/admin/school/list')->with('success', 'School updated Successfully.');
        }
    }

    public function delete($id)
    {
        School::destroy($id);
        return redirect('/admin/school/list')->with('success', 'School deleted Successfully.');
    }

    public function enquiry()
    {
        $schools = SchoolForm::all();
        return view('admin/schools/school-enquiry', compact('schools'));
    }
    
    public function ajaxSearch(Request $request)
    {
        $q = $request->q;
    
        $schools = School::where('campaign_name', 'like', "%$q%")
            ->orWhere('school_contact_email', 'like', "%$q%")
            ->orWhere('school_contact_mobile', 'like', "%$q%")
            ->get();
    
        return view('admin.schools.search_rows', compact('schools'));
    }

}