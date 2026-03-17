<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\School;
use App\Models\Parents;
use App\Models\Child;
use App\Models\User;
use App\Models\OrganisationEvent;
use App\Models\Donation;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Validator;


class ParentsController extends Controller
{
    public function __construct()
    {
   
    }
    
    public function parentChildRegistration(Request $request)
    {
        // dd($request);
        $validator = Validator::make($request->all(), [
            'first_name' => 'required',
            'last_name' => 'required',
            'phone' => 'required',
            'email' => 'required|email|unique:parents,email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput(); // keeps old input
        }

        $user = new User();
        $user->name = $request->input('first_name').' '.$request->input('last_name');
        $user->email = $request->input('email');
        $user->password = Hash::make($request->password);
        $user->role = 'parent';
        if($user->save()){

            $Parent = new Parents();
            $Parent->first_name = $request->input('first_name');
            $Parent->last_name = $request->input('last_name');
            $Parent->phone = $request->input('phone');
            $Parent->email = $request->input('email'); 
            $Parent->password = $request->password;
            $Parent->school_id = base64_decode($request->school_id);
            $Parent->user_id = $user->id;
            $Parent->registration_organiser = $request->input('registration_organiser') ?? null;
            $Parent->hide_profile = $request->input('hide_profile') ?? null;
            $Parent->type = $request->input('type') ?? null;
            if($request->has('type') && $request->type == 'fundraiser'){
                $Parent->status = 'paid';
            }
            // dd($Parent);

            if($Parent->save()){
                // dd($request->total_child)  ;
                for($i = 1; $i <= $request->total_child; $i++) {
                    if($request->input('first_name_'.$i) != '' && $request->input('last_name_'.$i) != '' && $request->input('fundraising_goal_'.$i) != '') {
                        
                        $child = new Child();
                        $child->first_name = $request->input('first_name_'.$i);
                        $child->last_name = $request->input('last_name_'.$i);
                        $child->class_1 = $request->input('option_class_1_'.$i);
                        $child->class_2 = $request->input('option_class_2_'.$i);
                        $child->class_3 = $request->input('option_class_3_'.$i);
                        $child->class_4 = $request->input('option_class_4_'.$i);
                        $child->fundraising_goal = $request->input('fundraising_goal_'.$i);
                        $child->nickname_option = $request->input('option_'.$i);
                        $child->nickname = $request->input('nickname_'.$i);
                        $child->avatar_option = $request->input('avatarOption_'.$i);
                        $child->avatar = $request->input('avatar_image_'.$i);
                        $child->tshirt_size = $request->input('tshirt_size_'.$i) ?? null;
                        $child->tshirt_qty = $request->input('tshirt_size_'.$i) ? "1" : null;
                        $child->tshirt_price = $request->input('tshirt_size_'.$i) ? "10" : null;
                        $child->hat_size = $request->input('hat_size_'.$i) ?? null;
                        $child->hat_qty = $request->input('hat_size_'.$i) ? "1" : null;
                        $child->hat_price = $request->input('hat_size_'.$i) ? "10" : null;
                        $child->school_id = base64_decode($request->school_id);
                        $child->parent_id = $Parent->id;
                        if($request->has('type') && $request->type == 'fundraiser'){
                            $child->offline_registration = 1;
                        } 
                        if($request->has('type') && $request->type == 'sponsor')
                        {
                            $child->sponsor_by_school = 1;
                        }

                        $child->child_profile_url = $request->input('first_name_'.$i).''.substr($request->input('last_name_'.$i), 0, 1);
                        
                        if(!$child->save()){ 
                            return redirect('/student-parent-registrations?school-id='.$request->school_id)->with('status', 'Something went wrong while saving child data.');
                        }
                    } 
                }
                $school = School::find(base64_decode($request->school_id));
                $total_amount = $request->total_count;
                // dd($total_amount, $school, $Parent);

                if($request->has('type') && $request->type == 'fundraiser'){
                    
                    return redirect('/campaign?id='.$request->school_id)->with('success', 'Congratulation! Participant has been registed successfully.');
                } 

                if($total_amount > 0){
                    return view('frontend/payment_redirect',compact('school', 'total_amount','Parent'));
                }else{
                    // dd($request); 
                    $email = $request->email;
                    $password = $request->password;
                    return view('frontend/auto-login',compact('school','email', 'password'));
                }
                
            }else{
                return redirect('/student-parent-registrations?school-id='.$request->school_id)->with('status', 'Somethng went wrong.');
            }
        }
    }
    
    public function parentDashbaord()
    {
        if(!auth()->check()){
            return redirect('/login');
        }
        if(Auth::user()->role != 'parent'){
            return redirect()->back();
        }
        
        // dd(auth()->user());
        
        $parent = Parents::where('user_id', Auth::user()->id)->first();
        $event = OrganisationEvent::where('school_id', $parent->school_id)->first();
        $school = School::find($parent->school_id);
        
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
        
        $childs = DB::table('children')
            ->leftJoin('organisation_event_groups as eg', 'children.class_1', '=', 'eg.id')
            ->leftJoin('organisation_event_groups as eg2', 'children.class_2', '=', 'eg2.id')
            ->leftJoin('organisation_event_groups as eg3', 'children.class_3', '=', 'eg3.id')
            ->leftJoin('organisation_event_groups as eg4', 'children.class_4', '=', 'eg4.id')
            ->leftJoinSub($donationsSum, 'donation_totals', function($join) {
                $join->on('children.id', '=', 'donation_totals.child_id');
            })
            ->leftJoinSub($socialsCount, 'social_count', function($join) {
                $join->on('children.id', '=', 'social_count.child_id');
            })
            ->where('parent_id', $parent->id)
            ->where('children.school_id', $parent->school_id)
            ->select(
                'children.*',
                'eg.fields as class_1_name',
                'eg2.fields as class_2_name',
                'eg3.fields as class_3_name',
                'eg4.fields as class_4_name',
                DB::raw('IFNULL(donation_totals.funds_raised, 0) as funds_raised'),
                DB::raw('IFNULL(donation_totals.donation_count, 0) as donation_count'),
                DB::raw('IFNULL(social_count.facebook_count, 0) as facebook_count'),
                DB::raw('IFNULL(social_count.email_count, 0) as email_count'),
                DB::raw('IFNULL(social_count.link_count, 0) as link_count')
            )
            ->get();
            // dd($childs);
        $first_child = $childs->first();
        $donations = Donation::where(['school_id'=> $parent->school_id, 'child_id' => $first_child->id])->limit(5)->get()->toArray();
        // dd($school->campaign_name);
        return view('parent/dashboard',compact('parent','event','school','childs','first_child','donations'));
    }
    

// public function parentDashboardMore(Request $request)
// {
//     if(!auth()->check() || Auth::user()->role != 'parent'){
//         return redirect('/login');
//     }

//     $parent = Parents::where('user_id', Auth::user()->id)->first();
//     $school = School::find($parent->school_id);
//     $event = OrganisationEvent::where('school_id', $parent->school_id)->first();

//     $childs = Child::where('parent_id', $parent->id)
//                   ->where('school_id', $parent->school_id)
//                   ->get();

//     $first_child = $childs->first();
//     $donations = Donation::where('school_id', $school->id)->limit(5)->get()->toArray();

//     // ============================
//     // Leaderboards data
//     // ============================

//     // Class / Group Leaderboard (top 5 classes/groups)
//     $class_donations = \DB::table('donations')
//         ->leftJoin('children', 'children.id', '=', 'donations.child_id')
//         ->leftJoin('organisation_event_groups', 'children.class_1', '=', 'organisation_event_groups.id')
//         ->select(
//             'children.id',
//             'organisation_event_groups.fields as class_name',
//             'children.first_name',
//             'children.last_name',
//             \DB::raw('COALESCE(SUM(donations.selected_amount), 0) as total_amount')
//         )
//         ->where('children.school_id', $school->id)
//         ->groupBy('children.id', 'children.first_name', 'children.last_name', 'organisation_event_groups.fields')
//         ->orderByDesc('total_amount')
//         ->limit(5)
//         ->get()
//         ->toArray();

//     // Individual Fundraiser Leaderboard (top 5 children)
//     $fundraiser_donations = \DB::table('donations')
//         ->leftJoin('children', 'children.id', '=', 'donations.child_id')
//         ->leftJoin('organisation_event_groups', 'children.class_1', '=', 'organisation_event_groups.id')
//         ->select(
//             'children.id',
//             'children.first_name',
//             'children.last_name',
//             'organisation_event_groups.fields as class_name',
//             \DB::raw('COALESCE(SUM(donations.selected_amount), 0) as total_amount')
//         )
//         ->where('children.school_id', $school->id)
//         ->groupBy('children.id', 'children.first_name', 'children.last_name', 'organisation_event_groups.fields')
//         ->orderByDesc('total_amount')
//         ->limit(5)
//         ->get()
//         ->toArray();

//     // School total donation (optional, if needed in parent view)
//     $school_donation = \DB::table('donations')
//         ->leftJoin('schools', 'schools.id', '=', 'donations.school_id')
//         ->where('schools.id', $school->id)
//         ->select(
//             'school_id',
//             \DB::raw('SUM(selected_amount) as funds_raised')
//         )
//         ->groupBy('school_id')
//         ->first();

//     return view('parent.dashboard_more', compact(
//         'parent','school','event','childs','first_child','donations',
//         'class_donations','fundraiser_donations','school_donation'
//     ));
// }

public function parentDashboardMore(Request $request)
{
    if(!auth()->check() || Auth::user()->role != 'parent'){
        return redirect('/login');
    }

    $parent = Parents::where('user_id', Auth::user()->id)->first();
    $school = School::find($parent->school_id);
    $event = OrganisationEvent::where('school_id', $parent->school_id)->first();

    // Same donations + socials subqueries as parentDashboard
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

    $childs = DB::table('children')
        ->leftJoin('organisation_event_groups as eg', 'children.class_1', '=', 'eg.id')
        ->leftJoin('organisation_event_groups as eg2', 'children.class_2', '=', 'eg2.id')
        ->leftJoin('organisation_event_groups as eg3', 'children.class_3', '=', 'eg3.id')
        ->leftJoin('organisation_event_groups as eg4', 'children.class_4', '=', 'eg4.id')
        ->leftJoinSub($donationsSum, 'donation_totals', function($join) {
            $join->on('children.id', '=', 'donation_totals.child_id');
        })
        ->leftJoinSub($socialsCount, 'social_count', function($join) {
            $join->on('children.id', '=', 'social_count.child_id');
        })
        ->where('parent_id', $parent->id)
        ->where('children.school_id', $parent->school_id)
        ->select(
            'children.*',
            'eg.fields as class_1_name',
            'eg2.fields as class_2_name',
            'eg3.fields as class_3_name',
            'eg4.fields as class_4_name',
            DB::raw('IFNULL(donation_totals.funds_raised, 0) as funds_raised'),
            DB::raw('IFNULL(donation_totals.donation_count, 0) as donation_count'),
            DB::raw('IFNULL(social_count.facebook_count, 0) as facebook_count'),
            DB::raw('IFNULL(social_count.email_count, 0) as email_count'),
            DB::raw('IFNULL(social_count.link_count, 0) as link_count')
        )
        ->get();

    $first_child = $childs->first();
    $donations = Donation::where(['school_id'=> $parent->school_id, 'child_id' => $first_child->id])
                         ->limit(5)->get()->toArray();

    // Leaderboards same as before
    $class_donations = \DB::table('donations')
        ->leftJoin('children', 'children.id', '=', 'donations.child_id')
        ->leftJoin('organisation_event_groups', 'children.class_1', '=', 'organisation_event_groups.id')
        ->select(
            'children.id',
            'organisation_event_groups.fields as class_name',
            'children.first_name',
            'children.last_name',
            \DB::raw('COALESCE(SUM(donations.selected_amount), 0) as total_amount')
        )
        ->where('children.school_id', $school->id)
        ->groupBy('children.id', 'children.first_name', 'children.last_name', 'organisation_event_groups.fields')
        ->orderByDesc('total_amount')
        ->limit(5)
        ->get()
        ->toArray();

    $fundraiser_donations = \DB::table('donations')
        ->leftJoin('children', 'children.id', '=', 'donations.child_id')
        ->leftJoin('organisation_event_groups', 'children.class_1', '=', 'organisation_event_groups.id')
        ->select(
            'children.id',
            'children.first_name',
            'children.last_name',
            'organisation_event_groups.fields as class_name',
            \DB::raw('COALESCE(SUM(donations.selected_amount), 0) as total_amount')
        )
        ->where('children.school_id', $school->id)
        ->groupBy('children.id', 'children.first_name', 'children.last_name', 'organisation_event_groups.fields')
        ->orderByDesc('total_amount')
        ->limit(5)
        ->get()
        ->toArray();

    $school_donation = \DB::table('donations')
        ->leftJoin('schools', 'schools.id', '=', 'donations.school_id')
        ->where('schools.id', $school->id)
        ->select('school_id', \DB::raw('SUM(selected_amount) as funds_raised'))
        ->groupBy('school_id')
        ->first();

    return view('parent.dashboard_more', compact(
        'parent','school','event','childs','first_child','donations',
        'class_donations','fundraiser_donations','school_donation'
    ));
}



    public function profileSearch(Request $request)
    {
        if(!auth()->check()){
            return redirect('/login');
        }
        $parent = Parents::where('user_id', Auth::user()->id)->first();
        $event = OrganisationEvent::where('school_id', $parent->school_id)->first();
        $school = School::find($parent->school_id);
        $school_childs = Child::where(['school_id' => $school->id, 'parent_id' => $parent->id,'is_active' => 1])->get();  
        return view('parent/profile_search', compact('school','school_childs'));
    }


    public function parentUpdate(Request $request){

        $parent = Parents::findOrFail($request->parent_id);
        $parent->first_name = $request->input('first_name');
        $parent->last_name = $request->input('last_name');
        $parent->phone = $request->input('phone');
        if($parent->save()){
            return redirect()->route('parentDashbaord')->with('success', 'Parent detail updated Successfully.');
        }
        
        // dd($request);
    }

    public function parentFaqs()
    {
        $school = null;
        if(Auth::user()->role == "school"){
            $school = School::where('school_contact_email', Auth::user()->email)->first();
        }else if(Auth::user()->role == "parent"){
            $parent = Parents::where('email', Auth::user()->email)->first();
            if($parent){
                $school = School::findorfail($parent->school_id);
            }            
        }
        return view('parent/parent-faqs', compact('school'));
    }

    public function invoice(Request $request){
        
        if(!auth()->check()){
            return redirect('/login');
        }
        
        $parent = Parents::where('user_id', Auth::user()->id)->first();
        $childs = Child::query()
                    ->leftjoin('organisation_event_groups as eg', 'children.class_1', '=', 'eg.id')
                    ->leftjoin('organisation_event_groups as eg2', 'children.class_2', '=', 'eg2.id')
                    ->leftjoin('organisation_event_groups as eg3', 'children.class_3', '=', 'eg3.id')
                    ->leftjoin('organisation_event_groups as eg4', 'children.class_4', '=', 'eg4.id')
                    ->select('children.*','eg.fields as class_1_name','eg2.fields as class_2_name','eg3.fields as class_3_name','eg4.fields as class_4_name')
                    ->where(['parent_id' => $parent->id,'children.school_id' => $parent->school_id])->get();
        $school = School::find($parent->school_id);
        // dd($childs);
        return view('parent/invoice', compact('parent', 'childs','school'));
    }

    public function downloadPDF(Request $request)
    {
        if(!auth()->check()){
            return redirect('/login');
        }
        $parent = Parents::where('user_id', Auth::user()->id)->first();
        $childs = Child::query()
                    ->leftjoin('organisation_event_groups as eg', 'children.class_1', '=', 'eg.id')
                    ->leftjoin('organisation_event_groups as eg2', 'children.class_2', '=', 'eg2.id')
                    ->leftjoin('organisation_event_groups as eg3', 'children.class_3', '=', 'eg3.id')
                    ->leftjoin('organisation_event_groups as eg4', 'children.class_4', '=', 'eg4.id')
                    ->select('children.*','eg.fields as class_1_name','eg2.fields as class_2_name','eg3.fields as class_3_name','eg4.fields as class_4_name')
                    ->where(['parent_id' => $parent->id,'children.school_id' => $parent->school_id])->get();
        $school = School::find($parent->school_id); 
        $pdf = Pdf::loadView('parent/pdf_template', compact('parent', 'childs','school'));

        // dd($pdf);

        // Download the PDF
        return $pdf->download('merch_invoice.pdf');
    } 

    public function print(Request $request)
    {
        if(!auth()->check()){
            return redirect('/login');
        }
        $parent = Parents::where('user_id', Auth::user()->id)->first();
        $childs = Child::query()
                    ->leftjoin('organisation_event_groups as eg', 'children.class_1', '=', 'eg.id')
                    ->leftjoin('organisation_event_groups as eg2', 'children.class_2', '=', 'eg2.id')
                    ->leftjoin('organisation_event_groups as eg3', 'children.class_3', '=', 'eg3.id')
                    ->leftjoin('organisation_event_groups as eg4', 'children.class_4', '=', 'eg4.id')
                    ->select('children.*','eg.fields as class_1_name','eg2.fields as class_2_name','eg3.fields as class_3_name','eg4.fields as class_4_name')
                    ->where(['parent_id' => $parent->id,'children.school_id' => $parent->school_id])->get();
        $school = School::find($parent->school_id); 
        return view('parent/pdf_template', compact('parent', 'childs','school'));

         
    } 


    public function password_update(Request $request)
    {
        $user = auth()->user(); // get logged-in user
        $request->validate([
            'old_password' => 'required',
            'password' =>  'required|min:8|confirmed',
        ]);
        // Check old password
        if (!Hash::check($request->old_password, $user->password)) {
            return back()->withErrors(['old_password' => 'The old password is incorrect.']);
        }

        // Update to new password
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('parentDashbaord')->with('success', 'Password has been updated Successfully.');
    }
    
    public function password_verify(Request $request)
    {
        $user = auth()->user(); // get logged-in user
        $request->validate([
            'old_password' => 'required'
        ]);
        // Check old password
        if (!Hash::check($request->old_password, $user->password)) {
            return back()->withErrors(['old_password' => 'The old password is incorrect.']);
        } 

        return true;
    }

    public function email_verify(Request $request)
    {
        $request->validate([
            'email' => 'required'
        ]);
         
        $parent = Parents::where('email', $request->email)->first();
        if($parent){
            return true;
        }else{
            return false;
        }
    }

    
}
