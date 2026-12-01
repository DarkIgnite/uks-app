<?php

namespace App\Exports; // lokasi class export

use Illuminate\Contracts\View\View; // tipe data view
use Maatwebsite\Excel\Concerns\FromView; // isi Excel diambil dari view
use Maatwebsite\Excel\Concerns\ShouldAutoSize; // lebar kolom otomatis

class KunjunganExport implements FromView, ShouldAutoSize // export data kunjungan
{ // awal class
    public function __construct(private $kunjungan) // terima data kunjungan dari controller
    { // awal constructor
    } // akhir constructor

    public function view(): View // tabel yang dijadikan Excel
    { // awal fungsi
        return view('kunjungan.tabel', ['kunjungan' => $this->kunjungan]); // pakai tabel yang sama dengan PDF
    } // akhir fungsi
} // akhir class
