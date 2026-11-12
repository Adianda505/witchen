<?php

namespace Database\Seeders;

use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Product;
use App\Models\User;
use App\Models\Address;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        if ($users->isEmpty()) {
            $this->command->warn('Tidak ada user untuk dibuatkan transaksi.');
            return;
        }

        $products = Product::all();

        if ($products->isEmpty()) {
            $this->command->warn('Tidak ada produk di database.');
            return;
        }

        $paymentMethods = ['cod', 'qris', 'ewallet'];
        $deliveryMethods = ['pickup', 'delivery'];
        $statuses = ['pending', 'paid', 'processed', 'completed', 'cancelled'];
        $paymentStatuses = ['unpaid', 'paid', 'cod'];

        $dateRangeStart = now()->subDays(60);
        $dateRangeEnd = now();

        foreach ($users as $user) {
            $addresses = Address::where('user_id', $user->id)->get();
            $numTransactions = rand(2, 5);

            foreach ($user->transactions as $old) {
                $old->details()->delete();
            }
            $user->transactions()->delete();

            for ($t = 0; $t < $numTransactions; $t++) {
                $paymentMethod = $paymentMethods[array_rand($paymentMethods)];
                $deliveryMethod = $deliveryMethods[array_rand($deliveryMethods)];
                $status = $statuses[array_rand($statuses)];

                if ($status === 'cancelled') {
                    $paymentStatus = 'unpaid';
                } elseif ($status === 'completed' || $status === 'paid' || $status === 'processed') {
                    $paymentStatus = 'paid';
                } elseif ($paymentMethod === 'cod') {
                    $paymentStatus = 'cod';
                } else {
                    $paymentStatus = $paymentStatuses[array_rand($paymentStatuses)];
                }

                $selectedProducts = $products->random(rand(1, min(5, $products->count())));
                $shippingCost = 0;
                $deliveryAddressId = null;
                $recipientName = $user->username;
                $recipientPhone = '081' . rand(100000000, 999999999);
                $deliveryAddress = null;
                $deliveryDistrict = null;
                $deliveryCity = null;
                $postalCode = null;

                if ($deliveryMethod === 'delivery') {
                    $shippingCost = 10000;
                    if ($addresses->isNotEmpty()) {
                        $addr = $addresses->random();
                        $deliveryAddressId = $addr->id;
                        $recipientName = $addr->recipient_name;
                        $recipientPhone = $addr->phone;
                        $deliveryAddress = $addr->address;
                    } else {
                        $deliveryAddress = 'Jl. Contoh No. 123, Jakarta';
                    }
                    $deliveryDistrict = 'Kecamatan ' . fake()->citySuffix();
                    $deliveryCity = fake()->city();
                    $postalCode = fake()->numerify('#####');
                }

                $stockDeducted = in_array($status, ['paid', 'processed', 'completed']);

                $subtotal = 0;
                $itemsData = [];

                foreach ($selectedProducts as $product) {
                    $qty = rand(1, 3);
                    $harga = (float) $product->harga;
                    $itemSubtotal = $harga * $qty;
                    $subtotal += $itemSubtotal;

                    $itemsData[] = [
                        'product_id' => $product->id,
                        'qty' => $qty,
                        'harga' => $harga,
                        'subtotal' => $itemSubtotal,
                    ];
                }

                $totalHarga = $subtotal + $shippingCost;

                $transactionDate = fake()->dateTimeBetween($dateRangeStart, $dateRangeEnd);
                $kodeTransaksi = 'TRX-' . $transactionDate->format('YmdHis') . '-' . $user->id . '-' . rand(1000, 9999);

                DB::transaction(function () use (
                    $user, $kodeTransaksi, $totalHarga, $paymentMethod,
                    $paymentStatus, $status, $deliveryMethod, $deliveryAddressId,
                    $recipientName, $recipientPhone, $deliveryAddress,
                    $deliveryDistrict, $deliveryCity, $postalCode,
                    $shippingCost, $transactionDate, $stockDeducted, $itemsData
                ) {
                    $transaction = Transaction::create([
                        'user_id' => $user->id,
                        'delivery_address_id' => $deliveryAddressId,
                        'kode_transaksi' => $kodeTransaksi,
                        'total_harga' => $totalHarga,
                        'payment_method' => $paymentMethod,
                        'payment_status' => $paymentStatus,
                        'stock_deducted' => $stockDeducted,
                        'status' => $status,
                        'delivery_method' => $deliveryMethod,
                        'recipient_name' => $recipientName,
                        'recipient_phone' => $recipientPhone,
                        'delivery_address' => $deliveryAddress,
                        'delivery_district' => $deliveryDistrict,
                        'delivery_city' => $deliveryCity,
                        'postal_code' => $postalCode,
                        'delivery_fee' => $shippingCost,
                        'transaction_date' => $transactionDate,
                    ]);

                    foreach ($itemsData as $item) {
                        TransactionDetail::create([
                            'transaction_id' => $transaction->id,
                            'product_id' => $item['product_id'],
                            'qty' => $item['qty'],
                            'harga' => $item['harga'],
                            'subtotal' => $item['subtotal'],
                        ]);
                    }

                    if ($stockDeducted) {
                        foreach ($itemsData as $item) {
                            $product = Product::find($item['product_id']);
                            if ($product) {
                                $product->stok = max(0, $product->stok - $item['qty']);
                                $product->save();
                                $product->refresh();
                            }
                        }
                    }
                }, 3);

                $this->command->info("  Transaksi {$kodeTransaksi} untuk {$user->username} berhasil dibuat.");
            }
        }

        $totalTrx = Transaction::count();
        $this->command->info("Total transaksi di database: {$totalTrx}");
    }
}
