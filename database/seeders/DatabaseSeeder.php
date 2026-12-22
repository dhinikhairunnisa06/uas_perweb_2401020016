<?php

namespace Database\Seeders;

use App\Models\Kendaraan;
use App\Models\Permintaan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $akun = [];
        foreach (['admin' => 'admin', 'pemohon_1' => 'pemohon', 'pemohon_2' => 'pemohon'] as $nama => $role) {
            $akun[$nama] = User::forceCreate([
                'name' => $nama,
                'email' => "$nama@example.test",
                'password' => Hash::make('password'),
                'role' => $role,
            ]);
        }

        $kd01 = Kendaraan::create(['kode' => 'KD01', 'nama' => 'Minibus Kampus']);
        $kd02 = Kendaraan::create(['kode' => 'KD02', 'nama' => 'Mobil Bak']);

        foreach ([['PJ01', 'pemohon_1', $kd01], ['PJ02', 'pemohon_2', $kd02]] as [$kode, $nama, $kendaraan]) {
            Permintaan::forceCreate([
                'kode' => $kode,
                'user_id' => $akun[$nama]->id,
                'kendaraan_id' => $kendaraan->id,
                'catatan' => 'Permintaan awal',
                'status' => 'menunggu',
            ]);
        }
    }
}