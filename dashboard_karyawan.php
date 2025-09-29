<?php
include 'header.php';

$conn = new mysqli("localhost", "root", "", "db_absensisimple");
if ($conn->connect_error) { die("Koneksi gagal: " . $conn->connect_error); }

// ambil data karyawan
$result = $conn->query("SELECT * FROM karyawan ORDER BY nama ASC");
?>

<style>
  .card-karyawan {
    border-radius: 12px;
    transition: transform 0.3s, box-shadow 0.3s;
    cursor: pointer;
  }
  .card-karyawan:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 8px 18px rgba(0,0,0,0.25);
  }
  .card-karyawan .card-body {
    text-align: center;
  }
  .card-karyawan h5 {
    margin-bottom: 5px;
    font-weight: 600;
    color: #08315cff;
  }
  .card-karyawan p {
    margin-bottom: 8px;
    color: #555;
    font-size: 0.9rem;
  }
</style>

<div class="container mt-4">
  <h2 class="text-center mb-4 fw-bold" style="color:#08315cff;">Daftar Karyawan</h2>
  <div class="row g-4">
    <?php while($row = $result->fetch_assoc()): ?>
    <div class="col-md-4 col-sm-6">
      <a href="absen.php?id=<?php echo $row['id_karyawan']; ?>" style="text-decoration:none; color:inherit;">
        <div class="card card-karyawan h-100">
          <div class="card-body">
            <h5><?php echo htmlspecialchars($row['nama']); ?></h5>
            <p><?php echo htmlspecialchars($row['jabatan']); ?></p>
            <span class="badge bg-dark">NRK: <?php echo htmlspecialchars($row['nrk']); ?></span>
          </div>
        </div>
      </a>
    </div>
    <?php endwhile; ?>
  </div>
</div>

<?php include 'footer.php'; ?>
