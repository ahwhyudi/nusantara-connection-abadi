@extends('layout.app')

@section('title', 'Baca PDF | PT Nusantara Connection Abadi')
@section('content')
    <section class="subhero">
      <div class="container">
        <a class="text-white-50 small" href="ebook.html">← Kembali ke E-Book</a>
        <h1 class="mt-3">Pembaca PDF</h1>
        <p class="mb-0">Membaca dokumen secara gratis langsung dari browser.</p>
      </div>
    </section>
    <main class="section-pad bg-soft">
      <div class="container">
        <!-- <div class="disclaimer mb-4">
          <strong>Dokumen demo:</strong> yang ditampilkan adalah profil
          perusahaan dari klien, bukan e-book. Ketika ada e-book resmi, sistem
          dapat menampilkan file PDF yang diunggah admin melalui halaman serupa.
        </div> -->
        <div
          class="d-flex flex-wrap gap-3 justify-content-between align-items-center mb-3"
        >
          <div>
            <h2 class="h5 fw-bold mb-1">
              TEROMPET DARI TIMUR - BPD REGIONAL CHAMPION 2045
            </h2>
            <div class="small muted">Jumlah Halaman: 348 halaman </div>
          </div>
          <div class="d-flex gap-2">
            <a
              class="btn btn-outline-navy"
              href="{{asset('files/FINAL DESAIN COVER BUKU TEROMPET DARI TIMUR.pdf')}}"
              rel="noopener"
              target="_blank"
              >Buka PDF di Tab Baru ↗</a
            ><a
              class="btn btn-navy"
              download=""
              href="{{asset('files/FINAL DESAIN COVER BUKU TEROMPET DARI TIMUR.pdf')}}"
              >Unduh PDF ↓</a
            >
          </div>
        </div>
        <iframe
          class="pdf-frame"
          src="files/FINAL DESAIN COVER BUKU TEROMPET DARI TIMUR.pdf#toolbar=1"
          title="Pembaca PDF profil perusahaan (dokumen demo)"
        ></iframe>
        <p class="small muted mt-3">
          Jika PDF tidak muncul pada browser ponsel, gunakan tombol
          <strong>Buka PDF di Tab Baru</strong>.
        </p>
      </div>
    </main>
    @endsection