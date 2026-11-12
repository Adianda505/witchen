<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductReturn;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\User;
use App\Notifications\ReturnDecisionNotification;
use App\Notifications\ReturnReplacementReceivedNotification;
use App\Notifications\ReturnRequestNotification;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ReturnController extends Controller
{
    /**
     * Pengajuan return oleh pembeli.
     *
     * Pembeli memilih sendiri jenis return: penggantian produk (ganti) atau
     * pengembalian dana. Tidak ada kategori alasan anymore, pembeli cukup
     * menuliskan deskripsi alasan dan melampirkan bukti foto.
     *
     * Pengembalian dana pada pesanan COD juga memerlukan data rekening /
     * e-wallet tujuan karena tidak ada metode pembayaran asal yang bisa
     * dikembalikan.
     *
     * Hanya dapat dilakukan selama pesanan sudah diterima pembeli dan
     * belum melebihi 1x24 jam sejak pesanan diterima.
     */
    public function store(Request $request, Transaction $transaction)
    {
        if ($transaction->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }

        if (! $transaction->received()) {
            return back()->with(
                'error',
                'Pesanan harus dikonfirmasi diterima terlebih dahulu.'
            );
        }

        if (! $transaction->canReturn()) {
            return back()->with(
                'error',
                'Pengajuan return hanya dapat dilakukan dalam 1x24 jam setelah pesanan diterima.'
            );
        }

        if ($transaction->returnRequest) {
            return back()->with(
                'error',
                'Pengajuan return untuk pesanan ini sudah pernah diajukan.'
            );
        }

        $jenisReturn = $request->jenis_return;

        // Rekening / e-wallet tujuan hanya diminta untuk pengembalian dana
        // pada pesanan COD, karena tidak ada metode pembayaran asal.
        $wajibRekening = $jenisReturn === ProductReturn::JENIS_REFUND
            && $transaction->needsRefundAccount();

        $request->validate([
            'jenis_return' => ['required', 'in:'.ProductReturn::JENIS_REPLACE.','.ProductReturn::JENIS_REFUND],
            'refund_nama' => [$wajibRekening ? 'required' : 'nullable', 'string', 'max:100'],
            'refund_nomor' => [$wajibRekening ? 'required' : 'nullable', 'string', 'max:64'],
            'alasan' => ['required', 'string', 'min:10', 'max:1000'],
            'bukti_foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'refund_nama.required' => 'Nama pemilik rekening / e-wallet wajib diisi untuk pengembalian dana pesanan COD.',
            'refund_nomor.required' => 'Nomor rekening / e-wallet tujuan wajib diisi untuk pengembalian dana pesanan COD.',
        ]);

        $fotoPath = $request->file('bukti_foto')->store('returns', 'public');

        $productReturn = ProductReturn::create([
            'transaction_id' => $transaction->id,
            'user_id' => auth()->id(),
            'jenis_return' => $jenisReturn,
            'refund_nama' => $wajibRekening ? $request->refund_nama : null,
            'refund_nomor' => $wajibRekening ? $request->refund_nomor : null,
            'alasan' => $request->alasan,
            'bukti_foto' => $fotoPath,
            'status' => ProductReturn::STATUS_PENDING,
        ]);

        $admins = User::where('role', 'admin')->get();

        foreach ($admins as $admin) {
            $admin->notify(
                new ReturnRequestNotification($productReturn)
            );
        }

        return back()->with(
            'success',
            'Pengajuan return pesanan #'.$transaction->kode_transaksi.
            ' berhasil dikirim dan menunggu konfirmasi admin.'
        );
    }

    /**
     * Daftar pengajuan return untuk admin.
     */
    public function index(Request $request)
    {
        $query = ProductReturn::with(['transaction', 'user'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $returns = $query->paginate(10)->withQueryString();

        return view('admin.returns.index', compact('returns'));
    }

    /**
     * Unduh seluruh data pengajuan return dalam format PDF.
     *
     * Mengambil semua pengajuan return (bukan hanya halaman pertama) tanpa
     * paginasi. Filter status yang sedang dipakai admin diteruskan agar file
     * PDF sesuai dengan data yang sedang dilihat. Bila filter tidak diisi,
     * seluruh data return diekspor.
     */
    public function pdf(Request $request)
    {
        $query = ProductReturn::with(['transaction', 'user'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $returns = $query->get();

        $ringkasan = [
            'total' => $returns->count(),
            'pending' => $returns->where('status', ProductReturn::STATUS_PENDING)->count(),
            'approved' => $returns->where('status', ProductReturn::STATUS_APPROVED)->count(),
            'rejected' => $returns->where('status', ProductReturn::STATUS_REJECTED)->count(),
            'replace' => $returns->where('jenis_return', ProductReturn::JENIS_REPLACE)->count(),
            'refund' => $returns->where('jenis_return', ProductReturn::JENIS_REFUND)->count(),
        ];

        $statusLabel = match ($request->input('status')) {
            ProductReturn::STATUS_PENDING => 'Menunggu Konfirmasi',
            ProductReturn::STATUS_APPROVED => 'Disetujui',
            ProductReturn::STATUS_REJECTED => 'Ditolak',
            default => 'Semua Status',
        };

        $rows = $returns->map(fn (ProductReturn $return) => [
            'kode' => $return->transaction?->kode_transaksi ?? '#'.$return->transaction_id,
            'nama_pesanan' => $return->transaction?->nama_pesanan ?? 'Pesanan',
            'pelanggan' => $return->user?->name ?? '-',
            'email' => $return->user?->email ?? '-',
            'jenis' => $return->jenisLabel(),
            'jenis_class' => $return->isReplace() ? 'badge-replace' : 'badge-refund',
            'alasan' => $return->alasan,
            'pembayaran' => strtoupper($return->transaction?->payment_method ?? '-'),
            'rekening' => $return->hasRefundAccount()
                ? $return->refundAccountLabel()
                : 'Dikembalikan ke metode pembayaran asal',
            'status' => $return->statusLabel(),
            'status_class' => match ($return->status) {
                ProductReturn::STATUS_PENDING => 'badge-pending',
                ProductReturn::STATUS_REJECTED => 'badge-rejected',
                default => 'badge-approved',
            },
            'diajukan' => $return->created_at?->format('d/m/Y H:i') ?? '-',
            'diputuskan' => $return->decided_at?->format('d/m/Y H:i') ?? '-',
            'pengganti' => match (true) {
                $return->replacementReceived() => 'Sudah diterima pembeli',
                $return->needsReplacementConfirmation() => 'Menunggu konfirmasi pembeli',
                default => '-',
            },
            'foto' => $this->evidenceBase64($return),
        ]);

        $pdf = Pdf::loadView('return.pdf', compact('rows', 'ringkasan', 'statusLabel'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('data-return-pesanan.pdf');
    }

    /**
     * Keputusan admin terhadap pengajuan return.
     *
     * Admin hanya punya dua pilihan: menyetujui atau menolak. Bentuk
     * penyelesaiannya mengikuti jenis return yang dipilih pembeli
     * (ganti produk atau pengembalian dana).
     */
    public function decision(Request $request, ProductReturn $productReturn)
    {
        $request->validate([
            'decision' => ['required', 'in:approve,reject'],
        ]);

        if (! $productReturn->isPending()) {
            return back()->with(
                'error',
                'Pengajuan return ini sudah diputuskan sebelumnya.'
            );
        }

        $decision = $request->decision;

        DB::transaction(function () use ($productReturn, $decision) {
            $transaction = $productReturn->transaction;

            if ($decision === 'reject') {
                $productReturn->status = ProductReturn::STATUS_REJECTED;
                $productReturn->decided_at = now();
                $productReturn->save();

                return;
            }

            $productReturn->status = ProductReturn::STATUS_APPROVED;
            $productReturn->decided_at = now();
            $productReturn->save();

            /*
            |----------------------------------------------------------------------
            | STOK PRODUK KEMBALI KE PENJUAL
            |----------------------------------------------------------------------
            |
            | Baik untuk penggantian produk maupun pengembalian dana, barang
            | kembali ke tangan penjual sehingga stok produk dikembalikan.
            |
            | Untuk penggantian produk, stok baru dipotong lagi saat pembeli
            | mengonfirmasi produk pengganti sudah diterima (method confirmReplacement).
            |
            */

            if ($transaction) {
                $this->restoreStock($transaction);

                $transaction->stock_deducted = false;
                $transaction->save();
            }
        });

        if ($productReturn->user) {
            $productReturn->user->notify(
                new ReturnDecisionNotification($productReturn)
            );
        }

        $kode = $productReturn->transaction?->kode_transaksi ?? '#'.$productReturn->transaction_id;

        $message = match ($decision) {
            'approve' => 'Pengajuan return pesanan '.$kode.' disetujui ('
                .strtolower($productReturn->jenisLabel()).').',
            default => 'Pengajuan return pesanan '.$kode.' ditolak.',
        };

        return back()->with('success', $message);
    }

    /**
     * Pembeli mengonfirmasi produk pengganti sudah diterima kembali.
     *
     * Hanya untuk return penggantian produk yang sudah disetujui admin.
     * Stok produk dipotong kembali karena produk pengganti dikirim ke pembeli.
     */
    public function confirmReplacement(Transaction $transaction)
    {
        if ($transaction->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }

        $productReturn = $transaction->returnRequest;

        if (! $productReturn) {
            return back()->with(
                'error',
                'Pesanan ini tidak memiliki pengajuan return.'
            );
        }

        if (! $productReturn->needsReplacementConfirmation()) {
            return back()->with(
                'error',
                'Konfirmasi produk pengganti tidak tersedia untuk pengajuan return ini.'
            );
        }

        DB::transaction(function () use ($transaction, $productReturn) {
            /*
            |----------------------------------------------------------------------
            | STOK PRODUK PEMGANTI KELUAR
            |----------------------------------------------------------------------
            |
            | Saat pengajuan disetujui, stok produk dikembalikan ke penjual.
            | Sekarang produk pengganti dikirim, sehingga stok dipotong lagi
            | sejumlah qty pesanan. Bila stok tidak cukup, transaksi tetap
            | dicatat namun selisihnya dicatat di log agar dapat ditinjau admin.
            |
            */

            foreach (TransactionDetail::where('transaction_id', $transaction->id)->lockForUpdate()->get() as $detail) {
                $product = Product::where('id', $detail->product_id)
                    ->lockForUpdate()
                    ->first();

                if (! $product) {
                    continue;
                }

                $qty = (int) $detail->qty;

                if ($product->stok < $qty) {
                    \Log::warning('STOK TIDAK CUKUP SAAT KONFIRMASI PRODUK PENGGANTI', [
                        'transaction_id' => $transaction->kode_transaksi,
                        'product_id' => $product->id,
                        'stok_tersedia' => $product->stok,
                        'qty' => $qty,
                    ]);
                }

                $product->stok = max(0, $product->stok - $qty);
                $product->save();
            }

            $transaction->stock_deducted = true;
            $transaction->save();

            $productReturn->replacement_received_at = now();
            $productReturn->save();
        });

        $admins = User::where('role', 'admin')->get();

        foreach ($admins as $admin) {
            $admin->notify(
                new ReturnReplacementReceivedNotification($productReturn)
            );
        }

        return back()->with(
            'success',
            'Terima kasih, produk pengganti pesanan #'.$transaction->kode_transaksi.
            ' sudah dikonfirmasi diterima.'
        );
    }

    /**
     * Baca bukti foto pengajuan return sebagai data URI base64.
     *
     * DomPDF tidak bisa memuat gambar dari URL eksternal, sehingga foto
     * harus disertakan langsung di dalam HTML. Hanya format yang didukung
     * DomPDF (jpeg dan png) yang diambil, sisanya dilewati agar laporan
     * tetap bisa dibuat.
     *
     * Dimensions of the returned image are scaled down proportionally so the
     * photo fits the thumbnail column of the report without stretching.
     *
     * @return array{src: string, width: int, height: int}|null
     */
    private function evidenceBase64(ProductReturn $productReturn, int $maxSize = 48): ?array
    {
        if (blank($productReturn->bukti_foto)) {
            return null;
        }

        $mime = match (strtolower(pathinfo($productReturn->bukti_foto, PATHINFO_EXTENSION))) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            default => null,
        };

        if ($mime === null || ! Storage::disk('public')->exists($productReturn->bukti_foto)) {
            return null;
        }

        $content = Storage::disk('public')->get($productReturn->bukti_foto);

        $size = @getimagesizefromstring($content);

        if ($size === false) {
            return null;
        }

        $ratio = min($maxSize / $size[0], $maxSize / $size[1], 1);

        return [
            'src' => 'data:'.$mime.';base64,'.base64_encode($content),
            'width' => max(1, (int) round($size[0] * $ratio)),
            'height' => max(1, (int) round($size[1] * $ratio)),
        ];
    }

    /**
     * Kembalikan stok produk untuk seluruh item pada sebuah pesanan.
     */
    private function restoreStock(Transaction $transaction): void
    {
        $details = TransactionDetail::where('transaction_id', $transaction->id)
            ->lockForUpdate()
            ->get();

        foreach ($details as $detail) {
            $product = Product::where('id', $detail->product_id)
                ->lockForUpdate()
                ->first();

            if (! $product) {
                continue;
            }

            $product->stok += (int) $detail->qty;
            $product->save();
        }
    }

    /**
     * Hapus foto bukti dari storage (bila produk dihapus).
     */
    public static function deleteEvidence(ProductReturn $productReturn): void
    {
        if ($productReturn->bukti_foto
            && Storage::disk('public')->exists($productReturn->bukti_foto)) {
            Storage::disk('public')->delete($productReturn->bukti_foto);
        }
    }
}
