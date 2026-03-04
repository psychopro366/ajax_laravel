<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Http\Requests\UserValidatedRequest;

class UserController extends Controller
{
    /**
    * to render user view
    * @return view
    */
    public function index(){
        $posts = Post::get();
        //$posts = json_decode($data); // decode json
    	return view('ajax.user', compact('posts'));
    }

    /**
    * The store() function that store uses
    *
    * @return void
    */

    public function post(UserValidatedRequest $request){
        try {
            // validate incomming data 
            $data = $request->validated();
           // $data = $request->only('name', 'email', 'profile');
            $data['profile'] = time().'_'.$request->profile->getClientOriginalName();
            // create test arry with key data
            //$test['data'] = json_encode($data); or
            $test['data'] = $data;
            // create and insert both accept array
            $posts = Post::create($test);
            return back();
        } catch (Exception $e) {
            return redirect()->back()->with('errors', $e->getMessage());
        }
    	
    }

    public function edit(Request $request){
       $users = Post::where('id', $request->id)->get();
       return response()->json(['status' => 'Success', 'message' => 'User Fetched Successfully!', 'data' => $users], 200);
    }

    public function update(Request $request){
       
        
        return response()->json(['status' => 'success', 'message' => 'User Updated Successfully', 'id' => $request->userid], 200);
    }
    /**
    * For deleting user
    * 
    * @return void 
    */
    public function delete(Request $request){
        $post = Post::find($request->id);
        $post->delete();
        return back();
    }
}
