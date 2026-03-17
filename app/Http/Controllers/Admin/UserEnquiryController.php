<?php

namespace App\Http\Controllers\Admin;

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
        $user = UserEnquiry::all();
        return view('admin/contact/user-enquiry', compact('user'));
    }

}
