<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\CustomerAddress;
use App\Models\DiscountCoupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Shipping;
use Carbon\Carbon;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Validator;

class CartController extends Controller
{
    public function addToCart(Request $request)
    {
        // Cart::add();
        $product = Product::with('product_images')->find($request->id);
        if ($product == null) {
            return response()->json([
                'status' => false,
                'message' => 'Product not found!'
            ]);
        }

        if (Cart::count() > 0) {
            $cartContent = Cart::content();
            $productAlreadyExists = false;

            foreach ($cartContent as $item) {
                if ($item->id == $product->id) {
                    $productAlreadyExists = true;
                }
            }

            if ($productAlreadyExists == false) {
                Cart::add($product->id, $product->title, 1, $product->price, ['productImage' => (!empty($product->product_images))
                    ? $product->product_images->first() : '']);
                $status = true;
                session()->flash('success', '<strong>' . $product->title . '</strong> Added to cart successfully.');
                $message = $product->title . ' Added in cart.';
            } else {
                $status = false;
                $message = $product->title . ' Already in cart.';
            }
        } else {

            Cart::add($product->id, $product->title, 1, $product->price, ['productImage' => (!empty($product->product_images))
                ? $product->product_images->first() : '']);
            $status = true;
            session()->flash('success', '<strong>' . $product->title . '</strong> Added to cart successfully.');
            $message = $product->title . ' Added in cart.';
        }

        return response()->json([
            'status' => $status,
            'message' => $message
        ]);
    }


    public function cart()
    {
        $cart = Cart::content();
        // dd($cart);
        return view('front.cart', ['cart' => $cart]);
    }

    public function updateCart(Request $request)
    {
        $rowId = $request->rowId;
        $qty = $request->qty;

        $itemInfo = Cart::get($rowId);
        $product = Product::find($itemInfo->id);
        //check qty in stock before update
        $status = '';
        $message = '';
        if ($product->track_qty == 'Yes') {
            if ($qty <= $product->qty) {
                Cart::update($rowId, $qty);
                $message = 'Cart Updated Successfully.';
                $status = true;
                session()->flash('success', $message);
            } else {
                $message = 'Requested Quantity(' . $qty . ') not availible in stock.';
                $status = false;
                session()->flash('error', $message);
            }
        } else {
            Cart::update($rowId, $qty);
            $message = 'Cart Updated Successfully.';
            $status = true;
            session()->flash('success', $message);
        }
        return response()->json([
            'status' => $status,
            'message' => $message
        ]);
    }


    public function deleteItem(Request $request)
    {
        $itemInfo = Cart::get($request->rowId);
        if ($itemInfo == null) {
            session()->flash('error', 'item not found!');
            return response()->json([
                'status' => false,
                'message' => 'item not found!'
            ]);
        }

        session()->flash('success', 'item deleted successfully.');
        Cart::remove($request->rowId);
        return response()->json([
            'status' => true,
            'message' => 'item deleted successfully'
        ]);
    }


    public function checkout()
    {
        $discount = 0;
        //if cart is empty redirect to the cart page
        if (Cart::count() == 0) {
            return redirect()->route('front.cart');
        }



        //if user is not logged in redirect to login page
        if (Auth::check() == false) {
            if(!session()->has('url.intended')){
                session(['url.intended' => url()->current()]);
            }
            return redirect()->route('account.login');
        }

        session()->forget('url.intended');

        //fetch customer address
        $customerAddress = CustomerAddress::where('user_id',Auth::user()->id)->first();
        $countries = Country::orderBy('name', 'ASC')->get();

        $subtotal = Cart::subtotal(2,'.', '');
        //apply discount here
        $discount = 0;
        if(session()->has('code')){
            $code = session()->get('code');
            if($code->type == 'percent'){
                $discount = ($code->discount_amount/100)*$subtotal;
            } else {
                $discount = $code->discount_amount;
            }
        }

        //calcualte shipping charges
        if($customerAddress != null){
            $userCountry = $customerAddress->country_id;
            $shippingInfo = Shipping::where('country_id', $userCountry)->first();
            // echo $shippingInfo->amount;

            $totalQty = 0;
            $totalShippingCharges = 0;
            $grandTotal = 0;
            foreach(Cart::content() as $item){
                $totalQty += $item->qty;
            }
            //Total shipping charge
            $totalShippingCharges = $totalQty * $shippingInfo->amount;
            $grandTotal = ($subtotal-$discount)+$totalShippingCharges;
        } else{
            $grandTotal = ($subtotal-$discount);
            $totalShippingCharges = 0;
        }
        


        return view('front.checkout', [
        'countries' => $countries,
        'customerAddress' => $customerAddress,
        'totalShippingCharges' => $totalShippingCharges,
        'discount' => $discount,
        'grandTotal' => $grandTotal
    ]);
    }


    public function processCheckout(Request $request){
        //validate the data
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

        if($validator->fails()){
            return response()->json([
                'status' => false,
                'message' => 'please fix the errors',
                'errors' => $validator->errors()
            ]);
        }

        //save user address
        $user = Auth::user();

        CustomerAddress::updateOrCreate(
            ['user_id' => $user->id],
            [
                'user_id' => $user->id,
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

        //store data in orders table
        if($request->payment_method == 'cod'){

            $discountCodeId = NULL;
            $promoCode = '';
            $shipping = 0;
            $discount =0 ;
            $subTotal = Cart::subtotal(2,'.', '');

            //apply discount here
            if(session()->has('code')){
                $code = session()->get('code');
                if($code->type == 'percent'){
                    $discount = ($code->discount_amount/100)*$subTotal;
                } else {
                    $discount = $code->discount_amount;
                }
                $discountCodeId = $code->id;
                $promoCode = $code->code;
            }

            //calculate shipping
            $shippingInfo = Shipping::where('country_id', $request->coutry)->first();
            $totalQty = 0;

            foreach(Cart::content() as $item){
                $totalQty += $item->qty;
            }

            if($shippingInfo != null){
                
                $shipping = $totalQty * $shippingInfo->amount;
                $grandTotal = ($subTotal - $discount) + $shipping;

                 
            } else{

                $shippingInfo = Shipping::where('country_id', 'rest_of_world')->first();
                $shipping = $totalQty * $shippingInfo->amount;
                $grandTotal = ($subTotal - $discount) + $shipping;
            }

            $order = new Order();
            $order->subtotal = $subTotal;
            $order->discount = $discount;
            $order->shipping = $shipping;
            $order->payment_status = 'not paid';
            $order->status = 'pending';

            $order->discount = $discount;
            $order->coupon_code_id = $discountCodeId;
            $order->coupon_code = $promoCode;
            $order->grand_total = $grandTotal;

            $order->user_id = $user->id;
            $order->first_name = $request->first_name;
            $order->last_name = $request->last_name;
            $order->email = $request->email;
            $order->mobile = $request->mobile;
            $order->address = $request->address;
            $order->apartment = $request->apartment;
            $order->state = $request->state;
            $order->city = $request->city;
            $order->zip = $request->zip;
            $order->country_id = $request->country;
            $order->notes = $request->order_notes;

            $order->save();

            //store order items in order_items table

            foreach(Cart::content() as $item){
                $orderItem = new OrderItem();
                $orderItem->order_id = $order->id;
                $orderItem->product_id = $item->id;
                $orderItem->name = $item->name;
                $orderItem->qty = $item->qty;
                $orderItem->price = $item->price;
                $orderItem->total = $item->price * $item->qty;
                $orderItem->save();

                //update product stock
                $productData = Product::find($item->id);
                if($productData->track_qty == 'Yes'){
                    $currentQty = $productData->qty;
                    $updatedQty = $currentQty-$item->qty;
                    $productData->qty = $updatedQty;
                    $productData->save();
                }
            }

            //send email when order is placed
            orderEmail($order->id, 'customer');

            session()->flash('success', 'You have Placed your order Successfully.');
            Cart::destroy();
            session()->forget('code');
            return response()->json([
                'status' => 'message',
                'orderId' => $order->id,
                'message' => 'You have Placed your order Successfully.'
            ]);
        } else{

        }
    }

    public function ThankYou($id){
        return view('front.thanks', ['id' => $id]);
    }


    public function getOrderSummary(Request $request){

        $subtotal = Cart::subtotal(2, '.', '');
        $discountString = '';
        //apply discount here
        $discount = 0;
        if(session()->has('code')){
            $code = session()->get('code');
            if($code->type == 'percent'){
                $discount = ($code->discount_amount/100)*$subtotal;
            } else {
                $discount = $code->discount_amount;
            }

        $discountString =   '<div class="mt-4" id="discount-div">
                                <strong>'. session()->get('code')->code .'</strong>
                                <a class="btn btn-sm btn-danger" id="removeCoupon"><i class="fa fa-times"></i></a>
                            </div>';
        }

        if($request->country_id > 0){
            // dd($request->country_id);
            $shippingInfo = Shipping::where('country_id', $request->country_id)->first();
            $totalQty = 0;

            foreach(Cart::content() as $item){
                $totalQty += $item->qty;
            }

            if($shippingInfo != null){
                
                $shippingCharge = $totalQty * $shippingInfo->amount;
                $grandTotal = ($subtotal - $discount) + $shippingCharge;

                return response()->json([
                    'status' => true,
                    'shippingCharge' => number_format($shippingCharge, 2),
                    'discount' => $discount,
                    'discountString' => $discountString,
                    'grandTotal' => number_format($grandTotal, 2)
                ]);
            } else{

                $shippingInfo = Shipping::where('country_id', 'rest_of_world')->first();
                $shippingCharge = $totalQty * $shippingInfo->amount;
                $grandTotal = ($subtotal - $discount) + $shippingCharge;

                return response()->json([
                    'status' => true,
                    'shippingCharge' => number_format($shippingCharge, 2),
                    'discount' => $discount,
                    'discountString' => $discountString,
                    'grandTotal' => number_format($grandTotal, 2)
                ]);

            }  
        } else{
            return response()->json([
                    'status' => true,
                    'shippingCharge' => number_format(0,2),
                    'discount' => $discount,
                    'discountString' => $discountString,
                    'grandTotal' => number_format(($subtotal - $discount), 2)
            ]);
        }
    }


    public function applyDiscount(Request $request){

        $code = DiscountCoupon::where('code', $request->code)->first();

        if($code == null){
            return response()->json([
            'status' => false,
            'message' => 'Invalid Discount coupon code!',
        ]);
        }

        //check if coupon start date is valid
        $now = Carbon::now();

        if($code->starts_at != ''){
            $startDate = Carbon::createFromFormat('Y-m-d H:i:s', $code->starts_at);
            if($now->lt($startDate)){
                return response()->json([
                'status' => false,
                'message' => 'Invalid Discount coupon code! problem in start date',
            ]);
            }
        }

        //check if coupon start expire date is valid
        if($code->expires_at != ''){
            $endDate = Carbon::createFromFormat('Y-m-d H:i:s', $code->expires_at);
            if($now->gt($endDate)){
                return response()->json([
                'status' => false,
                'message' => 'Invalid Discount coupon code! problem in end date',
            ]);
            }
        }

        //count the used of the coupon code
        if($code->max_uses > 0){
            $couponUsed = Order::where('coupon_code_id', $code->id)->count();
            if($couponUsed >= $code->max_uses){
                return response()->json([
                    'status' => false,
                    'message' => 'The coupon can be used by only '.$code->max_uses.' users',
                ]);
            }
        }

        //Max uses a user check
        if($code->max_uses_user){
            $couponUsedByUser = Order::where(['coupon_code_id' => $code->id, 'user_id' => Auth::user()->id])->count();
            if($couponUsedByUser >= $code->max_uses_user){
                return response()->json([
                    'status' => false,
                    'message' => 'You can used this coupon only '.$code->max_uses_user.' times',
                ]); 
            }
        }

        $subtotal = Cart::subtotal(2, '.', '');

        //Minimum condition check
        if($code->min_amount > 0){
            if($subtotal < $code->min_amount){
                return response()->json([
                    'status' => false,
                    'message' => 'You subtotal will be greater than  '.$code->min_amount.' to apply coupon.',
                ]); 
            }
        }

        session()->put('code', $code);
        return $this->getOrderSummary($request);
    }


    public function removeCoupon(Request $request){
        session()->forget('code');
        return $this->getOrderSummary($request);
    }
}
