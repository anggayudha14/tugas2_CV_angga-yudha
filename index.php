<?php
include "config.php";

$query = mysqli_query($koneksi, "SELECT * FROM profil WHERE id = 1");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data profil belum tersedia di database.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CV <?= htmlspecialchars($data['nama_lengkap']) ?></title>

  <!-- AdminLTE -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" rel="stylesheet">

  <style>
    body{
      font-family: 'Poppins', sans-serif;
      background: #f4f6f9;
    }
    .profile-card{
      background: linear-gradient(135deg,#4e73df,#224abe);
      color: white;
      border-radius: 20px;
      padding: 30px;
      text-align: center;
      box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    }
    .profile-card img{
      width: 160px;
      height: 160px;
      border-radius: 50%;
      border: 5px solid white;
      object-fit: cover;
      margin-bottom: 15px;
    }
    .section-title{
      font-weight: 700;
      color: #224abe;
      margin-bottom: 15px;
    }
    .card{
      border-radius: 18px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.08);
      border: none;
    }
    .skill-box{
      background: #e9ecef;
      padding: 10px 15px;
      border-radius: 10px;
      margin-bottom: 10px;
      font-weight: 500;
    }
    .social a{
      color: white;
      font-size: 22px;
      margin: 0 10px;
      transition: 0.3s;
    }
    .social a:hover{
      color: #ffd43b;
    }
    .timeline-item{
      margin-bottom: 20px;
    }
    .timeline-item h5{
      margin: 0;
      font-weight: 600;
    }
    .timeline-item small{
      color: gray;
    }
    .btn-edit{
      position: fixed;
      bottom: 25px;
      right: 25px;
      z-index: 999;
      border-radius: 50px;
      padding: 12px 22px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.25);
    }
  </style>
</head>

<body>

<div class="container py-5">
  <div class="row">

    <!-- LEFT -->
    <div class="col-md-4">

      <div class="profile-card">
        <img src="<?= htmlspecialchars($data['foto']) ?>" alt="Profile">

        <h2><?= htmlspecialchars($data['nama_lengkap']) ?></h2>
        <p><?= htmlspecialchars($data['judul_posisi']) ?></p>

        <div class="social mt-3">
          <?php if (!empty($data['instagram'])): ?>
            <a href="https://instagram.com/<?= htmlspecialchars($data['instagram']) ?>" target="_blank"><i class="fab fa-instagram"></i></a>
          <?php endif; ?>
          <?php if (!empty($data['github'])): ?>
            <a href="https://github.com/<?= htmlspecialchars($data['github']) ?>" target="_blank"><i class="fab fa-github"></i></a>
          <?php endif; ?>
          <a href="#"><i class="fab fa-linkedin"></i></a>
        </div>
      </div>

      <div class="card mt-4">
        <div class="card-body">
          <h4 class="section-title">
            <i class="fa fa-address-card"></i> Kontak
          </h4>

          <p><i class="fa fa-envelope"></i> <?= htmlspecialchars($data['email']) ?></p>
          <p><i class="fa fa-phone"></i> <?= htmlspecialchars($data['no_telepon']) ?></p>
          <p><i class="fa fa-graduation-cap"></i> IPK: <?= htmlspecialchars($data['ipk']) ?> | Semester: <?= htmlspecialchars($data['semester']) ?></p>
        </div>
      </div>

      <div class="card mt-4">
        <div class="card-body">
          <h4 class="section-title">
            <i class="fa fa-code"></i> Skill
          </h4>

          <div class="skill-box">HTML & CSS</div>
          <div class="skill-box">Bootstrap</div>
          <div class="skill-box">Python</div>
          <div class="skill-box">Flask</div>
          <div class="skill-box">Machine Learning</div>
          <div class="skill-box">TensorFlow</div>
        </div>
      </div>

    </div>

    <!-- RIGHT -->
    <div class="col-md-8">

      <div class="card">
        <div class="card-body">
          <h3 class="section-title">
            <i class="fa fa-user"></i> Tentang Saya
          </h3>
          <p><?= nl2br(htmlspecialchars($data['deskripsi'])) ?></p>
        </div>
      </div>

      <div class="card mt-4">
        <div class="card-body">
          <h3 class="section-title">
            <i class="fa fa-graduation-cap"></i> Pendidikan
          </h3>

          <div class="timeline-item">
            <h5><?= htmlspecialchars($data['universitas']) ?></h5>
            <small>Teknik Informatika | Semester <?= htmlspecialchars($data['semester']) ?></small>
          </div>

          <div class="timeline-item">
            <h5>SMK/SMA</h5>
            <small>Jurusan IPS</small>
          </div>
        </div>
      </div>

      <div class="card mt-4">
        <div class="card-body">
          <h3 class="section-title">
            <i class="fa fa-briefcase"></i> Pengalaman Project
          </h3>

          <div class="timeline-item">
            <h5>Analisis Sentimen TikTok</h5>
            <small>Flask + RNN LSTM</small>
            <p>Membuat aplikasi analisis sentimen komentar TikTok berbasis web.</p>
          </div>

          <div class="timeline-item">
            <h5>Prediksi Harga Saham</h5>
            <small>ANN + Flask</small>
            <p>Membangun sistem prediksi harga saham menggunakan Artificial Neural Network.</p>
          </div>

          <div class="timeline-item">
            <h5>K-Means Clustering</h5>
            <small>Machine Learning</small>
            <p>Mengelompokkan data siswa berdasarkan media sosial dan kesehatan mental.</p>
          </div>
        </div>
      </div>

    </div>

  </div>
</div>

<a href="edit_profile.php" class="btn btn-warning btn-edit">
  <i class="fa fa-pen"></i> Edit Profil
</a>

</body>
</html>
