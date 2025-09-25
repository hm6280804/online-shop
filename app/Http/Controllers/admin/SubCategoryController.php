<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SubCategoryController extends Controller
{
    public function index(Request $request){
        $subCategories = SubCategory::select('sub_categories.*', 'categories.name as CategoryName')
        ->leftJoin('categories', 'categories.id', 'sub_categories.category_id');
        if(!empty($request->keyword)){
            $subCategories = $subCategories->where('sub_categories.name', 'like', '%'.$request->keyword.'%');
            $subCategories = $subCategories->orwhere('categories.name', 'like', '%'.$request->keyword.'%');
        }
        $subCategories = $subCategories->orderBy('sub_categories.created_at', 'desc');
        $subCategories=$subCategories->paginate(10);
        return view('admin.sub_category.list', compact('subCategories'));
    }
    public function create(){
        $categories = Category::orderBy('name', 'DESC')->get();
        return view('admin.sub_category.create', compact('categories'));
    }

    public function store(Request $request){
        $validator = Validator::make($request->all(),[
            'name'=> 'required',
            'slug' => 'required|unique:sub_categories',
            'category_id' => 'required',
            'status' => 'required'
        ]);

        if($validator->passes()){
            $subCategory = new SubCategory();
            $subCategory->category_id = $request->category_id;
            $subCategory->name = $request->name;
            $subCategory->slug = $request->slug;
            $subCategory->status = $request->status;
            $subCategory->showOnHome = $request->showOnHome;
            $subCategory->save();

            $request->session()->flash('success', 'Sub Category added Successfully.');
            return response()->json([
                'status' => true,
                'message' => 'Sub Category added Successfully.'
            ]);
        } else {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }
    }

    public function edit($id, Request $request){
        $subCategory = SubCategory::find($id);
        if(empty($subCategory)){
            $request->session()->flash('error', 'Sub Category not found!');
            return redirect()->route('sub-categories.index');
        }

        $categories = Category::orderBy('name', 'DESC')->get();
        return view('admin.sub_category.edit', ['subCategory'=> $subCategory, 'categories' => $categories]);
    }

    public function update($id, Request $request){
        $subCategory = SubCategory::find($id);
        if(empty($subCategory)){
            $request->session()->flash('error', 'Sub Category not found!');
            // return redirect()->route('sub-categories.index');
            return response()->json([
                'status' => false,
                'notFound' => true
            ]);
        }
        $validator = Validator::make($request->all(),[
            'name'=> 'required',
            'slug' => 'required|unique:categories,slug,'.$subCategory->id.',id',
            'category_id' => 'required',
            'status' => 'required'
        ]);

        if($validator->passes()){
            $subCategory->category_id = $request->category_id;
            $subCategory->name = $request->name;
            $subCategory->slug = $request->slug;
            $subCategory->status = $request->status;
            $subCategory->showOnHome = $request->showOnHome;
            $subCategory->save();

            $request->session()->flash('success', 'Sub Category Updated Successfully.');
            return response()->json([
                'status' => true,
                'message' => 'Sub Category Updated Successfully.'
            ]);
        } else {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }
    }

    public function destroy($id , Request $request){
        $subCategory = SubCategory::find($id);
        if(empty($subCategory)){
            $request->session()->flash('error', 'Sub Category not found!');
            // return redirect()->route('sub-categories.index');
            return response()->json([
                'status' => false,
                'notFound' => true
            ]);
        }

        $subCategory->delete();
        $request->session()->flash('success', 'Sub Category Deleted successfully');
        return response()->json([
                'status' => true,
                'message' => 'Sub Category deleted Successfully.'
            ]);
    }
}
