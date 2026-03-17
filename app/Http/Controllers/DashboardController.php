<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OrganisationEvent;
use App\Models\School;
use App\Models\Parents;
use App\Models\Donation;
use App\Models\Sponsor;
use App\Models\Child;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class DashboardController extends Controller
{
    public function __construct()
    {
        
    }

    public function index()
    {                
        if(!auth()->check()){
            return redirect('/login');
        }
        
        $school = null;
        if(Auth::user()->role == "school"){
            $school = School::where('school_contact_email', Auth::user()->email)->first();
        }else if(Auth::user()->role == "parent"){
            $parent = Parents::where('email', Auth::user()->email)->first();
            if($parent){
                $school = School::findorfail($parent->school_id);
            }            
        }
        // dd(Auth::user()->role, $school);

        $website = OrganisationEvent::Where('school_id',$school->id)->first();

        if(!$website && Auth::user()->role == "school") {
            return redirect('/create-website-page?school-id='.base64_encode($school->id));
        }else if(Auth::user()->role == "parent"){
            return redirect('/parentDashbaord');
        }else if(Auth::user()->role == "school"){
            return redirect('/campaign?id='.base64_encode($school->id));
        }
        // return view('school.dashboard', compact('school'));
    }

    public function campaign(Request $request)
    {        
        if(!auth()->check()){
            return redirect('/login');
        }
        if(Auth::user()->role != 'school'){
            return redirect()->back();
        }
        
        $school_id = base64_decode($request->query('id')); 
        $school = School::findorfail($school_id);
        $event = OrganisationEvent::Where('school_id',$school_id)->first();
        if($event == null){
            return redirect('/create-website-page?school-id='.base64_encode($school->id));
        } 
        $donations = Donation::where('school_id', $school_id)->limit(5)->get()->toArray();
        // dd($donations);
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
            
        $sponsors = Sponsor::where('school_id', $school_id)->limit(5)->get()->toArray();
        $class_donations = DB::table('donations')
                    ->leftJoin('children', 'children.id', '=', 'donations.child_id')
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
        
        $childs_data = DB::table('donations')
            ->leftJoin('children', 'children.id', '=', 'donations.child_id')
            ->leftJoin('organisation_event_groups as eg', 'children.class_1', '=', 'eg.id')
            ->leftJoin('organisation_event_groups as eg2', 'children.class_2', '=', 'eg2.id')
            ->leftJoinSub($socialsCount, 'social_count', function($join) {
                $join->on('children.id', '=', 'social_count.child_id');
            }) 
            ->where('children.school_id', $school_id)
            ->where('children.is_active', 1)
            ->select(
                'children.*',
                'eg.fields as class_1_name',
                'eg2.fields as class_2_name',
                DB::raw('SUM(selected_amount) as funds_raised'),
                DB::raw('IFNULL(social_count.facebook_count, 0) as facebook_count'),
                DB::raw('IFNULL(social_count.email_count, 0) as email_count'),
                DB::raw('IFNULL(social_count.link_count, 0) as link_count')
            )
            ->groupBy('children.id', 'children.first_name', 'children.last_name','children.class_1', 'children.class_2',
             'children.class_3', 'children.class_4','children.fundraising_goal', 'children.nickname_option', 'children.nickname',
              'children.avatar_option', 'children.avatar', 'children.tshirt_size', 'children.tshirt_qty', 'children.tshirt_price',
               'children.hat_size', 'children.hat_qty', 'children.hat_price', 'children.child_profile_url', 'children.child_note',
                'children.incentive_amount', 'children.parent_id', 'children.school_id', 'children.is_active','children.created_at','children.updated_at',
                 'eg.fields', 'eg2.fields', 'social_count.facebook_count', 'social_count.email_count', 'social_count.link_count', 'children.offline_registration','children.sponsor_by_school')
            ->get();

        $sponsor_page = Child::where(['parent_id'=> 0, 'school_id' => $school_id])->first();
        // dd($sponsor_page);

        $child_classes = Child::leftjoin('organisation_event_groups as oeg', 'children.class_1', '=', 'oeg.id')
                        ->select('children.class_1 as class_id', 'oeg.fields as class_name')
                        ->distinct()
                        ->where('children.school_id', $school_id)
                        ->get();

        $childs = Child::where(['children.school_id' => $school_id, 'children.is_active' => 1])
                    ->leftJoin('donations', 'donations.child_id', '=', 'children.id')
                    ->select('children.*', DB::raw('SUM(donations.selected_amount) as funds_raised'))
                     ->groupBy('children.id', 'children.first_name', 'children.last_name','children.class_1', 'children.class_2',
                        'children.class_3', 'children.class_4','children.fundraising_goal', 'children.nickname_option', 'children.nickname',
                        'children.avatar_option', 'children.avatar', 'children.tshirt_size', 'children.tshirt_qty', 'children.tshirt_price',
                        'children.hat_size', 'children.hat_qty', 'children.hat_price', 'children.child_profile_url', 'children.child_note',
                        'children.incentive_amount', 'children.parent_id', 'children.school_id', 'children.is_active','children.created_at',
                        'children.updated_at','children.offline_registration','children.sponsor_by_school')
            
                    ->get();
        // dd($childs);
        $first_child = $childs->first();
        
        // dd($first_child);
        if($first_child != null){
            $first_child_donations = Donation::where(['school_id'=> $school_id, 'child_id' => $first_child->id])->limit(5)->get()->toArray();
            $first_child_donations_count = Donation::where(['school_id'=> $school_id, 'child_id' => $first_child->id])->sum('selected_amount');
        }else{
            $first_child_donations = [];
            $first_child_donations_count = 0;
        }
        
         
        $year = now()->year;
        $registration_count = collect(range(1, 12))->map(function ($month) use ($year, $school_id) {
            $count = Child::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->where('school_id', $school_id)
            ->where('children.is_active', 1)
            ->count();
            return $count;
        });

        $startOfWeek = now()->startOfWeek(); // Monday
        $endOfWeek = now()->endOfWeek();     // Sunday
        $weekly_registrations = collect(range(0, 6))->map(function ($day) use ($startOfWeek, $school_id) {
            $date = $startOfWeek->copy()->addDays($day);

            $count = Child::whereDate('created_at', $date)
                ->where('school_id', $school_id)
                ->where('children.is_active', 1)
                ->count();

            $dayName = $date->format('l'); // e.g. Monday, Tuesday, etc.

            return ['day' => $dayName, 'count' => $count];
        });
        $weekly_registrations = $weekly_registrations->toArray();

        $weekly_donations = collect(range(0, 6))->map(function ($day) use ($startOfWeek, $school_id) {
            $date = $startOfWeek->copy()->addDays($day);

            $count = Donation::whereDate('created_at', $date)
                ->where('school_id', $school_id)
                // ->where('donations.status', 'paid')
                ->sum('selected_amount');

            $dayName = $date->format('l'); // e.g. Monday, Tuesday, etc.

            return ['day' => $dayName, 'sum' => $count];
        });
        $weekly_donations = $weekly_donations->toArray();

        // dd($school_id, $weekly_donations);

        $child_count = Child::where(['school_id' => $school_id,'offline_registration' => 0])->where('parent_id', '!=',0)->count(); 

        $registration_fundraising = $child_count * $school->child_entry_fee;
        $donations_cal = Donation::where(['school_id' => $school_id, 'offline_donation' => 0])->sum('selected_amount');
        $fundraising_split = explode('/',$school->fundraising_split);
        
        if(count($fundraising_split) > 0){
            $event_fundraising = ($donations_cal/100) * $fundraising_split[0];
            $fundraising_incentives = ($donations_cal/100) * $fundraising_split[1];
            $administration = ($donations_cal/100) * $fundraising_split[2] + ($registration_fundraising * 0.05);
        }else{
            $event_fundraising = 0;
            $fundraising_incentives = 0;
            $administration = 0;
        }

        $gst_component = ($administration * 10)/100;
        $colour_blast_invoice = $school->colour_blast_invoice ?? 0; 
         
        return view('school.dashboard', compact('school','event','school_donation','donations','childs','class_donations','first_child','first_child_donations',
        'first_child_donations_count','child_classes','sponsor_page','childs_data','sponsors','registration_count','registration_fundraising',
        'donations_cal','event_fundraising','fundraising_incentives','administration', 'weekly_registrations','weekly_donations'));
    }


    public function campaign_summary_old(Request $request)
    {
        if(!auth()->check()){
            return redirect('/login');
        }
        
        $school_id = base64_decode($request->query('id')); 
        $school = School::findorfail($school_id);
        $website = OrganisationEvent::Where('school_id',$school_id)->first();
        $child_count = Child::where('school_id', $school_id)->count();

        $calculatefees = 0;
        $colourblassfee = $school->colour_blast_fee ?? 0;
        $childEntryFee = $school->child_entry_fee ?? 0;
        $differncefee = $childEntryFee - $colourblassfee;
        $allChildCount = $child_count;
        $forAllchilddiffFee = $differncefee*$allChildCount;
        if($forAllchilddiffFee >= 0){
            $calculatefees = $forAllchilddiffFee; 
        }else{
            $calculatefees = 0.00; 
        }


        $peer_to_peer_donation = DB::table('donations')
            ->select(
                'donations.child_id',
                'donations.school_id',
                DB::raw('SUM(selected_amount) as charge_amount'), 
                DB::raw('SUM(total_amount) as totalraised')
            )
            ->groupBy('donations.child_id', 'donations.school_id') // ✅ include school_id in groupBy
            ->where('donations.school_id', $school_id);

        
        $peer_to_peer_fundraising = DB::table('children')
            ->leftJoinSub($peer_to_peer_donation, 'peer_to_peer_fundraising', function($join) {
                $join->on('children.id', '=', 'peer_to_peer_fundraising.child_id');
            })
            ->where('children.school_id', $school_id)
            ->select(
                'children.id',
                'children.school_id',
                DB::raw('IFNULL(peer_to_peer_fundraising.charge_amount, 0) as charge_amount'), 
                DB::raw('IFNULL(peer_to_peer_fundraising.totalraised, 0) as totalraised') 
            )
            ->first();

        $peer_to_peer_fundraising_val = ($peer_to_peer_fundraising->totalraised ?? 0) - ($peer_to_peer_fundraising->charge_amount ?? 0); 
        $incentivePrize = $school->incentives;
        $incentiveOption = $school->fundraising;
        $event_fundraising = 0;
        if(($incentivePrize == 'yes') && ($incentiveOption == 'Premium Fundraising')){
            $event_fundraising =  (getTotalraiseForSchoolnotforsponsor($school_id)*70)/100 +(getTotalraiseForSchoolForSponsorforsummarypage($school_id)*95)/100 ;
        }elseif(($incentivePrize == 'yes') && ($incentiveOption == 'Standard Fundraising')){
            $event_fundraising =  (getTotalraiseForSchoolnotforsponsor($school_id)*65)/100 +(getTotalraiseForSchoolForSponsorforsummarypage($school_id)*90)/100 ;
        }elseif(($incentivePrize == 'yes') && ($incentiveOption == 'Event Fundraising')){
            $event_fundraising =  (getTotalraiseForSchoolnotforsponsor($school_id)*95)/100 +(getTotalraiseForSchoolForSponsorforsummarypage($school_id)*95)/100 ;
        }elseif(($incentivePrize == 'no') && ($incentiveOption == 'Event Fundraising')){
            $event_fundraising =  (getTotalraiseForSchoolnotforsponsor($school_id)*85)/100 +(getTotalraiseForSchoolForSponsorforsummarypage($school_id)*85)/100 ;
        }elseif(($incentivePrize == 'no') && ($incentiveOption == 'Standard Fundraising')){
            $event_fundraising =  (getTotalraiseForSchoolnotforsponsor($school_id)*90)/100 +(getTotalraiseForSchoolForSponsorforsummarypage($school_id)*90)/100 ;
        }elseif(($incentivePrize == 'no') && ($incentiveOption == 'Premium Fundraising')){
            $event_fundraising =  (getTotalraiseForSchoolnotforsponsor($school_id)*95)/100 +(getTotalraiseForSchoolForSponsorforsummarypage($school_id)*95)/100 ;
        }  
        // dd($event_fundraising);
        $incentivefund = 0;
        $administartorfund = 0; 
        if(($incentivePrize == 'yes') && ($incentiveOption == 'Premium Fundraising')){
            $incentivefund =  (getTotalraiseForSchoolnotforsponsor($school_id)*25)/100 +(getTotalraiseForSchoolForSponsorforsummarypage($school_id)*0)/100 ;
            $administartorfund =  (getTotalraiseForSchoolnotforsponsor($school_id)*5)/100 +(getTotalraiseForSchoolForSponsorforsummarypage($school_id)*5)/100 ;
        }elseif(($incentivePrize == 'yes') && ($incentiveOption == 'Standard Fundraising')){
            $incentivefund =  (getTotalraiseForSchoolnotforsponsor($school_id)*25)/100 +(getTotalraiseForSchoolForSponsorforsummarypage($school_id)*0)/100 ;
            $administartorfund =  (getTotalraiseForSchoolnotforsponsor($school_id)*10)/100 +(getTotalraiseForSchoolForSponsorforsummarypage($school_id)*10)/100 ;
        }elseif(($incentivePrize == 'yes') && ($incentiveOption == 'Event Fundraising')){
            $incentivefund =  (getTotalraiseForSchoolnotforsponsor($school_id)*0)/100 +(getTotalraiseForSchoolForSponsorforsummarypage($school_id)*0)/100 ;
            $administartorfund =  (getTotalraiseForSchoolnotforsponsor($school_id)*5)/100 +(getTotalraiseForSchoolForSponsorforsummarypage($school_id)*5)/100 ;
        }elseif(($incentivePrize == 'no') && ($incentiveOption == 'Event Fundraising')){
            $incentivefund =  (getTotalraiseForSchoolnotforsponsor($school_id)*0)/100 +(getTotalraiseForSchoolForSponsorforsummarypage($school_id)*0)/100 ;
            $administartorfund =  (getTotalraiseForSchoolnotforsponsor($school_id)*15)/100 +(getTotalraiseForSchoolForSponsorforsummarypage($school_id)*15)/100 ;
        }elseif(($incentivePrize == 'no') && ($incentiveOption == 'Standard Fundraising')){
            $incentivefund =  (getTotalraiseForSchoolnotforsponsor($school_id)*0)/100 +(getTotalraiseForSchoolForSponsorforsummarypage($school_id)*0)/100 ;
            $administartorfund =  (getTotalraiseForSchoolnotforsponsor($school_id)*10)/100 +(getTotalraiseForSchoolForSponsorforsummarypage($school_id)*10)/100 ;
        }elseif(($incentivePrize == 'no') && ($incentiveOption == 'Premium Fundraising')){
            $incentivefund =  (getTotalraiseForSchoolnotforsponsor($school_id)*0)/100 +(getTotalraiseForSchoolForSponsorforsummarypage($school_id)*0)/100 ;
            $administartorfund =  (getTotalraiseForSchoolnotforsponsor($school_id)*5)/100 +(getTotalraiseForSchoolForSponsorforsummarypage($school_id)*5)/100 ;
        }
        $totalfee = ($calculatefees*5/100)+$administartorfund;


        // $bothCheckbox = get_post_meta($id,'bothcheckbox',true);
        // if($bothCheckbox == 1){
            $gstCompont =  ($totalfee * 10)/100 ;
            $gstComponts =  ($totalfee * 10)/100 ;
        //     $cureencys = '-$';
        // }else if($bothCheckbox == 2){
        //     $gstCompont =  ($totalfee * 10)/100 ;
        //     $cureencys = '$';
        //     $gstComponts = ($totalfee * 10)/100;
        // }

        $calculatefee = 0.00;
        $cureency = '$';
        if($school_id == 14754){
            $calculatefee = 0.00;
            $cureency = '-$';
        }else{
            if($forAllchilddiffFee <= 0){
                $calculatefee = abs($forAllchilddiffFee);
                $cureency = '-$';
            }
        }
        $registerfee_sponsor = $cureency.number_format($calculatefee,2);
        $offline_registration = $this->getTotalregisterofflineChild($school_id);
        $sponsor_etrants = $this->getTotalDeductAmount($school_id);
        $offline_donations = $this->Offlinetotalfundamount($school_id); 
        $calculateoffDonation = 0;
        if($offline_donations < 0){
            $calculateoffDonation = abs($offline_donations);
            $cureencys = '-$';
        }else{
            $calculateoffDonation = $offline_donations;
            $cureencys = '$';
        } 
        $offDonation = $cureencys.number_format($calculateoffDonation,2);
        
        $BlastInvoic = $school->colour_blast_invoice ?? 0;
        $BlastInvoice = 0;
        if(!empty($BlastInvoic)){
            $BlastInvoices = $BlastInvoic;
            if($BlastInvoic > 0){
                $BlastInvoice = abs($BlastInvoic);
                $cureencys = '$';
            }else{
                $BlastInvoice = abs($BlastInvoic);
                $cureencys = '-$';
            }
        }
        $colour_blast_invoice = $cureencys.number_format($BlastInvoice,2);
        
        dd($website);
        return view('school.campaign_summary', compact('school','website','calculatefees','peer_to_peer_fundraising_val','event_fundraising','incentivefund',
        'totalfee','gstCompont','registerfee_sponsor','offline_registration','sponsor_etrants','offDonation','colour_blast_invoice'));
    }

    public function campaign_summary(Request $request)
    {
        if(!auth()->check()){
            return redirect('/login');
        }
        
        if(Auth::user()->role != 'school'){
            return redirect()->back();
        }
        
        $school_id = base64_decode($request->query('id')); 
        $school = School::findorfail($school_id);
        $website = OrganisationEvent::Where('school_id',$school_id)->first();
        $child_count = Child::where(['school_id' => $school_id,'offline_registration' => 0])->where('parent_id', '!=',0)->count();
        $offline_child_count = Child::where(['school_id' => $school_id,'offline_registration' => 1])->count(); 
        $sponsor_child_count = Child::where(['school_id' => $school_id,'sponsor_by_school' => 1])->count(); 
        
        $registration_fundraising = $child_count * $school->child_entry_fee;
        $donations = Donation::where(['school_id' => $school_id, 'offline_donation' => 0])->sum('selected_amount');
        $offline_donations = Donation::where(['school_id' => $school_id, 'offline_donation' => 1])->sum('selected_amount');
        $fundraising_split = explode('/',$school->fundraising_split);
        
        if(count($fundraising_split) > 0){
            $event_fundraising = ($donations/100) * $fundraising_split[0];
            $fundraising_incentives = ($donations/100) * $fundraising_split[1];
            $administration = ($donations/100) * $fundraising_split[2] + ($registration_fundraising * 0.05);
        }else{
            $event_fundraising = 0;
            $fundraising_incentives = 0;
            $administration = 0;
        }

        $gst_component = ($administration * 10)/100;
        $registration_fee_sponsorship = $school->colour_blast_fee > $school->child_entry_fee ? ($child_count * ($school->colour_blast_fee - $school->child_entry_fee)) : 0;
        $offline_registration = $offline_child_count * $school->child_entry_fee;
        $sponsor_etrants =  $sponsor_child_count * $school->child_entry_fee;
        $colour_blast_invoice = $school->colour_blast_invoice ?? 0; 
        $fundraising_settlement = $donations - $fundraising_incentives - $administration - $gst_component - $colour_blast_invoice;
        
        return view('school.campaign_summary', compact('school','website', 'registration_fundraising','donations','offline_donations','event_fundraising', 'fundraising_incentives', 'administration','colour_blast_invoice','gst_component','registration_fee_sponsorship','offline_registration','fundraising_settlement','sponsor_etrants'));
    }
    
    public function organisation(Request $request)
    {
        $school_id = base64_decode($request->query('id')); 
        $school = School::findorfail($school_id);
        $event = OrganisationEvent::Where('school_id',$school_id)->first();
        // if($event == null){
        //     return redirect('/create-website-page?school-id='.base64_encode($school_id));
        // }
        $force = $request->query('force', 0);

        // If 'force' query is not set and event is null, redirect to create-website page
        if ($event == null && !$force) {
            return redirect('/create-website-page?school-id=' . base64_encode($school_id));
        }

        // If event is null and force=1 (or after normal check), create an empty event object
        if ($event == null) {
            $event = new \App\Models\OrganisationEvent();
        }
        $schoolDonations = DB::table('donations')
            ->select(
                'child_id',
                'school_id',
                DB::raw('SUM(selected_amount) as funds_raised'),
                DB::raw('COUNT(child_id) as donation_count'),
                DB::raw('COUNT(child_id) > 0 as active_fundraiser')
            )
            ->groupBy('child_id', 'school_id') // ✅ include school_id in groupBy
            ->where('school_id', $school_id);

        
        $school_donation = DB::table('donations')
        ->leftJoin('schools', 'schools.id', '=', 'donations.school_id')
        ->where('schools.id', $school_id)
        ->select( 
            'school_id',
            DB::raw('SUM(selected_amount) as funds_raised'),
        )
        ->groupBy('school_id')
        ->first();
        // dd($school_donation);
        $sponsors = Sponsor::where('school_id', $school_id)->limit(5)->orderBy('id','desc')->get()->toArray(); 
        $donations = Donation::where('school_id', $school_id)->limit(5)->orderBy('id','desc')->get()->toArray();
        // dd($sponsors); 
        $class_donations = DB::table('donations')
                    ->leftJoin('children', 'children.id', '=', 'donations.child_id')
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
        
        $school_childs = Child::where(['school_id' => $school_id, 'is_active' => 1])->get();  
        // dd($school_donation, $event);
        return view('school.organisation',compact('school','event','school_donation','sponsors','donations','class_donations','school_childs'));
    }

    public function sponsor(Request $request)
    {
        if(!auth()->check()){
            return redirect('/login');
        }
        
        $school_id = base64_decode($request->query('id')); 
        $school = School::findorfail($school_id);
        $event = OrganisationEvent::Where('school_id',$school_id)->first();
        $schoolDonations = DB::table('donations')
            ->select(
                'child_id',
                'school_id',
                DB::raw('SUM(selected_amount) as funds_raised'),
                DB::raw('COUNT(child_id) as donation_count'),
                DB::raw('COUNT(child_id) > 0 as active_fundraiser')
            )
            ->groupBy('child_id', 'school_id') // ✅ include school_id in groupBy
            ->where('school_id', $school_id);

        
        $school_donation = DB::table('schools')
            ->leftJoinSub($schoolDonations, 'school_donation', function($join) {
                $join->on('schools.id', '=', 'school_donation.school_id');
            })
            ->where('schools.id', $school_id)
            ->select(
                'child_id',
                'school_id',
                DB::raw('IFNULL(school_donation.funds_raised, 0) as funds_raised'),
                DB::raw('IFNULL(school_donation.donation_count, 0) as donation_count'),
                DB::raw('IFNULL(school_donation.active_fundraiser, 0) as active_fundraiser')
            )
            ->first();
        
          
        // dd($request);
        return view('school.sponsor',compact('school','event','school_donation'));
    }


    public function getTotalraiseForSchoolnotforsponsor($school_id, $incentivePrize, $incentiveOption)
    {
        if(!auth()->check()){
            return redirect('/login');
        }
        
        $donation = DB::table('donations')
            ->select(
                'donations.child_id',
                'donations.school_id',
                DB::raw('SUM(selected_amount) as charge_amount'), 
                DB::raw('SUM(total_amount) as totalraised')
            )
            ->groupBy('donations.child_id', 'donations.school_id')
            ->where('donations.school_id', $school_id);
        
        $fundraising = DB::table('children')
            ->leftJoinSub($donation, 'fundraising', function($join) {
                $join->on('children.id', '=', 'fundraising.child_id');
            })
            ->where('children.school_id', $school_id)
            ->where('children.first_name !=', 'Sponsors Page')
            ->select(
                'children.id',
                'children.school_id',
                DB::raw('IFNULL(fundraising.charge_amount, 0) as charge_amount'), 
                DB::raw('IFNULL(fundraising.totalraised, 0) as totalraised'), 
            )
            ->first();
        return $fundraising->totalraised - $fundraising->charge_amount;
    }

    public function getTotalraiseForSchoolForSponsorforsummarypage($school_id, $incentivePrize, $incentiveOption)
    {
        if(!auth()->check()){
            return redirect('/login');
        }
        
        $donation = DB::table('donations')
            ->select(
                'donations.child_id',
                'donations.school_id',
                DB::raw('SUM(selected_amount) as charge_amount'), 
                DB::raw('SUM(total_amount) as totalraised')
            )
            ->groupBy('donations.child_id', 'donations.school_id')
            ->where('donations.school_id', $school_id);
        
        $fundraising = DB::table('children')
            ->leftJoinSub($donation, 'fundraising', function($join) {
                $join->on('children.id', '=', 'fundraising.child_id');
            })
            ->where('children.school_id', $school_id)
            ->where('children.first_name', 'Sponsors Page')
            ->select(
                'children.id',
                'children.school_id',
                DB::raw('IFNULL(fundraising.charge_amount, 0) as charge_amount'), 
                DB::raw('IFNULL(fundraising.totalraised, 0) as totalraised'), 
            )
            ->first();
        return $fundraising->totalraised - $fundraising->charge_amount;
    }

    public function getTotalregisterofflineChild($school_id)
    {
        if(!auth()->check()){
            return redirect('/login');
        }
        $offline_registration = Sponsor::where('school_id', $school_id)->where('sponsor_type', 'offlinefee')->sum('sponsor_fee');
        return $offline_registration;
    }

    public function getTotalDeductAmount($school_id)
    {
        if(!auth()->check()){
            return redirect('/login');
        }
        
        $sponsor_etrants = Sponsor::where('school_id', $school_id)->where('sponsor_type', 'addfee')->sum('sponsor_fee');
        return $sponsor_etrants;
    }
    
    public function Offlinetotalfundamount($school_id){
        
        if(!auth()->check()){
            return redirect('/login');
        }
        
        $donation = DB::table('donations')
            ->select(
                'donations.child_id',
                'donations.school_id', 
                DB::raw('SUM(total_amount) as totalraised')
            )
            ->groupBy('donations.child_id', 'donations.school_id')
            ->where('donations.school_id', $school_id)
            ->where('donations.d_off_amount', 'yes');
        
        
        $fundraising = DB::table('children')
            ->leftJoinSub($donation, 'fundraising', function($join) {
                $join->on('children.id', '=', 'fundraising.child_id');
            })
            ->where('children.school_id', $school_id) 
            ->select(
                'children.id',
                'children.school_id',  
                DB::raw('IFNULL(fundraising.totalraised, 0) as totalraised'), 
            )
            ->first();
        return $fundraising->totalraised ?? 0;
    }

    public function getDonations(Request $request) {
        
        if(!auth()->check()){
            return redirect('/login');
        }
        
        $child_id = $request->input('child_id');
        $school_id = $request->input('school_id');
        $child_donations = Donation::where('school_id', $school_id)->where('child_id', $child_id)->limit(5)->get()->toArray();
        return response()->json(['donations' => $child_donations]);
    }

    public function ajaxProfiles(Request $request)
    {
        if(!auth()->check()){
            return redirect('/login');
        }
        
        $query = Child::query()
                    ->leftJoin('organisation_event_groups as oeg1', 'children.class_1', '=', 'oeg1.id')
                    ->leftJoin('organisation_event_groups as oeg2', 'children.class_2', '=', 'oeg2.id')
                    ->leftJoin('organisation_event_groups as oeg3', 'children.class_3', '=', 'oeg3.id')
                    ->leftJoin('organisation_event_groups as oeg4', 'children.class_4', '=', 'oeg4.id')
                    ->leftJoin('schools', 'children.school_id', '=', 'schools.id')
                    ->where('children.school_id', $request->input('school_id'))
                    ->select('children.*','schools.campaign_name','oeg1.fields as class_1_name', 'oeg2.fields as class_2_name', 'oeg3.fields as class_3_name', 'oeg4.fields as class_4_name');


        if ($search = $request->input('search.value')) {
            $query->where('first_name', 'like', "%$search%")
                ->orWhere('last_name', 'like', "%$search%");
        }

        $total = $query->count();

        $profiles = $query->skip($request->input('start'))
                        ->take($request->input('length'))
                        ->get();

        $data = [];
        foreach ($profiles as $profile) {
            $profile_name = $profile->nickname ?? $profile->child_profile_url;
            $data[] = [
                $profile_name.','.$profile->class_1_name,
                $profile->first_name ?? '',
                $profile->last_name ?? '', 
                $profile->nickname ?? '', 
                $profile->class_1_name ?? '', 
                $profile->class_2_name ?? '', 
                $profile->class_3_name ?? '', 
                $profile->class_4_name ?? '', 
                $profile->fundraising_goal > 0 ? '$'.$profile->fundraising_goal : '',
                '<a target="_blank" href="profile?'.$profile->campaign_name.'/'.$profile->child_profile_url.'"  class="btn btn-primary">Page</a>', 
                '<button class="btn btn-link">Edit</button>' // Example action button
            ];
        }

        return response()->json([
            "draw" => intval($request->input('draw')),
            "recordsTotal" => $total,
            "recordsFiltered" => $total,
            "data" => $data,
        ]);
    }

    public function ajaxReporting(Request $request)
    {
        if(!auth()->check()){
            return redirect('/login');
        }
        
        $className = $request->input('class_name');
        $individual = $request->input('individual');
        
        $where = [];
        if(!empty($className)){
            $where[] = ['children.class_1', '=', $className];
        }

        if(!empty($individual)){
            $where[] = ['children.id', '=', $individual];
        } 
        $query = Child::query()
                    ->leftJoin('organisation_event_groups as oeg1', 'children.class_1', '=', 'oeg1.id')
                    ->leftJoin('organisation_event_groups as oeg2', 'children.class_2', '=', 'oeg2.id')
                    ->leftJoin('organisation_event_groups as oeg3', 'children.class_3', '=', 'oeg3.id')
                    ->leftJoin('organisation_event_groups as oeg4', 'children.class_4', '=', 'oeg4.id') 
                    ->leftJoin('schools', 'children.school_id', '=', 'schools.id')
                    ->leftJoin('organisation_events', 'children.school_id', '=', 'organisation_events.school_id')
                    ->leftJoin('parents', 'children.parent_id', '=', 'parents.id')
                    ->leftJoin('donations', 'children.id', '=', 'donations.child_id')
                    ->select(
                    'children.id',
                    'children.first_name',
                    'children.last_name',
                    'children.school_id',
                    'children.nickname',
                    'children.child_profile_url',
                    'children.tshirt_qty',
                    'children.hat_qty',
                    'children.created_at', 
                    'organisation_events.event_name',
                    'parents.first_name as parent_fname',
                    'parents.last_name as parent_lname',
                    'parents.email as parent_email',
                    'parents.phone as parent_phone',
                    'oeg1.fields as class_1_name',
                    'oeg2.fields as class_2_name',
                    'oeg3.fields as class_3_name', 
                    'oeg4.fields as class_4_name',
                    DB::raw('SUM(donations.selected_amount) as total_raised'),
                    DB::raw('COUNT(donations.id) as total_donors'))
                    ->where('children.school_id', $request->input('school_id'))
                    ->where($where)
                    ->groupBy(
                        'children.id',
                        'children.first_name',
                        'children.last_name',
                        'children.school_id',
                        'children.nickname',
                        'children.child_profile_url',
                        'children.tshirt_qty',
                        'children.hat_qty',
                        'children.created_at',
                        'organisation_events.event_name',
                        'parents.first_name',
                        'parents.last_name',
                        'parents.email',
                        'parents.phone',
                        'oeg1.fields',
                        'oeg2.fields',
                        'oeg3.fields',
                        'oeg4.fields'
                    );


        if ($search = $request->input('search.value')) {
            $query->where('first_name', 'like', "%$search%")
                ->orWhere('last_name', 'like', "%$search%");
        }

        $total = $query->count();

        $profiles = $query->skip($request->input('start'))
                        ->take($request->input('length'))
                        ->get();

        $data = [];
        foreach ($profiles as $profile) {
            $profile_name = $profile->nickname ?? $profile->child_profile_url; 
            $data[] = [
                $profile_name.','.$profile->class_1_name,
                $profile->first_name ?? '',
                $profile->last_name ?? '', 
                $profile->nickname ?? '', 
                $profile->tshirt_qty > 0 ? 'Yes' : 'No', 
                $profile->hat_qty > 0 ? 'Yes' : 'No', 
                $profile->class_1_name ?? '', 
                $profile->class_2_name ?? '', 
                $profile->class_3_name ?? '', 
                $profile->class_4_name ?? '', 
                $profile->total_raised > 0 ? '$'.$profile->total_raised : '',
                $profile->parent_fname ?? '',  
                $profile->parent_lname ?? '',  
                $profile->parent_email ?? '',  
                $profile->parent_phone ?? '',  
                $profile->event_name ?? '',  
                $profile->created_at->format('Y-m-d H:i:s') ?? '',  
                $profile->total_donors ?? '',  
                $profile->refunded_donation ?? '',  
                $profile->business_name ?? '',  
                $profile->website ?? '',  
                $profile->donation_dates ?? '',  
                $profile->refund_date_time ?? '',  
                $profile->bank_chargeback_list ?? '',  
                $profile->bank_chargeback_amount ?? '',  
            ];
        }

        return response()->json([
            "draw" => intval($request->input('draw')),
            "recordsTotal" => $total,
            "recordsFiltered" => $total,
            "data" => $data,
        ]);
    }

    public function ajaxdonateReporting(Request $request)
    {
        if(!auth()->check()){
            return redirect('/login');
        }
        
        $className = $request->input('class_name');
        $individual = $request->input('individual');
        
        $where = [];
        if(!empty($className)){
            $where[] = ['children.class_1', '=', $className];
        }

        if(!empty($individual)){
            $where[] = ['children.id', '=', $individual];
        } 
        $query = Child::query()
                    ->leftJoin('organisation_event_groups as oeg1', 'children.class_1', '=', 'oeg1.id')
                    ->leftJoin('organisation_event_groups as oeg2', 'children.class_2', '=', 'oeg2.id')
                    ->leftJoin('organisation_event_groups as oeg3', 'children.class_3', '=', 'oeg3.id')
                    ->leftJoin('organisation_event_groups as oeg4', 'children.class_4', '=', 'oeg4.id') 
                    ->leftJoin('schools', 'children.school_id', '=', 'schools.id')
                    ->leftJoin('organisation_events', 'children.school_id', '=', 'organisation_events.school_id')
                    ->leftJoin('parents', 'children.parent_id', '=', 'parents.id')
                    ->leftJoin('donations', 'children.id', '=', 'donations.child_id')
                    ->select(
                    'children.id',
                    'children.first_name',
                    'children.last_name',
                    'children.school_id',
                    'children.nickname',
                    'children.child_profile_url',
                    'children.tshirt_qty',
                    'children.hat_qty',
                    'children.created_at', 
                    'organisation_events.event_name',
                    'parents.first_name as parent_fname',
                    'parents.last_name as parent_lname',
                    'parents.email as parent_email',
                    'parents.phone as parent_phone',
                    'oeg1.fields as class_1_name',
                    'oeg2.fields as class_2_name',
                    'oeg3.fields as class_3_name', 
                    'oeg4.fields as class_4_name',
                    DB::raw('SUM(donations.selected_amount) as total_raised'),
                    DB::raw('COUNT(donations.id) as total_donors'))
                    ->where('children.school_id', $request->input('school_id'))
                    ->where($where)
                    ->groupBy(
                        'children.id',
                        'children.first_name',
                        'children.last_name',
                        'children.school_id',
                        'children.nickname',
                        'children.child_profile_url',
                        'children.tshirt_qty',
                        'children.hat_qty',
                        'children.created_at',
                        'organisation_events.event_name',
                        'parents.first_name',
                        'parents.last_name',
                        'parents.email',
                        'parents.phone',
                        'oeg1.fields',
                        'oeg2.fields',
                        'oeg3.fields',
                        'oeg4.fields'
                    );


        if ($search = $request->input('search.value')) {
            $query->where('first_name', 'like', "%$search%")
                ->orWhere('last_name', 'like', "%$search%");
        }

        $total = $query->count();

        $profiles = $query->skip($request->input('start'))
                        ->take($request->input('length'))
                        ->get();

        $data = [];
        foreach ($profiles as $profile) {
            if($profile->total_raised > 0){
                $profile_name = $profile->nickname ?? $profile->child_profile_url; 
                $data[] = [
                    $profile_name.','.$profile->class_1_name,
                    $profile->first_name ?? '',
                    $profile->last_name ?? '', 
                    $profile->nickname ?? '', 
                    $profile->tshirt_qty > 0 ? 'Yes' : 'No', 
                    $profile->hat_qty > 0 ? 'Yes' : 'No', 
                    $profile->class_1_name ?? '', 
                    $profile->class_2_name ?? '', 
                    $profile->class_3_name ?? '', 
                    $profile->class_4_name ?? '', 
                    $profile->total_raised > 0 ? '$'.$profile->total_raised : '',
                    $profile->parent_fname ?? '',  
                    $profile->parent_lname ?? '',  
                    $profile->parent_email ?? '',  
                    $profile->parent_phone ?? '',  
                    $profile->event_name ?? '',  
                    $profile->created_at->format('Y-m-d H:i:s') ?? '',  
                    $profile->total_donors ?? '',  
                    $profile->refunded_donation ?? '',  
                    $profile->business_name ?? '',  
                    $profile->website ?? '',  
                    $profile->donation_dates ?? '',  
                    $profile->refund_date_time ?? '',  
                    $profile->bank_chargeback_list ?? '',  
                    $profile->bank_chargeback_amount ?? '',  
                ];
            }
        }

        return response()->json([
            "draw" => intval($request->input('draw')),
            "recordsTotal" => $total,
            "recordsFiltered" => $total,
            "data" => $data,
        ]);
    }

    public function ajaxclass_fundraising_reporting(Request $request)
    {
        if(!auth()->check()){
            return redirect('/login');
        }
        
        $className = $request->input('class_name');
        $individual = $request->input('individual');
        
        $where = [];
        if(!empty($className)){
            $where[] = ['oeg1.fields', '=', $className];
        }

        if(!empty($individual)){
            $where[] = ['children.first_name', 'like', '%'.$individual.'%'];
        } 
        
        $query = Child::query()
                    ->leftJoin('organisation_event_groups as oeg1', 'children.class_1', '=', 'oeg1.id')
                    ->Join('donations', 'children.id', '=', 'donations.child_id')
                    ->select(
                    'children.id',
                    DB::raw('MAX(oeg1.fields) as class_1_name'),
                    DB::raw('SUM(donations.selected_amount) as total_raised'),
                    )
                    ->where('children.school_id', $request->input('school_id'))
                    ->where($where)
                    ->groupBy(
                        'children.id' 
                    );


        if ($search = $request->input('search.value')) {
            $query->where('first_name', 'like', "%$search%")
                ->orWhere('last_name', 'like', "%$search%");
        }

        $total = $query->count();

        $profiles = $query->skip($request->input('start'))
                        ->take($request->input('length'))
                        ->get();

        $data = [];
        foreach ($profiles as $profile) {
            $profile_name = $profile->nickname ?? $profile->child_profile_url; 
            $data[] = [  
                $profile->class_1_name ?? '',  
                $profile->total_raised > 0 ? '$'.$profile->total_raised : '', 
            ];
        }

        return response()->json([
            "draw" => intval($request->input('draw')),
            "recordsTotal" => $total,
            "recordsFiltered" => $total,
            "data" => $data,
        ]);
    }

    public function ajax_get_class_child(Request $request)
    {
        if(!auth()->check()){
            return redirect('/login');
        }
        
        $school_id = $request->input('school_id');
        $class_id = $request->input('class_id');
        $childs = Child::where('school_id', $school_id)
                    ->where('class_1', $class_id) 
                    ->get();
        return response()->json(['childs' => $childs]);
    }
         
    public function leaderBoard(Request $request){

        if(!auth()->check()){
            return redirect('/login');
        }
        
        if(Auth::user()->role != 'school'){
            return redirect()->back();
        }

        
        $school_id = base64_decode($request->query('id'));
        $school = School::findorfail($school_id);
        $event = OrganisationEvent::Where('school_id',$school_id)->first();

        if($event == null){
            return redirect('/create-website-page?school-id='.base64_encode($school_id));
        }

        $class_donations = DB::table('donations')
            ->leftJoin('children', 'children.id', '=', 'donations.child_id')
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
        
        $school_donation = DB::table('donations')
        ->leftJoin('schools', 'schools.id', '=', 'donations.school_id')
        ->where('schools.id', $school_id)
        ->select( 
            'school_id',
            DB::raw('SUM(selected_amount) as funds_raised'),
        )
        ->groupBy('school_id')
        ->first();
    // dd($school_donation);
        return view('school.leaderboard', compact('school', 'class_donations','event','school_donation'));
    }
    
    public function leaderBoardClass(Request $request)
{
    if (!auth()->check()) {
        return redirect('/login');
    }

    $school_id = base64_decode($request->query('id'));
    $school = School::findorfail($school_id);
    $event = OrganisationEvent::Where('school_id', $school_id)->first();

    $class_donations = DB::table('donations')
        ->leftJoin('children', 'children.id', '=', 'donations.child_id')
        ->leftJoin('organisation_event_groups', 'children.class_1', '=', 'organisation_event_groups.id')
        ->select(
            'children.id',
            'organisation_event_groups.fields as class_name',
            'children.first_name',
            'children.last_name',
            DB::raw('COALESCE(SUM(donations.selected_amount), 0) as total_amount')
        )
        ->where('children.school_id', $school_id)
        ->groupBy('children.id', 'children.first_name', 'children.last_name', 'organisation_event_groups.fields')
        ->orderByDesc('total_amount')
        ->limit(5)
        ->get()
        ->toArray();

    $school_donation = DB::table('donations')
        ->leftJoin('schools', 'schools.id', '=', 'donations.school_id')
        ->where('schools.id', $school_id)
        ->select(
            'school_id',
            DB::raw('SUM(selected_amount) as funds_raised')
        )
        ->groupBy('school_id')
        ->first();

    return view('school.leaderboard-class', compact('school', 'class_donations', 'event', 'school_donation'));
}

public function leaderBoardFundraise(Request $request)
{
    if (!auth()->check()) {
        return redirect('/login');
    }

    $school_id = base64_decode($request->query('id'));
    $school = School::findorfail($school_id);
    $event = OrganisationEvent::Where('school_id', $school_id)->first();

    $class_donations = DB::table('donations')
        ->leftJoin('children', 'children.id', '=', 'donations.child_id')
        ->leftJoin('organisation_event_groups', 'children.class_1', '=', 'organisation_event_groups.id')
        ->select(
            'children.id',
            'organisation_event_groups.fields as class_name',
            'children.first_name',
            'children.last_name',
            DB::raw('COALESCE(SUM(donations.selected_amount), 0) as total_amount')
        )
        ->where('children.school_id', $school_id)
        ->groupBy('children.id', 'children.first_name', 'children.last_name', 'organisation_event_groups.fields')
        ->orderByDesc('total_amount')
        ->limit(5)
        ->get()
        ->toArray();

    $school_donation = DB::table('donations')
        ->leftJoin('schools', 'schools.id', '=', 'donations.school_id')
        ->where('schools.id', $school_id)
        ->select(
            'school_id',
            DB::raw('SUM(selected_amount) as funds_raised')
        )
        ->groupBy('school_id')
        ->first();

    return view('school.leaderboard-fundraise', compact('school', 'class_donations', 'event', 'school_donation'));
}



}
