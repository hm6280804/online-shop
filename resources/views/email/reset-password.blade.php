<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset</title>
</head>

<body style="font-family: Arial, Helvetica, sans-serif; font-size: 16px;">

<p>Hello, {{ $formData['user']->name }}</p>

<h1>You have requested to change your Password</h1>


<p>please click the link given below to reset your Password</p>

<a href="{{ route('front.resetPassword', $formData['token']) }}">Click Here</a>



<p>thanks</p>

</body>

</html>