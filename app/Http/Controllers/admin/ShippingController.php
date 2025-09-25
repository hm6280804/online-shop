<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Shipping;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ShippingController extends Controller
{
    public function create(){
        $countries = Country::get();
        $shippingCharges = Shipping::select('shipping_charges.*', 'countries.name')->
                            leftJoin('countries', 'countries.id', 'shipping_charges.country_id')->get();
        return view('admin.shipping.create', ['countries' => $countries, 'shippingCharges' => $shippingCharges]);
    }


    public function store(Request $request){
        $validator = Validator::make($request->all(), [
            'country' => 'required',
            'amount' => 'required|numeric'
        ]);

        if($validator->passes()){
            //check if the shipping already exists.
            $count = Shipping::where('country_id', $request->country)->count();
            if($count > 0){
                session()->flash('error', 'Shipping already exists.');
                return response()->json([
                    'status' => true
                ]);
            }
            
            $shipping = new Shipping();
            $shipping->country_id = $request->country;
            $shipping->amount = $request->amount;
            $shipping->save();

            session()->flash('success', 'shipping Charges stored successfully');
            return response()->json([
                'status' => true,
                'message' => 'shipping Charges stored successfully.'
            ]);
        } else{
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }
    }


    public function edit($id){
        $countries = Country::get();
        $shippingCharge = Shipping::find($id);
        return view('admin.shipping.edit', ['shippingCharge' => $shippingCharge, 'countries' => $countries]);
    }


    public function update($id, Request $request){
        $validator = Validator::make($request->all(), [
            'country' => 'required',
            'amount' => 'required|numeric'
        ]);
        
        if($validator->passes()){
            $shipping = Shipping::find($id);

            if($shipping == null){
                session()->flash('error', 'Shipping not found!');
                return response()->json([
                    'status' => false,
                    'message' => 'Shipping not found!'
                ]);
            }
            $shipping->country_id = $request->country;
            $shipping->amount = $request->amount;
            $shipping->save();

            session()->flash('success', 'shipping Charges updated successfully');
            return response()->json([
                'status' => true,
                'message' => 'shipping Charges updated successfully.'
            ]);
        } else{
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }
    }


    public function destroy($id){
        $shipping = Shipping::find($id);

        if($shipping == null){
            session()->flash('error', 'Shipping not found!');
            return response()->json([
                'status' => false,
                'message' => 'Shipping not found!'
            ]);
        }

        $shipping->delete();
        session()->flash('success', 'Shipping deleted successfully.');
        return response()->json([
                'status' => true,
                'errors' => 'Shipping deleted successfully.'
        ]);
    }
}
