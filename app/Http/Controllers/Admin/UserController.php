<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Validator;



class UserController extends Controller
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
        
        $users = User::latest()->paginate(10);
        return view('admin.users.index', compact('users'))->with('i', (request()->input('page', 1) - 1) * 5); 
    }
    
    public function create()
    {
    
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required', 
            'last_name' => 'required',
            'email' => 'required|email|unique:users,email',
            'role' => 'required',
            'password' => 'required',

        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput(); // keeps old input
        }
        
        $user = new User();
        $user->name = $request->first_name.' '.$request->last_name;
        $user->email = $request->email;
        $user->role = $request->role;
        $user->password = bcrypt('password');  

        if($user->save()){
            return redirect('admin/users/list')->with('success', 'User created successfully.');
        } else {
            return redirect()->back()->with('error', 'Failed to create user. Please try again.')->withInput();
        }
    }

    public function edit($id)
    {
        $user = User::find($id);
        $name = explode(' ', $user->name);
        return view('admin.users.edit', compact('name','user'));
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required', 
            'last_name' => 'required',
            'email' => 'required',
            'role' => 'required',

        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput(); // keeps old input
        }
        
        $user = User::find($request->user_id);
        $user->name = $request->first_name.' '.$request->last_name;
        $user->email = $request->email;
        $user->role = $request->role; 

        if($user->save()){
            return redirect('admin/users/list')->with('success', 'User updated successfully.');
        } else {
            return redirect()->back()->with('error', 'Failed to create user. Please try again.')->withInput();
        }
    }

     public function delete($id)
    {
        User::destroy($id);
        return redirect('/admin/users/list')->with('success', 'User deleted Successfully.');
    }
 
}
