<?php

namespace App\Http\Controllers;

use App\Mail\ResetPasswordEmail;
use App\Models\Country;
use App\Models\CustomerAddress;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

use Illuminate\Support\Str;
use function Laravel\Prompts\error;

class AuthController extends Controller
{
    public function login(){
        return view('front.account.login');
    }

    public function authenticate(Request $request){
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:3'
        ]);

        if($validator->passes()){
            if(Auth::attempt(['email' => $request->email, 'password' => $request->password])){
                if(session()->has('url.intended')){
                    return redirect(session()->get('url.intended'));
                }
                return redirect()->route('account.profile');
            } else {
                // session()->flash('error', 'Either Email/Password is incorrect');
                return redirect()->route('account.login')->withInput()->with('error', 'Either Email/Password is incorrect');
            }
        } else {
            return redirect()->route('account.login')->withInput()->withErrors($validator);
        }
    }

    public function register(){
        return view('front.account.register');
    }

    public function processRegister(Request $request){
        $validator = Validator::make($request->all(), [
            'name' => 'required|min:5',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:5|confirmed',
            'password_confirmation' => 'required|min:5'
        ]);

        if($validator->passes()){
            $user = new User();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->phone = $request->phone;
            $user->password = Hash::make($request->password);
            $user->save();
            $request->session()->flash('success', 'User Registered Successfully.');
            return response()->json([
                'status' => true,
                'message' => 'User Registered Successfully.',
            ]);
        } else{
            return response()->json([
                'status' => false,
                'message' => 'validation of data failed!',
                'errors' => $validator->errors()
            ]);
        }
    }


    public function profile(){
        $countries = Country::orderBy('name', 'ASC')->get();
        $user = User::where('id', Auth::user()->id)->first();
        $address = CustomerAddress::where('user_id', Auth::user()->id)->first();
        // dd($user);
        return view('front.account.profile', ['user' => $user, 'countries' => $countries, 'address' => $address]);
    }

    public function updateProfile(Request $request){
        $userId = Auth::user()->id;
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|unique:users,email,'.$userId.',id',
            'phone' => 'required|numeric'
        ]);

        if($validator->fails()){
            session()->flash('error', 'user updation failed!');
            return response()->json([
                'status' => false,
                'message' => 'user updation failed!',
                'errors' => $validator->errors()
            ]);
        }

        $user = User::find( $userId);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->save();

        session()->flash('success', 'user updated successfully!');
        return response()->json([
            'status' => true,
            'message' => 'user updated successfully!'
        ]);
    }


    public function updateAddress(Request $request){
        $userId = Auth::user()->id;
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|min:3',
            'last_name' => 'required',
            'email' => 'required|email',
            'country' => 'required',
            'address' => 'required|min:10',
            'city' => 'required',
            'state' => 'required',
            'zip' => 'required',
            'mobile' => 'required',
        ]);

        if($validator->passes()){
            CustomerAddress::updateOrCreate(
            ['user_id' => $userId],
            [
                'user_id' => $userId,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'mobile' => $request->mobile,
                'country_id' => $request->country,
                'address' => $request->address,
                'apartment' => $request->apartment,
                'city' => $request->city,
                'state' => $request->state,
                'zip' => $request->zip,
                ]
            );
            session()->flash('success', 'User Address updated Successfully!');
            return response()->json([
                'status' => true,
                'message' => 'User Address updated Successfully!',
            ]);
        }

        // $user = User::find( $userId);
        // $user->name = $request->name;
        // $user->email = $request->email;
        // $user->phone = $request->phone;
        // $user->save();

        session()->flash('error', 'User address updation failed!');
        return response()->json([
            'status' => false,
            'message' => 'User address updation failed!',
            'errors' => $validator->errors()
        ]);
    }


    public function logout(){

        Auth::logout();

        session()->invalidate();
        session()->regenerateToken();
        session()->flash('success', 'You logged out successfully');
        return redirect()->route('account.login');
    }


    public function orders(){
        $user = Auth::user();
        $orders = Order::where('user_id', $user->id)->orderBy('created_at', 'DESC')->get();
        $data['orders'] = $orders;
        return view('front.account.orders', $data);
    }


    public function orderDetails($id){
        $data = [];
        $order = Order::where('user_id', Auth::user()->id)->where('id', $id)->first();
        $data['order'] = $order;
        $orderItems = OrderItem::where('order_id', $id)->get();
        $data['orderItems'] = $orderItems;
        $orderItemsCount = OrderItem::where('order_id', $id)->count();
        $data['orderItemsCount'] = $orderItemsCount;
        return view('front.account.order-detail', $data);
    }


    public function wishlist(){
        $wishlists = Wishlist::where('user_id', Auth::user()->id)->with('product')->get();
        return view('front.account.wishlist', ['wishlists' => $wishlists]);
    }

    public function removeFromWishlist(Request $request){
        $wishlist = Wishlist::where('user_id', Auth::user()->id)->where('id', $request->id)->first();
        // dd($wishlist);
        if($wishlist == null){
            session()->flash('error', 'Product not found in wishlist/already removed!!');
            return response()->json([
                'status' => false,
                'message' => 'Product not found in wishlist/already removed!!'
            ]);
        } else{
            $wishlist->delete();
            session()->flash('success', 'product removed from wishlist');
            return response()->json([
                'status' => true,
                'message' => 'product removed from wishlist'
            ]);
        }
    }


    public function showChangePasswordForm(){
        return view('front.account.change-password');
    }


    public function changePassword(Request $request){
        $validator = Validator::make($request->all(), [
            'old_password' => 'required',
            'new_password' => 'required|min:5',
            'confirm_password' => 'required|same:new_password'
        ]);

        if($validator->passes()){
            $user = User::select('id', 'password')->where('id', Auth::user()->id)->first();
            // dd($user);
            if(!Hash::check($request->old_password, $user->password)){
                session()->flash('error', 'you old password does not match, try again');
                return response()->json([
                    'status' => true,
                    'message' => 'you old password does not match, try again'
                ]);
            }

            User::where('id', $user->id)->update([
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

    public function forgotPassword(){
        return view('front.account.forgot-password');
    } 


    public function processForgotPassword(Request $request){
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email'
        ]);

        if($validator->fails()){
            return redirect()->route('front.forgotPassword')->withInput()->withErrors($validator);
        }

        $token = Str::random(60);
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();
        DB::table('password_reset_tokens')->insert([
            'email' => $request->email,
            'token' => $token,
            'created_at' => now()
        ]);

        //send email here
        $user = User::where('email', $request->email)->first();
        $formData = [
            'token' => $token,
            'user' => $user,
            'subject' => 'You have requested to reset your password'
        ];
        Mail::to($request->email)->send(new ResetPasswordEmail($formData));
        return redirect()->route('front.forgotPassword')->with('success', 'please check your inbox inorder to reset your password.');
    }


    public function resetPassword($token){
        $tokenExists = DB::table('password_reset_tokens')->where('token', $token)->first();
        if($tokenExists == null){
            return redirect()->route('front.forgotPassword')->with('error', 'Invalid Request');
        }
        return view('front.account.reset-password', ['token' => $token]);
    }


    public function processResetPassword(Request $request){
        $token = $request->token;
        $tokenObj = DB::table('password_reset_tokens')->where('token', $token)->first();
        if($tokenObj == null){
            return redirect()->route('front.forgotPassword')->with('error', 'Invalid Request');
        }
        
        $user = User::where('email', $tokenObj->email)->first();

        $validator = Validator::make($request->all(),[
            'new_password' => 'required|min:5',
            'confirm_password' => 'required|same:new_password'
        ]);

        if($validator->fails()){
            return redirect()->route('front.resetPassword',$token)->withErrors($validator);
        }

        User::where('id', $user->id)->update([
            'password' => Hash::make($request->new_password)
        ]);

        DB::table('password_reset_tokens')->where('email', $user->email)->delete();
        return redirect()->route('account.login')->with('success', 'you have successfully changed you password');
    }
}
