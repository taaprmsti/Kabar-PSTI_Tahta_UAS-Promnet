<?php

namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureGuideAccepted
{
    public function handle(Request $request, Closure $next): Response
    {
        $akun = $request->user();
        if (! $akun) {
            return redirect()->route('login');
        }       
         if ($akun->peran === 'mahasiswa' && ! $request->session()->get('guide_confirmed')) {
            return redirect()->route('mahasiswa.panduan');
        }
        return $next($request);
    }
}