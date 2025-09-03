<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="./vendor/bs/bs.min.css" />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap"
      rel="stylesheet"
    />
    <title>Estrakulikuler Sekolah</title>
    <style>
      * {
        font-family: "Poppins", sans-serif;
      }

      .navbar {
        backdrop-filter: blur(8px);
        background-color: rgba(1, 58, 99, 0.85) !important;
      }

      .navbar-brand,
      .nav-link {
        color: #fff !important;
        font-weight: 500;
      }

     .hero-banner {
  text-align: center;
  padding: 80px 20px;
}

.hero-banner h1 {
  font-size: 3rem;
  font-weight: 800;
  background: linear-gradient(90deg, #1e3c72, #2a5298); /* gradasi biru */
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  text-fill-color: transparent;
  letter-spacing: 2px;
  animation: fadeIn 1.2s ease-in-out;
}

/* Animasi fade-in */
@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

      .section-title {
        color: #013a63;
        font-weight: 600;
        border-bottom: 3px solid #013a63;
        display: inline-block;
        padding-bottom: 4px;
      }

      footer {
        background-color: #013a63;
      }
    </style>
  </head>

  <body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg sticky-top">
      <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="#">
          <img src="./img/logo.png" width="45" height="50" class="me-2" /> SMKN
          4 Tasikmalaya
        </a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#nav"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link" href="index.php">Beranda</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" href="Profil.php">Profil Sekolah</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="Eskul.php">Ekstrakurikuler</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="galeri.php">Galeri</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <!-- HERO BANNER -->
  <div class="hero-banner">
  <h1>Beranda SMK Negeri 4 Tasikmalaya</h1>
</div>

    <div class="container">
  <div class="row">
    <div class="col-12 text-center mt-5 mb-4">
      <h2 class="section-title">Ekstrakurikuler</h2>
    </div>

    <?php
    // Data ekstrakurikuler
    $eskul = [
      [
        "nama" => "Paskibra",
        "img" => "https://static.promediateknologi.id/crop/0x0:0x0/0x0/webp/photo/metrodaily/2023/08/Paskibraka-Ilustrasi.jpg",
        "color" => "#b73413"
      ],
      [
        "nama" => "Pencak Silat",
        "img" => "https://ftmm.unair.ac.id/wp-content/uploads/2022/03/04cacbc29e8c48049530d124bb16bc24.jpg",
        "color" => "#000000"
      ],
      [
        "nama" => "Pramuka",
        "img" => "https://images.bisnis.com/posts/2023/11/14/1714300/pramuka_1_1699953189.jpeg",
        "color" => "#d2b48c"
      ],
      [
        "nama" => "Sepak Bola",
        "img" => "https://www.aljazeera.com/wp-content/uploads/2012/10/2012105133136427734_20.jpeg?resize=570%2C380&quality=80",
        "color" => "#53f602"
      ],
      [
        "nama" => "English Club",
        "img" => "https://media.suara.com/pictures/970x544/2023/07/17/97579-ilustrasi-logo-english-club-twitterenglgust.jpg",
        "color" => "#4a95fe"
      ],
      [
        "nama" => "Rohis",
        "img" => "https://smkn6solo.sch.id/wp-content/uploads/2022/07/WhatsApp-Image-2022-07-28-at-13.17.17-1024x683.jpeg",
        "color" => "#4a4744"
      ],
      [
        "nama" => "Perisai Diri",
        "img" => "https://mediamerahputih.id/wp-content/uploads/2023/06/jurus-satria-perisai-diri.jpg",
        "color" => "#680f0f"
      ],
      [
        "nama" => "Bulu Tangkis",
        "img" => "https://i.cdn.newsbytesapp.com/ind/images/l54920250819053918.jpeg",
        "color" => "#00ff62"
      ],
      [
        "nama" => "Futsal",
        "img" => "https://storage.googleapis.com/data.ayo.co.id/photos/77445/SEO%20HDI%203/69.%20Cara%20Mengatur%20Formasi%20dan%20Taktik%20yang%20Efektif%20dalam%20Permainan%20Futsal.jpg",
        "color" => "#2c02fc"
      ],
      [
        "nama" => "PMR",
        "img" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTFGsBo5uS7LLvIVZoG7IrmVBh7o6n0UZv5pA&s",
        "color" => "#e89292"
      ],
      [
        "nama" => "Seni",
        "img" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSP2xR5uPjpfDXM9GyNunIaj8s4shhlEysm3w&s",
        "color" => "#e5ff00"
      ],
      [
        "nama" => "Basket",
        "img" => "https://cdn.medcom.id/dynamic/content/2024/03/19/1666444/TnVkaUB30v.jpeg?w=700",
        "color" => "#02cafc"
      ]
    ];

    // Looping card
    foreach ($eskul as $item) {
      echo '
      <div class="col-md-4 mt-3">
        <div class="card">
          <div class="d-flex justify-content-center mt-2">
            <img width="330" height="200" src="' . $item["img"] . '" />
          </div>
          <div class="card-body text-center">
            <a href="#" class="btn text-white" style="background:' . $item["color"] . '">' . $item["nama"] . '</a>
          </div>
        </div>
      </div>';
    }
    ?>
  </div>
</div>


    <!-- FOOTER -->
    <footer
      class="text-white mt-5"
      style="background: #013a63"
      data-aos="fade-up"
    >
      <div class="container py-4">
        <div class="row g-3">
          <div class="col-md-3">
            <h6 class="fw-semibold mb-1">Alamat Sekolah</h6>
            <small
              >Jl. Depok, Sukamenak, Kec. Purbaratu, Kab. Tasikmalaya<br />Jawa
              Barat 46196</small
            >
          </div>

          <div class="col-md-3">
            <h6 class="fw-semibold mb-1">Lokasi</h6>
            <iframe
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.2131636317513!2d108.25189907357232!3d-7.329939972086937!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f59eeb6bda36f%3A0xa9e724a275da6c2d!2sSMK%20Negeri%204%20Tasikmalaya!5e0!3m2!1sid!2sid!4v1755587900137!5m2!1sid!2sid"
              width="100%"
              height="110"
              style="border: 0"
              loading="lazy"
            ></iframe>
          </div>

          <div class="col-md-3">
            <h6 class="fw-semibold mb-1">Info Kontak</h6>
            <small
              >Email: info@smkn4-tsm.sch.id<br />Telepon: (0265) XXXX</small
            >
          </div>

          <div class="col-md-3">
            <h6 class="fw-semibold mb-1">Media Sosial</h6>
            <ul class="navbar-nav flex-row gap-2">
              <li class="nav-item">
                <a
                  href="https://www.youtube.com/@smkn4tasikmalayamediaoffic704"
                  class="nav-link p-0"
                >
                  <img
                    width="48"
                    height="48"
                    src="https://img.icons8.com/color/48/youtube-play.png"
                    alt="youtube"
                  />
                </a>
              </li>
              <li class="nav-item">
                <a href="https://www.instagram.com/" class="nav-link p-0">
                  <img
                    width="50"
                    height="50"
                    src="https://img.icons8.com/fluency/50/instagram-new.png"
                    alt="instagram"
                  />
                </a>
              </li>
            </ul>
          </div>
        </div>

        <hr class="border-light my-3" />
        <div class="text-center small">
          &copy; 2025 SMKN 4 Tasikmalaya • All rights reserved
        </div>
      </div>
    </footer>

    <script src="./vendor/bs/bs.bundle.min.js"></script>
  </body>
</html>
