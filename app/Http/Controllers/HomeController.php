<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SchoolForm;
use Mail;
use App\Mail\MailSender;
use App\Providers\PipedriveService;
use App\Models\School;
use Illuminate\Support\Facades\Validator;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */ 

    public function __construct()
    {
        //$this->middleware('auth'); 
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('frontend.index');
    }

    public function findmyschoolorclub()
    {
        $school = new School();
        $schools = $school->all();
        return view('frontend/register',compact('schools'));
    }

    public function donate()
    {
        $school = new School();
        $schools = $school->all();
        return view('frontend/donate', compact('schools'));
    }

    public function programs()
    {
        return view('frontend/programs');
    }
    public function about()
    {
        return view('frontend/about');
    }
    public function faq()
    {
        return view('frontend/faq');
    }
    public function productSafety()
    {
        return view('frontend/product-safety');
    }

    public function onlinePlatform()
    {
        return view('frontend/online-platform');
    }

    public function termsCondition()
    {
        return view('frontend/terms-condition');
    }

    public function privacyPolicy()
    {
        return view('frontend/privacy-policy');
    }

    public function enviroFocus()
    {
        return view('frontend/enviro-focus');
    }
    public function helpGuide()
    {
        return view('frontend/help-guide');
    }
    // public function updateDetails()
    // {
    //     return view('frontend/update-details');
    // }
    public function updateDetails()
    {
        $user = auth()->user();
    
        return view('frontend.update-details', compact('user'));
    }

    public function verify_school_email(Request $request)
    {
        $request->validate([
            'email' => 'required'
        ]);
         
        $school = School::where('school_contact_email', $request->email)->first();
        $schoolform = SchoolForm::where('email', $request->email)->first();
        if($school || $schoolform){
            return true;
        }else{
            return false;
        }
    }
    
    public function school_form(Request $request)
    {
        $pipedrive = new PipedriveService();
        
        $validator = Validator::make($request->all(), [
            'school_name' => 'required', 
            'organisation_type' => 'required',
            'no_of_participants' => 'required',
            'year_level' => 'required',
            'address' => 'required',
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|unique:school_forms,email',
            'enquiry' => 'required', 
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput(); // keeps old input
        }

        $schoolform = new SchoolForm();
        $schoolform->school_name = $request->input('school_name');
        $schoolform->organisation_type = $request->input('organisation_type');
        $schoolform->no_of_participants = $request->input('no_of_participants');
        $schoolform->year_level = $request->input('year_level');
        $schoolform->address = $request->input('address');
        $schoolform->street_address = $request->input('street_address');
        $schoolform->city = $request->input('city');
        $schoolform->state = $request->input('state');
        $schoolform->first_name = $request->input('first_name');
        $schoolform->last_name = $request->input('last_name');
        $schoolform->phone = $request->input('phone');
        $schoolform->email = $request->input('email');
        $schoolform->role = $request->input('role');
        $schoolform->enquiry = $request->input('enquiry');
        //dd($schoolform);

        if($schoolform->save()){

            $orgData = [
                "name"=> $request->input('school_name'),
                "address" => $request->input('address')
            ];
            $orgResponse = $pipedrive->createOrganization($orgData);
            $orgId = $orgResponse['data']['id'] ?? null;

            $personData = [
                'org_id' => $orgId,
                "name" => $request->input('first_name').' '.$request->input('last_name'),
                "email" => $request->input('email'),
                "phone" => $request->input('phone')
            ];
            $personResponse = $pipedrive->createPerson($personData);
            // dd($orgResponse, $personResponse);
            if($personResponse['success'] == true){ 
                return redirect('/')->with('success', 'Thanks for contacting us! We will get in touch with you shortly');
            }else{
                // return redirect('/')->with('error', 'Something went wrong. Please try again later.');
                return redirect('/')->with('success', 'Thanks for contacting us! We will get in touch with you shortly');
            }
            

        }


        
    }

    public function state($state){
 
        $schools = School::leftJoin('organisation_events', 'schools.id', '=', 'organisation_events.school_id')
                        ->Where('school_state',$state)
                           ->select('schools.id', 'school_logo', 'campaign_name','registration_end_date', 'logo_path')
                            ->get();
                     
        return view('frontend/state', compact('schools','state'));
    }

    public function dstate($state){
  
        $schools = School::Where('school_state',$state)
                           ->select('id', 'school_logo', 'campaign_name','registration_end_date')
                            ->get();
        return view('frontend/dstate', compact('schools','state'));
    }

    public function state_search(Request $request){

        $query = School::query();
        $state = $request->school_state;
        $keyword = $request->keyword;
 
        
        $schools = School::Where('campaign_name', 'LIKE', '%' . $keyword . '%')
                    ->where(function($query) use ($state) {
                        if ($state) {
                            $query->where('school_state', $state);
                        }
                    })
                    ->get(); 

        return view('frontend/state', compact('schools','state', 'keyword'));
    }

    public function dstate_search(Request $request){

        $query = School::query();
        $state = $request->school_state;
        $keyword = $request->keyword;
 
        
        $schools = School::Where('campaign_name', 'LIKE', '%' . $keyword . '%')
                    ->where(function($query) use ($state) {
                        if ($state) {
                            $query->where('school_state', $state);
                        }
                    })
                    ->get(); 

        return view('frontend/dstate', compact('schools','state', 'keyword'));
    }
}
