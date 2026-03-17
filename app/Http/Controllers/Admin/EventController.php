<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OrganisationEvent;

class EventController extends Controller
{
    public function __construct()
    {
        if (!auth('admin')->check()) {
            return redirect()->route('admin.login'); // or abort(403);
        }
    }
    
    public function index()
    {
        // dd(auth()->check());
        
        $events = OrganisationEvent::latest()->paginate(10);
        return view('admin.events.index', compact('events'))->with('i', (request()->input('page', 1) - 1) * 5); 
    } 

    public function delete($id)
    {
        School::destroy($id);
        return redirect('/admin/school/list')->with('success', 'School deleted Successfully.');
    }
}
