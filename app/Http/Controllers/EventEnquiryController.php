<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EventEnquiry;


class EventEnquiryController extends Controller
{
    public function __construct()
    {
    
    }
    
    public function index()
    {
        return view('frontend/event-enquiry');
    }

    public function create(Request $request){

        $this->validate($request, [
            'school_name' => 'required',
            'organisation_type' => 'required',
            'no_of_participants' => 'required',
            'year_level' => 'required',
            'address' => 'required',
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required',
            'enquiry' => 'required',
        ]); 

        $eventEnquiry = new EventEnquiry();
        $eventEnquiry->school_name = $request->input('school_name');
        $eventEnquiry->organisation_type = $request->input('organisation_type');
        $eventEnquiry->no_of_participants = $request->input('no_of_participants');
        $eventEnquiry->year_level = $request->input('year_level');
        $eventEnquiry->address = $request->input('address');
        $eventEnquiry->street = $request->input('street');
        $eventEnquiry->city = $request->input('city');
        $eventEnquiry->state = $request->input('state');
        $eventEnquiry->first_name = $request->input('first_name');
        $eventEnquiry->last_name = $request->input('last_name');
        $eventEnquiry->phone = $request->input('phone');
        $eventEnquiry->email = $request->input('email');
        $eventEnquiry->org_role = $request->input('org_role');
        $eventEnquiry->enquiry = $request->input('enquiry');

        // dd($eventEnquiry);

        if($eventEnquiry->save()){
            return redirect('/event-enquiry')->with('status', 'Your enquiry has been submitted Successfully.');
        }else{
            return redirect('/event-enquiry')->with('status', 'Somethng went wrong.');
        }
    }
}
