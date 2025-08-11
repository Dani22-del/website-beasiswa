<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use Hash;
use App\Models\User;
use App\Models\Pengguna;

class LoginController extends Controller
{
 public function aksi_login(Request $request)
{
    $credentials = $request->validate([
        'username' => 'required',
        'password' => 'required',
    ], [
        'username.required' => 'Username tidak sesuai.',
        'password.required' => 'Password tidak sesuai.',
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        // Karena semua user pakai tampilan yang sama...
        $redirectUrl = route('dashboard.main');

        return response()->json([
            'code'     => 200,
            'status'   => 'success',
            'message'  => 'Berhasil Login',
            'redirect' => $redirectUrl,
        ]);
    }

    return response()->json([
        'code'    => 401,
        'status'  => 'error',
        'message' => 'Invalid credentials',
    ], 401);
}


//   public function aksi_login(Request $request)
// {
//     $credentials = $request->validate([
//         'username' => 'required',
//         'password' => 'required',
//     ]);

//     if (Auth::attempt($credentials)) {
//         $request->session()->regenerate();
//         // langsung ke route dashboard-admin
//         return redirect()->intended(route('dashboard-admin'));
//     }

//     return back()->withErrors([
//         'username' => 'Username atau password tidak cocok.',
//     ]);
// }
    public function logout()  {
        Auth::logout();
        return redirect('/login');
    }

    public function login() {
     
    //   return $data['data'] = SortirGudang::where('kode_unik','AVO-0001-67a0ee8624006')->with(['setoran.kebunpetani', 'setoran.kebunpengepul'])->get();
  
        return view('login.login');
    }
    public function test() {
     
    //   return $data['data'] = SortirGudang::where('kode_unik','AVO-0001-67a0ee8624006')->with(['setoran.kebunpetani', 'setoran.kebunpengepul'])->get();
   return $data = User::all();
    $data->user->username;
  
    }
}
