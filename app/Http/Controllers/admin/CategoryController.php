<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\TempImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;


class CategoryController extends Controller
{
    public function index(Request $request){
        $categories = Category::latest();
        if(!empty($request->keyword)){
            $categories = $categories->where('name', 'like', '%'.$request->keyword.'%');
        }
        $categories=$categories->paginate(10);
        return view('admin.category.list', compact('categories'));
    }

    public function create(){
        return view('admin.category.create');
    }

    public function store(Request $request){
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'slug' => 'required|unique:categories'
        ]);

        if($validator->passes()){
            $category = new Category();
            $category->name = $request->name;
            $category->slug = $request->slug;
            $category->status = $request->status;
            $category->showOnHome = $request->showOnHome;
            $category->save();

            if(!empty($request->image_id)){
                $tempImage = TempImage::findOrFail($request->image_id);
                $extArray = explode('.', $tempImage->image);
                $ext = last($extArray);

                $newImageName = $category->id.'.'.$ext;
                $category->image = $newImageName;
                $category->save();
                $sPath = public_path('temp/' . $tempImage->image);
                $dPath = public_path('uploads/category/' . $newImageName);
                File::copy($sPath, $dPath);
            }

            $request->session()->flash('success', 'Category created Successfully.');
            return response()->json([
                'status' => true,
                'message' => 'Category created Successfully.'
            ]);
        } else {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }
    }

    public function edit($categoryId, Request $request){
        $category = Category::find($categoryId);
        if(empty($category)){
            return redirect()->route('categories.index');
        }
        return view('admin.category.edit', compact('category'));
    }

    public function update($categoryId, Request $request){

        $category = Category::find($categoryId);
        if(empty($category)){
            $request->session()->flash('error','Category not found!');
            return response()->json([
                'status' => false,
                'notFound' => true,
                'message' => 'Category not found'
            ]);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'slug' => 'required|unique:categories,slug,'.$category->id.',id'
        ]);

        if($validator->passes()){
            $category->name = $request->name;
            $category->slug = $request->slug;
            $category->status = $request->status;
            $category->showOnHome = $request->showOnHome;
            $category->save();

            $oldImage = $category->image;

            if(!empty($request->image_id)){
                $tempImage = TempImage::findOrFail($request->image_id);
                $extArray = explode('.', $tempImage->image);
                $ext = last($extArray);

                $newImageName = $category->id.'-'.time().'.'.$ext;
                $category->image = $newImageName;
                $category->save();
                $sPath = public_path('temp/' . $tempImage->image);
                $dPath = public_path('uploads/category/' . $newImageName);
                File::copy($sPath, $dPath);

                //Delete old image
                File::delete(public_path().'/uploads/category/'.$oldImage);
            }

            $request->session()->flash('success', 'Category updated Successfully.');
            return response()->json([
                'status' => true,
                'message' => 'Category updated Successfully.'
            ]);
        } else {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }
    }

    public function destroy($categoryId, Request $request){
        $category = Category::find($categoryId);
        if(empty($category)){
            $request->session()->flash('error', 'Category not Found!');
            return response()->json([
            'status' => true,
            'message' => 'Category Not Found!'
        ]);
            // return redirect()->route('categories.index');
        }

        File::delete(public_path().'/uploads/category/'.$category->image);

        $category->delete();
        $request->session()->flash('success', 'Category Deleted successfully');
        return response()->json([
            'status' => true,
            'message' => 'Category Deleted successfully'
        ]);
    }
}
