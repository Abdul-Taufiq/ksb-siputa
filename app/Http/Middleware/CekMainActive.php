<?php

namespace App\Http\Middleware;

use App\Models\Cabang;
use Closure;
use Illuminate\Http\Request;

class CekMainActive
{
    public function handle(Request $request, Closure $next)
    {
        $cabang = Cabang::where('id_cabang', 30)->first();
        if ($cabang->kode !== 'ON' && $cabang->cabang !== 'ON') {
            # code...
            return response()->view('errors.maintenance');
        }

        return $next($request);
    }
}
