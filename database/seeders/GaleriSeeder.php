<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BeritaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $galerilist =[
            [
                'judul' => 'Upacara Peringatan HUT RI Ke-79',
                'gambar' => 'https://smkn4tsm-frida.vercel.app/_nuxt/hutri1.CK4XGipI.png', 
            ],
            [
                'judul' => 'Upacara Peringatan HUT RI Ke-79',
                'gambar' => 'https://smkn4tsm-frida.vercel.app/_nuxt/hutri6.BZtxtdzV.png', 
            ],
            [
                'judul' => 'Upacara Peringatan HUT RI Ke-79',
                'gambar' => 'https://smkn4tsm-frida.vercel.app/_nuxt/hutri4.n3LONpmG.png', 
            ],
            [
                'judul' => 'Hari Guru 2024',
                'gambar' => 'https://lh3.googleusercontent.com/pw/AP1GczOFR1jh6TFcWUfvpuz6LEySK5JV1v60-enZLxWOFTRPK2CF69GCFJwtiPoro8AXRIh3_LCW1v489AEAKztcNKXfoD1zFbF04Al3HxoSAAsotBVPHxbmimuArUqt-ljfPW95DTX7vYLF6K86YPad7RuM7g=w1416-h945-s-no-gm', 
            ],
            [
                'judul' => 'Hari Guru 2024',
                'gambar' => 'https://lh3.googleusercontent.com/pw/AP1GczNozjl-m_ZiBgds9NqjdjFaRBMGMfPIVafWs7AjmXbgxWrw1wiH7nv2nOFcyc3Gmwevkj945JyL__wCO_CYCvU5-Rjf5jnVji1unTIeCdTtk5rBM1Qyz5WgsFmnyNJNM2oJR6QEqiSOTkNar0NVhNOmvg=w1416-h945-s-no-gm', 
            ],
            [
                'judul' => 'Hari Guru 2024',
                'gambar' => 'https://lh3.googleusercontent.com/pw/AP1GczMHp3qNq877fUmT8CGF63BzADPFqi2T04jQ3qej9W1Sd3M9MM2CHN9eRV30cptiBHidzH1eGuBqNMumXvZbHkM_P68eOYZb-OpQiVif7G8d_t_99in48PBl2bI9hep-H8z2beABhYP8KHrvIPgAN_d7Jg=w1416-h945-s-no-gm', 
            ]
        ];

        DB::table('galeris')->insert($galerilist);
        //DB::table('galeris')->truncate($galerilist);

    }
}
