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
                            <h2 class="h5 mb-0 pt-2 pb-2">Change Password</h2>
                        </div>
                        <form action="" name="changePasswordForm" id="changePasswordForm">
                            <div class="card-body p-4">
                                <div class="row">
                                    <div class="mb-3">               
                                        <label for="name">Old Password</label>
                                        <input type="password" name="old_password" id="old_password" placeholder="Old Password" class="form-control">
                                        <p></p>
                                    </div>
                                    <div class="mb-3">               
                                        <label for="name">New Password</label>
                                        <input type="password" name="new_password" id="new_password" placeholder="New Password" class="form-control">
                                        <p></p>
                                    </div>
                                    <div class="mb-3">               
                                        <label for="name">Confirm Password</label>
                                        <input type="password" name="confirm_password" id="confirm_password" placeholder="Confrim new Password" class="form-control">
                                        <p></p>
                                    </div>
                                    <div class="d-flex">
                                        <button id="submit" name="submit" type="submit" class="btn btn-dark">Save</button>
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
        $("#changePasswordForm").submit(function(event){
            event.preventDefault();
            $("#submit").prop('disabled', true);
            $.ajax({
                url: '{{ route("account.processChangePassword") }}',
                type: 'post',
                data: $(this).serializeArray(),
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN' : '{{ csrf_token() }}'
                }, 
                success: function(response){
                    $("#submit").prop('disabled', false);

                    if(response.status == true){
                            $("#old_password").siblings('p').removeClass('text-danger').html('');
                            $("#new_password").siblings('p').removeClass('text-danger').html('');
                            $("#confirm_password").siblings('p').removeClass('text-danger').html('');
                            window.location.href = '{{ route('account.showChangePasswordForm') }}'
                    } else{
                        var errors = response.errors;
                        if(errors.old_password){
                            $("#old_password").siblings('p').addClass('text-danger').html(errors.old_password);
                        } else{
                            $("#old_password").siblings('p').removeClass('text-danger').html('');
                        }

                        if(errors.new_password){
                            $("#new_password").siblings('p').addClass('text-danger').html(errors.new_password);
                        } else{
                            $("#new_password").siblings('p').removeClass('text-danger').html('');
                        }

                        if(errors.confirm_password){
                            $("#confirm_password").siblings('p').addClass('text-danger').html(errors.confirm_password);
                        } else{
                            $("#confirm_password").siblings('p').removeClass('text-danger').html('');
                        }
                    }
                }
            });
        });
    </script>
@endsection