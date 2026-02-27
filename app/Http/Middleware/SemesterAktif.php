<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\TahunAjaran;

class SemesterAktif
{
    public function handle(Request $request, Closure $next): Response
    {   
       $semester = $request->semester; // ganjil / genap

        $tahunAjaran = TahunAjaran::where('semester', ucfirst($semester))
            ->where('aktif', 1)
            ->first();

        if (!$tahunAjaran) {
            session()->flash(
                'semester_tidak_aktif',
                'Maaf, semester ini belum aktif'
            );
        }

        return $next($request);
    }
}

