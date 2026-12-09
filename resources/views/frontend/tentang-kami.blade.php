@extends('layout.app')

@section('title', 'Tentang Kami | PT Nusantara Connection Abadi')
@section('content')
    <section class="subhero about-hero">
      <div class="container">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb mb-3">
            <li class="breadcrumb-item">
              <a class="text-white-50" href="{{ route('home') }}">Beranda</a>
            </li>
            <li aria-current="page" class="breadcrumb-item active text-white">
              Tentang Kami
            </li>
          </ol>
        </nav>
        <div class="row align-items-center g-4">
          <div class="col-lg-8">
            <div class="eyebrow mb-3" style="color: #ffad6e">
              PROFIL PERUSAHAAN
            </div>
            <h1 class="mb-3">
              Mengenal PT Nusantara<br class="d-none d-md-block" />
              Connection Abadi
            </h1>
            <p class="mb-0" style="max-width: 700px">
              Mitra strategis penyedia solusi terintegrasi di bidang media,
              pengadaan, penelitian, konsultasi, dan pengembangan sumber daya
              manusia.
            </p>
          </div>
          <div class="col-lg-4 text-lg-end">
            <img
              alt="Logo PT Nusantara Connection Abadi"
              class="about-hero-logo"
              src="{{ asset('assets/logo.jpg') }}"
            />
          </div>
        </div>
      </div>
    </section>
    <section class="section-pad" id="sekilas">
      <div class="container">
        <div class="row align-items-center g-5">
          <div class="col-lg-5">
            <div class="about-feature-panel">
              <span class="about-feature-top">NUSANTARA CONNECTION ABADI</span
              ><span class="about-feature-mark">NC</span
              ><span class="about-feature-bottom"
                >Media · Riset · Pendidikan</span
              >
            </div>
          </div>
          <div class="col-lg-7">
            <div class="eyebrow">Sekilas Perusahaan</div>
            <h2 class="heading display-6 mt-3 mb-4">
              Solusi terintegrasi untuk pertumbuhan organisasi.
            </h2>
            <p class="muted">
              PT Nusantara Connection Abadi adalah perusahaan penyedia solusi
              terintegrasi yang berdedikasi untuk mendorong kemajuan melalui
              inovasi di bidang media, riset, dan pengembangan sumber daya
              manusia.
            </p>
            <p class="muted">
              Perusahaan hadir sebagai mitra strategis tepercaya dengan layanan
              komprehensif, mulai dari pengadaan barang dan jasa hingga
              pengembangan edukasi berkelanjutan.
            </p>
            <p class="muted mb-4">
              Kami percaya integrasi data (penelitian), penyebaran informasi
              (media), dan peningkatan kapasitas (pendidikan) adalah kunci
              pertumbuhan organisasi di era digital.
            </p>
            <a class="btn btn-outline-navy" href="{{route('layanan') }}"
              >Jelajahi Bidang Usaha →</a
            >
          </div>
        </div>
      </div>
    </section>
    <section class="section-pad bg-soft" id="visi-misi">
      <div class="container">
        <div class="text-center mb-5">
          <div class="eyebrow">Arah Perusahaan</div>
          <h2 class="heading display-6 mt-3">Visi &amp; Misi</h2>
          <p class="muted mx-auto" style="max-width: 590px">
            Landasan perusahaan dalam memberikan solusi yang profesional dan
            berkelanjutan.
          </p>
        </div>
        <div class="row g-4">
          <div class="col-lg-5">
            <article class="vision-card h-100">
              <div class="eyebrow" style="color: #ffad6e">Visi Kami</div>
              <h3>
                Menjadi perusahaan multisektor yang unggul dalam memberikan
                solusi inovatif, tepercaya, dan berdampak luas bagi kemajuan
                bangsa.
              </h3>
              <div aria-hidden="true" class="vision-decoration">✦</div>
            </article>
          </div>
          <div class="col-lg-7">
            <div class="mission-panel h-100">
              <div class="eyebrow mb-3">Misi Kami</div>
              <ol class="mission-list">
                <li>
                  <span class="mission-number">01</span
                  ><span
                    >Memberikan layanan terbaik dengan standar profesionalisme
                    tinggi di setiap pilar usaha.</span
                  >
                </li>
                <li>
                  <span class="mission-number">02</span
                  ><span
                    >Menghasilkan riset dan informasi yang berkualitas sebagai
                    basis pengambilan keputusan.</span
                  >
                </li>
                <li>
                  <span class="mission-number">03</span
                  ><span
                    >Membangun ekosistem pengadaan dan jasa yang efektif bagi
                    mitra bisnis.</span
                  >
                </li>
                <li>
                  <span class="mission-number">04</span
                  ><span
                    >Mengembangkan potensi manusia melalui program pendidikan
                    yang relevan dengan kebutuhan zaman.</span
                  >
                </li>
              </ol>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section class="section-pad" id="struktur">
      <div class="container">
        <div class="text-center mb-4">
          <div class="eyebrow">Tim &amp; Kepemimpinan</div>
          <h2 class="heading display-6 mt-3">Struktur Organisasi</h2>
          <p class="muted mx-auto" style="max-width: 680px">
            Gambaran susunan jabatan dan koordinasi internal perusahaan.
          </p>
          <div class="dummy-note mx-auto" role="note">
            <strong>Ilustrasi / Data Dummy.</strong> Struktur, jabatan, dan
            susunan di bawah adalah contoh sementara, bukan informasi resmi PT
            Nusantara Connection Abadi. Perlu konfirmasi klien sebelum
            dipublikasikan.
          </div>
        </div>
        <div
          aria-label="Contoh struktur organisasi perusahaan"
          class="org-chart"
        >
          <div class="org-level org-root">
            <div class="org-card org-card-head">
              <div aria-hidden="true" class="org-avatar">01</div>
              <span class="org-role">Direktur Utama</span
              ><span class="org-placeholder">Nama belum tersedia</span
              ><span class="org-demo">CONTOH JABATAN</span>
            </div>
          </div>
          <div class="org-level org-secondary">
            <div class="org-card">
              <div aria-hidden="true" class="org-avatar">02</div>
              <span class="org-role">Manajer Operasional</span
              ><span class="org-placeholder">Nama belum tersedia</span
              ><span class="org-demo">CONTOH JABATAN</span>
            </div>
            <div class="org-card">
              <div aria-hidden="true" class="org-avatar">03</div>
              <span class="org-role">Manajer Keuangan &amp; Administrasi</span
              ><span class="org-placeholder">Nama belum tersedia</span
              ><span class="org-demo">CONTOH JABATAN</span>
            </div>
            <div class="org-card">
              <div aria-hidden="true" class="org-avatar">04</div>
              <span class="org-role">Manajer Bisnis &amp; Kemitraan</span
              ><span class="org-placeholder">Nama belum tersedia</span
              ><span class="org-demo">CONTOH JABATAN</span>
            </div>
          </div>
        </div>
        <p class="text-center muted small mt-4 mb-0">
          Diagram hanya menggambarkan contoh alur pelaporan. Struktur final akan
          mengikuti data resmi perusahaan.
        </p>
      </div>
    </section>
    <section class="cta-band">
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
            <a
              class="btn btn-orange"
              href="mailto:ptnusantaraconnectionabadi@gmail.com"
              >Hubungi Perusahaan →</a
            >
          </div>
        </div>
      </div>
    </section>
    @endsection