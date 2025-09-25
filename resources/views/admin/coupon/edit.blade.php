@extends('admin.layouts.app')

@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid my-2">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Edit Coupons Code</h1>
                    </div>
                    <div class="col-sm-6 text-right">
                        <a href="{{ route('coupons.index') }}" class="btn btn-primary">Back</a>
                    </div>
                </div>
            </div>
            <!-- /.container-fluid -->
        </section>
        <!-- Main content -->
        <section class="content">
            <!-- Default box -->
            <div class="container-fluid">
                <form action="" method="post" id="discountForm" name="discountForm">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="name">Code</label>
                                        <input type="text" name="code" id="code" class="form-control"
                                            placeholder="Coupon Code" value="{{ $discountCoupon->code }}">
                                        <p></p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="slug">Name</label>
                                        <input type="text" name="name" id="name" class="form-control"
                                            placeholder="Coupon Code Name" value="{{ $discountCoupon->name }}">
                                        <p></p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="max_uses">Max Uses</label>
                                        <input type="number" name="max_uses" id="max_uses" class="form-control"
                                            placeholder="Max Uses" value="{{ $discountCoupon->max_uses }}">
                                        <p></p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="max_uses">Max Uses User</label>
                                        <input type="number" name="max_uses_user" id="max_uses_user" class="form-control"
                                            placeholder="Max Uses User" value="{{ $discountCoupon->max_uses_user }}">
                                        <p></p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="type">Type</label>
                                        <select name="type" id="type" class="form-control">
                                            <option {{ ($discountCoupon->type == 'percent') ? 'selected' : '' }} value="percent">Percent</option>
                                            <option {{ ($discountCoupon->type == 'fixed') ? 'selected' : '' }} value="fixed">Fixed</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="discount_amount">Discount Amount</label>
                                        <input type="number" name="discount_amount" id="discount_amount" class="form-control"
                                            placeholder="Discount Amount" value="{{ $discountCoupon->discount_amount }}">
                                        <p></p>
                                    </div>
                                </div>
                                 <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="min_amount">Min Amount</label>
                                        <input type="number" name="min_amount" id="min_amount" class="form-control"
                                            placeholder="Min Amount" value="{{ $discountCoupon->min_amount }}">
                                        <p></p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="status">Status</label>
                                        <select name="status" id="status" class="form-control">
                                            <option {{ ($discountCoupon->status == 1) ? 'selected' : '' }} value="1">Active</option>
                                            <option {{ ($discountCoupon->status == 0) ? 'selected' : '' }} value="0">Block</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="starts_at">Starts At</label>
                                        <input autocomplete="off" type="text" name="starts_at" id="starts_at" class="form-control"
                                            placeholder="Starts At" value="{{ $discountCoupon->starts_at }}">
                                        <p></p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="expires_at">Expires At</label>
                                        <input autocomplete="off" type="text" name="expires_at" id="expires_at" class="form-control"
                                            placeholder="Expires At" value="{{ $discountCoupon->expires_at }}">
                                        <p></p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="description">Description</label>
                                        <textarea name="description" id="description" class="form-control">{{ $discountCoupon->description }}</textarea>
                                        <p></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="pb-5 pt-3">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('coupons.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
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
        $(document).ready(function(){
            $('#starts_at').datetimepicker({
                // options here
                format:'Y-m-d H:i:s',
            });

            $('#expires_at').datetimepicker({
                // options here
                format:'Y-m-d H:i:s',
            });
        });

        $("#discountForm").submit(function(event) {
            $("button[type=submit]").prop('disabled', true);
            event.preventDefault();
            var element = $(this);
            console.log(element);
            $.ajax({
                url: '{{ route('coupons.update', $discountCoupon->id) }}',
                type: 'put',
                data: element.serializeArray(),
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function(response) {
                    $("button[type=submit]").prop('disabled', false);
                    if (response['status'] == true) {
                        $("#code").siblings('p').removeClass('text-danger').html('');
                        $("#discount_amount").siblings('p').removeClass('text-danger').html('');
                        $("#starts_at").siblings('p').removeClass('text-danger').html('');
                        $("#expires_at").siblings('p').removeClass('text-danger').html('');

                        window.location.href = "{{ route('coupons.index') }}";
                    } else {

                        var errors = response['errors'];

                        if (errors['code']) {
                            $("#code").siblings('p').addClass('text-danger').html(errors['code']);

                        } else {
                            $("#code").siblings('p').removeClass('text-danger').html('');

                        }

                        if (errors['discount_amount']) {
                            $("#discount_amount").siblings('p').addClass('text-danger').html(errors['discount_amount']);
                        } else {
                            $("#discount_amount").siblings('p').removeClass('text-danger').html('');
                        }

                        if (errors['starts_at']) {
                            $("#starts_at").siblings('p').addClass('text-danger').html(errors['starts_at']);
                        } else {
                            $("#starts_at").siblings('p').removeClass('text-danger').html('');
                        }

                        if (errors['expires_at']) {
                            $("#expires_at").siblings('p').addClass('text-danger').html(errors['expires_at']);
                        } else {
                            $("#expires_at").siblings('p').removeClass('text-danger').html('');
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
