@extends('admin.layouts.app')

@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid my-2">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Shipping Management</h1>
                    </div>
                </div>
            </div>
            <!-- /.container-fluid -->
        </section>
        <!-- Main content -->
        <section class="content">
            <!-- Default box -->
            <div class="container-fluid">
            @include('admin.message')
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
                                                    <option value="{{ $country->id }}">{{ $country->name }}</option>
                                                @endforeach
                                                    <option value="rest_of_world">Rest of World</option>
                                            @endif
                                        </select>
                                        <p></p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="amount">Amount</label>
                                        <input type="text" name="amount" id="amount" class="form-control">
                                        <p></p>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <button type="submit" class="btn btn-primary">Create</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table table-striped">
                                        <tr>
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Amount</th>
                                            <th>Actions</th>
                                        </tr>
                                        @if ($shippingCharges->isNotEmpty())
                                            @foreach ($shippingCharges as $shippingCharge)
                                                <tr>
                                                    <td>{{ $shippingCharge->id }}</td>
                                                    <td>{{ ($shippingCharge->country_id == 'rest_of_world') ? 'Rest of the World' : $shippingCharge->name }}</td>
                                                    <td>{{ $shippingCharge->amount }}</td>
                                                    <td>
                                                        <a href="{{ route('shipping.edit', $shippingCharge->id) }}" class="btn btn-primary">Edit</a>
                                                        <a href="javascript:void(0);" onclick="deleteShipping({{ $shippingCharge->id }})"  class="btn btn-danger">Danger</a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </table>
                                </div>
                            </div>
                        </div>
                </div>                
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
                url: '{{ route('shipping.store') }}',
                type: 'post',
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


        function deleteShipping(id){
            var url = '{{ route("shipping.delete", "ID") }}';
            var newUrl = url.replace("ID", id);
            if(confirm('Are You sure you want to delete?')){
                $.ajax({
                url: newUrl,
                type: 'delete',
                data: {},
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function(response){
                    if(response["status"]){
                        window.location.href='{{ route("shipping.create") }}';
                        }
                    }
                });
            }
        }
    </script>
@endsection
