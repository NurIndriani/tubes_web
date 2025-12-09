<?php
require_once "../includes/auth.php";
require_user();
require_once "../includes/config.php";
require_once "../includes/functions.php";
require_once "../includes/header.php";
require_once "../includes/navbar.php";

// statistik user
$id_user = $_SESSION['id_user'];

$q1 = $conn->prepare("SELECT COUNT(*) AS jml FROM peminjaman WHERE id_user = ?");
$q1->bind_param("i", $id_user);
$q1->execute();
$total_peminjaman = $q1->get_result()->fetch_assoc()['jml'];

// optional: hitung peminjaman aktif / pending
$q2 = $conn->prepare("SELECT COUNT(*) AS jml FROM peminjaman WHERE id_user = ? AND status = 'pending'");
$q2->bind_param("i", $id_user);
$q2->execute();
$pending = $q2->get_result()->fetch_assoc()['jml'];
?>

<div class="container">
    <h2>Dashboard Mahasiswa</h2>

    <div class="card">
        <h3>Halo, <?= e($_SESSION['nama']); ?>!</h3>
        <p>Ringkasan akun kamu:</p>

        <div style="display:flex;gap:20px;margin-top:12px;">
            <div class="card-stat" style="padding:18px;">
                <div class="card-stat-number"><?= $total_peminjaman ?></div>
                <div class="card-stat-label">Total Peminjaman</div>
            </div>

            <div class="card-stat" style="padding:18px;">
                <div class="card-stat-number"><?= $pending ?></div>
                <div class="card-stat-label">Menunggu Persetujuan</div>
            </div>
        </div>

        <div style="margin-top:18px;">
            <a href="peminjaman_tambah.php" class="btn">Ajukan Peminjaman</a>
            <a href="peminjaman_saya.php" class="btn" style="background:#7b61ff;">Riwayat Peminjaman</a>
        </div>
    </div>
</div>

<?php require_once "../includes/footer.php"; ?>
