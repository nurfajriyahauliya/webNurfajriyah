<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GaleriSeeder extends Seeder
{
    public function run(): void
    {
        $galerilist = [
            [
                'judul' => 'Upacara Peringatan HUT RI Ke-79',
                'gambar' => 'https://smkn4tsm-frida.vercel.app/_nuxt/hutri1.CK4XGipI.png',
            ],
            [
                'judul' => 'Hari Guru 2024',
                'gambar' => 'https://lh3.googleusercontent.com/pw/AP1GczOFR1jh6TFcWUfvpuz6LEySK5JV1v60-enZLxWOFTRPK2CF69GCFJwtiPoro8AXRIh3_LCW1v489AEAKztcNKXfoD1zFbF04Al3HxoSAAsotBVPHxbmimuArUqt-ljfPW95DTX7vYLF6K86YPad7RuM7g=w1416-h945-s-no-gm',
            ],
            // tambahkan data lain sesuai kebutuhan
        ];

        DB::table('galeris')->insert($galerilist);
    }
}
