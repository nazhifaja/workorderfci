<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function dashboard()
    {
        // Dummy data for inventory statistics
        $stats = [
            'total_stok' => 12500,
            'barang_masuk_hari_ini' => 230,
            'barang_keluar_hari_ini' => 180,
            'stok_menipis' => 15,
        ];

        return view('inventory.dashboard', compact('stats'));
    }
}
