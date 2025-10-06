<x-header/>

    <div class="col-lg-12 text-center mt-5">
        <h2 class="text-primary">Berita terkini seputar kegiatan dan informasi <br>
             di SMK Negeri 4 Kota Tasikmalaya</h2>
    </div>
        <div class="container">
            <div class="row my-5">
                <div class="col-lg-12 text-center mt-5">
                    <div class="row">
                        @foreach ($berita as $item )
                        <div class="col-lg-4 mt-5">
                            <div class="card">
                                <div class="card-header p-0">
                                    {{-- gambar --}}
                                    <img width="100%" class="rounded-top-2" src={{ $item->gambar }} alt="">
                                </div>
                                <div class="card-body">
                                    {{-- judul --}}
                                    <h4>{{ $item->judul }} </h4><br>
                                    {{-- isi --}}
                                    <a class="btn btn-outline-primary" href={{ $item->isi }}>Lihat Selengkapnya <i class="bi bi-arrow-right-circle"></i></a>
                                </div>
                            </div>
                        </div>
                        @endforeach

                    </div>
                </div>
             </div>
        </div>
        <x-footer/>
</body>
</html>