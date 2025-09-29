<?php
include 'header.php';

$conn = new mysqli("localhost", "root", "", "db_absensisimple");
if ($conn->connect_error) { die("Koneksi gagal: " . $conn->connect_error); }
date_default_timezone_set("Asia/Jakarta");

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) { header("Location: dashboard_karyawan.php"); exit; }

$res = $conn->query("SELECT id_karyawan, nama, jabatan, nrk FROM karyawan WHERE id_karyawan=$id");
$karyawan = ($res && $res->num_rows) ? $res->fetch_assoc() : null;
if (!$karyawan) { echo "<p>Karyawan tidak ditemukan. <a href='dashboard_karyawan.php'>Kembali</a></p>"; include 'footer.php'; exit; }

$msg = isset($_GET['msg']) ? trim($_GET['msg']) : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal = date("Y-m-d"); $jam = date("H:i:s");
    if (isset($_POST['absen_masuk'])) {
        $cek = $conn->query("SELECT id_absensi FROM absensi WHERE id_karyawan=$id AND tanggal='$tanggal'");
        if ($cek->num_rows==0) {
            $stmt=$conn->prepare("INSERT INTO absensi (id_karyawan,tanggal,jam_masuk) VALUES(?,?,?)");
            $stmt->bind_param("iss",$id,$tanggal,$jam); $stmt->execute(); $stmt->close();
            $msg="Absen masuk tercatat $jam";
        } else { $msg="Sudah absen masuk"; }
    }
    if (isset($_POST['absen_pulang'])) {
        $cek=$conn->query("SELECT id_absensi,jam_pulang FROM absensi WHERE id_karyawan=$id AND tanggal='$tanggal'");
        if ($cek->num_rows) {
            $row=$cek->fetch_assoc();
            if (empty($row['jam_pulang'])) {
                $id_abs=$row['id_absensi'];
                $stmt=$conn->prepare("UPDATE absensi SET jam_pulang=? WHERE id_absensi=?");
                $stmt->bind_param("si",$jam,$id_abs); $stmt->execute(); $stmt->close();
                $msg="Absen pulang tercatat $jam";
            } else { $msg="Sudah absen pulang"; }
        } else {
            $stmt=$conn->prepare("INSERT INTO absensi (id_karyawan,tanggal,jam_pulang) VALUES(?,?,?)");
            $stmt->bind_param("iss",$id,$tanggal,$jam); $stmt->execute(); $stmt->close();
            $msg="Absen pulang tercatat $jam (tanpa masuk)";
        }
    }
    header("Location: absen.php?id=$id&msg=".urlencode($msg)); exit;
}

$today=date("Y-m-d");
$todayRec=$conn->query("SELECT jam_masuk,jam_pulang FROM absensi WHERE id_karyawan=$id AND tanggal='$today'")->fetch_assoc();
$hist=$conn->query("SELECT tanggal,jam_masuk,jam_pulang FROM absensi WHERE id_karyawan=$id ORDER BY tanggal DESC LIMIT 10");
?>

<?php if ($msg): ?><div class="alert alert-success"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>

<div class="card card-user p-3 mb-3">
  <h4><?php echo htmlspecialchars($karyawan['nama']); ?></h4>
  <div class="text-muted"><?php echo htmlspecialchars($karyawan['jabatan']); ?> | NRK: <?php echo htmlspecialchars($karyawan['nrk']); ?></div>
  <a href="dashboard_karyawan.php" class="btn btn-outline-secondary btn-sm mt-2">Kembali</a>
  <hr>
  <form method="post" class="d-flex gap-2 justify-content-center">
    <button type="submit" name="absen_masuk" class="btn btn-primary btn-absen" <?php if($todayRec && !empty($todayRec['jam_masuk'])) echo 'disabled'; ?>>Absen Masuk</button>
    <button type="submit" name="absen_pulang" class="btn btn-dark btn-absen" <?php if($todayRec && !empty($todayRec['jam_pulang'])) echo 'disabled'; ?>>Absen Pulang</button>
  </form>
</div>

<div class="card p-3">
  <h6>Riwayat Absensi</h6>
  <table class="table table-bordered text-center">
    <thead style="background:var(--green);color:#fff">
      <tr><th>Tanggal</th><th>Jam Masuk</th><th>Jam Pulang</th></tr>
    </thead>
    <tbody>
      <?php if ($hist && $hist->num_rows): while($r=$hist->fetch_assoc()): ?>
      <tr>
        <td><?php echo htmlspecialchars($r['tanggal']); ?></td>
        <td><?php echo $r['jam_masuk'] ?: '-'; ?></td>
        <td><?php echo $r['jam_pulang'] ?: '-'; ?></td>
      </tr>
      <?php endwhile; else: ?>
      <tr><td colspan="3">Belum ada data</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php include 'footer.php'; ?>
