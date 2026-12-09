@extends('layout.app')

@section('title', 'Riset | PT Nusantara Connection Abadi')
@section('content')
    <section class="subhero">
      <div class="container">
        <a class="text-white-50 small" href="{{ route('artikel') }}">← Semua Artikel</a>
        <div class="eyebrow mt-4">
          Penelitian & Pengembangan · CONTOH ARTIKEL
        </div>
        <h1 class="mt-3" style="max-width: 850px">
          Pentingnya Riset untuk Keputusan Bisnis
        </h1>
        <p class="mb-0">Artikel dummy untuk simulasi tampilan website.</p>
      </div>
    </section>
    <article class="section-pad">
      <div class="container">
        <div class="reading-content">
          <img
            class="article-detail-cover"
            src="assets/thumbs/artikel-riset.svg"
            alt="Ilustrasi artikel Pentingnya Riset untuk Keputusan Bisnis"
          />
          <p class="dummy-content-alert">
            Konten berikut adalah dummy untuk kebutuhan demonstrasi. Belum
            merupakan publikasi resmi PT Nusantara Connection Abadi.
          </p>
          <h2>
            Data dapat membantu organisasi mengevaluasi pilihan dan menentukan
            prioritas.
          </h2>
          <p>
            Sebelum mengambil keputusan strategis, organisasi dapat mengumpulkan
            data mengenai kebutuhan pelanggan, kondisi pasar, dan tantangan
            operasional.
          </p>
          <p>
            Tahapan dasar riset meliputi penyusunan pertanyaan, pengumpulan
            informasi, analisis temuan, serta penyampaian rekomendasi yang mudah
            dipahami.
          </p>
          <p>
            Hasil riset perlu ditafsirkan bersama konteks bisnis. Data bukan
            pengganti pertimbangan manajemen, tetapi dapat membuat keputusan
            lebih terinformasi.
          </p>
          <hr class="my-5" />
          <a href="{{route('artikel')}}" class="btn btn-outline-navy"
            >← Kembali ke Artikel</a
          >
        </div>
      </div>
    </article>
    @endsection