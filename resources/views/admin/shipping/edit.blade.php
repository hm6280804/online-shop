@extends('admin.layouts.app')

@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid my-2">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Edit Shipping</h1>
                    </div>
                    <div class="col-sm-6 text-right">
                        <a href="{{ route('shipping.create') }}" class="btn btn-primary">Back</a>
                    </div>
                </div>
            </div>
            <!-- /.container-fluid -->
        </section>
        <!-- Main content -->
        <section class="content">
            <!-- Default box -->
            <div class="container-fluid">
                <form action="" method="post" id="shippingForm" name="shippingForm">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="name">Country</label>
                                        <select name="country" id="country" class="form-control">
                                            <option value="">Select a country</option>
                                            @if ($countries->isNotEmpty())
                                                @foreach ($countries as $country)
                                                    <option {{ ($shippingCharge->country_id == $country->id) ? 'selected' : '' }} value="{{ $country->id }}">{{ $country->name }}</option>
                                                @endforeach
                                                    <option {{ ($shippingCharge->country_id == 'rest_of_world') ? 'selected' : '' }} value="rest_of_world" >Rest of World</option>
                                            @endif
                                        </select>
                                        <p></p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="amount">Amount</label>
                                        <input type="text" name="amount" id="amount" class="form-control" value="{{ $shippingCharge->amount }}">
                                        <p></p>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <button type="submit" class="btn btn-primary">Update</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>                
            </div>
            <!-- /.card -->
        </section>
        <!-- /.content -->
    </div>
@endsection

@section('customJs')
    <script>
        $("#shippingForm").submit(function(event) {
            $("button[type=submit]").prop('disabled', true);
            event.preventDefault();
            var element = $(this);
            console.log(element);
            $.ajax({
                url: '{{ route('shipping.update', $shippingCharge->id) }}',
                type: 'put',
                data: element.serializeArray(),
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function(response) {
                    $("button[type=submit]").prop('disabled', false);
                    if (response['status'] == true) {
                        window.location.href = "{{ route('shipping.create') }}";
                        $("#country").siblings('p').removeClass('text-danger').html('');
                        $("#amount").siblings('p').removeClass('text-danger').html('');
                    } else {

                        var errors = response['errors'];
                        if (errors['country']) {
                            $("#country").siblings('p').addClass('text-danger').html(errors['country']);
                        } else {
                            $("#country").siblings('p').removeClass('text-danger').html('');
                        }

                        if (errors['amount']) {
                            $("#amount").siblings('p').addClass('text-danger').html(errors['amount']);
                        } else {
                            $("#amount").siblings('p').removeClass('text-danger').html('');
                        }

                    }
                },
                error: function(jqXHR, exception) {
                    console.log("Something went wrong");
                }
            });
        });

    </script>
@endsection
