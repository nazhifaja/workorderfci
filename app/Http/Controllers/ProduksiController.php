<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProduksiController extends Controller
{
    public function dashboard()
    {
        // Dummy data for production statistics
        $stats = [
            'total_produksi_hari_ini' => 150,
            'total_produksi_minggu_ini' => 875,
            'total_produksi_bulan_ini' => 3420,
            'produk_dalam_proses' => 45,
        ];

        return view('produksi.dashboard', compact('stats'));
    }
}
