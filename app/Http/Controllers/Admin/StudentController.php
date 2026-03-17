<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\School;
use App\Models\Child;

class StudentController extends Controller
{
    public function __construct()
    {
        if (!auth('admin')->check()) {
            return redirect()->route('admin.login'); // or abort(403);
        }
    }
    
    public function index()
    {  
        $students = Child::where('parent_id','>',0)->latest()->paginate(10);
        return view('admin.students.index', compact('students'))->with('i', (request()->input('page', 1) - 1) * 5); 
    }
 

     
}
