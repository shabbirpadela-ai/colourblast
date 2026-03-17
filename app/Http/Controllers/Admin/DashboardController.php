<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\School;
use App\Models\Child;
use App\Models\Donation;
use App\Models\Parents;
use App\Models\SchoolForm;
use App\Models\EventEnquiry;
use App\Models\GeneralEnquiry;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct()
    {
        if (!auth('admin')->check()) {
            return redirect()->route('admin.login'); // or abort(403);
        }
    }

    public function index()
    {
        $school = School::count();
        $child = Child::where('parent_id', '!=', 0)->count();
        $donations = Donation::sum('selected_amount');
        $acitve_fundraiser = Donation::where('selected_amount', '>', 0)->distinct('child_id')->count('child_id');
        $parents = Parents::count();
        $school_form = SchoolForm::count();
        $event_enquiry = EventEnquiry::count();
        $general_enquiry = GeneralEnquiry::count();

        $year = now()->year;
        $month = now()->month;

        // Get the total number of days in the current month
        $daysInMonth = now()->daysInMonth;

        $daily_registrations = collect(range(1, $daysInMonth))->map(function ($day) use ($year, $month) {
            $date = Carbon::createFromDate($year, $month, $day);

            $count = Child::whereDate('created_at', $date)
                //->where('school_id', $school_id)
                ->where('children.is_active', 1)
                ->count();

            if($count > 0){ 
                return [
                    'day' => $day,  // numeric day (1, 2, 3, ...)
                    'date' => $date->format('M d,Y'), // formatted date (e.g., "Oct 7, 2025")
                    'count' => $count,
                ];
            }
        });
        $date_wise = $daily_registrations->pluck('date')->whereNotNull()->implode("','");
        $date_wise_count = $daily_registrations->pluck('count')->whereNotNull()->implode(",");

        $school_donation = DB::table('donations')
        ->leftJoin('schools', 'schools.id', '=', 'donations.school_id') 
        ->select( 
            'school_id',
            'campaign_name',
            DB::raw('SUM(selected_amount) as funds_raised'),
            DB::raw('count(donations.school_id) as count'),

        )
        ->groupBy('school_id','campaign_name')
        ->orderBy('funds_raised', 'DESC')
        ->get();
        
        $child_registration = Child::leftjoin('parents', 'parents.id', '=', 'children.parent_id')
                            ->leftjoin('schools', 'schools.id', '=', 'children.school_id')
                            ->where('parent_id', '!=', 0)
                            ->select('children.id',
                            DB::raw("CONCAT(children.first_name, ' ', children.last_name) AS name"),
                            DB::raw("CONCAT(parents.first_name, ' ', parents.last_name) AS parent"),
                            'schools.campaign_name as school', 'children.avatar')
                            ->limit('6')->orderBy('id','desc')->get();

        $daily_school_registrations = collect(range(1, $daysInMonth))->map(function ($day) use ($year, $month) {
            $date = Carbon::createFromDate($year, $month, $day);

            $count = School::whereDate('created_at', $date)
                //->where('school_id', $school_id) 
                ->count();

            if($count > 0){ 
                return [
                    'day' => $day,  // numeric day (1, 2, 3, ...)
                    'date' => $date->format('M d,Y'), // formatted date (e.g., "Oct 7, 2025")
                    'count' => $count,
                ];
            }
        });
        $school_date_wise = $daily_school_registrations->pluck('date')->whereNotNull()->implode("','");
        $school_date_wise_count = $daily_school_registrations->pluck('count')->whereNotNull()->implode(",");
        // dd($daily_school_registrations);

        return view('admin.dashboard', compact('school', 'child', 'donations','acitve_fundraiser','parents',
        'school_form','event_enquiry','general_enquiry','date_wise','date_wise_count','school_donation',
        'child_registration','school_date_wise','school_date_wise_count'));
    }



}
