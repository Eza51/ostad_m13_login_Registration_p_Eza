<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
  public function registerPage(){
    return view ('register');
  }
  public function loginPage(){
    return view ('login');
  }
   public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect('/login-page')->with('success', 'Registration successful! Please login.');
    }
    
    public function login(Request $request){
    $request->validate([
        "email"=> "required|email",
        "password" => "required"
    ]);

    $user = User::where("email", $request->email)->first();

    if(!$user || !Hash::check($request->password, $user->password)){
        return back()->withErrors(["email"=>"Invalid credentials"])->withInput();
    }

    return redirect("/dashboard")
        ->withCookie(cookie("user_id", $user->id, 60))
        ->withCookie(cookie("user_name", $user->name, 60));
}
public function logout(Request $request){
    return redirect('/login-page')
        ->withCookie(cookie()->forget('user_id'))   // delete user_id cookie
        ->withCookie(cookie()->forget('user_name')) // delete user_name cookie
        ->with('success', 'Logged out successfully.');
}


    
}
