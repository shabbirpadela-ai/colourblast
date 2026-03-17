<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GeneralEnquiry;

class GeneralEnquiryController extends Controller
{
    
    public function __construct()
    {
    
    }
    
    public function index()
    {
        return view('frontend/general-enquiry');
    }

    public function create(Request $request){

        $this->validate($request, [
            'name' => 'required'
        ]); 

        $generalEnquiry = new GeneralEnquiry();
        $generalEnquiry->name = $request->input('name');
        $generalEnquiry->phone = $request->input('phone');
        $generalEnquiry->email = $request->input('email'); 
        $generalEnquiry->enquiry = $request->input('enquiry');
        // dd($generalEnquiry);

        if($generalEnquiry->save()){
            return redirect('/general-enquiry')->with('status', 'Your enquiry has been submitted Successfully.');
        }else{
            return redirect('/general-enquiry')->with('status', 'Somethng went wrong.');
        }
    }

}
