<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\School;
use App\Models\OrganisationEventGroup;
use App\Models\OrganisationEvent;
use App\Models\Child;   

class SchoolController extends Controller
{
    public function __construct()
    {
    
    }
    
    public function registrationAvailability(Request $request)
    {
        $schoolId = $request->query('school-id');
        $school = School::find(base64_decode($schoolId));
        // dd($school); 
        return view('frontend/registrationAvailability',compact('school'));
    } 

    public function studentParentRegistrations(Request $request)
    {
        $schoolId = $request->query('school-id');
        $school = School::find(base64_decode($schoolId)); 
        
        if($school->registration_end_date <= \Carbon\Carbon::today()->toDateString()){
            return redirect()->route('registration-time', ['school-id' => $schoolId]);
        }
        
        $classes_exist = OrganisationEventGroup::where('school_id', base64_decode($schoolId))
                ->select('set_label')
                ->distinct() 
                ->get()
                ->toArray(); 
        $classes = array();
        foreach($classes_exist as $key=>$class){ 
            $classes[$key] = OrganisationEventGroup::where(['school_id' => base64_decode($schoolId),'set_label' => $class['set_label'],'show_during_registration' => 'yes'])->get()->toArray();
        } 
        $page = 'registration';
        return view('frontend/studentParentRegistrations',compact('school','schoolId','classes','page'));
    }
    
    public function studentParentRegistrations_store(Request $request)
    {
        $schoolId = $request->query('school-id');
        $step = $request->query('step');
        $parentId = $request->query('p');
         
        // dd($request);
        return view('frontend/studentParentRegistrations',compact('schoolId','step','parentId'));
    }

    public function studentParentRegistrations_fundraiser(Request $request)
    {
        $schoolId = $request->query('school-id');
        $school = School::find(base64_decode($schoolId)); 
        $classes_exist = OrganisationEventGroup::where('school_id', base64_decode($schoolId))
                ->select('set_label')
                ->distinct() 
                ->get()
                ->toArray(); 
        $classes = array();
        foreach($classes_exist as $key=>$class){ 
            $classes[$key] = OrganisationEventGroup::where(['school_id' => base64_decode($schoolId),'set_label' => $class['set_label'],'show_during_registration' => 'yes'])->get()->toArray();
        } 
        $hidefields = 'yes';
        $page = 'fundraiser';
        return view('frontend/studentParentRegistrations',compact('school','schoolId','classes','hidefields','page'));
    }

    public function studentParentRegistrations_sponsor(Request $request)
    {
        $schoolId = $request->query('school-id');
        $school = School::find(base64_decode($schoolId)); 
        $classes_exist = OrganisationEventGroup::where('school_id', base64_decode($schoolId))
                ->select('set_label')
                ->distinct() 
                ->get()
                ->toArray(); 
        $classes = array();
        foreach($classes_exist as $key=>$class){ 
            $classes[$key] = OrganisationEventGroup::where(['school_id' => base64_decode($schoolId),'set_label' => $class['set_label'],'show_during_registration' => 'yes'])->get()->toArray();
        } 
        $hidefields = 'yes';
        $page = 'sponsor';
        return view('frontend/studentParentRegistrations',compact('school','schoolId','classes','hidefields','page'));
    }

    public function profileSearch(Request $request)
    {
        if(!auth()->check()){
            return redirect('/login');
        }
        $schoolId = base64_decode($request->query('id'));
        // dd($schoolId);
        $school = School::find($schoolId);
        $school_childs = Child::where(['school_id' => $school->id,'is_active' => 1])->get();  
        $event = OrganisationEvent::where('school_id', $school->id)->first();
        
        return view('parent/profile_search', compact('school','school_childs','event'));
    }
     
}
