@extends('admin.layouts.app')

@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid my-2">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Change Password</h1>
                    </div>
                    <div class="col-sm-6 text-right">
                        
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
                <form action="" method="post" id="changePasswordForm" name="changePasswordForm">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">

                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="name">Old Password</label>
                                        <input type="password" name="old_password" id="old_password" class="form-control"
                                            placeholder="Old Password">
                                        <p></p>
                                    </div>
                                </div>
                                
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="name">New Password</label>
                                        <input type="password" name="new_password" id="new_password" class="form-control"
                                            placeholder="New Password">
                                        <p></p>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="name">Confirm new password</label>
                                        <input type="password" name="confirm_password" id="confirm_password" class="form-control"
                                            placeholder="Confirm Password">
                                        <p></p>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="pb-5 pt-3">
                        <button type="submit" class="btn btn-primary">Update Password</button>
                        <a href="{{ route('setting.showChangePasswordForm') }}" class="btn btn-outline-dark ml-3">Cancel</a>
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
        $("#changePasswordForm").submit(function(event) {
            $("button[type=submit]").prop('disabled', true);
            event.preventDefault();
            var element = $(this);
            $.ajax({
                url: '{{ route('setting.processChangePassword') }}',
                type: 'post',
                data: element.serializeArray(),
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function(response) {
                    $("button[type=submit]").prop('disabled', false);
                    if (response['status'] == true) {
                        window.location.href = "{{ route('setting.showChangePasswordForm') }}";
                    } else {

                        var errors = response['errors'];
                        if (errors['old_password']) {
                            $("#old_password").siblings('p').addClass('text-danger').html(errors['old_password']);
                        } else {
                            $("#old_password").siblings('p').removeClass('text-danger').html('');
                        }

                        if (errors['new_password']) {
                            $("#new_password").siblings('p').addClass('text-danger').html(errors['new_password']);
                        } else {
                            $("#new_password").siblings('p').removeClass('text-danger').html('');
                        }

                        if (errors['confirm_password']) {
                            $("#confirm_password").siblings('p').addClass('text-danger').html(errors['confirm_password']);
                        } else {
                            $("#confirm_password").siblings('p').removeClass('text-danger').html('');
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
