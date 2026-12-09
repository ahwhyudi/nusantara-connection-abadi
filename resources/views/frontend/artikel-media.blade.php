@extends('layout.app')

@section('title', 'Media | PT Nusantara Connection Abadi')
@section('content')
    <section class="subhero">
      <div class="container">
        <a class="text-white-50 small" href="{{ route('artikel') }}">← Semua Artikel</a>
        <div class="eyebrow mt-4">Media & Informasi · CONTOH ARTIKEL</div>
        <h1 class="mt-3" style="max-width: 850px">
          Strategi Komunikasi di Era Digital
        </h1>
        <p class="mb-0">Artikel dummy untuk simulasi tampilan website.</p>
      </div>
    </section>
    <article class="section-pad">
      <div class="container">
        <div class="reading-content">
          <img
            class="article-detail-cover"
            src="assets/thumbs/artikel-media.svg"
            alt="Ilustrasi artikel Strategi Komunikasi di Era Digital"
          />
          <p class="dummy-content-alert">
            Konten berikut adalah dummy untuk kebutuhan demonstrasi. Belum
            merupakan publikasi resmi PT Nusantara Connection Abadi.
          </p>
          <h2>
            Komunikasi digital membantu organisasi menyampaikan informasi secara
            terarah.
          </h2>
          <p>
            Komunikasi yang efektif dimulai dengan pemahaman mengenai audiens.
            Setiap organisasi perlu menetapkan tujuan pesan, kanal komunikasi,
            serta gaya bahasa yang sesuai.
          </p>
          <p>
            Contoh pendekatan yang dapat digunakan adalah menyusun kalender
            konten, memilih format publikasi, dan mengevaluasi respons audiens
            secara berkala.
          </p>
          <p>
            Perencanaan media yang terukur dapat membantu organisasi menjaga
            konsistensi informasi di berbagai kanal.
          </p>
          <hr class="my-5" />
          <a href="{{route('artikel')}}" class="btn btn-outline-navy"
            >← Kembali ke Artikel</a
          >
        </div>
      </div>
    </article>
   @endsection