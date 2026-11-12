<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\ProductReturn;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;

class DashboardController extends Controller
{
    public function index()
    {
        // Total pelanggan
        $totalPelanggan = User::where('role', 'pelanggan')->count();

        // Total produk
        $totalProduk = Product::count();

        // Total pesanan
        $totalPesanan = Transaction::count();

        // Total pendapatan dari transaksi yang sudah dibayar
        $totalPendapatan = Transaction::where('payment_status', 'paid')
            ->sum('total_harga');

        // Total pengajuan return pesanan
        $totalReturn = ProductReturn::count();

        $returnPending = ProductReturn::where('status', ProductReturn::STATUS_PENDING)->count();


        // Pesanan terbaru
        $pesananTerbaru = Transaction::with('user')
            ->latest('transaction_date')
            ->take(5)
            ->get();


        // Status pesanan
        $pesananPending = Transaction::where('status', 'pending')->count();

        $pesananProcessed = Transaction::where('status', 'processed')->count();

        $pesananSelesai = Transaction::where('status', 'completed')->count();


        // Data tanggal 7 hari terakhir
        $tanggal = collect();

        for ($i = 6; $i >= 0; $i--) {

            $tanggal->push(
                now()->subDays($i)->format('Y-m-d')
            );

        }


        // Grafik jumlah pesanan
        $grafikPesanan = $tanggal->map(function ($date) {

            return Transaction::whereDate(
                'transaction_date',
                $date
            )->count();

        });


        return view('admin.dashboard', compact(
            'totalPelanggan',
            'totalProduk',
            'totalPesanan',
            'totalPendapatan',
            'totalReturn',
            'returnPending',
            'pesananTerbaru',
            'pesananPending',
            'pesananProcessed',
            'pesananSelesai',
            'tanggal',
            'grafikPesanan'
        ));
    }

    public function data()
    {
        // Total pelanggan
        $totalPelanggan = User::where('role', 'pelanggan')->count();

        // Total produk
        $totalProduk = Product::count();

        // Total pesanan
        $totalPesanan = Transaction::count();

        // Total pendapatan dari transaksi yang sudah dibayar
        $totalPendapatan = Transaction::where('payment_status', 'paid')
            ->sum('total_harga');

        // Total pengajuan return pesanan
        $totalReturn = ProductReturn::count();

        $returnPending = ProductReturn::where('status', ProductReturn::STATUS_PENDING)->count();

        // Pesanan terbaru
        $pesananTerbaru = Transaction::with('user')
            ->latest('transaction_date')
            ->take(5)
            ->get()
            ->map(function ($pesanan) {
                $paymentLabels = [
                    'transfer' => 'Transfer',
                    'qris' => 'QRIS',
                    'ewallet' => 'E-Wallet',
                    'cod' => 'COD',
                ];

                $statusLabel = match($pesanan->status) {
                    'pending' => 'Pending',
                    'paid' => 'Dibayar',
                    'processed' => 'Diproses',
                    'shipped' => 'Dikirim',
                    'completed' => 'Selesai',
                    'cancelled' => 'Dibatalkan',
                    default => ucfirst($pesanan->status),
                };

                $statusClass = match($pesanan->status) {
                    'pending' => 'bg-amber-50 text-amber-700',
                    'paid' => 'bg-emerald-50 text-emerald-700',
                    'processed' => 'bg-blue-50 text-blue-700',
                    'shipped' => 'bg-slate-100 text-slate-700',
                    'completed' => 'bg-green-50 text-green-700',
                    'cancelled' => 'bg-red-50 text-red-700',
                    default => 'bg-slate-100 text-slate-600',
                };

                return [
                    'kode_transaksi' => $pesanan->kode_transaksi,
                    'transaction_date' => $pesanan->transaction_date?->format('d M Y, H:i'),
                    'user_initial' => strtoupper(substr($pesanan->user->name ?? 'P', 0, 1)),
                    'user_name' => $pesanan->user->name ?? '-',
                    'user_email' => $pesanan->user->email ?? '-',
                    'payment_method' => $paymentLabels[$pesanan->payment_method] ?? ucfirst($pesanan->payment_method),
                    'total_harga' => 'Rp ' . number_format($pesanan->total_harga, 0, ',', '.'),
                    'status_label' => $statusLabel,
                    'status_class' => $statusClass,
                ];
            });

        // Status pesanan
        $pesananPending = Transaction::where('status', 'pending')->count();
        $pesananProcessed = Transaction::where('status', 'processed')->count();
        $pesananSelesai = Transaction::where('status', 'completed')->count();

        // Data tanggal 7 hari terakhir
        $tanggal = collect();
        for ($i = 6; $i >= 0; $i--) {
            $tanggal->push(now()->subDays($i)->format('Y-m-d'));
        }

        // Grafik jumlah pesanan
        $grafikPesanan = $tanggal->map(function ($date) {
            return Transaction::whereDate('transaction_date', $date)->count();
        });
        
        $labels = $tanggal->map(fn ($date) => \Carbon\Carbon::parse($date)->locale('id')->translatedFormat('d M'));

        return response()->json([
            'totalPelanggan' => number_format($totalPelanggan),
            'totalProduk' => number_format($totalProduk),
            'totalPesanan' => number_format($totalPesanan),
            'totalPendapatan' => 'Rp ' . number_format($totalPendapatan, 0, ',', '.'),
            'totalReturn' => number_format($totalReturn),
            'returnPending' => $returnPending,
            'pesananTerbaru' => $pesananTerbaru,
            'pesananPending' => $pesananPending,
            'pesananProcessed' => $pesananProcessed,
            'pesananSelesai' => $pesananSelesai,
            'labels' => $labels,
            'grafikPesanan' => $grafikPesanan,
        ]);
    }

    public function pdf()
    {
        $totalPelanggan = User::where('role', 'pelanggan')->count();
        $totalProduk = Product::count();
        $totalPesanan = Transaction::count();
        $totalPendapatan = Transaction::where('payment_status', 'paid')->sum('total_harga');

        $totalReturn = ProductReturn::count();
        $returnPending = ProductReturn::where('status', ProductReturn::STATUS_PENDING)->count();

        $pesananTerbaru = Transaction::with('user')
            ->latest('transaction_date')
            ->take(5)
            ->get();

        $pesananPending = Transaction::where('status', 'pending')->count();
        $pesananProcessed = Transaction::where('status', 'processed')->count();
        $pesananSelesai = Transaction::where('status', 'completed')->count();

        $tanggal = collect();
        for ($i = 6; $i >= 0; $i--) {
            $tanggal->push(now()->subDays($i)->format('Y-m-d'));
        }

        $grafikPesanan = $tanggal->map(function ($date) {
            return Transaction::whereDate('transaction_date', $date)->count();
        });

        $pdf = Pdf::loadView('admin.dashboard_pdf', compact(
            'totalPelanggan',
            'totalProduk',
            'totalPesanan',
            'totalPendapatan',
            'totalReturn',
            'returnPending',
            'pesananTerbaru',
            'pesananPending',
            'pesananProcessed',
            'pesananSelesai',
            'tanggal',
            'grafikPesanan'
        ));

        return $pdf->download('laporan-dashboard-admin.pdf');
    }
}