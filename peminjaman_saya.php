<?php
require_once "../includes/auth.php";
require_user();
require_once "../includes/config.php";
require_once "../includes/functions.php";
require_once "../includes/header.php";
require_once "../includes/navbar.php";

$id_user = $_SESSION['id_user'];
$sql = "SELECT p.*, a.nama_alat, r.nama_ruangan
        FROM peminjaman p
        LEFT JOIN alat a ON p.id_alat = a.id_alat
        LEFT JOIN ruangan r ON p.id_ruangan = r.id_ruangan
        WHERE p.id_user = ? ORDER BY p.id_peminjaman DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$res = $stmt->get_result();
?>

<div class="container">
    <h2>Peminjaman Saya</h2>
    <div class="card">
        <table>
            <tr><th>No</th><th>Jenis</th><th>Nama</th><th>Tanggal</th><th>Jam</th><th>Status</th></tr>
            <?php $no=1; while($row = $res->fetch_assoc()): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $row['id_alat'] ? 'Alat':'Ruangan' ?></td>
                <td><?= $row['id_alat'] ? e($row['nama_alat']): e($row['nama_ruangan']) ?></td>
                <td><?= e($row['tanggal_pinjam']) ?> <?= $row['tanggal_kembali']? '→ '.e($row['tanggal_kembali']): '' ?></td>
                <td>
                    <?= $row['jam_mulai'] ? e($row['jam_mulai']).' - '.e($row['jam_selesai']) : '-' ?>
                </td>
                <td><?= ucfirst($row['status']) ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>

<?php require_once "../includes/footer.php"; ?>
