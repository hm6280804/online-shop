@extends('admin.layouts.app')

@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid my-2">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Edit Category</h1>
                    </div>
                    <div class="col-sm-6 text-right">
                        <a href="{{ route('categories.index') }}" class="btn btn-primary">Back</a>
                    </div>
                </div>
            </div>
            <!-- /.container-fluid -->
        </section>
        <!-- Main content -->
        <section class="content">
            <!-- Default box -->
            <div class="container-fluid">
                <form action="" method="post" id="categoryForm" name="categoryForm">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="name">Name</label>
                                        <input type="text" name="name" id="name" class="form-control"
                                            placeholder="Name" value="{{ $category->name }}">
                                        <p></p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="slug">Slug</label>
                                        <input type="text" readonly name="slug" id="slug" class="form-control"
                                            placeholder="Slug" value="{{ $category->slug }}">
                                        <p></p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <input type="hidden" id="image_id" name="image_id" value="">
                                        <label for="image"></label>
                                        <div id="image" class="dropzone dz-clickable">
                                            <div class="dz-message needsclick">
                                                <br>Drop files here or click to upload.<br><br>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="status">Status</label>
                                        <select name="status" id="status" class="form-control">
                                            <option {{ $category->status == 1 ? 'selected' : '' }} value="1">Active
                                            </option>
                                            <option {{ $category->status == 0 ? 'selected' : '' }} value="0">Block
                                            </option>
                                        </select>
                                    </div>
                                    @if (!empty($category->image))
                                        <div>
                                            <img src="{{ asset('uploads/category/' . $category->image) }}" alt=""
                                                style="width: 100px; height: 100px; object-fit: cover;">
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="status">Show on Home</label>
                                        <select name="showOnHome" id="showOnHome" class="form-control">
                                            <option {{ ($category->showOnHome == 'Yes') ? 'selected' : '' }} value="Yes">Yes</option>
                                            <option {{ ($category->showOnHome == 'No') ? 'selected' : '' }} value="No">No</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="pb-5 pt-3">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('categories.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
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
        $("#categoryForm").submit(function(event) {
            $("button[type=submit]").prop('disabled', true);
            event.preventDefault();
            var element = $(this);
            console.log(element);
            $.ajax({
                url: '{{ route("categories.update", $category->id) }}',
                type: 'put',
                data: element.serializeArray(),
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function(response) {
                    $("button[type=submit]").prop('disabled', false);
                    if (response['status'] ==  true) {
                        window.location.href = "{{ route('categories.index') }}";
                        $("#name").siblings('p').removeClass('text-danger').html('');
                        $("#slug").siblings('p').removeClass('text-danger').html('');

                    } else {
                        if(response['notFound'] == true){
                            window.location.href='{{ route("categories.index") }}';
                        }
                        var errors = response['errors'];
                        if (errors['name']) {
                            $("#name").siblings('p').addClass('text-danger').html(errors['name']);
                        } else {
                            $("#name").siblings('p').removeClass('text-danger').html('');
                        }

                        if (errors['slug']) {
                            $("#slug").siblings('p').addClass('text-danger').html(errors['slug']);
                        } else {
                            $("#slug").siblings('p').removeClass('text-danger').html('');
                        }

                    }
                },
                error: function(jqXHR, exception) {
                    console.log("Something went wrong");
                }
            });
        });

        $("#name").change(function() {
            $("button[type=submit]").prop('disabled', true);
            element = $(this).val();
            $.ajax({
                url: '{{ route('getSlug') }}',
                type: 'get',
                data: {
                    name: element
                },
                dataType: 'json',
                success: function(response) {
                    $("button[type=submit]").prop('disabled', false);
                    if (response['status'] == true) {
                        $("#slug").val(response['slug']);
                    }
                }
            });
        });

        Dropzone.autoDiscover = false; // Disable auto-discovery

        $(document).ready(function() {
            const dropzone = new Dropzone("#image", {
                url: "{{ route('temp-images.create') }}", // Your upload URL
                maxFiles: 1, // Allow only one file
                paramName: 'image', // The field name for the uploaded file
                acceptedFiles: "image/jpeg,image/png,image/gif,image/jpg", // Accepted image types
                addRemoveLinks: true, // Allow removal of files
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}' // CSRF token for security
                },
                init: function() {
                    // Custom file add/remove handling
                    this.on('addedfile', function(file) {
                        if (this.files.length > 1) {
                            this.removeFile(this.files[0]); // Only allow one file at a time
                        }
                    });

                    // Handle the success of the file upload
                    this.on('success', function(file, response) {
                        $("#image_id").val(response.image_id); // Store image ID in hidden field
                    });
                }
            });
        });
    </script>
@endsection
