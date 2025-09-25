<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductRating;
use App\Models\SubCategory;
use App\Models\TempImage;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function index(Request $request){
        $products = Product::latest()->with('product_images');
        // dd($products);
        if(!empty($request->keyword)){
            $products = $products->where('title', 'like', '%'.$request->keyword.'%');
        }
        $products = $products->paginate(10);
        // dd($products);
        return view('admin.product.list', ['products' => $products]);
    }
    //
    public function create(){
        $data = [];
        $categories = Category::orderBy('name', 'ASC')->get();
        $data['categories'] = $categories;
        $brands = Brand::orderBy('name', 'ASC')->get();
        $data['brands'] = $brands;
        return view('admin.product.create', $data);
    }


    public function store(Request $request){
        $rules = [
            'title' => 'required',
            'slug' => 'required|unique:products',
            'price' => 'required|numeric',
            'sku' => 'required|unique:products',
            'track_qty' => 'required|in:Yes,No',
            'category' => 'required|numeric',
            'is_featured' => 'required|in:Yes,No'
        ];

        if(!empty($request->track_qty)  && $request->track_qty == 'Yes'){
            $rules['qty'] = 'required|numeric';
        }
        $validator = Validator::make($request->all(), $rules);

        if($validator->passes()){
            $product = new Product();
            $product->title = $request->title;
            $product->slug = $request->slug;
            $product->price = $request->price;
            $product->compare_price = $request->compare_price;
            $product->sku = $request->sku;
            $product->barcode = $request->barcode;
            $product->qty = $request->qty;
            $product->description = $request->description;
            $product->status = $request->status;
            $product->category_id = $request->category;
            $product->sub_category_id = $request->sub_category;
            $product->sub_category_id = $request->sub_category;
            $product->brand_id = $request->brand_id;
            $product->is_featured = $request->is_featured;
            $product->related_products = (!empty($request->related_products)) ? implode(',', $request->related_products) : '';
            $product->save();

            //save Pics
            if(!empty($request->image_id)){
                foreach($request->image_id as $temp_image_id){
                    $tempImageInfo = TempImage::find($temp_image_id);
                    $extArray = explode('.', $tempImageInfo->image);
                    $ext = last($extArray);

                    $productImage = new ProductImage();
                    $productImage->product_id = $product->id;
                    $productImage->image = 'Null';
                    $productImage->save();

                    $imageName = $product->id.'-'.$productImage->id.'-'.time().'.'.$ext;

                    $productImage->image = $imageName;
                    $productImage->save();

                    //save the image
                    $sPath = public_path().'/temp/'.$tempImageInfo->image;
                    $dPath = public_path().'/uploads/product/'.$imageName;
                    if(file_exists($sPath)){
                        File::move($sPath, $dPath);
                    } else {
                        Log::error('Image file not found! ' . $sPath);
                    }
                }
            }
            //end of save pics
            $request->session()->flash('success', 'Product Added Successfully.');
            return response()->json([
                'status' => true,
                'message' => 'Product Added Successfully.'
            ]);
        } else {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }

    }


    public function edit($id, Request $request){
        $product = Product::find($id);

        if(empty($product)){
            $request->session()->flash('error', 'Product Not found!');
            return redirect()->route('products.index');
        }
        
        //Fetch product images
        $productImages = ProductImage::where('product_id', $product->id)->get();
        
        
        $subCategories = SubCategory::where('category_id', $product->category_id)->get();

        //Fetch related products
        $relatedProducts = [];
        if($product->related_products != ''){
            $productsArray = explode(',', $product->related_products);
            $relatedProducts = Product::whereIn('id', $productsArray)->get();
        }


        $categories = Category::orderBy('name', 'ASC')->get();
        $brands = Brand::orderBy('name', 'ASC')->get();
        
        $data = [];
        $data['product'] = $product;
        $data['subCategories'] = $subCategories;
        $data['productImages'] = $productImages;
        $data['categories'] = $categories;
        $data['brands'] = $brands;
        $data['relatedProducts'] = $relatedProducts;
        return view('admin.product.edit', $data);
    }


    public function update($id, Request $request){

        $product = Product::find($id);

        $rules = [
            'title' => 'required',
            'slug' => 'required|unique:products,slug,'.$product->id.',id',
            'price' => 'required|numeric',
            'sku' => 'required|unique:products,sku,'.$product->id.',id',
            'track_qty' => 'required|in:Yes,No',
            'category' => 'required|numeric',
            'is_featured' => 'required|in:Yes,No'
        ];

        if(!empty($request->track_qty)  && $request->track_qty == 'Yes'){
            $rules['qty'] = 'required|numeric';
        }
        $validator = Validator::make($request->all(), $rules);

        if($validator->passes()){
            $product->title = $request->title;
            $product->slug = $request->slug;
            $product->price = $request->price;
            $product->compare_price = $request->compare_price;
            $product->sku = $request->sku;
            $product->barcode = $request->barcode;
            $product->qty = $request->qty;
            $product->description = $request->description;
            $product->status = $request->status;
            $product->category_id = $request->category;
            $product->sub_category_id = $request->sub_category;
            $product->sub_category_id = $request->sub_category;
            $product->brand_id = $request->brand_id;
            $product->is_featured = $request->is_featured;
            $product->related_products = (!empty($request->related_products)) ? implode(',', $request->related_products) : '';
            $product->save();

            //save Pics
            //end of save pics
            $request->session()->flash('success', 'Product Updated Successfully.');
            return response()->json([
                'status' => true,
                'message' => 'Product Updated Successfully.'
            ]);
        } else {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }
    }


    public function destroy($id, Request $request){
        $product = Product::find($id);

        if(empty($product)){
            $request->session()->flash('error', 'Product not found!');
            return response()->json([
                'status' => false,
                'notFound' => true
            ]);
        }

        $productImages = ProductImage::where('product_id', $id)->get();

        if(!empty($productImages)){
            foreach($productImages as $image){
                File::delete(public_path().'/uploads/product/'.$image->image);
            }
            ProductImage::where('product_id', $id)->delete();
        }

        $product->delete();
        $request->session()->flash('success', 'Product Delted Successfully');
        return response()->json([
            'status' => true,
            'message' => 'Product Delted Successfully'
        ]);
    }


    public function getProducts(Request $request){
        $tempProducts = [];
        if($request->term != ''){
            $products = Product::where('title', 'like', '%'.$request->term.'%')->get();
            foreach($products as $product){
                $tempProducts[] = array('id' => $product->id, 'text' => $product->title);
            }
        }
        // print_r($tempProducts);
        return response()->json([
            'tags' => $tempProducts,
            'status' => true,
        ]);
    }


    public function productRatings(Request $request){
        $ratings = ProductRating::select('product_ratings.*', 'products.title as ProductTitle')->orderBy('product_ratings.created_at', 'DESC');
        $ratings = $ratings->leftjoin('products', 'products.id', 'product_ratings.product_id');
        if(!empty($request->keyword)){
            $ratings = $ratings->orWhere('products.title', 'like', '%'.$request->keyword.'%');
            $ratings = $ratings->orWhere('product_ratings.username', 'like', '%'.$request->keyword.'%');
        }
        $ratings = $ratings->paginate(10);
        return view('admin.product.ratings', ['ratings' => $ratings]);
    }


    public function changeRatingsStatus(Request $request){
        $rating_status = ProductRating::find($request->id);
        $rating_status->status = $request->status;
        $rating_status->save();
        session()->flash('success', 'Status changes successfully');
        return response()->json([
            'status' => true
        ]);
    }
}
