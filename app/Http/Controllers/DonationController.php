<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donation;
use App\Models\OrganisationEvent;
use App\Models\School;
use Illuminate\Support\Facades\Validator;

class DonationController extends Controller
{
    public function donate(Request $request)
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

        $donation = new Donation();
        $donation->child_id = $request->input('child_id');
        $donation->school_id = $request->input('school_id');
        $donation->first_name = $request->input('first_name');
        $donation->last_name = $request->input('last_name');
        $donation->email = $request->input('email');
        $donation->phone = $request->input('phone');
        $donation->is_anonymous = $request->input('anonymous') ? 1 : 0;
        $donation->selected_amount = $request->input('selected_amount');
        $donation->total_amount = $request->input('total_donation');
        
        $school = School::findorfail($request->school_id);
        
        // dd($request, $donation);
        if ($donation->save()) {
            $event = OrganisationEvent::where('school_id', $donation->school_id)->first();
            $total_amount = $donation->total_amount;
            $donation_id = $donation->id;
            return view('parent/payment_redirect',compact('event', 'total_amount', 'donation_id', 'school'));
        } else {
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }        
         
  
    }
}
