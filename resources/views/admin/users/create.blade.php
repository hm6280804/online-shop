@extends('admin.layouts.app')

@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid my-2">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Create User</h1>
                    </div>
                    <div class="col-sm-6 text-right">
                        <a href="{{ route('users.index') }}" class="btn btn-primary">Back</a>
                    </div>
                </div>
            </div>
            <!-- /.container-fluid -->
        </section>
        <!-- Main content -->
        <section class="content">
            <!-- Default box -->
            <div class="container-fluid">
                <form action="" method="post" id="userForm" name="userForm">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="name">Name</label>
                                        <input type="text" name="name" id="name" class="form-control"
                                            placeholder="Name">
                                        <p></p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="email">Email</label>
                                        <input type="text" name="email" id="email" class="form-control"
                                            placeholder="email">
                                        <p></p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="phone">Phone</label>
                                        <input type="text" name="phone" id="phone" class="form-control"
                                            placeholder="phone">
                                        <p></p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="password">Password</label>
                                        <input type="text" name="password" id="password" class="form-control"
                                            placeholder="password">
                                        <p></p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="status">Status</label>
                                        <select name="status" id="status" class="form-control">
                                            <option value="1">Active</option>
                                            <option value="0">Block</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="pb-5 pt-3">
                        <button type="submit" class="btn btn-primary">Create</button>
                        <a href="{{ route('users.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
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
        $("#userForm").submit(function(event) {
            $("button[type=submit]").prop('disabled', true);
            event.preventDefault();
            var element = $(this);
            $.ajax({
                url: '{{ route("users.store") }}',
                type: 'post',
                data: element.serializeArray(),
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function(response) {
                    $("button[type=submit]").prop('disabled', false);
                    if (response['status'] == true) {
                        $("#name").siblings('p').removeClass('text-danger').html('');
                        $("#email").siblings('p').removeClass('text-danger').html('');
                        $("#phone").siblings('p').removeClass('text-danger').html('');
                        $("#password").siblings('p').removeClass('text-danger').html('');
                        window.location.href = "{{ route('users.index') }}";
                    } else {

                        var errors = response['errors'];
                        if (errors['name']) {
                            $("#name").siblings('p').addClass('text-danger').html(errors['name']);
                        } else {
                            $("#name").siblings('p').removeClass('text-danger').html('');
                        }

                        if (errors['email']) {
                            $("#email").siblings('p').addClass('text-danger').html(errors['email']);
                        } else {
                            $("#email").siblings('p').removeClass('text-danger').html('');
                        }

                        if (errors['phone']) {
                            $("#phone").siblings('p').addClass('text-danger').html(errors['phone']);
                        } else {
                            $("#phone").siblings('p').removeClass('text-danger').html('');
                        }

                        if (errors['password']) {
                            $("#password").siblings('p').addClass('text-danger').html(errors['password']);
                        } else {
                            $("#password").siblings('p').removeClass('text-danger').html('');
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
