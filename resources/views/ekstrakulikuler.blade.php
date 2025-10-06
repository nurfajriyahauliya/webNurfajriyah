<x-header/>

    <!-- ektrakulikuler -->
    <div class="container mt-5">
    <div class="col-lg-12 text-center">
        <h2 class="text-primary mt-5">Ekstrakulikuler</h2>
        <p class="card-text"><small class="text-muted">Sekolah kami memiliki beberapa Ekstrakulikuler yang tersedia</small></p>
    </div>
    <div class="row justify-content-center mt-5">
        @foreach ($eskul as $item )  
        <div class="col-md-5 mb-3"> 
            <div class="card h-100">
                <div class="row g-0">
                <div class="col-md-4">
                    {{-- gambar --}}
                    <img src={{ $item->gambar }} class="img-fluid rounded-start" alt="">
                </div>
                    <div class="col-md-8">
                        <div class="card-body">
                            {{-- judul --}}
                        <h5 class="card-title">{{ $item->judul }}</h5>
                        {{-- isi --}}
                        <p class="card-text">{{ $item->isi }}</p>   
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    </div>
    <x-footer/>
</body>
</html>