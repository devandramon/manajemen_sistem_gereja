<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class JemaatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('jemaats')->insert([
            [
                'no_induk_jemaat'   => 'JMT001',
                'nama_lengkap'       => 'Budi Santoso',
                'jenis_kelamin'      => 'L',
                'tempat_lahir'       => 'Semarang',
                'tanggal_lahir'     => '1995-05-10',
                'alamat'             => 'Jl. Merdeka No. 10',
                'no_hp'              => '081234567890',
                'email'              => 'budi@example.com',
                'nama_ayah'          => 'Slamet',
                'nama_ibu'           => 'Siti Aminah',
                'status_pernikahan'  => 'menikah',
                'nama_pasangan'      => 'Ani Wulandari',
                'tanggal_menikah'    => '2020-06-15',
                'status_jemaat'      => 'aktif',
                'tanggal_meninggal'  => null,
                'foto'               => null,
                'keterangan'         => 'Jemaat aktif wilayah 1',
                'created_at'         => Carbon::now(),
            ],
            [
                'no_induk_jemaat'   => 'JMT002',
                'nama_lengkap'       => 'Maria Lestari',
                'jenis_kelamin'      => 'P',
                'tempat_lahir'       => 'Yogyakarta',
                'tanggal_lahir'     => '1998-09-21',
                'alamat'             => 'Jl. Sudirman No. 5',
                'no_hp'              => '082233445566',
                'email'              => 'maria@example.com',
                'nama_ayah'          => 'Johanes',
                'nama_ibu'           => 'Maria Dewi',
                'status_pernikahan'  => 'belum_menikah',
                'nama_pasangan'      => null,
                'tanggal_menikah'    => null,
                'status_jemaat'      => 'aktif',
                'tanggal_meninggal'  => null,
                'foto'               => null,
                'keterangan'         => 'Jemaat pemuda aktif',
                'created_at'         => Carbon::now(),
            ],
        ]);
    }
}