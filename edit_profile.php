<?php
include "config.php";

$pesan = "";

// ==== Proses simpan perubahan ke database ====
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $judul_posisi = mysqli_real_escape_string($koneksi, $_POST['judul_posisi']);
    $universitas  = mysqli_real_escape_string($koneksi, $_POST['universitas']);
    $no_telepon   = mysqli_real_escape_string($koneksi, $_POST['no_telepon']);
    $email        = mysqli_real_escape_string($koneksi, $_POST['email']);
    $instagram    = mysqli_real_escape_string($koneksi, $_POST['instagram']);
    $github       = mysqli_real_escape_string($koneksi, $_POST['github']);
    $deskripsi    = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $ipk          = mysqli_real_escape_string($koneksi, $_POST['ipk']);
    $semester     = mysqli_real_escape_string($koneksi, $_POST['semester']);

    $sql = "UPDATE profil SET
                nama_lengkap = '$nama_lengkap',
                judul_posisi = '$judul_posisi',
                universitas  = '$universitas',
                no_telepon   = '$no_telepon',
                email        = '$email',
                instagram    = '$instagram',
                github       = '$github',
                deskripsi    = '$deskripsi',
                ipk          = '$ipk',
                semester     = '$semester'
            WHERE id = 1";

    if (mysqli_query($koneksi, $sql)) {
        header("Location: index.php");
        exit();
    } else {
        $pesan = "Gagal menyimpan perubahan: " . mysqli_error($koneksi);
    }
}

// ==== Ambil data lama untuk ditampilkan di form ====
$query = mysqli_query($koneksi, "SELECT * FROM profil WHERE id = 1");
$data = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Profil CV</title>

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" rel="stylesheet">

  <style>
    body{
      font-family: 'Poppins', sans-serif;
      background: #f4f6f9;
    }
    .card{
      border-radius: 18px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.08);
      border: none;
    }
    .section-title{
      font-weight: 700;
      color: #224abe;
      margin-bottom: 20px;
    }
    .btn-primary{
      background: #4e73df;
      border: none;
      border-radius: 10px;
    }
    .btn-secondary{
      border-radius: 10px;
    }
    label{
      font-weight: 500;
    }
  </style>
</head>
<body>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-8">

      <div class="card">
        <div class="card-body p-4">
          <h3 class="section-title"><i class="fa fa-pen"></i> Edit Profil CV</h3>

          <?php if (!empty($pesan)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($pesan) ?></div>
          <?php endif; ?>

          <form method="POST" action="edit_profile.php">

            <h5 class="mt-2 mb-3" style="color:#224abe;">Informasi Dasar</h5>
            <div class="mb-3">
              <label>Nama Lengkap</label>
              <input type="text" name="nama_lengkap" class="form-control" required
                     value="<?= htmlspecialchars($data['nama_lengkap']) ?>">
            </div>
            <div class="mb-3">
              <label>Judul / Posisi</label>
              <input type="text" name="judul_posisi" class="form-control" required
                     value="<?= htmlspecialchars($data['judul_posisi']) ?>">
            </div>
            <div class="mb-3">
              <label>Universitas</label>
              <input type="text" name="universitas" class="form-control" required
                     value="<?= htmlspecialchars($data['universitas']) ?>">
            </div>

            <hr>
            <h5 class="mt-2 mb-3" style="color:#224abe;">Kontak</h5>
            <div class="mb-3">
              <label>No. Telepon</label>
              <input type="text" name="no_telepon" class="form-control" required
                     value="<?= htmlspecialchars($data['no_telepon']) ?>">
            </div>
            <div class="mb-3">
              <label>Email</label>
              <input type="email" name="email" class="form-control" required
                     value="<?= htmlspecialchars($data['email']) ?>">
            </div>
            <div class="mb-3">
              <label>Instagram (username)</label>
              <input type="text" name="instagram" class="form-control"
                     value="<?= htmlspecialchars($data['instagram']) ?>">
            </div>
            <div class="mb-3">
              <label>GitHub (username)</label>
              <input type="text" name="github" class="form-control"
                     value="<?= htmlspecialchars($data['github']) ?>">
            </div>

            <hr>
            <h5 class="mt-2 mb-3" style="color:#224abe;">Profil</h5>
            <div class="mb-3">
              <label>Deskripsi Profil</label>
              <textarea name="deskripsi" class="form-control" rows="4"><?= htmlspecialchars($data['deskripsi']) ?></textarea>
            </div>

            <hr>
            <h5 class="mt-2 mb-3" style="color:#224abe;">Akademik</h5>
            <div class="row">
              <div class="col-md-6 mb-3">
                <label>IPK</label>
                <input type="text" name="ipk" class="form-control"
                       value="<?= htmlspecialchars($data['ipk']) ?>">
              </div>
              <div class="col-md-6 mb-3">
                <label>Semester</label>
                <input type="text" name="semester" class="form-control"
                       value="<?= htmlspecialchars($data['semester']) ?>">
              </div>
            </div>

            <div class="mt-4 d-flex justify-content-between">
              <a href="index.php" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Batal</a>
              <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan Perubahan</button>
            </div>

          </form>

        </div>
      </div>

    </div>
  </div>
</div>

</body>
</html>
