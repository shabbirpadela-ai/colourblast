<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Social;

class SocialController extends Controller
{
    public function __construct()
    {
    
    } 
    public function socialShare(Request $request)
    {
        $social = new Social();
        $social->child_id = $request->input('child_id');
        $social->type = $request->input('type'); 
        // dd($social);

        if($social->save()){ 
            return true;
        }else{
            return false;
        }
    
    }
}
