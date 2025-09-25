<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request){
        $orders = Order::latest('orders.created_at')->select('orders.*', 'users.name', 'users.email');
        $orders = $orders->leftJoin('users', 'users.id', 'orders.user_id');
        
        if($request->keyword != ''){
            $orders = $orders->where('users.name', 'like', '%'.$request->keyword.'%');
            $orders = $orders->orwhere('users.email', 'like', '%'.$request->keyword.'%');
            $orders = $orders->orwhere('orders.id', 'like', '%'.$request->keyword.'%');
        }
        
        $orders = $orders->paginate(10);

        return view('admin.orders.list', ['orders' => $orders]);
    }

    public function detail($orderId){
        $order = Order::select('orders.*', 'countries.name as countryName')
        ->where('orders.id', $orderId)
        ->leftJoin('countries', 'countries.id', 'orders.country_id')
        ->first();

        $orderItems = OrderItem::where('order_id', $orderId)->get();
        return view('admin.orders.detail', ['order' => $order, 'orderItems' => $orderItems]);
    }



    public function changeOrderStatus(Request $request, $orderId){
        $order = Order::find($orderId);
        $order->status = $request->status;
        $order->shipped_date = $request->shipped_date;
        $order->save();

        session()->flash('success', 'Order Status updated successfully.');
        return response()->json([
            'status' => true,
            'message' => 'Order Status updated successfully.'
        ]);
    }


    public function sendInvoiceEmail(Request $request, $orderId){
        orderEmail($orderId, $request->userType);

        session()->flash('success', 'Email Sent Successfully');
        return response()->json([
            'status' => true,
            'message' => 'email sent successfully.'
        ]);
    }
}
