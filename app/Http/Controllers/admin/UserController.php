<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function index(Request $request){
        $users = User::latest();
        if(!empty($request->get('keyword'))){
            $users = $users->where('name', 'like', '%'.$request->get('keyword').'%');
            $users = $users->orWhere('email', 'like', '%'.$request->get('keyword').'%');
        }
        $users = $users->paginate(10);
        return view('admin.users.list', ['users' => $users]);
    }

    public function create(){
        return view('admin.users.create');
    }


    public function store(Request $request){
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|unique:users,email',
            'password' => 'required|min:4',
            'phone' => 'required|numeric'
        ]);

        if($validator->passes()){

            $user = new User();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->password = Hash::make($request->password);
            $user->phone = $request->phone;
            $user->status = $request->status;
            $user->save();
            session()->flash('success', 'user added successfully.');
            return response()->json([
                'status' => true,
                'errors' => 'user added successfully.'
            ]);

        } else{
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]); 
        }
    }


    public function edit($userId){
        // return view('');
        $user = User::find($userId);
        if($user == null){
            session()->flash('error', 'user not found!');
            return redirect()->route('users.index');
        }
        return view('admin.users.edit', ['user' => $user]);
    }

    public function update(Request $request, $id){
        
        $user = User::find($id);
        if($user == null){
            session()->flash('error', 'user not found!');
            return response()->json([
                'status' => true,
                'errors' => 'user not found!'
            ]);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|unique:users,email,'.$id.',id',
            'phone' => 'required|numeric'
        ]);

        if($validator->passes()){

            $user->name = $request->name;
            $user->email = $request->email;

            if($request->password != ''){
                $user->password = Hash::make($request->password);
            }

            $user->phone = $request->phone;
            $user->status = $request->status;
            $user->save();

            session()->flash('success', 'user updated successfully.');
            return response()->json([
                'status' => true,
                'errors' => 'user updated successfully.'
            ]);

        } else{
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]); 
        }
    }

    public function destroy($id){
        $user = User::find($id);
        if($user == null){
            session()->flash('error', 'user not found!');
            return response()->json([
                'status' => true,
                'error' => 'user not found!'
            ]);
        }

        $user->delete();
        session()->flash('success', 'user deleted successfully!');
            return response()->json([
                'status' => true,
                'error' => 'user deleted successfully!'
            ]);
    }
}
