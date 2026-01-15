<?php
include "koneksi.php"; 
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FIKZ YOWW - My Website</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
      html {
        scroll-behavior: smooth;
      }
      body.dark-mode {
        background-color: #121212 !important;
        color: #f1f1f1;
      }
      body.dark-mode .card {
        background-color: #1e1e1e;
        color: #f1f1f1;
      }
      body.dark-mode header,
      body.dark-mode footer {
        background-color: #0a5c31 !important;
      }
      body.dark-mode .card.bg-primary,
      body.dark-mode .card.bg-success,
      body.dark-mode .card.bg-danger,
      body.dark-mode .card.bg-warning,
      body.dark-mode .card.bg-info,
      body.dark-mode .card.bg-secondary,
      body.dark-mode .card.bg-light {
        background-color: #1e1e1e !important;
        color: #f1f1f1 !important;
      }

      body.dark-mode #identitas table {
        background-color: #121212 !important;
        color: #f1f1f1 !important;
        border-radius: 10px;
        border: 1px solid #333;
      }
      body.dark-mode #identitas th,
      body.dark-mode #identitas td {
        background-color: #121212 !important;
      }
      body.dark-mode #identitas th {
        color: #9ee6b4 !important;
      }
      body.dark-mode #identitas td {
        color: #f1f1f1 !important;
      }

      body.dark-mode .list-group-item {
      background-color: #121212 !important;
      color: #f1f1f1 !important;
      border-color: #333 !important;
    }

      .theme-btn {
        border: none;
        border-radius: 5px;
        padding: 6px 10px;
        margin-left: 5px;
        cursor: pointer;
      }
      .theme-btn i {
        font-size: 18px;
      }
      .theme-btn.dark {
        background-color: #343a40;
        color: white;
      }
      .theme-btn.light {
        background-color: #ffc107;
        color: black;
      }
      #identitas img {
        width: 180px;
        height: 180px;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid #198754;
      }
      @media (max-width: 768px) {
        #identitas img {
          margin-bottom: 15px;
        }
      }
    </style>
  </head>
  <body style="background-color: #f6fff7;">

    <header>
      <nav class="navbar navbar-expand-md navbar-dark bg-success bg-gradient py-3">
        <div class="container">
          <a class="navbar-brand fw-bold" href="#">FIKZ YOWW 😎</a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
              <li class="nav-item"><a class="nav-link text-white" href="#identitas">Identitas</a></li>
              <li class="nav-item"><a class="nav-link text-white" href="#galeri">Galeri</a></li>
              <li class="nav-item"><a class="nav-link text-white" href="#biografi">Biografi</a></li>
              <li class="nav-item"><a class="nav-link text-white" href="#jadwal">Jadwal</a></li>
              <li class="nav-item"><a class="nav-link" href="login.php" target="_blank">Login</a></li>
              <li class="nav-item"><a class="nav-link text-white" href="#article">article</a></li>
            </ul>
            <div class="d-flex ms-2">
              <button id="darkBtn" class="theme-btn dark" title="Mode Gelap">
                <i class="bi bi-moon-fill"></i>
              </button>
              <button id="lightBtn" class="theme-btn light ms-1" title="Mode Terang">
                <i class="bi bi-brightness-high-fill"></i>
              </button>
            </div>
          </div>
        </div>
      </nav>
    </header>

    <section id="identitas" class="container my-5">
      <div class="card shadow-sm border-0 p-4">
        <h2 class="text-success fw-bold mb-4 text-center">Profil Mahasiswa</h2>
        <div class="row align-items-center">
          <div class="col-md-3 text-center mb-3">
            <img src="foto.jpg" class="img-fluid rounded-circle shadow" alt="Foto Profil">
          </div>
          <div class="col-md-9">
            <h4 class="text-center fw-semibold mb-3">Muhammad Taufik Kurniadi</h4>
            <table class="table table-borderless">
              <tr>
                <th width="30%">NIM</th>
                <td>: A11.2024.15801</td>
              </tr>
              <tr>
                <th>Program Studi</th>
                <td>: Teknik Informatika</td>
              </tr>
              <tr>
                <th>Email</th>
                <td>: 111202415801@mhs.dinus.ac.id</td>
              </tr>
              <tr>
                <th>Telepon</th>
                <td>: 0821-9990-8438</td>
              </tr>
              <tr>
                <th>Alamat</th>
                <td>: Jatingaleh Trangkil, RT03/RW02, Ngesrep Banyumanik, Semarang</td>
              </tr>
            </table>
          </div>
        </div>
      </div>
    </section>

    <section class="container my-5">
      <h2 class="text-center text-success mb-4">Hobi</h2>
      <ul class="list-group list-group-flush">
        <li class="list-group-item">🏋️‍♂️ Gym</li>
        <li class="list-group-item">🚴‍♂️ Bersepeda</li>
        <li class="list-group-item">🏔️ Mendaki Gunung</li>
        <li class="list-group-item">🎮 Bermain Game</li>
      </ul>
    </section>

    <section id="galeri" class="container my-5">
      <h2 class="text-center text-success mb-4">Galeri</h2>
      <div class="row g-4">
        <div class="col-sm-6 col-md-3">
          <div class="card shadow-sm">
            <img src="Galeri1.jpg" class="card-img-top" alt="Foto 1">
            <div class="card-body text-center">
              <p class="card-text">Gunung Prau (2025)🏔️</p>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-md-3">
          <div class="card shadow-sm">
            <img src="Galeri2.jpg" class="card-img-top" alt="Foto 2">
            <div class="card-body text-center">
              <p class="card-text">Gym (2025)💪</p>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-md-3">
          <div class="card shadow-sm">
            <img src="Galeri3.jpg" class="card-img-top" alt="Foto 3">
            <div class="card-body text-center">
              <p class="card-text">Pantai Mbuluk Jogja (2023)🌊☀️</p>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-md-3">
          <div class="card shadow-sm">
            <img src="Galeri4.jpg" class="card-img-top" alt="Foto 4">
            <div class="card-body text-center">
              <p class="card-text">Gunung Ngelanggeran (2024)🏔️</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="biografi" class="container my-5">
      <h2 class="text-center text-success mb-4">Biografi</h2>
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <p>
            Haloww kenalin aku Taufik, biasa dipanggil Pik, Fik, Bopik, dan banyak lagi.
            Aku lahir di Papua dan tinggal di sana sampai umur 14 tahun (kelas 3 SMP).
            Tahun 2020 aku pindah ke Yogyakarta karena ayah pensiun dan ingin hidup damai di kampung.
            Awalnya susah beradaptasi karena perbedaan budaya dan pandemi COVID-19,
            tapi setelah dua tahun akhirnya bisa menyesuaikan diri, dan sekarang saya sudah Kuliah semester
            3 Jurusan Teknik informatika di Universitas Dian Nuswantoro Semarang. Sekian terima kasih! 
          </p>
        </div>
      </div>
    </section>

    <section id="jadwal" class="container my-5">
      <h2 class="text-center text-success mb-4">Jadwal Perkuliahan</h2>
      <div class="row g-3">
        <div class="col-md-4">
          <div class="card text-white bg-primary h-100">
            <div class="card-body">
              <h5 class="card-title text-center">Senin</h5>
              <p class="card-text">
                <strong>09:30 - 12:00</strong><br>Rekayasa Perangkat Lunak<br>Ruang H.5.7<br><br>
                <strong>12:30 - 15:00</strong><br>Probabilitas dan Statistik<br>Ruang H.5.4
              </p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card text-white bg-success h-100">
            <div class="card-body">
              <h5 class="card-title text-center">Selasa</h5>
              <p class="card-text">
                <strong>08:40 - 10:20</strong><br>Technopreneurship<br>Ruang H.5.8<br><br>
                <strong>12:30 - 14:10</strong><br>Basis Data<br>Ruang H.5.9<br><br>
                <strong>14:10 - 15:00</strong><br>Kewarganegaraan<br>Online
              </p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card text-white bg-danger h-100">
            <div class="card-body">
              <h5 class="card-title text-center">Rabu</h5>
              <p class="card-text">
                <strong>07:00 - 8:40</strong><br>Basis Data<br>Ruang D.2.K<br><br>
                <strong>09:30 - 12:00</strong><br>Sistem Operasi<br>Ruang H.3.11<br><br>
                <strong>12:30 - 15:00</strong><br>Basis Data<br>Ruang H.5.12
              </p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card text-white bg-warning h-100">
            <div class="card-body">
              <h5 class="card-title text-center">Kamis</h5>
              <p class="card-text">
                <strong>08:40 - 10:20</strong><br>Pemrograman Berbasis Web<br>Ruang D.2.J<br><br>
              </p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card text-white bg-info h-100">
            <div class="card-body">
              <h5 class="card-title text-center">Jumat</h5>
              <p class="card-text text-center">Tidak Ada Jadwal</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card text-white bg-secondary h-100">
            <div class="card-body">
              <h5 class="card-title text-center">Sabtu</h5>
              <p class="card-text text-center">Tidak Ada Jadwal</p>
            </div>
          </div>
        </div>
        <div class="col-md-12">
          <div class="card text-white bg-success h-100">
            <div class="card-body">
              <h5 class="card-title text-center">Minggu</h5>
              <p class="card-text text-center">Tidak Ada Jadwal</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- article begin -->
<section id="article" class="text-center p-5">
  <div class="container">
    <h1 class="fw-bold display-4 pb-3">article</h1>
    <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
      <?php
      $sql = "SELECT * FROM article ORDER BY tanggal DESC";
      $hasil = $conn->query($sql); 

      while($row = $hasil->fetch_assoc()){
      ?>
        <div class="col">
          <div class="card h-100">
            <img src="img/<?= $row["gambar"]?>" class="card-img-top" alt="..." />
            <div class="card-body">
              <h5 class="card-title"><?= $row["judul"]?></h5>
              <p class="card-text">
                <?= $row["isi"]?>
              </p>
            </div>
            <div class="card-footer">
              <small class="text-body-secondary">
                <?= $row["tanggal"]?>
              </small>
            </div>
          </div>
        </div>
        <?php
      }
      ?> 
    </div>
  </div>
</section>
<!-- article end -->

<!-- galeri begin -->
 <section id="gallery" class="text-center p-5">
  <div class="container">
    <h1 class="fw-bold display-4 pb-3">Gallery</h1>
    <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
      <?php
      $sql = "SELECT * FROM gallery ORDER BY tanggal DESC";
      $hasil = $conn->query($sql); 

      while($row = $hasil->fetch_assoc()){
      ?>
        <div class="col">
          <div class="card h-100">
            <img src="glr/<?= $row["Gambar"]?>" class="card-glr-top" alt="..." />
            <div class="card-body">
              <h5 class="card-title"><?= $row["Keterangan"]?></h5>

            </div>
            <div class="card-footer">
              <small class="text-body-secondary">
                <?= $row["tanggal"]?>
              </small>
            </div>
          </div>
        </div>
        <?php
      }
      ?> 
    </div>
  </div>
</section>

    <footer id="kontak" class="bg-success text-white text-center py-3 mt-5">
      <p class="mb-0">&copy; 2025 FIKZ | Belajar HTML5 & Bootstrap</p>
    </footer>

    <script>
      const darkBtn = document.getElementById('darkBtn');
      const lightBtn = document.getElementById('lightBtn');
      const body = document.body;
      darkBtn.addEventListener('click', () => {
        body.classList.add('dark-mode');
      });
      lightBtn.addEventListener('click', () => {
        body.classList.remove('dark-mode');
      });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
