<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OrganisationEvent;
use App\Models\School;
use App\Models\Parents;
use App\Models\Donation;
use App\Models\Sponsor;
use App\Models\Child;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class SponsorController extends Controller
{
    
    public function __construct()
    {
        // $this->middleware('auth');
    }
    
    public function index(Request $request)
    {
        $school_id = base64_decode($request->query('id')); 
        $school = School::findorfail($school_id);
        $event = OrganisationEvent::Where('school_id',$school_id)->first();
        $sponsors = Sponsor::where('school_id', $school_id)->limit(5)->get()->toArray();
        
        
        $schoolDonations = DB::table('donations')
            ->select( 
                'school_id',
                DB::raw('SUM(selected_amount) as funds_raised'),
                DB::raw('COUNT(child_id) as donation_count'),
                DB::raw('COUNT(selected_amount > 0) as active_fundraiser')
            )
            ->groupBy('school_id') // ✅ include school_id in groupBy
            ->where('school_id', $school_id);

        
        $school_donation = DB::table('schools')
            ->leftJoinSub($schoolDonations, 'school_donation', function($join) {
                $join->on('schools.id', '=', 'school_donation.school_id');
            })
            ->where('schools.id', $school_id)
            ->select( 
                'school_id',
                DB::raw('IFNULL(school_donation.funds_raised, 0) as funds_raised'),
                DB::raw('IFNULL(school_donation.donation_count, 0) as donation_count'),
                DB::raw('IFNULL(school_donation.active_fundraiser, 0) as active_fundraiser')
            )
            ->first();
            
        $class_donations = DB::table('children')
            ->leftJoin('donations', 'children.id', '=', 'donations.child_id')
            ->leftJoin('organisation_event_groups', 'children.class_1', '=', 'organisation_event_groups.id')
            ->select(
                'children.id',
                'organisation_event_groups.fields as class_name',
                'children.first_name',
                'children.last_name',
                DB::raw('COALESCE(SUM(donations.selected_amount), 0) as total_amount')
            )
            ->where('children.school_id', $school_id)
            ->groupBy('children.id', 'children.first_name', 'children.last_name','organisation_event_groups.fields')
            ->orderByDesc('total_amount')
            ->limit(5)->get()->toArray(); 

        // dd($sponsors, $class_donations);
        return view('school.sponsor',compact('school','event','school_donation','sponsors','class_donations'));
    }

    public function sponsor_form(Request $request)
    {
        
        $validator = Validator::make($request->all(), [
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required',
            'phone' => 'required',
            'tax_terms' => 'required',
            'total_donation' => 'required|numeric|min:1'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }  

        $sponsor = new Sponsor(); 
        $sponsor->school_id = $request->input('school_id');
        $sponsor->first_name = $request->input('first_name');
        $sponsor->last_name = $request->input('last_name');
        $sponsor->email = $request->input('email');
        $sponsor->phone = $request->input('phone');
        $sponsor->business_name = $request->input('business_name');
        $sponsor->website = $request->input('website');
        $sponsor->is_anonymous = $request->input('anonymous') ? 1 : 0;
        $sponsor->sponsor_fee = $request->input('selected_amount');
        $sponsor->total_fee = $request->input('total_donation');
        $sponsor->sponsor_type = 'addfee';
        
        // dd($request, $donation);
        if ($sponsor->save()) {
            $event = OrganisationEvent::where('school_id', $sponsor->school_id)->first();
            $total_amount = $sponsor->total_fee;
            $sponsor_id = $sponsor->id;
            $school = School::findOrFail($sponsor->school_id);
            return view('school/payment_redirect',compact('event', 'total_amount','sponsor_id','school'));
        } else {
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }        
         
  
    }

}
