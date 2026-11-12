<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class StockController extends Controller
{
    /**
     * Menampilkan daftar produk beserta stoknya.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $products = Product::with('category')
            ->when($search, function ($query, $search) {
                $query->where('nama_produk', 'like', '%'.$search.'%');
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('stock.index', compact('products', 'search'));
    }

    public function pdf(Request $request)
    {
        $search = $request->search;

        $products = Product::with('category')
            ->when($search, function ($query, $search) {
                $query->where('nama_produk', 'like', '%'.$search.'%');
            })
            ->latest()
            ->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('stock.pdf', compact('products', 'search'));

        return $pdf->download('laporan-stok-produk.pdf');
    }

    /**
     * Menampilkan form kelola stok untuk produk tertentu.
     */
    public function edit(Product $product)
    {
        return view('stock.edit', compact('product'));
    }

    /**
     * Memproses perubahan stok (tambah/kurang).
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'tipe' => ['required', 'in:tambah,kurang'],
            'jumlah' => ['required', 'integer', 'min:1'],
        ]);

        $jumlah = $request->jumlah;

        if ($request->tipe === 'tambah') {
            $product->stok += $jumlah;
        } else {
            if ($jumlah > $product->stok) {
                return back()
                    ->withInput()
                    ->withErrors(['jumlah' => 'Jumlah pengurangan melebihi stok saat ini ('.$product->stok.' pcs).']);
            }

            $product->stok -= $jumlah;
        }

        $product->save();

        return redirect()
            ->route('admin.stok.index')
            ->with('success', 'Stok produk "'.$product->nama_produk.'" berhasil diperbarui. Stok sekarang: '.$product->stok.' pcs.');
    }
}
