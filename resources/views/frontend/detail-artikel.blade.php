@extends('layout.app')

@section('title', 'Lima Pilar Bisnis | PT Nusantara Connection Abadi')
@section('content')
    <section class="subhero">
      <div class="container">
        <a class="text-white-50 small" href="artikel.html">← Semua Artikel</a>
        <div class="eyebrow mt-4">Profil Perusahaan</div>
        <h1 class="mt-3" style="max-width: 780px">
          Mengenal Lima Pilar Bisnis PT Nusantara Connection Abadi
        </h1>
        <p class="mb-0">
          Artikel pengenalan berdasarkan dokumen company profile perusahaan.
        </p>
      </div>
    </section>
    <article class="section-pad">
      <div class="container">
        <div class="reading-content">
          <p>
            PT Nusantara Connection Abadi merupakan perusahaan penyedia solusi
            terintegrasi di bidang media, riset, dan pengembangan sumber daya
            manusia. Cakupan layanannya meliputi lima pilar bisnis utama yang
            saling melengkapi.
          </p>
          <h2>1. Media &amp; Informasi</h2>
          <p>
            Perusahaan mengelola platform informasi dan produksi konten kreatif
            yang aktual, edukatif, dan inspiratif. Layanan ini ditujukan untuk
            membantu mitra menyampaikan informasi melalui strategi media yang
            tepat sasaran.
          </p>
          <h2>2. Pengadaan</h2>
          <p>
            Bidang pengadaan berfokus pada penyediaan barang dan kebutuhan
            infrastruktur organisasi, dengan penekanan pada proses yang
            transparan, kompetitif, dan berkualitas.
          </p>
          <h2>3. Penelitian &amp; Pengembangan</h2>
          <p>
            Layanan penelitian mencakup riset pasar, analisis sosial, dan studi
            kelayakan berbasis data, sebagai dukungan bagi pengambilan keputusan
            strategis.
          </p>
          <h2>4. Jasa Konsultasi &amp; Manajemen</h2>
          <p>
            Perusahaan menawarkan konsultasi profesional yang berorientasi pada
            efisiensi operasional, manajemen bisnis, dan tata kelola organisasi.
          </p>
          <h2>5. Pendidikan &amp; Pelatihan</h2>
          <p>
            Melalui kegiatan pengembangan keterampilan dan pelatihan kerja,
            perusahaan berkomitmen mendukung peningkatan kompetensi sumber daya
            manusia.
          </p>
          <hr class="my-5" />
          <p class="small muted">
            Sumber isi: dokumen “Profil PT Nusantara Connection Abadi” yang
            diberikan klien. Artikel ini merupakan contoh format publikasi dan
            dapat disunting sebelum diterbitkan secara resmi.
          </p>
          <a class="btn btn-outline-navy" href="{{route('artikel')}}"
            >← Kembali ke Artikel</a
          >
        </div>
      </div>
    </article>
   @endsection