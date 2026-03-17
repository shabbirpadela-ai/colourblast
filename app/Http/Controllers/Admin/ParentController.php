<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\School;
use App\Models\Parents;

class ParentController extends Controller
{
    public function __construct()
    {
        if (!auth('admin')->check()) {
            return redirect()->route('admin.login'); // or abort(403);
        }
    }
    
    public function index()
    {  
        $parents = Parents::latest()->paginate(10);
        return view('admin.parents.index', compact('parents'))->with('i', (request()->input('page', 1) - 1) * 5); 
    }
 

     
}
