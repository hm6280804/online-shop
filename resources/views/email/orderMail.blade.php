<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Mail</title>
</head>

<body style="font-family: Arial, Helvetica, sans-serif; font-size: 16px;">

    @if ($mailData['userType'] == 'customer')
        <h1>Thanks for your order!!</h1>
        <h2>Your order id is #{{ $mailData['order']->id }}</h2>
    @else
        <h1>You have recieved a new order!!</h1>
        <h2>order id#{{ $mailData['order']->id }}</h2>
    @endif
    


    <h2>Shipping Address</h2>
    <address>
        <strong>{{ $mailData['order']->first_name . ' ' . $mailData['order']->last_name }}</strong><br>
        {{ $mailData['order']->address }}<br>
        {{ $mailData['order']->city }}, {{ getCountryInfo($mailData['order']->country_id) }} {{ $mailData['order']->zip }}<br>
        Phone: {{ $mailData['order']->mobile }}<br>
        Email: {{ $mailData['order']->email }}
    </address>
    <table cellpadding="3" cellspacing="3" border="0">
        <thead>
            <tr style="background: #CCC;">
                <th>Product</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($mailData['order']->items as $item)
                <tr>
                    <td>{{ $item->name }}</td>
                    <td>${{ number_format($item->price, 2) }}</td>
                    <td>{{ $item->qty }}</td>
                    <td>${{ number_format($item->total, 2) }}</td>
                </tr>
            @endforeach
            <tr>
                <th colspan="3" align="right">Subtotal:</th>
                <td>${{ number_format($mailData['order']->subtotal) }}</td>
            </tr>

            <tr>
                <th colspan="3" align="right">Discount:</th>
                <td>${{ number_format($mailData['order']->discount, 2) }}</td>
            </tr>

            <tr>
                <th colspan="3" align="right">Shipping:</th>
                <td>${{ number_format($mailData['order']->shipping) }}</td>
            </tr>
            <tr>
                <th colspan="3" align="right">Grand Total:</th>
                <td>${{ $mailData['order']->grand_total }}</td>
            </tr>
        </tbody>
    </table>
</body>

</html>
