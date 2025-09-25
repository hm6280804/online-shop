@extends('front.layouts.app')


@section('content')
    <section class="section-5 pt-3 pb-3 mb-3 bg-white">
        <div class="container">
            <div class="light-font">
                <ol class="breadcrumb primary-color mb-0">
                    <li class="breadcrumb-item"><a class="white-text" href="#">My Account</a></li>
                    <li class="breadcrumb-item">Settings</li>
                </ol>
            </div>
        </div>
    </section>

    <section class=" section-11 ">
        <div class="container  mt-5">
            <div class="row">
                <div>
                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible">
                            <h4><i class="icon fa fa-ban"></i> Error!</h4> {{ session('error') }}
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible">
                            <h4><i class="icon fa fa-check"></i> Success!</h4> {{ session('success') }}
                        </div>
                    @endif
                </div>
                <div class="col-md-3">
                    @include('front.account.common.sidebar')
                </div>
                <div class="col-md-9">
                    <div class="card">
                        <div class="card-header">
                            <h2 class="h5 mb-0 pt-2 pb-2">Personal Information</h2>
                        </div>
                        <form action="" name="profileForm" id="profileForm">
                            <div class="card-body p-4">
                                <div class="row">
                                    <div class="mb-3">
                                        <label for="name">Name</label>
                                        <input type="text" value="{{ $user->name }}" name="name" id="name"
                                            placeholder="Enter Your Name" class="form-control">
                                        <p></p>
                                    </div>
                                    <div class="mb-3">
                                        <label for="email">Email</label>
                                        <input type="text" value="{{ $user->email }}" name="email" id="email"
                                            placeholder="Enter Your Email" class="form-control">
                                        <p></p>
                                    </div>
                                    <div class="mb-3">
                                        <label for="phone">Phone</label>
                                        <input type="text" value="{{ $user->phone }}" name="phone" id="phone"
                                            placeholder="Enter Your Phone" class="form-control">
                                        <p></p>
                                    </div>

                                    <div class="d-flex">
                                        <button type="submit" class="btn btn-dark">Update</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="card mt-5">
                        <div class="card-header">
                            <h2 class="h5 mb-0 pt-2 pb-2">Address Information</h2>
                        </div>
                        <form action="" name="addressForm" id="addressForm">
                            <div class="card-body p-4">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="first_name">First Name</label>
                                        <input type="text" value="{{ (!empty($address->first_name) ? $address->first_name : '') }}" name="first_name" id="first_name"
                                            placeholder="Enter Your first_name" class="form-control">
                                        <p></p>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="last_name">Last Name</label>
                                        <input type="text" value="{{ (!empty($address->last_name) ? $address->last_name : '') }}" name="last_name" id="last_name"
                                            placeholder="Enter Your last_name" class="form-control">
                                        <p></p>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="email">Email</label>
                                        <input type="text" value="{{ (!empty($address->email) ? $address->email : '') }}" name="email" id="email"
                                            placeholder="Enter Your Email" class="form-control">
                                        <p></p>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="mobile">Phone</label>
                                        <input type="text" value="{{ (!empty($address->mobile) ? $address->mobile : '') }}" name="mobile" id="mobile"
                                            placeholder="Enter Your Mobile Number" class="form-control">
                                        <p></p>
                                    </div>

                                    <div class="mb-3">
                                        <label for="mobile">country</label>
                                        <select name="country" id="country" class="form-control">
                                            @foreach ($countries as $country)
                                                <option {{ (!empty($address) && !empty($address->country_id == $country->id) ? 'selected' : '') }} value="{{ $country->id }}">{{ $country->name }}</option>  
                                            @endforeach
                                        </select>
                                        <p></p>
                                    </div>

                                    <div class="mb-3">
                                        <label for="address" >Address</label>
                                        <textarea name="address" id="address" cols="30" rows="5" class="form-control">{{ (!empty($address->address) ? $address->address : '') }}</textarea>
                                        <p></p>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="apartment">Apartment</label>
                                        <input type="text" value="{{ (!empty($address->apartment) ? $address->apartment : '') }}" name="apartment" id="apartment"
                                            placeholder="Enter Your apartment" class="form-control">
                                        <p></p>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="city">City</label>
                                        <input type="text" value="{{ (!empty($address->city) ? $address->city : '') }}" name="city" id="city"
                                            placeholder="Enter Your city" class="form-control">
                                        <p></p>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="state">State</label>
                                        <input type="text" value="{{ (!empty($address->state) ? $address->state : '') }}" name="state" id="state"
                                            placeholder="Enter Your state" class="form-control">
                                        <p></p>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="zip">Zip</label>
                                        <input type="text" value="{{ (!empty($address->zip) ? $address->zip : '') }}" name="zip" id="zip"
                                            placeholder="Enter Your zip Number" class="form-control">
                                        <p></p>
                                    </div>



                                    <div class="d-flex">
                                        <button type="submit" class="btn btn-dark">Update</button>
                                    </div>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('customJs')
    <script>
        $("#addressForm").submit(function(event) {
            event.preventDefault();
            if(confirm('Are you sure you want to update?')){
                $.ajax({
                url: '{{ route('account.updateAddress') }}',
                type: 'post',
                dataType: 'json',
                data: $(this).serializeArray(),
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.status == true) {
                        $("#first_name").siblings('p').removeClass('text-danger').html('');
                        $("#last_name").siblings('p').removeClass('text-danger').html('');
                        $("#addressForm #email").siblings('p').removeClass('text-danger').html('');
                        $("#mobile").siblings('p').removeClass('text-danger').html('');
                        $("#country").siblings('p').removeClass('text-danger').html('');
                        $("#address").siblings('p').removeClass('text-danger').html('');
                        $("#apartment").siblings('p').removeClass('text-danger').html('');
                        $("#city").siblings('p').removeClass('text-danger').html('');
                        $("#state").siblings('p').removeClass('text-danger').html('');
                        $("#zip").siblings('p').removeClass('text-danger').html('');
                        window.location.href = '{{ route('account.profile') }}';

                    } else {
                        if (response.status == false) {
                            var errors = response.errors;
                            if (errors.first_name) {
                                $("#first_name").siblings('p').addClass('text-danger').html(errors.first_name);
                            } else {
                                $("#first_name").siblings('p').removeClass('text-danger').html('');
                            }

                            if (errors.last_name) {
                                $("#last_name").siblings('p').addClass('text-danger').html(errors.last_name);
                            } else {
                                $("#last_name").siblings('p').removeClass('text-danger').html('');
                            }

                            if (errors.email) {
                                $("#addressForm #email").siblings('p').addClass('text-danger').html(errors.email);
                            } else {
                                $("#addressForm #email").siblings('p').removeClass('text-danger').html('');
                            }

                            if (errors.phone) {
                                $("#mobile").siblings('p').addClass('text-danger').html(errors.mobile);
                            } else {
                                $("#mobile").siblings('p').removeClass('text-danger').html('');
                            }

                            if (errors.country) {
                                $("#country").siblings('p').addClass('text-danger').html(errors.country);
                            } else {
                                $("#country").siblings('p').removeClass('text-danger').html('');
                            }

                            if (errors.address) {
                                $("#address").siblings('p').addClass('text-danger').html(errors.address);
                            } else {
                                $("#address").siblings('p').removeClass('text-danger').html('');
                            }

                            if (errors.apartment) {
                                $("#apartment").siblings('p').addClass('text-danger').html(errors.apartment);
                            } else {
                                $("#apartment").siblings('p').removeClass('text-danger').html('');
                            }

                            if (errors.city) {
                                $("#city").siblings('p').addClass('text-danger').html(errors.city);
                            } else {
                                $("#city").siblings('p').removeClass('text-danger').html('');
                            }

                            if (errors.state) {
                                $("#state").siblings('p').addClass('text-danger').html(errors.state);
                            } else {
                                $("#state").siblings('p').removeClass('text-danger').html('');
                            }

                            if (errors.zip) {
                                $("#zip").siblings('p').addClass('text-danger').html(errors.zip);
                            } else {
                                $("#zip").siblings('p').removeClass('text-danger').html('');
                            }
                        }
                    }
                }
            });
            }
        });


        $("#profileForm").submit(function(event) {
            event.preventDefault();
            if(confirm('Are you sure you want to update?')){
                $.ajax({
                url: '{{ route('account.updateProfile') }}',
                type: 'post',
                dataType: 'json',
                data: $(this).serializeArray(),
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.status == true) {
                        $("#profileForm #name").siblings('p').removeClass('text-danger').html('');
                        $("#profileForm #email").siblings('p').removeClass('text-danger').html('');
                        $("#profileForm #phone").siblings('p').removeClass('text-danger').html('');
                        window.location.href = '{{ route('account.profile') }}';

                    } else {
                        if (response.status == false) {
                            var errors = response.errors;
                            if (errors.name) {
                                $("#profileForm #name").siblings('p').addClass('text-danger').html(errors.name);
                            } else {
                                $("#profileForm #name").siblings('p').removeClass('text-danger').html('');
                            }

                            if (errors.email) {
                                $("#profileForm #email").siblings('p').addClass('text-danger').html(errors.email);
                            } else {
                                $("#profileForm #email").siblings('p').removeClass('text-danger').html('');
                            }

                            if (errors.phone) {
                                $("#profileForm #phone").siblings('p').addClass('text-danger').html(errors.phone);
                            } else {
                                $("#profileForm #phone").siblings('p').removeClass('text-danger').html('');
                            }
                        }
                    }
                }
            });
            }
        });
    </script>
@endsection
