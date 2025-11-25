<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\coment;

class UserController extends Controller
{
public function index(){
    $user = Post::all();
    return view ('user.user', compact('user'));
}

public function detail($id){
    $user = Post::find($id);
    $data = coment::where('post_id', $id)->get();
    return view ('user.detail', compact('user', 'data'));
}


}
