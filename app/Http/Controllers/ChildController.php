<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\School;
use App\Models\Parents;
use App\Models\Child;
use App\Models\OrganisationEvent;
use App\Models\Donation;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ChildController extends Controller
{
    public function __construct()
    {
    
    }
    
    public function childRegistration(Request $request)
    {
        if(!auth()->check()){
            return redirect('/login');
        }
        
        // dd($request);
        return response()->json(['message' => 'Step 1 saved']);
        $this->validate($request, [
            'phone' => 'required',
            'email' => 'required|email|unique:parents,email',
            'password' => 'required|min:8|confirmed',
        ]); 

        $Parent = new Parents();
        $Parent->first_name = $request->input('first_name');
        $Parent->last_name = $request->input('last_name');
        $Parent->phone = $request->input('phone');
        $Parent->email = $request->input('email'); 
        $Parent->password = Hash::make($request->password);
        $Parent->school_id = base64_decode($request->school_id);
        // dd($Parent);

        if($Parent->save()){
            $parent_id = base64_emcode($Parent->id);
            return redirect('/student-parent-registrations?school-id='.$request->school_id.'&p='.$parent_id.'&step=2')->with('status', 'Your enquiry has been submitted Successfully.');
        }else{
            return redirect('/student-parent-registrations?school-id='.$request->school_id.'&p='.$parent_id.'&step=2')->with('status', 'Somethng went wrong.');
        }
    }
    
    public function updateChild(Request $request)
    {
        if(!auth()->check()){
            return redirect('/login');
        }
        
        // dd($request);
        $child = Child::findOrFail($request->child_id); 
        if(isset($request->fundraising_goal)){
            $child->fundraising_goal = $request->input('fundraising_goal');
        }

        if(isset($request->tshirt_size)){
            $child->tshirt_size = $request->input('tshirt_size');
        }

        if(isset($request->hat_size)){
            $child->hat_size = $request->input('hat_size');
        }
        // dd($child);

        if($child->save()){
            if(isset($request->updatefrom) && $request->updatefrom == 'school'){
                return redirect()->route('dashboard')->with('success', 'Child detail updated Successfully.');
            }else{
                return redirect()->route('parentDashbaord')->with('success', 'Child detail updated Successfully.'); 
            }
        } else{
            return redirect()->route('parentDashbaord')->with('status', 'Somethng went wrong.');
        }
    }

    // public function profile(Request $request)
    // {
    //     // $allSegments = request()->segments();
    //     $fullurl = request()->fullUrl();
    //     $segments = explode('?', $fullurl);
    //     $query = str_replace('=','', str_replace('%2F','/',$segments[1]));
    //     $query = explode('/',$query);
    //     $child_detail = Child::Where('child_profile_url',$query[1])->first();
    //     $event = OrganisationEvent::where('school_id', $child_detail->school_id)->first();
    //     $school = School::findOrFail($child_detail->school_id);
        
    //     $donationsSum = DB::table('donations')
    //         ->select('child_id', DB::raw('SUM(selected_amount) as funds_raised'), 
    //                     DB::raw('COUNT(child_id) as donation_count'))
    //         ->groupBy('child_id');

    //     $socialsCount = DB::table('socials')
    //         ->select('child_id', 
    //                 DB::raw("COUNT(CASE WHEN type = 'facebook' THEN 1 END) as facebook_count"),
    //                 DB::raw("COUNT(CASE WHEN type = 'email' THEN 1 END) as email_count"),
    //                 DB::raw("COUNT(CASE WHEN type = 'link' THEN 1 END) as link_count"))
    //         ->groupBy('child_id');
        
    //     $child = DB::table('children')
    //         ->leftJoin('organisation_event_groups as eg', 'children.class_1', '=', 'eg.id')
    //         ->leftJoin('organisation_event_groups as eg2', 'children.class_2', '=', 'eg2.id')
    //         ->leftJoinSub($donationsSum, 'donation_totals', function($join) {
    //             $join->on('children.id', '=', 'donation_totals.child_id');
    //         })
    //         ->leftJoinSub($socialsCount, 'social_count', function($join) {
    //             $join->on('children.id', '=', 'social_count.child_id');
    //         })
    //         ->where('children.id', $child_detail->id)
    //         ->select(
    //             'children.*',
    //             'eg.fields as class_1_name',
    //             'eg2.fields as class_2_name',
    //             DB::raw('IFNULL(donation_totals.funds_raised, 0) as funds_raised'),
    //             DB::raw('IFNULL(donation_totals.donation_count, 0) as donation_count'),
    //             DB::raw('IFNULL(social_count.facebook_count, 0) as facebook_count'),
    //             DB::raw('IFNULL(social_count.email_count, 0) as email_count'),
    //             DB::raw('IFNULL(social_count.link_count, 0) as link_count')
    //         )
    //         ->first();
    //     // dd($child);

    //     $donations = Donation::where('child_id',$child_detail->id)->orderBy('id', 'desc')->limit(5)->get();
    //     // dd($donations);
    //     return view('parent.profile', compact('child', 'event', 'school','donations'));
         
    // } 
    
    
    
    
    
    public function profile(Request $request)
{
    $fullurl = request()->fullUrl();
    $segments = explode('?', $fullurl);
    $query = str_replace('=','', str_replace('%2F','/',$segments[1]));
    $query = explode('/',$query);

    $child_detail = Child::Where('child_profile_url',$query[1])->first();
    $event = OrganisationEvent::where('school_id', $child_detail->school_id)->first();
    $school = School::findOrFail($child_detail->school_id);

    // Existing donations + socials logic (already in your code)
    $donationsSum = DB::table('donations')
        ->select('child_id', DB::raw('SUM(selected_amount) as funds_raised'), 
                    DB::raw('COUNT(child_id) as donation_count'))
        ->groupBy('child_id');

    $socialsCount = DB::table('socials')
        ->select('child_id', 
                DB::raw("COUNT(CASE WHEN type = 'facebook' THEN 1 END) as facebook_count"),
                DB::raw("COUNT(CASE WHEN type = 'email' THEN 1 END) as email_count"),
                DB::raw("COUNT(CASE WHEN type = 'link' THEN 1 END) as link_count"))
        ->groupBy('child_id');

    $child = DB::table('children')
        ->leftJoin('organisation_event_groups as eg', 'children.class_1', '=', 'eg.id')
        ->leftJoin('organisation_event_groups as eg2', 'children.class_2', '=', 'eg2.id')
        ->leftJoinSub($donationsSum, 'donation_totals', function($join) {
            $join->on('children.id', '=', 'donation_totals.child_id');
        })
        ->leftJoinSub($socialsCount, 'social_count', function($join) {
            $join->on('children.id', '=', 'social_count.child_id');
        })
        ->where('children.id', $child_detail->id)
        ->select(
            'children.*',
            'eg.fields as class_1_name',
            'eg2.fields as class_2_name',
            DB::raw('IFNULL(donation_totals.funds_raised, 0) as funds_raised'),
            DB::raw('IFNULL(donation_totals.donation_count, 0) as donation_count'),
            DB::raw('IFNULL(social_count.facebook_count, 0) as facebook_count'),
            DB::raw('IFNULL(social_count.email_count, 0) as email_count'),
            DB::raw('IFNULL(social_count.link_count, 0) as link_count')
        )
        ->first();

    // Existing child donations (already in your code)
    $donations = Donation::where('child_id',$child_detail->id)
        ->orderBy('id', 'desc')
        ->limit(5)
        ->get();

    // -------------------------------
    // NEW SECTION: Top Fundraiser data
    // -------------------------------
    $sponsors = \App\Models\Sponsor::where('school_id', $school->id)
        ->limit(5)
        ->get()
        ->toArray();

    // -------------------------------
    // NEW SECTION: Class Leaderboard data
    // -------------------------------
    $class_donations = DB::table('donations')
        ->leftJoin('children', 'children.id', '=', 'donations.child_id')
        ->leftJoin('organisation_event_groups', 'children.class_1', '=', 'organisation_event_groups.id')
        ->select(
            'children.id',
            'organisation_event_groups.fields as class_name',
            DB::raw('COALESCE(SUM(donations.selected_amount), 0) as total_amount')
        )
        ->where('children.school_id', $school->id)
        ->groupBy('children.id','organisation_event_groups.fields')
        ->orderByDesc('total_amount')
        ->limit(5)
        ->get()
        ->toArray();

    // Returning view with extra variables for leaderboard + fundraiser
    return view('parent.profile', compact(
        'child','event','school','donations','sponsors','class_donations'
    ));
}

    
    
    
    
    
    
    public function profileRate(Request $request)
    {
        $fullurl = request()->fullUrl();
        $segments = explode('?', $fullurl);
        $query = str_replace('=','', str_replace('%2F','/',$segments[1]));
        $query = explode('/',$query);
    
        $child_detail = Child::Where('child_profile_url',$query[1])->first();
        $event = OrganisationEvent::where('school_id', $child_detail->school_id)->first();
        $school = School::findOrFail($child_detail->school_id);
    
        $donationsSum = DB::table('donations')
            ->select('child_id', DB::raw('SUM(selected_amount) as funds_raised'),
                     DB::raw('COUNT(child_id) as donation_count'))
            ->groupBy('child_id');
    
        $socialsCount = DB::table('socials')
            ->select('child_id',
                     DB::raw("COUNT(CASE WHEN type = 'facebook' THEN 1 END) as facebook_count"),
                     DB::raw("COUNT(CASE WHEN type = 'email' THEN 1 END) as email_count"),
                     DB::raw("COUNT(CASE WHEN type = 'link' THEN 1 END) as link_count"))
            ->groupBy('child_id');
    
        $child = DB::table('children')
            ->leftJoin('organisation_event_groups as eg', 'children.class_1', '=', 'eg.id')
            ->leftJoin('organisation_event_groups as eg2', 'children.class_2', '=', 'eg2.id')
            ->leftJoinSub($donationsSum, 'donation_totals', function($join) {
                $join->on('children.id', '=', 'donation_totals.child_id');
            })
            ->leftJoinSub($socialsCount, 'social_count', function($join) {
                $join->on('children.id', '=', 'social_count.child_id');
            })
            ->where('children.id', $child_detail->id)
            ->select(
                'children.*',
                'eg.fields as class_1_name',
                'eg2.fields as class_2_name',
                DB::raw('IFNULL(donation_totals.funds_raised, 0) as funds_raised'),
                DB::raw('IFNULL(donation_totals.donation_count, 0) as donation_count'),
                DB::raw('IFNULL(social_count.facebook_count, 0) as facebook_count'),
                DB::raw('IFNULL(social_count.email_count, 0) as email_count'),
                DB::raw('IFNULL(social_count.link_count, 0) as link_count')
            )
            ->first();
    
        $donations = Donation::where('child_id',$child_detail->id)
            ->orderBy('id', 'desc')
            ->limit(5)
            ->get();
    
        return view('parent.profile_rate', compact('child', 'event', 'school','donations'));
    }
    
    public function corporate()
    {
        $school = School::first();
        $school_childs = Child::where('school_id', $school->id)->get();
    
        return view('parent.corporate', compact('school', 'school_childs'));
    }

    public function update_note(Request $request)
    {
        if(!auth()->check()){
            return redirect('/login');
        }
        
        // dd($request);
        $child = Child::findOrFail($request->child_id); 
        if(isset($request->child_note)){
            $child->child_note = $request->input('child_note');
        }

        if($child->save()){
            return true;
        }else{
            return false;
        }
    }

    public function nickname_verify(Request $request)
    {
        if(!auth()->check()){
            return redirect('/login');
        }
        
        $request->validate([
            'nickname' => 'required'
        ]);
         
        $child = Child::where('nickname', $request->nickname)->first();
        if($child){
            return true;
        }else{
            return false;
        }
    }
    
} 