<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\School;
use App\Models\User;
use App\Models\SchoolForm;
use App\Models\Child;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReportingController extends Controller
{
    public function __construct()
    {
        if (!auth('admin')->check()) {
            return redirect()->route('admin.login'); // or abort(403);
        }
    }

    public function index()
    {
        
        return view('admin.reports.index'); 
    }

    public function registration()
    {
        
        return view('admin.reports.registration'); 
    }
    
    public function donation()
    {
        
        return view('admin.reports.donation'); 
    }

    public function packing()
    {
        
        return view('admin.reports.packing'); 
    }

    public function class()
    {
        
        return view('admin.reports.class'); 
    }

    public function student()
    {
        
        return view('admin.reports.student'); 
    }

    public function sponsor()
    {
        
        return view('admin.reports.sponsor'); 
    }

    public function activefund()
    {   
        return view('admin.reports.activefund'); 
    }
    
    public function incentive()
    {   
        return view('admin.reports.incentive'); 
    }

    public function productSale()
    {   
        return view('admin.reports.product-sale'); 
    }
    public function schoolRegistration()
    {   
        return view('admin.reports.school-registration'); 
    }

    public function DIYOrder()
    {   
        return view('admin.reports.DIY-order'); 
    }   

    public function ajaxReporting(Request $request)
    {
        // $className = $request->input('class_name');
        // $individual = $request->input('individual');
        
        // $where = [];
        // if(!empty($className)){
        //     $where[] = ['children.class_1', '=', $className];
        // }

        // if(!empty($individual)){
        //     $where[] = ['children.id', '=', $individual];
        // } 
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
                    'children.incentive_amount',
                    'donations.payment_id',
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
                    //->where('children.school_id', $request->input('school_id'))
                    //->where($where)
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
                        'children.incentive_amount',
                        'donations.payment_id',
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
                '$'.$profile->incentive_amount ?? '',
                '',
                $profile->payment_id ? $profile->payment_id : ($profile->parent_fname == '' ? 'Spnonsored' : 'N/A'),  
            ];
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
        // $className = $request->input('class_name');
        // $individual = $request->input('individual');
        
        // $where = [];
        // if(!empty($className)){
        //     $where[] = ['oeg1.fields', '=', $className];
        // }

        // if(!empty($individual)){
        //     $where[] = ['children.first_name', 'like', '%'.$individual.'%'];
        // } 
        
        $query = Child::query()
                    ->leftJoin('organisation_event_groups as oeg1', 'children.class_1', '=', 'oeg1.id')
                    ->Join('donations', 'children.id', '=', 'donations.child_id')
                    ->select(
                    'children.id',
                    DB::raw('MAX(oeg1.fields) as class_1_name'),
                    DB::raw('SUM(donations.selected_amount) as total_raised'),
                    )
                    // ->where('children.school_id', $request->input('school_id'))
                    // ->where($where)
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
}