<?php

namespace App\Http\Middleware; // lokasi middleware

use Closure; // tipe data untuk proses selanjutnya
use Illuminate\Http\Request; // data permintaan dari browser
use Symfony\Component\HttpFoundation\Response; // tipe data balasan

class AdminMiddleware // penjaga halaman khusus admin
{ // awal class
    public function handle(Request $request, Closure $next): Response // dijalankan sebelum controller
    { // awal fungsi
        if ($request->user()->role !== 'admin') { // kalau yang login bukan admin
            abort(403, 'Halaman ini khusus admin.'); // tolak dengan error 403 (dilarang)
        } // akhir pengecekan

        return $next($request); // kalau admin, lanjut ke controller
    } // akhir fungsi
} // akhir class
