<?php
require_once "../includes/auth.php";
require_admin();
require_once "../includes/config.php";
require_once "../includes/header.php";   // <head> + css
require_once "../includes/navbar.php";   // sidebar kiri

// ================================
// QUERY PEMINJAMAN
// ================================
$q = $conn->query("
    SELECT 
        p.*, 
        u.nama AS nama_peminjam,
        a.nama_alat,
        r.nama_ruangan
    FROM peminjaman p
    JOIN users u ON u.id_user = p.id_user
    LEFT JOIN alat a ON a.id_alat = p.id_alat
    LEFT JOIN ruangan r ON r.id_ruangan = p.id_ruangan
    ORDER BY p.id_peminjaman DESC
");
?>

<!-- =========================================
     WRAPPER KONTEN (HARUS SETELAH NAVBAR)
========================================= -->
<div class="content">

    <h2>Data Peminjaman</h2>

    <div class="table-card">

        <table class="modern-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Peminjam</th>
                    <th>Alat / Ruangan</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <?php $no = 1; while ($row = $q->fetch_assoc()): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['nama_peminjam']); ?></td>

                    <td>
                        <?php 
                            if ($row['nama_alat']) echo "🛠️ " . $row['nama_alat'];
                            else if ($row['nama_ruangan']) echo "🏢 " . $row['nama_ruangan'];
                            else echo "-";
                        ?>
                    </td>

                    <td>
                        <?= $row['tanggal_pinjam']; ?> →
                        <?= $row['tanggal_kembali']; ?>
                    </td>

                    <td>
                        <?php if ($row['status'] == 'pending'): ?>
                            <span class="badge badge-warning">PENDING</span>
                        <?php elseif ($row['status'] == 'disetujui'): ?>
                            <span class="badge badge-success">DISETUJUI</span>
                        <?php else: ?>
                            <span class="badge badge-danger">DITOLAK</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

    </div>
</div>

<!-- =========================================
     CSS (PASTI TIDAK BENTROK)
========================================= -->
<style>
/* POSISI KONTEN SEBELAH KANAN SIDEBAR */
.content {
    margin-left: 240px;      /* JARAK DARI SIDEBAR */
    padding: 25px;
}

/* CARD */
.table-card {
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

/* TABEL */
.modern-table {
    width: 100%;
    border-collapse: collapse;
}

.modern-table thead {
    background: #0f1a34;
    color: white;
}

.modern-table th, .modern-table td {
    padding: 14px;
    border-bottom: 1px solid #ddd;
}

.modern-table tr:hover {
    background: #f5f8ff;
}

/* BADGES */
.badge {
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: bold;
}
.badge-warning { background: #ffc107; color:#000; }
.badge-success { background: #28a745; color:white; }
.badge-danger { background: #e63946; color:white; }
</style>

<?php require_once "../includes/footer.php"; ?>
