@extends('layout.app')

@section('title', 'E-Book | PT Nusantara Connection Abadi')
@section('content')
    <section class="subhero">
        <div class="container">
            <div class="eyebrow mb-3">Perpustakaan Digital</div>
            <h1>E-Book Gratis</h1>
            <p class="mt-3 mb-0">
                Baca koleksi PDF langsung dari website, tanpa registrasi atau
                pembayaran.
            </p>
        </div>
    </section>
    <section class="section-pad bg-soft">
        <div class="container">
            <div class="row align-items-end g-3 mb-4">
                <div class="col-lg-8">
                    <div class="eyebrow">Perpustakaan Digital</div>
                    <h2 class="heading h1 mt-3">Koleksi publikasi</h2>
                    <p class="muted mb-0">
                        Membaca PDF gratis melalui browser. Koleksi resmi akan ditambahkan
                        setelah tersedia.
                    </p>
                </div>
                <div class="col-lg-4">
                    <label class="visually-hidden" for="ebookSearch">Cari e-book</label><input
                        aria-label="Cari judul e-book" class="form-control form-control-lg" id="ebookSearch"
                        placeholder="Cari judul publikasi..." />
                </div>
            </div>
            <div class="row g-4" id="ebookGrid">
                <div class="col-md-6 col-lg-4 ebook-item" data-title="profil pt nusantara connection abadi">
                    <div class="catalog-card">
                        <div class="catalog-thumb">
                            <img alt="Sampul dokumen profil perusahaan" loading="lazy"
                                src="{{ asset('assets/thumbs/FINAL DESAIN COVER BUKU TEROMPET DARI TIMUR.png') }}" /><span
                                class="thumb-status">E-Book</span>
                        </div>
                        <div class="catalog-body">
                            <div class="eyebrow">ISBN : Proses</div>
                            <div class="book-author">
                                <i class="bi bi-person"></i>


                                Oleh: <strong>Rachmawati Putri, S.H., M.P.P. in Dev. | Panji Patra
                                    Anggaredho, S.E.I., M.S.M.
                                </strong>
                            </div>
                            <h3>TEROMPET DARI TIMUR - BPD REGIONAL CHAMPION 2045</h3>
                            <p class="book-description" onclick="this.classList.toggle('expanded')">
                                Terompet Dari Timur - BPD Regional Champion 2045 merupakan
                                buku yang mengulas peran strategis Bank Pembangunan Daerah
                                (BPD) dalam mendukung pembangunan ekonomi daerah dan
                                mewujudkan visi Indonesia Emas 2045. Buku ini membahas
                                berbagai tantangan dan peluang transformasi BPD, mulai dari
                                tata kelola perusahaan, dinamika intervensi politik dalam
                                pengisian jabatan Direksi dan Dewan Komisaris, penguatan
                                Kelompok Usaha Bank (KUB), hingga transformasi digital dan
                                peningkatan kinerja melalui penerapan Balanced Scorecard.
                                Melalui pendekatan analitis dan perspektif tata kelola
                                perbankan, buku ini mengajak pembaca memahami pentingnya
                                penguatan kelembagaan, profesionalisme, dan daya saing BPD
                                agar mampu menjadi motor penggerak perekonomian daerah
                                sekaligus berkontribusi dalam pembangunan ekonomi nasional
                                menuju Indonesia Emas 2045.
                            </p>
                            <a class="btn btn-navy w-100" href="{{ route('baca-pdf') }}">Baca Selengkapnya →</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 ebook-item" data-title="panduan memahami riset berbasis data">
                    <div class="catalog-card">
                        <div class="catalog-thumb">
                            <img alt="Contoh thumbnail buku riset" loading="lazy"
                                src="assets/thumbs/ebook-riset.svg" /><span class="thumb-status">Segera hadir</span>
                        </div>
                        <div class="catalog-body">
                            <div class="eyebrow">E-BOOK · CONTOH</div>
                            <h3>Panduan Memahami Riset Berbasis Data</h3>
                            <p>
                                Contoh judul dan desain sampul. PDF belum tersedia dari
                                perusahaan.
                            </p>
                            <span aria-label="PDF belum tersedia" class="btn btn-placeholder w-100">PDF Belum
                                Tersedia</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 ebook-item" data-title="pengembangan kompetensi sdm">
                    <div class="catalog-card">
                        <div class="catalog-thumb">
                            <img alt="Contoh thumbnail buku pengembangan SDM" loading="lazy"
                                src="assets/thumbs/ebook-sdm.svg" /><span class="thumb-status">Segera hadir</span>
                        </div>
                        <div class="catalog-body">
                            <div class="eyebrow">E-BOOK · CONTOH</div>
                            <h3>Pengembangan Kompetensi SDM</h3>
                            <p>
                                Contoh judul dan desain sampul. Konten PDF belum tersedia.
                            </p>
                            <span aria-label="PDF belum tersedia" class="btn btn-placeholder w-100">PDF Belum
                                Tersedia</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="empty-state mt-4 d-none" id="noResults">
                Tidak ada publikasi yang sesuai pencarian.
            </div>
            <p class="small muted mt-4">
                * Konten contoh ditampilkan untuk kebutuhan presentasi desain, bukan
                publikasi resmi.
            </p>
        </div>
    </section>
    @push('scripts')
        <script>
            document.addEventListener("DOMContentLoaded", () => {
                const field = document.querySelector("#ebookSearch");
                const items = [...document.querySelectorAll(".ebook-item")];
                const empty = document.querySelector("#noResults");
                if (!field) return;
                field.addEventListener("input", () => {
                    const q = field.value.trim().toLocaleLowerCase("id");
                    let found = 0;
                    items.forEach((item) => {
                        const ok = item.dataset.title.includes(q);
                        item.classList.toggle("d-none", !ok);
                        if (ok) found++;
                    });
                    empty.classList.toggle("d-none", found !== 0);
                });
            });
        </script>
    @endpush
@endsection
