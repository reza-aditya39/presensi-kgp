<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // 1. Seed Peran Pengguna
        DB::table('peran_penggunas')->insert([
            ['peran' => 'admin', 'created_at' => $now, 'updated_at' => $now],
            ['peran' => 'supervisor', 'created_at' => $now, 'updated_at' => $now],
            ['peran' => 'staf_lapangan', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 2. Seed Status Presensi
        DB::table('status_presensis')->insert([
            ['status' => 'hadir', 'created_at' => $now, 'updated_at' => $now],
            ['status' => 'terlambat', 'created_at' => $now, 'updated_at' => $now],
            ['status' => 'izin', 'created_at' => $now, 'updated_at' => $now],
            ['status' => 'alpha', 'created_at' => $now, 'updated_at' => $now],
            ['status' => 'cuti', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 3. Seed Proyek Dummy Pertama
        $proyekId = DB::table('proyeks')->insertGetId([
            'nama' => 'Proyek RSUD Surabaya',
            'latitude' => -7.250445,
            'longitude' => 112.768845,
            'radius_m' => 50,
            'jam_masuk' => '08:00:00',
            'jam_keluar' => '17:00:00',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 4. Seed Pengguna Dummy (1 Admin, 1 Supervisor, 1 Staf)
        DB::table('penggunas')->insert([
            [
                'nama' => 'Super Admin KGP',
                'email' => 'admin@kgp.com',
                'sandi' => Hash::make('admin123'),
                'peran_pengguna_id' => 1, // 1 = Admin
                'proyek_id' => null,      // Admin tidak terikat proyek
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama' => 'Budi Supervisor',
                'email' => 'spv@kgp.com',
                'sandi' => Hash::make('spv123'),
                'peran_pengguna_id' => 2, // 2 = Supervisor
                'proyek_id' => $proyekId,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama' => 'Zata Staf',
                'email' => 'staf@kgp.com',
                'sandi' => Hash::make('staf123'),
                'peran_pengguna_id' => 3, // 3 = Staf Lapangan
                'proyek_id' => $proyekId,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}