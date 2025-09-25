@extends('admin.layouts.app')

@section('content')
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid my-2">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Edit Sub Category</h1>
                    </div>
                    <div class="col-sm-6 text-right">
                        <a href="{{ route('sub-categories.index') }}" class="btn btn-primary">Back</a>
                    </div>
                </div>
            </div>
            <!-- /.container-fluid -->
        </section>
        <!-- Main content -->
        <section class="content">
            <!-- Default box -->
            <div class="container-fluid">
                <form action="" name="subCategoryForm" id="subCategoryForm">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="name">Category</label>
                                        <select name="category_id" id="category_id" class="form-control">
                                            @if ($categories->isNotEmpty())
                                                <option value="">Select Category</option>
                                                @foreach ($categories as $category)
                                                    <option
                                                        {{ $subCategory->category_id == $category->id ? 'selected' : '' }}
                                                        value="{{ $category->id }}">{{ $category->name }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                        <p></p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="name">Name</label>
                                        <input type="text" value="{{ $subCategory->name }}" name="name" id="name"
                                            class="form-control" placeholder="Name">
                                        <p></p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="slug">Slug</label>
                                        <input type="text" value="{{ $subCategory->slug }}" name="slug" 
                                            id="slug" class="form-control" placeholder="Slug">
                                        <p></p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="status">Status</label>
                                        <select name="status" id="status" class="form-control">
                                            <option {{ $subCategory->status == 1 ? 'selected' : '' }} value="1">
                                                Active</option>
                                            <option {{ $subCategory->status == 0 ? 'selected' : '' }} value="0">Block
                                            </option>
                                        </select>
                                        <p></p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="status">Show on Home</label>
                                        <select name="showOnHome" id="showOnHome" class="form-control">
                                            <option {{ $subCategory->showOnHome == 'Yes' ? 'selected' : '' }} value="Yes">
                                                Yes</option>
                                            <option {{ $subCategory->showOnHome == 'No' ? 'selected' : '' }} value="No">
                                                No</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="pb-5 pt-3">
                        <button type="submit" class="btn btn-primary">update</button>
                        <a href="{{ route('sub-categories.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
                    </div>
                </form>
            </div>
            <!-- /.card -->
        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->
@endsection

@section('customJs')
    <script>
        $("#subCategoryForm").submit(function(event) {
            event.preventDefault();
            var element = $("#subCategoryForm");
            console.log(element);
            $.ajax({
                url: '{{ route('sub-categories.update', $subCategory->id) }}',
                type: 'put',
                data: element.serializeArray(),
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function(response) {
                    $("button[type=submit]").prop('disabled', false);
                    if (response['status'] == true) {
                        window.location.href = "{{ route('sub-categories.index') }}";
                        $("#name").siblings('p').removeClass('text-danger').html('');
                        $("#slug").siblings('p').removeClass('text-danger').html('');
                        $("#categoy_id").siblings('p').removeClass('text-danger').html('');

                    } else {
                        if (response['notFound'] == true) {
                            window.location.href = '{{ route('sub-categories.index') }}';
                            return false;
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

                        if (errors['category_id']) {
                            $("#category_id").siblings('p').addClass('text-danger').html(errors[
                                'category_id']);
                        } else {
                            $("#category_id").siblings('p').removeClass('text-danger').html('');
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
    </script>
@endsection
