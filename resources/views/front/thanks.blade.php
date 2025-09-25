@extends('front.layouts.app')

@section('content')

    <section class="container">
        <div class="col-md-12 text-center mt-5">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
            <h1>Thank You!</h1>
            <p>Your order id is : {{ $id }}</p>
        </div>
    </section>

@endsection