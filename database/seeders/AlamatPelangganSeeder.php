<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\User;
use Illuminate\Database\Seeder;

class AlamatPelangganSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::where('role', 'pelanggan')->get();

        if ($users->isEmpty()) {
            $this->command->warn('Tidak ada user ber-role pelanggan untuk diberi alamat.');
            return;
        }

        $alamatPerUser = [
            1 => [
                [
                    'label' => 'Rumah',
                    'recipient_name' => 'Adyan Danurazhar',
                    'phone' => '081234567001',
                    'address' => 'Jl. Melati No. 10, Kec. Cibitung, Bekasi, Jawa Barat',
                ],
                [
                    'label' => 'Kantor',
                    'recipient_name' => 'Adyan Danurazhar',
                    'phone' => '081234567001',
                    'address' => 'Gedung Graha Bintaro, Jl. Bintaro Utama IV No. 3, Tangerang Selatan',
                ],
                [
                    'label' => 'Kos',
                    'recipient_name' => 'Adyan Danurazhar',
                    'phone' => '081234567001',
                    'address' => 'Kos Putra Sejahtera, Jl. Anggrek No. 22, Jakarta Selatan',
                ],
            ],
            6 => [
                [
                    'label' => 'Rumah',
                    'recipient_name' => 'Adi Azhar',
                    'phone' => '081234567002',
                    'address' => 'Jl. Kenanga Raya No. 45, Kec. Bogor Timur, Bogor, Jawa Barat',
                ],
                [
                    'label' => 'Kantor',
                    'recipient_name' => 'Adi Azhar',
                    'phone' => '081234567002',
                    'address' => 'Jl. Raya Serpong KM 7 No. 88, Tangerang Selatan',
                ],
            ],
            7 => [
                [
                    'label' => 'Rumah',
                    'recipient_name' => 'Ady',
                    'phone' => '081234567003',
                    'address' => 'Perum Griya Asri Blok C2 No. 15, Depok, Jawa Barat',
                ],
                [
                    'label' => 'Kos',
                    'recipient_name' => 'Ady',
                    'phone' => '081234567003',
                    'address' => 'Jl. Cendana No. 7, Bandung, Jawa Barat',
                ],
            ],
            8 => [
                [
                    'label' => 'Rumah',
                    'recipient_name' => 'Adyanda',
                    'phone' => '081234567004',
                    'address' => 'Jl. Mawar Indah No. 12, Kec. Cileungsi, Bogor, Jawa Barat',
                ],
                [
                    'label' => 'Kantor',
                    'recipient_name' => 'Adyanda',
                    'phone' => '081234567004',
                    'address' => 'Kawasan Industri Pulogadung, Jl. Raya Bekasi KM 21, Jakarta Timur',
                ],
                [
                    'label' => 'Rumah Orang Tua',
                    'recipient_name' => 'Adyanda',
                    'phone' => '081234567004',
                    'address' => 'Jl. Kamboja No. 5, Sukabumi, Jawa Barat',
                ],
            ],
            9 => [
                [
                    'label' => 'Rumah',
                    'recipient_name' => 'Ahmad',
                    'phone' => '081234567005',
                    'address' => 'Jl. Flamboyan No. 8, Kec. Karawaci, Tangerang, Banten',
                ],
                [
                    'label' => 'Kos',
                    'recipient_name' => 'Ahmad',
                    'phone' => '081234567005',
                    'address' => 'Jl. Rajawali No. 14, Semarang, Jawa Tengah',
                ],
            ],
            10 => [
                [
                    'label' => 'Rumah',
                    'recipient_name' => 'Rahmat',
                    'phone' => '081234567006',
                    'address' => 'Jl. Nusa Indah No. 3, Kec. Cimahi Selatan, Cimahi, Jawa Barat',
                ],
                [
                    'label' => 'Kantor',
                    'recipient_name' => 'Rahmat',
                    'phone' => '081234567006',
                    'address' => 'Jl. Gatot Subroto No. 246, Bandung, Jawa Barat',
                ],
                [
                    'label' => 'Rumah Kedua',
                    'recipient_name' => 'Rahmat',
                    'phone' => '081234567006',
                    'address' => 'Perum Puri Indah Blok D1 No. 9, Cirebon, Jawa Barat',
                ],
            ],
        ];

        foreach ($users as $user) {
            $daftar = $alamatPerUser[$user->id] ?? [];

            foreach ($daftar as $i => $data) {
                Address::updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'label' => $data['label'],
                    ],
                    [
                        'recipient_name' => $data['recipient_name'],
                        'phone' => $data['phone'],
                        'address' => $data['address'],
                        'is_default' => $i === 0,
                    ]
                );
            }
        }
    }
}