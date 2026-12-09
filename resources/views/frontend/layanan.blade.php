@extends('layout.app')

@section('title', 'Layanan | PT Nusantara Connection Abadi')
@section('content')
    <section class="service-hero">
      <div class="container">
        <div class="row align-items-center g-4">
          <div class="col-lg-8">
            <div class="eyebrow mb-3" style="color: #ffad6e">
              SOLUSI UNTUK ORGANISASI
            </div>
            <h1>Lima pilar layanan, <span>satu mitra strategis.</span></h1>
            <p class="mt-4 mb-4">
              Dari media dan riset hingga pengadaan, konsultasi, dan pendidikan,
              PT Nusantara Connection Abadi menyediakan layanan lintas bidang
              untuk mendukung kebutuhan organisasi.
            </p>
            <a class="btn btn-orange" href="#jelajahi-layanan"
              >Jelajahi Layanan ↓</a
            >
          </div>
          <div class="col-lg-4">
            <div class="service-hero-emblem">
              <span>05</span><small>PILAR BISNIS UTAMA</small>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section class="section-pad" id="jelajahi-layanan">
      <div class="container">
        <div class="row align-items-end g-3 mb-5">
          <div class="col-lg-8">
            <div class="eyebrow">TEMUKAN SOLUSI</div>
            <h2 class="heading display-6 mt-3">Jelajahi bidang layanan kami</h2>
          </div>
          <div class="col-lg-4">
            <p class="muted mb-0">
              Pilih bidang untuk melihat deskripsi dan contoh cakupan
              layanannya.
            </p>
          </div>
        </div>
        <div class="row g-4">
          <div class="col-md-6 col-xl-4">
            <a class="service-overview-card" href="#media"
              ><span class="service-index">01</span>
              <div class="service-thumb">
                <img
                  src="assets/thumbs/layanan-media.svg"
                  alt="Ilustrasi Media &amp; Informasi"
                  loading="lazy"
                />
              </div>
              <div class="service-overview-content">
                <h3>Media & Informasi</h3>
                <p>
                  Platform informasi, produksi konten kreatif, dan strategi
                  media untuk membantu organisasi menyampaikan pesan secara
                  efektif.
                </p>
                <span class="service-more"
                  >Pelajari layanan <span aria-hidden="true">↗</span></span
                >
              </div></a
            >
          </div>
          <div class="col-md-6 col-xl-4">
            <a class="service-overview-card" href="#pengadaan"
              ><span class="service-index">02</span>
              <div class="service-thumb">
                <img
                  src="assets/thumbs/layanan-pengadaan.svg"
                  alt="Ilustrasi Pengadaan (Procurement)"
                  loading="lazy"
                />
              </div>
              <div class="service-overview-content">
                <h3>Pengadaan (Procurement)</h3>
                <p>
                  Penyediaan barang, peralatan kantor, komputer, dan kebutuhan
                  infrastruktur organisasi.
                </p>
                <span class="service-more"
                  >Pelajari layanan <span aria-hidden="true">↗</span></span
                >
              </div></a
            >
          </div>
          <div class="col-md-6 col-xl-4">
            <a class="service-overview-card" href="#riset"
              ><span class="service-index">03</span>
              <div class="service-thumb">
                <img
                  src="assets/thumbs/layanan-riset.svg"
                  alt="Ilustrasi Penelitian &amp; Pengembangan"
                  loading="lazy"
                />
              </div>
              <div class="service-overview-content">
                <h3>Penelitian & Pengembangan</h3>
                <p>
                  Riset pasar, analisis sosial, jajak pendapat, dan studi
                  kelayakan berbasis data.
                </p>
                <span class="service-more"
                  >Pelajari layanan <span aria-hidden="true">↗</span></span
                >
              </div></a
            >
          </div>
          <div class="col-md-6 col-xl-4">
            <a class="service-overview-card" href="#konsultasi"
              ><span class="service-index">04</span>
              <div class="service-thumb">
                <img
                  src="assets/thumbs/layanan-konsultasi.svg"
                  alt="Ilustrasi Jasa Konsultasi &amp; Manajemen"
                  loading="lazy"
                />
              </div>
              <div class="service-overview-content">
                <h3>Jasa Konsultasi & Manajemen</h3>
                <p>
                  Konsultasi profesional untuk pengembangan organisasi,
                  efisiensi operasional, serta tata kelola bisnis.
                </p>
                <span class="service-more"
                  >Pelajari layanan <span aria-hidden="true">↗</span></span
                >
              </div></a
            >
          </div>
          <div class="col-md-6 col-xl-4">
            <a class="service-overview-card" href="#pendidikan"
              ><span class="service-index">05</span>
              <div class="service-thumb">
                <img
                  src="assets/thumbs/layanan-pendidikan.svg"
                  alt="Ilustrasi Pendidikan &amp; Pelatihan"
                  loading="lazy"
                />
              </div>
              <div class="service-overview-content">
                <h3>Pendidikan & Pelatihan</h3>
                <p>
                  Peningkatan kapasitas SDM melalui pelatihan kerja, pendidikan,
                  dan pengembangan keterampilan.
                </p>
                <span class="service-more"
                  >Pelajari layanan <span aria-hidden="true">↗</span></span
                >
              </div></a
            >
          </div>
        </div>
      </div>
    </section>
    <section class="section-pad service-detail-section" id="media">
      <div class="container">
        <div class="row g-5 align-items-center">
          <div class="col-lg-6">
            <div class="service-illustration">
              <img
                src="assets/thumbs/layanan-media.svg"
                alt="Ilustrasi layanan Media &amp; Informasi"
                loading="lazy"
              />
            </div>
          </div>
          <div class="col-lg-6">
            <div class="eyebrow">LAYANAN 01</div>
            <h2 class="heading display-6 mt-3 mb-3">Media & Informasi</h2>
            <p class="muted lead-small">
              Platform informasi dan produksi konten kreatif yang aktual,
              edukatif, dan inspiratif.
            </p>
            <div class="service-points">
              <div
                class="small fw-bold text-uppercase mb-3"
                style="letter-spacing: 0.1em"
              >
                Contoh cakupan layanan
              </div>
              <div class="service-point">
                <span class="service-check">✓</span>Produksi konten digital
              </div>
              <div class="service-point">
                <span class="service-check">✓</span>Publikasi & penerbitan
              </div>
              <div class="service-point">
                <span class="service-check">✓</span>Strategi distribusi
                informasi
              </div>
            </div>
            <p class="small muted mt-3 mb-4">
              Catatan: rincian cakupan di atas adalah contoh untuk rancangan
              website dan memerlukan konfirmasi dari perusahaan.
            </p>
            <a href="{{ route('home') }}" class="btn btn-navy"
              >Diskusikan Kebutuhan <span aria-hidden="true">→</span></a
            >
          </div>
        </div>
      </div>
    </section>
    <section class="section-pad service-detail-section bg-soft" id="pengadaan">
      <div class="container">
        <div class="row g-5 align-items-center">
          <div class="col-lg-6 order-lg-2">
            <div class="service-illustration">
              <img
                src="assets/thumbs/layanan-pengadaan.svg"
                alt="Ilustrasi layanan Pengadaan (Procurement)"
                loading="lazy"
              />
            </div>
          </div>
          <div class="col-lg-6">
            <div class="eyebrow">LAYANAN 02</div>
            <h2 class="heading display-6 mt-3 mb-3">Pengadaan (Procurement)</h2>
            <p class="muted lead-small">
              Pengadaan barang dan kebutuhan infrastruktur dengan komitmen pada
              transparansi, daya saing, dan kualitas.
            </p>
            <div class="service-points">
              <div
                class="small fw-bold text-uppercase mb-3"
                style="letter-spacing: 0.1em"
              >
                Contoh cakupan layanan
              </div>
              <div class="service-point">
                <span class="service-check">✓</span>Peralatan & kebutuhan kantor
              </div>
              <div class="service-point">
                <span class="service-check">✓</span>Komputer & perlengkapan
              </div>
              <div class="service-point">
                <span class="service-check">✓</span>Dukungan kebutuhan
                organisasi
              </div>
            </div>
            <p class="small muted mt-3 mb-4">
              Catatan: rincian cakupan di atas adalah contoh untuk rancangan
              website dan memerlukan konfirmasi dari perusahaan.
            </p>
            <a href="{{ route('home') }}" class="btn btn-navy"
              >Diskusikan Kebutuhan <span aria-hidden="true">→</span></a
            >
          </div>
        </div>
      </div>
    </section>
    <section class="section-pad service-detail-section" id="riset">
      <div class="container">
        <div class="row g-5 align-items-center">
          <div class="col-lg-6">
            <div class="service-illustration">
              <img
                src="assets/thumbs/layanan-riset.svg"
                alt="Ilustrasi layanan Penelitian &amp; Pengembangan"
                loading="lazy"
              />
            </div>
          </div>
          <div class="col-lg-6">
            <div class="eyebrow">LAYANAN 03</div>
            <h2 class="heading display-6 mt-3 mb-3">
              Penelitian & Pengembangan
            </h2>
            <p class="muted lead-small">
              Riset dengan metodologi objektif untuk membantu pengambilan
              keputusan yang lebih terarah.
            </p>
            <div class="service-points">
              <div
                class="small fw-bold text-uppercase mb-3"
                style="letter-spacing: 0.1em"
              >
                Contoh cakupan layanan
              </div>
              <div class="service-point">
                <span class="service-check">✓</span>Riset pasar
              </div>
              <div class="service-point">
                <span class="service-check">✓</span>Analisis sosial
              </div>
              <div class="service-point">
                <span class="service-check">✓</span>Studi kelayakan
              </div>
            </div>
            <p class="small muted mt-3 mb-4">
              Catatan: rincian cakupan di atas adalah contoh untuk rancangan
              website dan memerlukan konfirmasi dari perusahaan.
            </p>
            <a href="{{ route('home') }}" class="btn btn-navy"
              >Diskusikan Kebutuhan <span aria-hidden="true">→</span></a
            >
          </div>
        </div>
      </div>
    </section>
    <section class="section-pad service-detail-section bg-soft" id="konsultasi">
      <div class="container">
        <div class="row g-5 align-items-center">
          <div class="col-lg-6 order-lg-2">
            <div class="service-illustration">
              <img
                src="assets/thumbs/layanan-konsultasi.svg"
                alt="Ilustrasi layanan Jasa Konsultasi &amp; Manajemen"
                loading="lazy"
              />
            </div>
          </div>
          <div class="col-lg-6">
            <div class="eyebrow">LAYANAN 04</div>
            <h2 class="heading display-6 mt-3 mb-3">
              Jasa Konsultasi & Manajemen
            </h2>
            <p class="muted lead-small">
              Pendampingan profesional yang berorientasi pada solusi praktis
              atas tantangan manajemen organisasi.
            </p>
            <div class="service-points">
              <div
                class="small fw-bold text-uppercase mb-3"
                style="letter-spacing: 0.1em"
              >
                Contoh cakupan layanan
              </div>
              <div class="service-point">
                <span class="service-check">✓</span>Konsultasi bisnis
              </div>
              <div class="service-point">
                <span class="service-check">✓</span>Tata kelola organisasi
              </div>
              <div class="service-point">
                <span class="service-check">✓</span>Perencanaan operasional
              </div>
            </div>
            <p class="small muted mt-3 mb-4">
              Catatan: rincian cakupan di atas adalah contoh untuk rancangan
              website dan memerlukan konfirmasi dari perusahaan.
            </p>
            <a href="{{ route('home') }}" class="btn btn-navy"
              >Diskusikan Kebutuhan <span aria-hidden="true">→</span></a
            >
          </div>
        </div>
      </div>
    </section>
    <section class="section-pad service-detail-section" id="pendidikan">
      <div class="container">
        <div class="row g-5 align-items-center">
          <div class="col-lg-6">
            <div class="service-illustration">
              <img
                src="assets/thumbs/layanan-pendidikan.svg"
                alt="Ilustrasi layanan Pendidikan &amp; Pelatihan"
                loading="lazy"
              />
            </div>
          </div>
          <div class="col-lg-6">
            <div class="eyebrow">LAYANAN 05</div>
            <h2 class="heading display-6 mt-3 mb-3">Pendidikan & Pelatihan</h2>
            <p class="muted lead-small">
              Program upskilling dan pelatihan untuk membantu kesiapan SDM
              terhadap kebutuhan dunia kerja.
            </p>
            <div class="service-points">
              <div
                class="small fw-bold text-uppercase mb-3"
                style="letter-spacing: 0.1em"
              >
                Contoh cakupan layanan
              </div>
              <div class="service-point">
                <span class="service-check">✓</span>Pelatihan keterampilan
              </div>
              <div class="service-point">
                <span class="service-check">✓</span>Pengembangan kompetensi
              </div>
              <div class="service-point">
                <span class="service-check">✓</span>Program pembelajaran
              </div>
            </div>
            <p class="small muted mt-3 mb-4">
              Catatan: rincian cakupan di atas adalah contoh untuk rancangan
              website dan memerlukan konfirmasi dari perusahaan.
            </p>
            <a href="{{ route('home') }}" class="btn btn-navy"
              >Diskusikan Kebutuhan <span aria-hidden="true">→</span></a
            >
          </div>
        </div>
      </div>
    </section>
    <section class="cta-band">
      <div class="container">
        <div class="row align-items-center g-4">
          <div class="col-lg-8">
            <div class="eyebrow">MARI BERKOLABORASI</div>
            <h2 class="heading h1 mt-3 mb-2">
              Ada kebutuhan yang ingin didiskusikan?
            </h2>
            <p class="mb-0" style="color: #cad8ee">
              Hubungi tim untuk mendapatkan informasi layanan lebih lanjut.
            </p>
          </div>
          <div class="col-lg-4 text-lg-end">
            <a
              href="mailto:ptnusantaraconnectionabadi@gmail.com"
              class="btn btn-orange"
              >Hubungi Kami →</a
            >
          </div>
        </div>
      </div>
    </section>
    @endsection
