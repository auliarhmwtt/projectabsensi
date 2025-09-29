<?php
$conn = new mysqli("localhost", "root", "", "db_absensisimple");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Tambah karyawan
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $jabatan = $_POST['jabatan'];
    $nrk = $_POST['nrk'];
    $conn->query("INSERT INTO karyawan (nama, jabatan, nrk) VALUES ('$nama', '$jabatan', '$nrk')");
    header("Location: dashboard_admin.php");
    exit;
}

// Edit karyawan
if (isset($_POST['update'])) {
    $id = $_POST['id_karyawan'];
    $nama = $_POST['nama'];
    $jabatan = $_POST['jabatan'];
    $nrk = $_POST['nrk'];
    $conn->query("UPDATE karyawan SET nama='$nama', jabatan='$jabatan', nrk='$nrk' WHERE id_karyawan=$id");
    header("Location: dashboard_admin.php");
    exit;
}

// Hapus karyawan
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $conn->query("DELETE FROM karyawan WHERE id_karyawan=$id");
    header("Location: dashboard_admin.php");
    exit;
}

// Ambil data
$result = $conn->query("SELECT * FROM karyawan ORDER BY id_karyawan ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Admin - Data Karyawan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f8f9fa;
    }
    .container {
      margin-top: 40px;
    }
    .card {
      padding: 20px;
      border-radius: 15px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.2);
    }
    table {
      margin-top: 20px;
    }
  </style>
</head>
<body>
<div class="container">
  <h2 class="text-center mb-4">Manajemen Data Karyawan</h2>

  <!-- Form tambah karyawan -->
  <div class="card mb-4">
    <h5>Tambah Karyawan</h5>
    <form method="post">
      <div class="row">
        <div class="col-md-4 mb-2">
          <input type="text" name="nama" class="form-control" placeholder="Nama" required>
        </div>
        <div class="col-md-4 mb-2">
          <input type="text" name="jabatan" class="form-control" placeholder="Jabatan" required>
        </div>
        <div class="col-md-3 mb-2">
          <input type="text" name="nrk" class="form-control" placeholder="NRK" required>
        </div>
        <div class="col-md-1 mb-2">
          <button type="submit" name="tambah" class="btn btn-primary w-100">Tambah</button>
        </div>
      </div>
    </form>
  </div>

  <!-- Tabel data karyawan -->
  <div class="card">
    <h5>Daftar Karyawan</h5>
    <table class="table table-striped text-center">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Nama</th>
          <th>Jabatan</th>
          <th>NRK</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['id_karyawan']; ?></td>
          <td><?= $row['nama']; ?></td>
          <td><?= $row['jabatan']; ?></td>
          <td><?= $row['nrk']; ?></td>
          <td>
            <!-- Tombol Edit: isi data di modal -->
            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id_karyawan']; ?>">Edit</button>
            <a href="?hapus=<?= $row['id_karyawan']; ?>" onclick="return confirm('Yakin mau hapus?')" class="btn btn-danger btn-sm">Hapus</a>
          </td>
        </tr>

        <!-- Modal Edit -->
        <div class="modal fade" id="editModal<?= $row['id_karyawan']; ?>" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">
              <form method="post">
                <div class="modal-header">
                  <h5 class="modal-title">Edit Karyawan</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                  <input type="hidden" name="id_karyawan" value="<?= $row['id_karyawan']; ?>">
                  <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control" value="<?= $row['nama']; ?>" required>
                  </div>
                  <div class="mb-3">
                    <label>Jabatan</label>
                    <input type="text" name="jabatan" class="form-control" value="<?= $row['jabatan']; ?>" required>
                  </div>
                  <div class="mb-3">
                    <label>NRK</label>
                    <input type="text" name="nrk" class="form-control" value="<?= $row['nrk']; ?>" required>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="submit" name="update" class="btn btn-success">Simpan Perubahan</button>
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
              </form>
            </div>
          </div>
        </div>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
