<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AdminLoginController extends Controller
{
    //will acces the login page
    public function index(){
        return view('admin.login');
    }

    public function authenticate(Request $request){
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:3'
        ]);

        if($validator->passes()){
            if(Auth::attempt(['email' => $request->email, 'password' => $request->password])){

                $admin = Auth::user();

                if($admin->role == 2){
                    return redirect()->route('admin.dashboard'); 
                } else {
                    Auth::logout();
                    return redirect()->route('admin.login')->with('error', 'You are not authorize to access the admin dashboard');
                }

            } else {
                return redirect()->route('admin.login')->with('error', 'Either Email/password is incorrecct');
            }
            
        } else {
            return redirect()->route('admin.login')->withErrors($validator->errors())->withInput($request->only('email'));
        }
    }
}
