<?php
//menyertakan code dari file koneksi
include "koneksi.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Daily Jurnal</title>
    <link rel="icon" href="img/logo.jpg"/>
    <link rel="stylesheet" 
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"
    />

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />

    <script>
      (function () {
        var tema = null;
        try { tema = localStorage.getItem("tema"); } catch (e) {}
        if (!tema) {
          tema = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
        }
        document.documentElement.setAttribute("data-bs-theme", tema);
      })();
    </script>
    <style>
      [data-bs-theme="dark"] .bg-light {
        background-color: var(--bs-tertiary-bg) !important;
      }
      [data-bs-theme="dark"] footer .text-dark {
        color: var(--bs-body-color) !important;
      }
      #toggleTema {
        line-height: 1;
      }
    </style>
    <!-- darkmode end -->
  </head>
  <body>
    <!-- nav begin -->
     <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
        <div class="container">
    <a class="navbar-brand" href="#">My Daily Jurnal</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0 the dark">
        <li class="nav-item">
        <a class="nav-link" href="#">Home</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#article">Article</a>
                </li>
                <li class="nav-item">
            <a class="nav-link" href="#gallery">Gallery</a>
        </li>
        <!-- menu tambahan begin -->
        <li class="nav-item">
            <a class="nav-link" href="#schedule">Schedule</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#profile">Profile</a>
        </li>
        <li class="nav-item">
  <a class="nav-link" href="login.php" target="_blank">Login</a>
</li>
        <!-- menu tambahan end -->
        <!-- tombol darkmode begin -->
        <li class="nav-item ms-lg-2">
            <button id="toggleTema" class="btn btn-outline-secondary btn-sm" type="button" aria-label="Ganti tema" title="Ganti tema">
              <i id="ikonTema" class="bi bi-moon-stars-fill"></i>
            </button>
        </li>
      </ul>
    </div>
  </div>
</nav>
<nav>

</nav>
<!-- nav end -->
<!-- hero begin -->
    <section id="hero" class ="text-center p-5 bg-danger-subtle text-sm"> 
        <div class="container">
  <div class="d-sm-flex flex-sm-row-reverse align-items-center">
    <img src="img/motor.jpg" class="img-fluid" width="300"/>
        <div>
            <h1 class="fw-bold display-4">
                Sebuah Perjanlanan,Sebuah Cerita
            </h1>
    <h4 class="lead display-6">
        Ruang diri sendiri untuk merekam jejak langkah, dari keputusan kecil yang pernah diambil, disiplin yang terus dibangun, sampai harapan yang perlahan dirajut buat masa depan.
    </h4>
    <span id="tanggal"></span>
    <span id="jam"></span>
        </div>
    </div>
</div>
</section>
<!-- hero end -->
<!-- article begin -->
<section id="article" class = "text-center p-5">
    <div class="container">
        <h1 class="fw-bold display-4 pb-3">article</h1>
        <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
        <?php
        $sql = "SELECT * FROM article ORDER BY tanggal DESC";
        $hasil = $conn->query($sql); 
        while($row = $hasil->fetch_assoc()){ 
        ?>
          <!-- col begin -->
  <div class="col">
    <div class="card h-100">
      <img src="img/Keluarga.JPG" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">Aku di Hari Esok</h5>
        <p class="card-text">Untuk dihari esok atau dimasa depan, saya ingin membuat bangga keluarga saya. 
            Ayah saya sudah banyak berkorban untuk saya, dengan karena itu saya akan mengusahakan untuk masa depan saya
            Keinginan untuk membawa nama baik dan kebanggaan bagi keluarga merupakan dorongan utama dalam setiap keputusan yang saya ambil. 
            Di masa depan, saya membayangkan diri saya sebagai pribadi yang berhasil menerjemahkan segala pengorbanan orang tua menjadi bentuk kontribusi nyata. 
            Kerja keras yang saya tempuh dalam dunia akademik maupun pengembangan diri saat ini adalah wujud tanggung jawab moral untuk membuktikan bahwa kepercayaan mereka tidak sia-sia. 
            'Aku di Hari Esok' adalah pembuktian atas ketangguhan diri demi orang-orang yang senantiasa mendukung perjalanan ini
        </p>
      </div>
      <div class="card-footer">
        <small class="text-body-secondary">Last updated 24 Oct</small>
      </div>
    </div>
  </div>
  
  <!-- col end -->
</div>
<?php
}
?>
</div>

</section>
<!-- article end -->
<!-- gallery begin -->
<section id="gallery" class = "text-center p-5 bg-danger-subtle">
    <div class="container">
    <h1 class="fw-bold display-4 pb-3">gallery</h1>
       <div id="carouselExample" class="carousel slide">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="img/sma 11 smg.jpg" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="img/Keluarga.JPG" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="img/akpooolll.JPG" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="img/IMG_3820.JPG" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="img/run.JPG" class="d-block w-100" alt="...">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
    </div>
    </div>
</section>
<!-- gallery end -->
<!-- schedule begin -->
<section id="schedule" class="text-center p-5 bg-light">
  <div class="container">
    <h1 class="fw-bold display-4 pb-3">Jadwal Kuliah &amp; Kegiatan Mahasiswa</h1>
    <div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center">

      <!-- Senin -->
      <div class="col">
        <div class="card h-100 shadow-sm">
          <div class="card-header bg-primary text-white fw-bold">Senin</div>
          <ul class="list-group list-group-flush">
            <li class="list-group-item">
              <div class="fw-semibold">09:30 - 12:00</div>
              <div>Logika Informatika</div>
              <small class="text-body-secondary"><i class="bi bi-geo-alt-fill"></i> Ruang H.3.1</small>
            </li>
            <li class="list-group-item">
              <div class="fw-semibold">14.10 - 15:50</div>
              <div>Basis Data</div>
              <small class="text-body-secondary"><i class="bi bi-geo-alt-fill"></i> Ruang H.5.4</small>
            </li>
          </ul>
        </div>
      </div>

      <!-- Selasa -->
      <div class="col">
        <div class="card h-100 shadow-sm">
          <div class="card-header bg-success text-white fw-bold">Selasa</div>
          <ul class="list-group list-group-flush">
            <li class="list-group-item">
              <div class="fw-semibold">07:00 - 09:30</div>
              <div>Sistem Operasi</div>
              <small class="text-body-secondary"><i class="bi bi-geo-alt-fill"></i> Ruang H.3.1</small>
            </li>
            <li class="list-group-item">
              <div class="fw-semibold">12.30 - 15:00</div>
              <div>Rekayasa Perangkat Lunak</div>
              <small class="text-body-secondary"><i class="bi bi-geo-alt-fill"></i> Ruang H.5.8</small>
            </li>
          </ul>
        </div>
      </div>

      <!-- Rabu -->
      <div class="col">
        <div class="card h-100 shadow-sm">
          <div class="card-header bg-danger text-white fw-bold">Rabu</div>
          <ul class="list-group list-group-flush">
            <li class="list-group-item">
              <div class="fw-semibold">09:30 - 12:00</div>
              <div>Kriptografi</div>
              <small class="text-body-secondary"><i class="bi bi-geo-alt-fill"></i> Ruang H.7.2</small>
            </li>
            <li class="list-group-item">
              <div class="fw-semibold">12:30 - 14:10</div>
              <div>Pemrograman Berbasis Web</div>
              <small class="text-body-secondary"><i class="bi bi-geo-alt-fill"></i> Ruang H.7.1</small>
            </li>
            <li class="list-group-item">
              <div class="fw-semibold">16.20 - 18:00</div>
              <div>Basis Data</div>
              <small class="text-body-secondary"><i class="bi bi-geo-alt-fill"></i> Ruang D.3.M</small>
            </li>
          </ul>
        </div>
      </div>

      <!-- Kamis -->
      <div class="col">
        <div class="card h-100 shadow-sm">
          <div class="card-header bg-dark text-white fw-bold">Kamis</div>
          <div class="card-body d-flex align-items-center justify-content-center">
            <p class="card-text text-body-secondary mb-0">Tidak Ada Jadwal</p>
          </div>
        </div>
      </div>

      <!-- Jumat -->
      <div class="col">
        <div class="card h-100 shadow-sm">
          <div class="card-header bg-info text-white fw-bold">Jumat</div>
          <ul class="list-group list-group-flush">
            <li class="list-group-item">
              <div class="fw-semibold">09:30 - 12:00</div>
              <div>Probabilitas</div>
              <small class="text-body-secondary"><i class="bi bi-geo-alt-fill"></i> H3.2</small>
            </li>
            <li class="list-group-item">
              <div class="fw-semibold">12:30 - 15:00</div>
              <div>Data Maining</div>
              <small class="text-body-secondary"><i class="bi bi-geo-alt-fill"></i> Ruang H.5.8</small>
            </li>
          </ul>
        </div>
      </div>

      <!-- Sabtu -->
      <div class="col">
        <div class="card h-100 shadow-sm">
          <div class="card-header bg-dark text-white fw-bold">Sabtu</div>
          <div class="card-body d-flex align-items-center justify-content-center">
            <p class="card-text text-body-secondary mb-0">Tidak Ada Jadwal</p>
          </div>
        </div>
      </div>

      <!-- Minggu -->
      <div class="col">
        <div class="card h-100 shadow-sm">
          <div class="card-header bg-dark text-white fw-bold">Minggu</div>
          <div class="card-body d-flex align-items-center justify-content-center">
            <p class="card-text text-body-secondary mb-0">Tidak Ada Jadwal</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>
<!-- schedule end -->
<!-- profile begin -->
<section id="profile" class="p-5 bg-light">
  <div class="container">
    <h1 class="fw-bold display-4 pb-3 text-center">Profil Mahasiswa</h1>
    <div class="row align-items-center justify-content-center g-4">
      <!-- foto (kiri) -->
      <div class="col-12 col-md-4 text-center">
        <img src="img/2.jpg" class="rounded-circle img-fluid shadow" width="220" height="220" style="object-fit: cover;" alt="Foto Profil"/>
      </div>
      <!-- nama + data diri (kanan) -->
      <div class="col-12 col-md-8">
        <h3 class="fw-bold text-center text-md-start mb-3">Kynan Hakim Radyalih</h3>
        <table class="table table-sm table-borderless align-middle text-start bg-transparent">
          <tbody>
            <tr>
              <th scope="row" style="width: 30%;">NIM</th>
              <td>: A11.2025.16254</td>
            </tr>
            <tr>
              <th scope="row">Program Studi</th>
              <td>: Teknik Informatika</td>
            </tr>
            <tr>
              <th scope="row">Email</th>
              <td>: 111202516254@mhs.dinus.ac.id</td>
            </tr>
            <tr>
              <th scope="row">Telepon</th>
              <td>: +62 897 9876 535</td>
            </tr>
            <tr>
              <th scope="row">Alamat</th>
              <td>: Semarang</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>
<!-- profile end -->
<!-- footer begin -->
<footer class = "text-center p-5">
<div>
    <a href="https://www.instagram.com/kynanhkm?utm_source=ig_web_button_share_sheet&srtk=ZDNlZDMzIXNw==" target="_blank" rel="noopener noreferrer">
        <i class="bi bi-instagram h2 p-2 text-dark"></i>
    </a>
    <a href="https://x.com/kentmpan?s=11" target="_blank" rel="noopener noreferrer">
        <i class="bi bi-twitter h2 p-2 text-dark"></i>
    </a>
    <a href="https://wa.me/628979876535" target="_blank" rel="noopener noreferrer">
  <i class="bi bi-whatsapp h2 p-2 text-dark"></i>
</a>
</div>
<div>
    Kynan Hakim Radyalih &copy; 2026
</div>
</footer>
<!-- footer end -->
 <!-- back to top button -->
    <button
      id="backToTop"
      class="btn btn-danger rounded-circle position-fixed bottom-0 end-0 m-3 d-none"
    >
      <i class="bi bi-arrow-up" title="Back to Top"></i>
    </button>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
    <script type="text/javascript">
function tampilWaktu() {
const waktu = new Date();


  const tanggal = waktu.getDate();
  const bulan = waktu.getMonth();
  const tahun = waktu.getFullYear();
  const jam = waktu.getHours();
  const menit = waktu.getMinutes();
  const detik = waktu.getSeconds();

  const arrBulan = ["1", "2", "3", "4","5","6","7","8","9","10","11","12"];

  const tanggal_full = tanggal + "/" + arrBulan[bulan] + "/" + tahun;
  const jam_full = jam + ":" + menit + ":" + detik;

  document.getElementById("tanggal").innerHTML = tanggal_full;
  document.getElementById("jam").innerHTML = jam_full;
  }

  setInterval(tampilWaktu, 1000);

</script>
<script type="text/javascript"> 
  const backToTop = document.getElementById("backToTop");

  			window.addEventListener("scroll", function () {
        				if (window.scrollY > 300) {
          backToTop.classList.remove("d-none");
          backToTop.classList.add("d-block");
        } else {
          backToTop.classList.remove("d-block");
          backToTop.classList.add("d-none");
        }
      });

  backToTop.addEventListener("click", function () {
    window.scrollTo({ top: 0, behavior: "smooth" });
  });
</script>
<!-- darkmode script begin -->
<script type="text/javascript">
  const toggleTema = document.getElementById("toggleTema");
  const ikonTema = document.getElementById("ikonTema");
  const htmlEl = document.documentElement;

  function terapkanTema(tema) {
    htmlEl.setAttribute("data-bs-theme", tema);
    // dark: tampilkan ikon matahari (untuk kembali ke terang), light: ikon bulan
    ikonTema.className = tema === "dark" ? "bi bi-sun-fill" : "bi bi-moon-stars-fill";
    try { localStorage.setItem("tema", tema); } catch (e) {}
  }

  // sinkronkan ikon dengan tema yang sudah dipasang di <head>
  terapkanTema(htmlEl.getAttribute("data-bs-theme") || "light");

  toggleTema.addEventListener("click", function () {
    const sekarang = htmlEl.getAttribute("data-bs-theme");
    terapkanTema(sekarang === "dark" ? "light" : "dark");
  });
</script>
<!-- darkmode script end -->
  </body>
</html>
