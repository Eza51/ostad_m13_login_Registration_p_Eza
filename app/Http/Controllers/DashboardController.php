<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
   public function dashboard(Request $request){
    // Get user name from cookie
    $name = $request->cookie('user_name');

    // Pass to the view
    return view('dashboard', compact('name'));
}

}
