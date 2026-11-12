<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\user;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
     public function index()
    {
        $pelanggans = User::where('role', 'pelanggan')
            ->latest()
            ->get();

        return view('admin.pelanggan_list.index', compact('pelanggans'));
    }
    public function pdf()
    {
        $pelanggans = User::where('role', 'pelanggan')
            ->latest()
            ->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.pelanggan_list.pdf', compact('pelanggans'));
        
        return $pdf->download('laporan-pelanggan.pdf');
    }
}
