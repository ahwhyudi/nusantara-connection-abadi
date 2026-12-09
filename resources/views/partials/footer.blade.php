 <footer class="footer">
      <div class="container">
        <div class="row g-4">
          <div class="col-lg-5">
            <div class="d-flex align-items-center gap-2 mb-3">
              <img
                alt="Logo NCA"
                src="assets/logo.jpg"
                style="
                  width: 62px;
                  height: 48px;
                  object-fit: contain;
                  background: white;
                  border-radius: 7px;
                "
              /><strong class="text-white small"
                >PT NUSANTARA<br />CONNECTION ABADI</strong
              >
            </div>
            <p class="small mb-0" style="max-width: 340px">
              Solusi terintegrasi di bidang media, pengadaan, penelitian,
              konsultasi, dan pengembangan sumber daya manusia.
            </p>
          </div>
          {{-- <div class="col-6 col-lg-3">
            <h4>Navigasi</h4>
            <div class="d-flex flex-column gap-2 small">
              <a href="{{route('home')}}">Beranda</a
              ><a href="{{route('tentang-kami')}}">Tentang Kami</a
              ><a href="{{route('layanan')}}">Layanan</a
              ><a href="{{route('ebook')}}">E-Book Gratis</a
              ><a href="{{route('artikel')}}">Artikel</a>
            </div>
          </div> --}}
          <div class=" col-lg-4">
            <h4>Kontak</h4>
            <div class="d-flex flex-column gap-2 small">
              <a
                href="mailto:ptnusantaraconnectionabadi@gmail.com"
                style="overflow-wrap: anywhere"
                >ptnusantaraconnectionabadi@gmail.com</a
              ><a href="tel:+6285787829366">+62 857-8782-9366</a
              ><span
                >Jl. Mujair No. 20, Bambu Apus, Pamulang, Kota Tangerang
                Selatan</span
              >
            </div>
          </div>
        </div>
        <div
          class="footer-rule d-flex flex-column flex-md-row justify-content-between gap-2 small"
        >
          <span
            >© <span data-year="">{{date('Y')}}</span> PT Nusantara Connection
            Abadi.</span
          {{-- ><span>Prototype Website · {{date('Y')}}</span> --}}
        </div>
      </div>
    </footer>