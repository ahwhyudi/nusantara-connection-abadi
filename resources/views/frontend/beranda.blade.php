@extends('layout.app')

@section('title', 'Beranda | PT Nusantara Connection Abadi')
@section('content')
    <section class="section-pad hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <div class="eyebrow mb-3" style="color: #ffad6e">
                        PT NUSANTARA CONNECTION ABADI
                    </div>
                    <h1>Solusi Terintegrasi untuk <span>Kemajuan Bersama.</span></h1>
                    <p class="mt-4 mb-4">
                        Mendukung organisasi melalui media, pengadaan, penelitian,
                        konsultasi, serta pendidikan dan pelatihan yang relevan dengan
                        kebutuhan masa kini.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a class="btn btn-orange" href="{{ route('tentang-kami') }}">Kenali Perusahaan →</a><a
                            class="btn btn-outline-light" href="{{ route('ebook') }}">Jelajahi E-Book Gratis</a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="hero-art">
                        <div class="halo"></div>
                        <div class="logo-panel">
                            <img alt="Logo PT Nusantara Connection Abadi" src="assets/logo.jpg" />
                        </div>
                        <div class="floating-label">●   Media · Riset · Pendidikan</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="proof-strip">
        <div class="container">
            <div class="row py-4 g-3">
                <div class="col-6 col-lg-3 item">
                    <span class="dot">●</span>Media &amp; Informasi
                </div>
                <div class="col-6 col-lg-3 item">
                    <span class="dot">●</span>Riset Berbasis Data
                </div>
                <div class="col-6 col-lg-3 item">
                    <span class="dot">●</span>Solusi Pengadaan
                </div>
                <div class="col-6 col-lg-3 item">
                    <span class="dot">●</span>Pelatihan SDM
                </div>
            </div>
        </div>
    </div>
    <section class="section-pad" id="tentang">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5">
                    <div class="visual-panel">
                        <div class="symbol"><span>NC</span></div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="eyebrow">Tentang Kami</div>
                    <h2 class="heading display-6 mt-3 mb-4">
                        Mitra strategis untuk berbagai kebutuhan organisasi.
                    </h2>
                    <p class="muted">
                        PT Nusantara Connection Abadi adalah perusahaan penyedia solusi
                        terintegrasi yang berdedikasi mendorong kemajuan melalui inovasi
                        di bidang media, riset, dan pengembangan sumber daya manusia.
                    </p>
                    <p class="muted">
                        Kami hadir dengan layanan komprehensif mulai dari pengadaan barang
                        dan jasa hingga pengembangan edukasi yang berkelanjutan.
                    </p>
                    <div class="mt-4">
                        <a class="btn btn-outline-navy" href="{{ route('tentang-kami') }}">Selengkapnya Tentang Kami →</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="section-pad bg-soft" id="layanan">
        <div class="container">
            <div class="row align-items-end mb-4 g-3">
                <div class="col-lg-8">
                    <div class="eyebrow">Layanan Kami</div>
                    <h2 class="heading display-6 mt-3">Lima pilar bisnis utama</h2>
                </div>
                <div class="col-lg-4">
                    <p class="muted mb-0">
                        Rangkaian layanan untuk mendukung kebutuhan strategis perusahaan
                        dan organisasi.
                    </p>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-6 col-lg-4">
                    <div class="card-clean">
                        <div class="icon-box mb-4">▤</div>
                        <h3>Media &amp; Informasi</h3>
                        <p>
                            Platform informasi, produksi konten kreatif, dan strategi
                            penyebaran informasi.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="card-clean">
                        <div class="icon-box mb-4">▣</div>
                        <h3>Pengadaan</h3>
                        <p>
                            Penyediaan barang, peralatan, dan kebutuhan infrastruktur
                            organisasi.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="card-clean">
                        <div class="icon-box mb-4">▥</div>
                        <h3>Penelitian &amp; Pengembangan</h3>
                        <p>
                            Riset pasar, analisis sosial, jajak pendapat, dan studi
                            kelayakan.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="card-clean">
                        <div class="icon-box mb-4">◈</div>
                        <h3>Konsultasi &amp; Manajemen</h3>
                        <p>
                            Konsultasi profesional untuk efisiensi operasional dan manajemen
                            bisnis.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="card-clean">
                        <div class="icon-box mb-4">▧</div>
                        <h3>Pendidikan &amp; Pelatihan</h3>
                        <p>
                            Pengembangan keterampilan, pendidikan, dan program pelatihan
                            kerja.
                        </p>
                    </div>
                </div>
            </div>

            <div class="text-center mt-4">
                <a class="btn btn-outline-navy" href="{{ route('layanan') }}">Lihat Semua Layanan →</a>
            </div>
        </div>
    </section>
    <section class="section-pad">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="ebook-preview">
                        <div class="book-cover">
                            <small>PERPUSTAKAAN DIGITAL</small>
                            <div>
                                <div
                                    style="
                      height: 4px;
                      width: 54px;
                      background: var(--orange);
                      margin-bottom: 16px;
                    ">
                                </div>
                                <strong>Pengetahuan untuk Semua</strong>
                            </div>
                            <small>E-BOOK · PDF</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="eyebrow">E-Book Gratis</div>
                    <h2 class="heading display-6 mt-3 mb-4">
                        Baca PDF langsung, tanpa biaya.
                    </h2>
                    <p class="muted">
                        Perpustakaan digital yang dirancang agar pengunjung dapat memilih
                        e-book dan membacanya langsung melalui browser, baik melalui
                        desktop maupun ponsel, tanpa perlu login.
                    </p>
                    <p class="muted">
                        Koleksi e-book akan ditampilkan setelah materi publikasi tersedia
                        dari perusahaan.
                    </p>
                    <a class="btn btn-navy mt-2" href="{{ route('ebook') }}">Buka Perpustakaan →</a>
                </div>
            </div>
        </div>
    </section>
    <section class="section-pad bg-soft">
        <div class="container">
            <div class="row align-items-end mb-4">
                <div class="col-lg-8">
                    <div class="eyebrow">Artikel &amp; Wawasan</div>
                    <h2 class="heading display-6 mt-3">Informasi dan perspektif</h2>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a class="link-arrow" href="{{ route('artikel') }}">Semua Artikel →</a>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="resource-card">
                        <div class="article-visual thumbnail-visual">
                            <img src="{{ asset('assets/thumbs/artikel-pilar.svg') }}" alt="Thumbnail Artikel">
                        </div>
                        <div class="article-body">
                            <span class="tag mb-3">Artikel Profil</span>
                            <h3>
                                Mengenal Lima Pilar Bisnis PT Nusantara Connection Abadi
                            </h3>
                            <p>
                                Gambaran layanan utama perusahaan berdasarkan dokumen profil.
                            </p>
                            <a class="link-arrow" href="detail-artikel.html">Baca Artikel →</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="empty-state h-100 d-flex flex-column justify-content-center">
                        <div class="eyebrow mb-2">Segera Hadir</div>
                        <h3 class="h5 fw-bold">Publikasi berikutnya</h3>
                        <p class="muted small mb-0">
                            Artikel tambahan akan ditampilkan ketika konten resmi sudah
                            disediakan dan dipublikasikan oleh admin.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="section-pad">
        <div class="container">
            <div class="eyebrow text-center">Mengapa Memilih Kami</div>
            <h2 class="heading h1 text-center mt-3 mb-5">
                Komitmen di setiap layanan
            </h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card-clean">
                        <h3>01 / Multidisiplin</h3>
                        <p>
                            Solusi satu pintu untuk berbagai kebutuhan strategis perusahaan.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-clean">
                        <h3>02 / Berbasis Data</h3>
                        <p>
                            Konsultasi dan riset didukung oleh pendekatan analisis yang
                            kuat.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-clean">
                        <h3>03 / Kualitas Terjamin</h3>
                        <p>Mengedepankan integritas dalam pengadaan dan layanan jasa.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="cta-band" id="kontak">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <div class="eyebrow">Mari Berkolaborasi</div>
                    <h2 class="heading h1 mt-3 mb-2">Bangun peluang bersama.</h2>
                    <p class="mb-0" style="color: #cbd8ee">
                        Hubungi kami untuk mendiskusikan kebutuhan organisasi Anda.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a class="btn btn-orange" href="mailto:ptnusantaraconnectionabadi@gmail.com">Hubungi Perusahaan →</a>
                </div>
            </div>
        </div>
    </section>
@endsection
