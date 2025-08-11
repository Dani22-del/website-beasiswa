<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;


class CekStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    // public function handle($request, Closure $next)
    // {
    //       if (!Auth::check()) {
    //         return redirect()->route('login');
    //     }
    //     $user = Auth::user();
        
    //     if ($user->level_user== 'Admin') {
    //         return redirect('dashboard.main');
    //     } elseif ($user->level_user== 'Kepala Sekolah') {
    //         return redirect('dashboard.main');
    //     } elseif ($user->level_user== 'Siswa'){
    //         return redirect('dashboard.main');
    //     }
        
    //     return $next($request);
    // }
   public function handle($request, Closure $next)
{
    if (! Auth::check()) {
        return redirect()->route('login');
    }

    // Contoh: hanya izinkan level tertentu mengakses route ini
    if (! in_array(Auth::user()->level_user, ['Admin','Kepala Sekolah','Siswa'])) {
        abort(403, 'Anda tidak memiliki akses');
    }

    return $next($request);
}

}
