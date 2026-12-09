@extends('layout.app')

@section('title', 'Artikel | PT Nusantara Connection Abadi')
@section('content')
    <section class="subhero">
        <div class="container">
            <div class="eyebrow mb-3">Wawasan</div>
            <h1>Artikel</h1>
            <p class="mt-3 mb-0">
                Tulisan dan informasi dari PT Nusantara Connection Abadi.
            </p>
        </div>
    </section>
    <section class="section-pad bg-soft">
        <div class="container">
            <div class="row align-items-end g-3 mb-4">
                <div class="col-lg-8">
                    <div class="eyebrow">Artikel &amp; Wawasan</div>
                    <h2 class="heading h1 mt-3">Tulisan terbaru</h2>
                    <p class="muted mb-0">
                        Informasi perusahaan dan contoh ide konten editorial.
                    </p>
                </div>
                <div class="col-lg-4">
                    <label class="visually-hidden" for="articleSearch">Cari artikel</label><input aria-label="Cari artikel"
                        class="form-control form-control-lg" id="articleSearch" placeholder="Cari artikel..." />
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4 article-item"
                    data-title="mengenal lima pilar bisnis pt nusantara connection abadi">
                    <article class="catalog-card">
                        <a class="catalog-thumb" href="{{ route('artikel.detail') }}"><img
                                alt="Ilustrasi artikel tentang lima pilar bisnis" loading="lazy"
                                src="assets/thumbs/artikel-pilar.svg" /><span class="thumb-status">Profil
                                perusahaan</span></a>
                        <div class="catalog-body">
                            <div class="eyebrow">PROFIL PERUSAHAAN</div>
                            <h3>
                                Mengenal Lima Pilar Bisnis PT Nusantara Connection Abadi
                            </h3>
                            <p>
                                Mengenal lima bidang layanan perusahaan berdasarkan company
                                profile.
                            </p>
                            <a class="link-arrow" href="{{ route('artikel.detail') }}">Baca Artikel →</a>
                        </div>
                    </article>
                </div>
                <div class="col-md-6 col-lg-4 article-item" data-title="strategi komunikasi di era digital">
                    <article class="catalog-card">
                        <a class="catalog-thumb" href="{{ route('artikel.media') }}"><img
                                alt="Ilustrasi artikel media digital" loading="lazy"
                                src="assets/thumbs/artikel-media.svg" /><span class="thumb-status">Konten dummy</span></a>
                        <div class="catalog-body">
                            <div class="eyebrow">MEDIA &amp; INFORMASI</div>
                            <h3>Strategi Komunikasi di Era Digital</h3>
                            <p>
                                Contoh artikel tentang perencanaan pesan dan komunikasi
                                organisasi.
                            </p>
                            <a class="link-arrow" href="{{ route('artikel.media') }}">Baca Artikel →</a>
                        </div>
                    </article>
                </div>
                <div class="col-md-6 col-lg-4 article-item" data-title="pentingnya riset untuk keputusan bisnis">
                    <article class="catalog-card">
                        <a class="catalog-thumb" href="{{ route('artikel.riset') }}"><img
                                alt="Ilustrasi artikel tentang riset" loading="lazy"
                                src="assets/thumbs/artikel-riset.svg" /><span class="thumb-status">Konten dummy</span></a>
                        <div class="catalog-body">
                            <div class="eyebrow">RISET &amp; PENGEMBANGAN</div>
                            <h3>Pentingnya Riset untuk Keputusan Bisnis</h3>
                            <p>
                                Contoh artikel tentang penggunaan data dalam penyusunan
                                strategi.
                            </p>
                            <a class="link-arrow" href="{{ route('artikel.riset') }}">Baca Artikel →</a>
                        </div>
                    </article>
                </div>
            </div>
            <div class="empty-state mt-4 d-none" id="noResults">
                Tidak ada artikel yang cocok.
            </div>
            <p class="small muted mt-4">
                * Dua artikel tambahan merupakan dummy dan bukan publikasi resmi
                perusahaan.
            </p>
        </div>
    </section>
    @push('scripts')
        <script>
            document.addEventListener("DOMContentLoaded", () => {
                const field = document.querySelector("#articleSearch");
                const items = [...document.querySelectorAll(".article-item")];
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
