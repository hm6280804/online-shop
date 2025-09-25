@extends('admin.layouts.app')

@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid my-2">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Edit Product</h1>
                    </div>
                    <div class="col-sm-6 text-right">
                        <a href="{{ route('products.index') }}" class="btn btn-primary">Back</a>
                    </div>
                </div>
            </div>
            <!-- /.container-fluid -->
        </section>
        <!-- Main content -->
        <section class="content">
            <!-- Default box -->
            <form action="" method="post" id="productForm" name="productForm">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="card mb-3">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label for="title">Title</label>
                                                <input type="text" value="{{ $product->title }}" name="title"
                                                    id="title" class="form-control" placeholder="Title">
                                                <p class="error"></p>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label for="slug">Slug</label>
                                                <input type="text" value="{{ $product->slug }}" readonly name="slug"
                                                    id="slug" class="form-control" placeholder="slug">
                                                <p class="error"></p>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label for="description">Description</label>
                                                <textarea name="description" id="description" cols="30" rows="10" class="summernote"
                                                    placeholder="Description">{{ $product->description }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card mb-3">
                                <div class="card-body">
                                    <div id="image_id_container">

                                    </div>
                                    {{-- <input type="hidden" id="image_id" name="image_id[]" value=""> --}}
                                    <h2 class="h4 mb-3">Media</h2>
                                    <div id="image" class="dropzone dz-clickable">
                                        <div class="dz-message needsclick">
                                            <br>Drop files here or click to upload.<br><br>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card mb-3">
                                <div class="card-body">
                                    <h2 class="h4 mb-3">Pricing</h2>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label for="price">Price</label>
                                                <input type="text" value="{{ $product->price }}" name="price"
                                                    id="price" class="form-control" placeholder="Price">
                                                <p class="error"></p>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label for="compare_price">Compare at Price</label>
                                                <input type="text" value="{{ $product->compare_price }}"
                                                    name="compare_price" id="compare_price" class="form-control"
                                                    placeholder="Compare Price">
                                                <p class="text-muted mt-3">
                                                    To show a reduced price, move the product’s original price into Compare
                                                    at price. Enter a lower value into Price.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card mb-3">
                                <div class="card-body">
                                    <h2 class="h4 mb-3">Inventory</h2>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="sku">SKU (Stock Keeping Unit)</label>
                                                <input type="text" value="{{ $product->sku }}" name="sku"
                                                    id="sku" class="form-control" placeholder="sku">
                                                <p class="error"></p>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="barcode">Barcode</label>
                                                <input type="text" value="{{ $product->barcode }}" name="barcode"
                                                    id="barcode" class="form-control" placeholder="Barcode">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="hidden" name="track_qty" value="No">
                                                    <input class="custom-control-input" type="checkbox" id="track_qty"
                                                        value="Yes" name="track_qty"
                                                        {{ $product->track_qty == 'Yes' ? 'checked' : '' }}>
                                                    <label for="track_qty" class="custom-control-label">Track
                                                        Quantity</label>
                                                    <p class="error"></p>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <input type="number" value="{{ $product->qty }}" min="0"
                                                    name="qty" id="qty" class="form-control"
                                                    placeholder="Qty">
                                                <p class="error"></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h2 class="h4 mb-3">Related products</h2>
                                        <div class="mb-3">
                                            <select multiple class="related-product w-100"
                                                name="related_products[]" id="related_products">
                                                @if ($relatedProducts->isNotEmpty())
                                                    @foreach ($relatedProducts as $relProd)
                                                        <option selected value="{{ $relProd->id }}">
                                                            {{ $relProd->title }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                            <p class="error"></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card mb-3">
                                <div class="card-body">
                                    <h2 class="h4 mb-3">Product status</h2>
                                    <div class="mb-3">
                                        <select name="status" id="status" class="form-control">
                                            <option {{ $product->status == 1 ? 'selected' : '' }} value="1">Active
                                            </option>
                                            <option {{ $product->status == 0 ? 'selected' : '' }} value="0">Block
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-body">
                                    <h2 class="h4  mb-3">Product category</h2>
                                    <div class="mb-3">
                                        <label for="category">Category</label>
                                        <select name="category" id="category" class="form-control">
                                            <option value="">Select Category</option>
                                            @if ($categories->isNotEmpty())
                                                @foreach ($categories as $category)
                                                    <option {{ $product->category_id == $category->id ? 'selected' : '' }}
                                                        value="{{ $category->id }}">{{ $category->name }}</option>
                                                @endforeach
                                            @endif
                                            <p class="error"></p>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="category">Sub category</label>
                                        <select name="sub_category" id="sub_category" class="form-control">
                                            <option value="">Select a sub category</option>
                                            @if ($subCategories->isNotEmpty())
                                                @foreach ($subCategories as $sub_category)
                                                    <option
                                                        {{ $product->sub_category_id == $sub_category->id ? 'selected' : '' }}
                                                        value="{{ $sub_category->id }}">{{ $sub_category->name }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="card mb-3">
                                <div class="card-body">
                                    <h2 class="h4 mb-3">Product brand</h2>
                                    <div class="mb-3">
                                        <select name="brand_id" id="brand_id" class="form-control">
                                            <option value="">Select Brand</option>
                                            @if ($brands->isNotEmpty())
                                                @foreach ($brands as $brand)
                                                    <option {{ $product->brand_id == $brand->id ? 'selected' : '' }}
                                                        value="{{ $brand->id }}">{{ $brand->name }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="card mb-3">
                                <div class="card-body">
                                    <h2 class="h4 mb-3">Featured product</h2>
                                    <div class="mb-3">
                                        <select name="is_featured" id="is_featured" class="form-control">
                                            <option {{ $product->is_featured == 'No' ? 'selected' : '' }} value="No">
                                                No</option>
                                            <option {{ $product->is_featured == 'Yes' ? 'selected' : '' }} value="Yes">
                                                Yes</option>
                                        </select>
                                        <p class="error"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="pb-5 pt-3">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
                    </div>
                </div>
            </form>
            <!-- /.card -->
        </section>
        <!-- /.content -->
    </div>
@endsection

@section('customJs')
    <script>
        $('.related-product').select2({
            ajax: {
                url: '{{ route('products.getProducts') }}',
                dataType: 'json',
                tags: true,
                multiple: true,
                minimumInputLength: 3,
                processResults: function(data) {
                    return {
                        results: data.tags
                    };
                }
            }
        });

        $("#title").change(function() {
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

        $("#productForm").submit(function(event) {
            event.preventDefault();
            var formArray = $(this).serializeArray();
            $("button[type='submit']").prop('disabled', true);
            $.ajax({
                url: '{{ route('products.update', $product->id) }}',
                type: 'put',
                data: formArray,
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function(response) {
                    //$("button[type='submit']").prop('disabled', false);
                    if (response['status'] == true) {
                        window.location.href = "{{ route('products.index') }}";
                    } else {
                        var errors = response['errors'];
                        $(".error").removeClass('text-danger').html('');
                        $.each(errors, function(key, value) {
                            $(`#${key}`).siblings('p').addClass('text-danger').html(value);
                        });
                    }
                },
                error: function() {
                    console.log("something went wrong khaniya");
                }
            });
        });

        $("#category").change(function() {
            var category_id = $(this).val();
            $.ajax({
                url: '{{ route('product-subCategories.create') }}',
                type: 'get',
                data: {
                    category_id: category_id
                },
                dataType: 'json',
                success: function(response) {
                    $("#sub_category").find("option").not(":first").remove();
                    $.each(response['subCategories'], function(key, item) {
                        $("#sub_category").append(
                            `<option value='${item.id}'>${item.name}</option>`)
                    });
                },
                error: function() {
                    console.log("something went wrong");
                }
            });
        });

        Dropzone.autoDiscover = false; // Disable auto-discovery

        $(document).ready(function() {
            const dropzone = new Dropzone("#image", {
                url: "{{ route('temp-images.create') }}", // Your upload URL
                maxFiles: 10, // Allow only one file
                paramName: 'image', // The field name for the uploaded file
                acceptedFiles: "image/jpeg,image/png,image/gif,image/jpg", // Accepted image types
                addRemoveLinks: true, // Allow removal of files
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}' // CSRF token for security
                },
                success: function(file, response) {
                    // Create a new hidden input field for the image ID and append it to the form
                    const inputField = $("<input>")
                        .attr("type", "hidden")
                        .attr("name", "image_id[]") // Using [] so it will be stored as an array
                        .val(response.image_id); // The image ID returned by the server

                    // Append the new input field to the form
                    $("#image_id_container").append(
                        inputField
                        ); // Assuming you have a div with the id 'image_id_container' to append the hidden inputs
                }
            });
        });
    </script>
@endsection
