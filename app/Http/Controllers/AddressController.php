<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    /**
     * Menampilkan daftar alamat user.
     */
    public function index()
    {
        $addresses = auth()->user()
            ->addresses()
            ->latest()
            ->get();

        return view('pelanggan.addresses.index', compact('addresses'));
    }


    /**
     * Menyimpan alamat baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'label' => 'nullable|string|max:50',

            'recipient_name' => [
                'required',
                'string',
                'max:100',
            ],

            'phone' => [
                'required',
                'string',
                'max:20',
            ],

            'address' => [
                'required',
                'string',
                'max:1000',
            ],
        ]);


        $user = auth()->user();


        /*
        |--------------------------------------------------------------------------
        | Jika user belum memiliki alamat,
        | otomatis jadikan alamat pertama sebagai default.
        |--------------------------------------------------------------------------
        */

        $isFirstAddress = !$user->addresses()->exists();


        /*
        |--------------------------------------------------------------------------
        | Jika alamat pertama atau alamat baru disimpan
        |--------------------------------------------------------------------------
        */

        $address = $user->addresses()->create([
            'label' => $validated['label'] ?? null,
            'recipient_name' => $validated['recipient_name'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'is_default' => $isFirstAddress,
        ]);


        return redirect()
            ->back()
            ->with('success', 'Alamat berhasil ditambahkan.');
    }


    /**
     * Memperbarui alamat yang sudah ada.
     */
    public function update(Request $request, Address $address)
    {
        // Pastikan alamat milik user yang sedang login
        abort_unless(
            $address->user_id === auth()->id(),
            403
        );

        $validated = $request->validate([
            'label' => 'nullable|string|max:50',
            'recipient_name' => [
                'required',
                'string',
                'max:100',
            ],
            'phone' => [
                'required',
                'string',
                'max:20',
            ],
            'address' => [
                'required',
                'string',
                'max:1000',
            ],
        ]);

        $address->update([
            'label' => $validated['label'] ?? null,
            'recipient_name' => $validated['recipient_name'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
        ]);

        return back()->with(
            'success',
            'Alamat berhasil diperbarui.'
        );
    }


    /**
     * Menjadikan alamat sebagai alamat utama.
     */
    public function setDefault(Address $address)
    {
        // Pastikan alamat milik user yang sedang login
        abort_unless(
            $address->user_id === auth()->id(),
            403
        );


        // Hapus status default dari alamat lain
        auth()->user()
            ->addresses()
            ->update([
                'is_default' => false,
            ]);


        // Jadikan alamat ini sebagai default
        $address->update([
            'is_default' => true,
        ]);


        return back()->with(
            'success',
            'Alamat utama berhasil diubah.'
        );
    }


    /**
     * Menghapus alamat.
     */
    public function destroy(Address $address)
    {
        // Pastikan alamat milik user yang sedang login
        abort_unless(
            $address->user_id === auth()->id(),
            403
        );


        $wasDefault = $address->is_default;


        $address->delete();


        /*
        |--------------------------------------------------------------------------
        | Jika alamat yang dihapus adalah default,
        | jadikan alamat terbaru sebagai default.
        |--------------------------------------------------------------------------
        */

        if ($wasDefault) {

            $newDefault = auth()->user()
                ->addresses()
                ->latest()
                ->first();

            if ($newDefault) {
                $newDefault->update([
                    'is_default' => true,
                ]);
            }
        }


        return back()->with(
            'success',
            'Alamat berhasil dihapus.'
        );
    }
}

