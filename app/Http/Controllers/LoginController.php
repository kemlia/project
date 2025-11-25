<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class LoginController extends Controller
{
    public function registerakun(){
        return view('regis/registrasi');
    }

    public function loginakun(){
        return view('regis/login');
    }

    public function daftarakun(Request $request){
       $request->validate([
              'name'=>'required',
              'email'=>'required',
              'password'=>'required'
        ],[
            'name.required'=>"harus diisi",
            'email.required'=>"harus diisi",
            'password.required'=>"harus diisi"

        ]   
           
        );

        user::create([
            'name'=> $request->name,
            'email'=> $request->email,
            'password'=> Hash::make($request->password )
        ]);

          return redirect()->route('login_akun')->with('registrasi', 'registrasi berhasil, silahkan login');
    }
     public function login(Request $request):RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
 
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
 
            return redirect()->route('home')->with('berhasil', 'selamat datang di home');
        }
 
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }


    //   public function login(Request $request)
    // {
       
    //     $request->validate([
    //         'email' => 'required',
    //         'password' => 'required',
    //     ]);

    //     $field = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';
    //     $user = User::where($field, $request->login)->first();
    //     if ($user && Hash::check($request->password, $user->password)) {
    //          Auth::login($user);
    //         session(['user_id' => $user->id, ' name' => $user->name]);
             
    //          return redirect()->route('home')->with('berhasil', 'selamat datang di home');
    //     }
       
       
    // }

//     public function logout(Request $request){
//     auth::logout();//logout pengguna
//     $request->session()->invalidate(); // invalid session
//     $request->session()->regenerateToken(); // regenerasi csrf

//     return redirect()-> route('loginak');

//  }

public function logout(Request $request){
    auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login_akun');
}
}
