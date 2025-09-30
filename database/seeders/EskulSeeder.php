<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EskulSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $eskul =[
            [
                'gambar'=>'https://web-sekolah-tawny.vercel.app/_nuxt/ec.BQTqDsuh.jpg',
                'judul'=>'English Club',
                'isi'=>'Melatih kemampuan berbahasa Inggris melalui diskusi, debat, dan kegiatan interaktif lainnya.',
            ],
            [
                'gambar'=>'https://web-sekolah-tawny.vercel.app/_nuxt/it.BYa_G51_.jpg',
                'judul'=>'IT Club',
                'isi'=>'Mengembangkan keterampilan teknologi informasi, termasuk pemrograman, desain grafis, dan jaringan.',
            ],
            [
                'gambar'=>'https://web-sekolah-tawny.vercel.app/_nuxt/pd.BUD6DakP.jpg',
                'judul'=>'Perisai Diri',
                'isi'=>'Ekstrakurikuler seni bela diri tradisional untuk melatih fisik dan mental sekaligus menjaga warisan budaya.',
            ],
            [
                'gambar'=>'https://web-sekolah-tawny.vercel.app/_nuxt/bultang.dnbauifs.jpg',
                'judul'=>'Bulu Tangkis',
                'isi'=>'Meningkatkan kemampuan bermain bulu tangkis sambil menjaga kesehatan dan semangat sportivitas.',
            ],
            [
                'gambar'=>'https://web-sekolah-tawny.vercel.app/_nuxt/futsal.BLhIBqzK.jpg',
                'judul'=>'Futsal',
                'isi'=>'Melatih keterampilan bermain futsal dengan fokus pada kerjasama tim dan strategi permainan.',
            ],
            [
                'gambar'=>'https://web-sekolah-tawny.vercel.app/_nuxt/cineam.BSgSd7Nd.jpg',
                'judul'=>'Cinematografi',
                'isi'=>'Mengajarkan seni pembuatan film, mulai dari pengambilan gambar, editing, hingga produksi video kreatif.',
            ],
            [
                'gambar'=>'https://web-sekolah-tawny.vercel.app/_nuxt/pramuk.DwXMHsR8.jpg',
                'judul'=>'Pramuka',
                'isi'=>'Mengembangkan karakter, keterampilan, dan rasa tanggung jawab melalui kegiatan kepramukaan.',
            ],
            [
                'gambar'=>'https://web-sekolah-tawny.vercel.app/_nuxt/pmr.BOmGoy_Q.jpg',
                'judul'=>'PMR',
                'isi'=>'Melatih siswa untuk siap siaga dalam memberikan pertolongan pertama dan kegiatan kemanusiaan.',
            ],
            [
                'gambar'=>'https://web-sekolah-tawny.vercel.app/_nuxt/ks.CXv3QUJt.jpg',
                'judul'=>'PKS',
                'isi'=>'Menanamkan disiplin dan tanggung jawab untuk menjaga ketertiban di lingkungan sekolah.',
            ],
            [
                'gambar'=>'https://web-sekolah-tawny.vercel.app/_nuxt/seni.Vv4aX6zv.jpg',
                'judul'=>'Seni',
                'isi'=>'Mengeksplorasi bakat seni siswa, seperti tari, musik, dan teater.',
            ],
            [
                'gambar'=>'https://web-sekolah-tawny.vercel.app/_nuxt/paskib.D4NzW5Pg.jpg',
                'judul'=>'Paskibra',
                'isi'=>'Paskibra Melatih keterampilan baris-berbaris serta menanamkan semangat kebangsaan dan kedisiplinan.',
            ],
            [
                'gambar'=>'https://web-sekolah-tawny.vercel.app/_nuxt/plh.BJVb1d8R.jpg',
                'judul'=>'PLH',
                'isi'=>'Mengedukasi tentang pelestarian lingkungan melalui berbagai kegiatan ramah lingkungan..',
            ],
            [
                'gambar'=>'https://web-sekolah-tawny.vercel.app/_nuxt/laskar.CeBn1OtK.jpg',
                'judul'=>'Laskar Pustaka',
                'isi'=>'Meningkatkan minat baca dan pengelolaan perpustakaan untuk mendukung literasi siswa.',
            ],
            [
                'gambar'=>'https://web-sekolah-tawny.vercel.app/_nuxt/sepak.Bn50BOOv.jpg',
                'judul'=>'Sepak Bola',
                'isi'=>'Mengembangkan keterampilan bermain sepak bola sambil meningkatkan daya tahan fisik dan kerjasama tim.',
            ],
            [
                'gambar'=>'https://web-sekolah-tawny.vercel.app/_nuxt/voli.CWmBNJvq.jpg',
                'judul'=>'Voli',
                'isi'=>'Melatih kemampuan bermain voli dengan fokus pada teknik dan kerja sama tim.',
            ],
            [
                'gambar'=>'https://web-sekolah-tawny.vercel.app/_nuxt/bskt.c2-G4Eus.jpg',
                'judul'=>'Basket',
                'isi'=>'Mengasah keterampilan bermain bola basket dan membangun jiwa kompetitif yang sehat.',
            ],
            [
                'gambar'=>'https://web-sekolah-tawny.vercel.app/_nuxt/rohis.D44E_ZGr.jpg',
                'judul'=>'Rohis',
                'isi'=>'Menanamkan nilai-nilai keagamaan Islam melalui kajian, diskusi, dan kegiatan ibadah bersama.',
            ],
            [
                'gambar'=>'https://web-sekolah-tawny.vercel.app/_nuxt/boxi.B17rqw08.jpg',
                'judul'=>'Boxing',
                'isi'=>'Melatih teknik tinju untuk kebugaran fisik, kepercayaan diri, dan pengendalian diri.',
            ]
        ];

        DB::table('eskuls')->insert($eskul);
        // DB::table('eskuls')->truncate($eskul);
    }
}
