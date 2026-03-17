<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GeneralEnquiry;
use Illuminate\Support\Facades\Auth;

class GeneralEnquiryController extends Controller
{
    
    public function __construct()
    {
        if (!auth('admin')->check()) {
            return redirect()->route('admin.login'); // or abort(403);
        }
    }
    
    public function index()
    {
        $general = GeneralEnquiry::all();
        // dd(auth()->check());
        return view('admin/contact/general-enquiry', compact('general'));
    }

}
