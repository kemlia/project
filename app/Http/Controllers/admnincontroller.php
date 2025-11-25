<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class admnincontroller extends Controller
{
  

    public function home(){
       $data = Post::all();
        return view('home', compact('data') );
    }

    public function about(){
       
        return view('about' );
    }

    public function tambahData(){
       
        return view('tambahdata' );
    }

    public function edit ($id){
        $data = Post::find($id);
        return view('edit', compact('data'));

       
    }

  public function ganti(Request $request,$id){

     $request->validate([
        'title' => 'required|string|max:255',
        'content' => 'required|string',
        'gambar' => 'required|image|mimes:jfif,jpeg,png,jpg,gif,svg|max:2048'
    ]);
    if ($request->hasFile('gambar')) {
        $file = $request->file('gambar');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('img'), $fileName);
    Post::where('id',$id)->update([
        'title'=> $request->title,
        'gambar'=> 'img/' . $fileName,
        'content'=> $request->content
    ]);
}
    return redirect()->route('home');
  }

    public function kirim(Request $request){
    // dd($request);
          $request->validate([
        'title' => 'required|string|max:255',
        'content' => 'required|string',
        'gambar' => 'required|image|mimes:jfif,jpeg,png,jpg,gif,svg|max:2048'
    ]);

     if ($request->hasFile('gambar')) {
        $file = $request->file('gambar');
        $fileName =$file->getClientOriginalName();
        $file->move(public_path('img'), $fileName);

         Post::create([
        'title'=> $request->title,
        'gambar'=>$fileName, 
        'content'=> $request->content

        
    ]);

    }
   
    
    return redirect()->route('home')->with('success', 'data berhasil ditambahkan');
    }

    public function hapus($id){
        Post::where('id',$id)->delete();

        return redirect()->route('home')->with('hapus', 'berhasil dihapus');
    }
    
    

 public function sampah(){
    $data = Post::onlyTrashed()->get();
    return view('sampah.sampah',compact('data'));
 }

 public function kembalikan($id)
 {
         $guru = post::onlyTrashed()->where('id',$id);
         $guru->restore();

         return redirect()->route('home')->with('recycle', 'berhasil dikembalikan');
        
 }

 public function permanen($id)
{
    	
    	$guru = post::onlyTrashed()->findOrFail($id);
        File::delete('img/'.$guru->gambar);
        
        $guru->forceDelete(); // Hapus permanen
    
 
    	return redirect()->back()->with('permanen', 'berhasil dihapus permanen');
}

public function restore()
{
    		
    	$guru = post::onlyTrashed();
        $guru->restore();
 
    	return redirect()->route('sampahdata');
}

public function cariData(Request $request){
    $cari = $request->cariData;

    $data = Post::where('title', 'like', '%' . $cari . '%')->get();

    return view('home', compact('data'));
}


}
    