<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SeederSimasbuk extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | USERS (AUTH)
        |--------------------------------------------------------------------------
        */
        $users = [];

        for ($i = 1; $i <= 6; $i++) {
            $users[$i] = DB::table('users')->insertGetId([
                'email' => "user{$i}@simasbuk.com",
                'password' => Hash::make('password'),
                'photo' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $adminId = $users[1];

        /*
        |--------------------------------------------------------------------------
        | ADDRESSES
        |--------------------------------------------------------------------------
        */
        $addressId = DB::table('addresses')->insertGetId([
            'street' => 'Jl. Masjid No. 1',
            'hamlet' => 'Dusun A',
            'village' => 'Desa Damai',
            'district' => 'Medan Kota',
            'regency' => 'Kota Medan',
            'province' => 'Sumatera Utara',
            'postal_code' => '20111',
            'country' => 'Indonesia',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        /*
        |--------------------------------------------------------------------------
        | PROGRAMS
        |--------------------------------------------------------------------------
        */
        DB::table('programs')->insert([
            ['name' => 'Kas Masjid', 'description' => 'Kas operasional', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Bazis', 'description' => 'Zakat dan sedekah', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Qurban', 'description' => 'Pengelolaan qurban', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Donasi', 'description' => 'Donasi umum', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Gaji', 'description' => 'Gaji pengurus', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Peminjaman', 'description' => 'Peminjaman aset', 'created_at' => now(), 'updated_at' => now()],
        ]);

        /*
        |--------------------------------------------------------------------------
        | EVENTS
        |--------------------------------------------------------------------------
        */
        DB::table('events')->insert([
            ['name' => 'Ramadhan 1447 H', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Idul Adha 1447 H', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Pengajian Rutin', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Santunan Anak Yatim', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Kerja Bakti', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Tabligh Akbar', 'created_at' => now(), 'updated_at' => now()],
        ]);

        /*
        |--------------------------------------------------------------------------
        | MEMBERS (3 DATA)
        |--------------------------------------------------------------------------
        */
        for ($i = 2; $i <= 4; $i++) {
            DB::table('members')->insert([
                'user_id' => $users[$i],
                'address_id' => $addressId,
                'name' => "Member {$i}",
                'account_status' => 'approved',
                'status' => 'active',
                'approved_by' => $adminId,
                'approved_at' => now(),
                'photo' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | EMPLOYEES (3 DATA)
        |--------------------------------------------------------------------------
        */
        $positions = ['Ketua', 'Sekretaris', 'Bendahara'];

        for ($i = 1; $i <= 3; $i++) {
            DB::table('employees')->insert([
                'user_id' => $users[$i],
                'address_id' => $addressId,
                'name' => "Pegawai {$i}",
                'position' => $positions[$i - 1],
                'account_status' => 'approved',
                'status' => 'active',
                'approved_by' => $adminId,
                'approved_at' => now(),
                'photo' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | ASSETS
        |--------------------------------------------------------------------------
        */
        DB::table('brands')->insert([
            ['name' => 'Panasonic'],
            ['name' => 'Sharp'],
            ['name' => 'Polytron'],
            ['name' => 'LG'],
            ['name' => 'Samsung'],
            ['name' => 'Miyako'],
        ]);

        $buildingId = DB::table('buildings')->insertGetId([
            'name' => 'Gedung Utama',
        ]);

        $roomId = DB::table('rooms')->insertGetId([
            'building_id' => $buildingId,
            'name' => 'Aula Masjid',
        ]);

        DB::table('equipments')->insert([
            ['room_id' => $roomId, 'name' => 'Sound System', 'quantity' => 2],
            ['room_id' => $roomId, 'name' => 'Mic Wireless', 'quantity' => 4],
            ['room_id' => $roomId, 'name' => 'Kursi Lipat', 'quantity' => 50],
            ['room_id' => $roomId, 'name' => 'Karpet', 'quantity' => 10],
            ['room_id' => $roomId, 'name' => 'Proyektor', 'quantity' => 1],
            ['room_id' => $roomId, 'name' => 'Speaker Aktif', 'quantity' => 2],
        ]);

        /*
        |--------------------------------------------------------------------------
        | LETTER TYPES
        |--------------------------------------------------------------------------
        */
        DB::table('letter_types')->insert([
            ['name' => 'Surat Keterangan'],
            ['name' => 'Surat Pengantar'],
            ['name' => 'Surat Rekomendasi'],
            ['name' => 'Surat Undangan'],
            ['name' => 'Surat Tugas'],
            ['name' => 'Surat Pernyataan'],
        ]);
    }
}