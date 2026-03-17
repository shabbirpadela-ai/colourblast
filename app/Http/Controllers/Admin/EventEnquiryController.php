<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EventEnquiry;

class EventEnquiryController extends Controller
{
    
    public function __construct()
    {
    
    }
    
    public function index()
    {
        $event = EventEnquiry::all();
        return view('admin/contact/event-enquiry', compact('event'));
    }

}
