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
        $beritalist =[
            [
                'judul' => 'SMKN 4 Tasikmalaya menggelar job fair',
                'gambar' => 'https://assets.radartasik.id/main/2023/10/SMKN-4.jpg',
                'isi' => 'https://radartasik.id/2023/10/12/smkn-4-tasikmalaya-koneksikan-iduka-dengan-pencari-kerja/',
            ],
            [
                'judul' => 'Siswa SMKN 4 Tasikmalaya Adu Inovasi dan Kreativitas di Expo Creanova',
                'gambar' => 'https://radartasik.id/wp-content/uploads/2023/03/Expo-Creanova-1.jpg',
                'isi' => 'https://radartasik.id/2023/03/02/siswa-smkn-4-tasikmalaya-adu-inovasi-dan-kreativitas-di-expo-creanova/',
            ],
            [
                'judul' => 'Sinergi Bagi Negeri, DAM Kerjasama dengan SMKN 4 Tasikmalaya Terapkan KTBSM Sepeda Motor Astra Honda',
                'gambar' => 'https://asset-2.tstatic.net/jabar/foto/bank/images/technical-trainer-sub-dept-head-dam-ade-rohman-kanan-memegang-naskah-mou.jpg',
                'isi' => 'https://jabar.tribunnews.com/2023/03/02/sinergi-bagi-negeri-dam-kerjasama-dengan-smkn-4-tasikmalaya-terapkan-ktbsm-sepeda-motor-astra-honda',
            ],
            [
                'judul' => 'AHM Resmikan Safety Riding Lab di SMKN 4 Tasikmalaya',
                'gambar' => 'https://www.mobilitas.id/wp-content/uploads/2024/05/Peresmian-Safety-Riding-Lab-SRL-di-SMK-Negeri-4-Tasikmalaya-dok.PT-AHM-e1716213378180.jpg',
                'isi' => 'https://www.mobilitas.id/ahm-resmikan-safety-riding-lab-di-smkn-4-tasikmalaya-ini-tujuannya/',
            ],
            [
                'judul' => 'Cegah Geng Motor, SMKN di Tasikmalaya Luncurkan Ekstrakurikuler Unik',
                'gambar' => 'https://asset.kompas.com/crops/HVv0q6xGbJDFT4SQXXEb3VWoWDg=/0x0:0x0/1200x800/data/photo/2024/07/24/66a07447032c2.jpg',
                'isi' => 'https://bandung.kompas.com/read/2024/07/24/115239678/cegah-geng-motor-smkn-di-tasikmalaya-luncurkan-ekstrakurikuler-unik',
            ],
            [
                'judul' => 'Edu Fair SMKN 4: Universitas BSI Kampus Tasikmalaya Tawarkan Beasiswa Menarik, Siswa Berebut Informasi',
                'gambar' => 'https://tasikmalayahitz.com/wp-content/uploads/2024/10/WhatsApp-Image-2024-10-25-at-13.55.48.jpeg',
                'isi' => 'https://tasikmalayahitz.com/edu-fair-smkn-4-universitas-bsi-kampus-tasikmalaya-tawarkan-beasiswa-menarik-siswa-berebut-informasi/',
            ]
        ];

        DB::table('beritas')->insert($beritalist);
        //DB::table('beritas')->truncate($beritalist);

    }
}
