<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\coment;
use App\Models\Post;


class commentcontroller extends Controller
{
  public function index() {
    $one = coment::with('post')->get();
    return view('coment.coment', compact('one'));
}


    
public function tambahkomen(){
    $one = Post::all();
    return view('coment.tambahkomen', compact('one'));
    
}

public function kirimkomen(Request $one){


  
     $one->validate([
        'post_id' => 'required|integer|exists:posts,id',
        'name' => 'required|string|max:255',
        'comment' => 'required|string',
    ]);
    
    coment::create([
        'post_id' => $one->post_id,
        'name' => $one->name,
        'comment' => $one->comment
    ]);

    return redirect()->route('coment'); 
 }

public function updatekomen(Request $one,$id){
    // dd($one->method()); 
    coment::where('id',$id)->update([
        'post_id'=> $one->post_id,
        'comment'=> $one->comment
    ]);
    return redirect()->route('coment');
  }

public function editkomen($id){
    $one= coment::find($id);
    return view('coment/edit_komen', compact('one'));
}

public function hapuskomen($id){
    coment::where('id', $id)->delete();
    return redirect()->route('coment');
}
    
}
