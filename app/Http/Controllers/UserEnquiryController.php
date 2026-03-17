<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserEnquiry;



class UserEnquiryController extends Controller
{
    public function __construct()
    {
    
    }
    
    public function index()
    {
        return view('frontend/user-enquiry');
    }

    public function create(Request $request){

        $this->validate($request, [
            'org_name' => 'required',
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required', 
            'enquiry' => 'required',
        ]); 

        $userEnquiry = new UserEnquiry();
        $userEnquiry->org_name = $request->input('org_name'); 
        $userEnquiry->first_name = $request->input('first_name');
        $userEnquiry->last_name = $request->input('last_name');
        $userEnquiry->phone = $request->input('phone');
        $userEnquiry->email = $request->input('email');
        $userEnquiry->reg_first_name = $request->input('reg_first_name');
        $userEnquiry->reg_last_name = $request->input('reg_last_name');
        $userEnquiry->enquiry = $request->input('enquiry');

        // dd($userEnquiry);

        if($userEnquiry->save()){
            return redirect('/user-enquiry')->with('status', 'Your enquiry has been submitted Successfully.');
        }else{
            return redirect('/user-enquiry')->with('status', 'Somethng went wrong.');
        }
    }
}
