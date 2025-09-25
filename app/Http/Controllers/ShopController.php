<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductRating;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ShopController extends Controller
{
    public function index(Request $request, $categorySlug = null, $subCategorySlug = null){
        $categorySelected = '';
        $subCategorySelected = '';
        $brandsArray = [];
        

        $categories = Category::orderBy('name', 'ASC')->with('sub_category')->where('status', 1)->get();
        $brands = Brand::orderBy('name', 'ASC')->where('status', 1)->get();
        $products = Product::where('status', 1);

        //Apply filters here
        if(!empty($categorySlug)){
            $category = Category::where('slug', $categorySlug)->first();
            // dd($category->id);
            $products = $products->where('category_id', $category->id);
            $categorySelected = $category->id;
        }

        if(!empty($subCategorySlug)){
            $subCategory = SubCategory::where('slug', $subCategorySlug)->first();
            // dd($category->id);
            $products = $products->where('sub_category_id', $subCategory->id);
            $subCategorySelected = $subCategory->id;
        }

        if(!empty($request->get('brand'))){
            $brandsArray = explode(',',$request->get('brand'));
            $products = $products->whereIn('brand_id', $brandsArray);
        }

        if($request->get('price_max') != '' && $request->get('price_min') != ''){
            if($request->get('price_max') == 1000){
                $products = $products->whereBetween('price', [intval($request->get('price_min')), 1000000]);
            } else {
                $products = $products->whereBetween('price', [intval($request->get('price_min')), intval($request->get('price_max'))]);
            }
        }

        if(!empty($request->get('search'))){
            $products = $products->where('title', 'like', '%'.$request->get('search').'%');
        }

        // $products = $products->orderBy('title', 'ASC');

        if($request->get('sort') != ''){
            if($request->get('latest') == 'latest'){
                $products = $products->orderBy('id', 'DESC');
            } else if($request->get('sort') == 'price_asc'){
                $products = $products->orderBy('price', 'ASC');

            } else {
                $products = $products->orderBy('price', 'DESC');
            }
        } else{
                $products = $products->orderBy('id', 'DESC');
        }
        $products = $products->paginate(6);

        $price_min = intval($request->get('price_min'));
        $price_max = (intval($request->get('price_max')) == 0) ? 1000 : $request->get('price_max');
        $sort = $request->get('sort');

        return view('front.shop', ['categories' => $categories, 'brands' => $brands, 'products' => $products, 'categorySelected' => $categorySelected, 'subCategorySelected' => $subCategorySelected, 'brandsArray' => $brandsArray, 'price_min' => $price_min, 'price_max' => $price_max, 'sort' => $sort]);
    }


    public function product($slug){
        // echo $slug;
        $product = Product::where('slug', $slug)
                    ->withCount('product_ratings')
                    ->withSum('product_ratings', 'rating')
                    ->with(['product_images', 'product_ratings'])->first();
        //Fetch realted products
        $relatedProducts = [];
        if(!empty($product->related_products)){
            $productsArray = explode(',', $product->related_products);
            $relatedProducts = Product::whereIn('id', $productsArray)->where('status',1)->with('product_images')->get();
        }
        // dd($product);
        if($product == null){
            abort(404);
        }

        //    "product_ratings_count" => 0
    // "product_ratings_sum_rating" => null
        $avgRating = '0.0';
        $avgRatingPercentage = 0;
        if($product->product_ratings_count){
            $avgRating = number_format(($product->product_ratings_sum_rating/$product->product_ratings_count), 2);
            $avgRatingPercentage = ($avgRating*100)/5;
        }

        return view('front.product', ['product' => $product, 'relatedProducts' => $relatedProducts, 'avgRating' => $avgRating, 'avgRatingPercentage' => $avgRatingPercentage]);
    }


    public function saveRating($id, Request $request){
        $validator = Validator::make($request->all(), [
            'name' => 'required|min:3',
            'email' => 'required|email',
            'comment' => 'required|min:10',
            'rating' => 'required'
        ]);

        if($validator->fails()){
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }

        $count = ProductRating::where('email', $request->email)->where('product_id', $id)->count();
        if($count > 0){
            session()->flash('error', 'You already rated');
            return response()->json([
                'status' => true,
            ]);
        }

        $productRating = new ProductRating();
        $productRating->product_id = $id;
        $productRating->username = $request->name;
        $productRating->email = $request->email;
        $productRating->comment = $request->comment;
        $productRating->rating = $request->rating;
        $productRating->status = 0;
        $productRating->save();

        session()->flash('success', 'Thanks for your Rating.');
        return response()->json([
            'status' => true,
            'message' => 'Thanks for your Rating.'
        ]);
    }
}
