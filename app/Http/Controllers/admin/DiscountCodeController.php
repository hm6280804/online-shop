<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\DiscountCoupon;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DiscountCodeController extends Controller
{
    public function index(Request $request){
        $discountCoupons = DiscountCoupon::latest();
        if(!empty($request->keyword)){
            $discountCoupons = $discountCoupons->where('name', 'like', '%'.$request->keyword.'%');
            $discountCoupons = $discountCoupons->orWhere('code', 'like', '%'.$request->keyword.'%');
        }
        $discountCoupons=$discountCoupons->paginate(10);
        return view('admin.coupon.list', compact('discountCoupons'));
    }

    public function create(){
        return view('admin.coupon.create');
    }

    public function store(Request $request){
        $validator = Validator::make($request->all(), [
            'code' => 'required',
            'type' => 'required',
            'discount_amount' => 'required|numeric',
            'status' => 'required'
        ]);

        if($validator->passes()){

            //starting date must be greater than currect date
            if(!empty($request->starts_at)){
                $now = Carbon::now();
                $startAt = Carbon::createFromFormat('Y-m-d H:i:s', $request->starts_at);

                if($startAt->lte($now) == true){
                    return response()->json([
                        'status' => false,
                        'errors' => ['starts_at' => 'Start date can not be less than currect date.']
                    ]);
                }
            }

            //expiry date must be greater than start date
            if(!empty($request->expires_at) && !empty($request->starts_at)){
                $startAt = Carbon::createFromFormat('Y-m-d H:i:s', $request->starts_at);
                $expiresAt = Carbon::createFromFormat('Y-m-d H:i:s', $request->expires_at);


                if($expiresAt->lte($startAt) == true){
                    return response()->json([
                        'status' => false,
                        'errors' => ['expires_at' => 'Expiry date can not be less than start date.']
                    ]);
                }
            }

            $discount = new DiscountCoupon();
            $discount->code = $request->code;
            $discount->name = $request->name;
            $discount->description = $request->description;
            $discount->max_uses = $request->max_uses;
            $discount->max_uses_user = $request->max_uses_user;
            $discount->type = $request->type;
            $discount->discount_amount = $request->discount_amount;
            $discount->min_amount = $request->min_amount;
            $discount->status = $request->status;
            $discount->starts_at = $request->starts_at;
            $discount->expires_at = $request->expires_at;

            $discount->save(); 
            session()->flash('success', 'Discount Coupon Code added successfully.');
            return response()->json([
                'status' => true,
                'message' => 'Discount Coupon Code added successfully.'
            ]);


        } else{
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }
    }

    public function edit($id){
        $discountCoupon = DiscountCoupon::find($id);
        if($discountCoupon == null){
            session()->flash('error', 'Discount coupon not found!');
            return redirect()->route('coupons.index');
        }

        return view('admin.coupon.edit', ['discountCoupon' => $discountCoupon]);
    }

    public function update($id, Request $request){
        $discount = DiscountCoupon::find($id);
        if($discount == null){
            session()->flash('error', 'Discount coupon not found!');
            return response()->json([
                        'status' => true,
                        'message' => 'Discount coupon not found!'
            ]);
        }

        $validator = Validator::make($request->all(), [
            'code' => 'required',
            'type' => 'required',
            'discount_amount' => 'required|numeric',
            'status' => 'required'
        ]);

        if($validator->passes()){
            //expiry date must be greater than start date
            if(!empty($request->expires_at) && !empty($request->starts_at)){
                $startAt = Carbon::createFromFormat('Y-m-d H:i:s', $request->starts_at);
                $expiresAt = Carbon::createFromFormat('Y-m-d H:i:s', $request->expires_at);


                if($expiresAt->lte($startAt) == true){
                    return response()->json([
                        'status' => false,
                        'errors' => ['expires_at' => 'Expiry date can not be less than start date.']
                    ]);
                }
            }

            $discount->code = $request->code;
            $discount->name = $request->name;
            $discount->description = $request->description;
            $discount->max_uses = $request->max_uses;
            $discount->max_uses_user = $request->max_uses_user;
            $discount->type = $request->type;
            $discount->discount_amount = $request->discount_amount;
            $discount->min_amount = $request->min_amount;
            $discount->status = $request->status;
            $discount->starts_at = $request->starts_at;
            $discount->expires_at = $request->expires_at;

            $discount->save(); 

            session()->flash('success', 'Discount Coupon Code Updated successfully.');
            return response()->json([
                'status' => true,
                'message' => 'Discount Coupon Code Updated successfully.'
            ]);


        } else{
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }
    }

    public function destroy($id){
        $coupon = DiscountCoupon::find($id);
        if($coupon == null){
            session()->flash('error', 'Discount coupon not found!');
            return response()->json([
                'status' => false,
                'message' => 'Discount coupon not found!'
            ]);
        }

        $coupon->delete();
        session()->flash('success', 'coupon Deleted Successfully.');
        return response()->json([
                'status' => true,
                'message' => 'coupon Deleted Successfully.'
            ]);
    }
}
