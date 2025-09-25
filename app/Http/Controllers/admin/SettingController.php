<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class SettingController extends Controller
{
    public function showChangePasswordForm(){
        return view('admin.change-password');
    }


    public function processChangePassword(Request $request){
        $validator = Validator::make($request->all(), [
            'old_password' => 'required',
            'new_password' => 'required|min:5',
            'confirm_password' => 'required|same:new_password'
        ]);

        $admin = User::select('id', 'password')->where('id', Auth::user()->id)->first();
        if($validator->passes()){
            if(!Hash::check($request->old_password, $admin->password)){
                session()->flash('error', 'your old password does not match.');
                return response()->json([
                    'status' => false,
                    'message' => 'your old password does not match.'
                ]);
            }
            User::where('id', $admin->id)->update([
                'password' => Hash::make($request->new_password)
            ]);
            session()->flash('success', 'you have successfully change your password.');
            return response()->json([
                'status' => true,
                'message' => 'you have successfully change your password.'
            ]);
        } else {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }
    }
}
