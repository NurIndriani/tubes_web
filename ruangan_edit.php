<?php
require_once "../includes/auth.php";
require_admin();
require_once "../includes/config.php";
require_once "../includes/functions.php";

$id = $_GET['id'];

$ruang = $conn->query("SELECT * FROM ruangan WHERE id_ruangan = $id")->fetch_assoc();

if (!$ruang) {
    set_error("Ruangan tidak ditemukan!");
    redirect("ruangan.php");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = e($_POST['nama_ruangan']);
    $ket = e($_POST['keterangan']);
    $kapasitas = (int) $_POST['kapasitas'];

    $foto = $ruang['foto'];
    $error = "";

    if (!empty($_FILES['foto']['name'])) {
        $fotoBaru = upload_image($_FILES['foto'], "ruangan", $error);

        if (!$error) {
            if ($foto) unlink("../uploads/ruangan/" . $foto);
            $foto = $fotoBaru;
        }
    }

    if (!$error) {
        $stmt = $conn->prepare("UPDATE ruangan SET nama_ruangan=?, keterangan=?, kapasitas=?, foto=? 
                                WHERE id_ruangan=?");
        $stmt->bind_param("ssisi", $nama, $ket, $kapasitas, $foto, $id);
        $stmt->execute();

        set_success("Ruangan berhasil diperbarui!");
        redirect("ruangan.php");

    } else set_error($error);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Ruangan</title>
    <style>
        body { font-family: Arial; margin:0; background:#f4f7ff; }
        .container { margin-left:230px; padding:25px; }
        .card {
            background:white; padding:20px; width:450px;
            border-radius:10px; box-shadow:0 3px 10px rgba(0,0,0,0.1);
        }
        input, textarea {
            width:100%; padding:10px; margin-bottom:15px;
            border:1px solid #ccc; border-radius:5px;
        }
        .btn { padding:10px 15px; background:#2196F3; color:white; border:none; border-radius:5px; }
        img { width:150px; margin-bottom:10px; border-radius:8px; }
    </style>
</head>
<body>

<?php require "sidebar.php"; ?>
<div class="container">

    <h2>Edit Ruangan</h2>

    <div class="card">
        <form method="POST" enctype="multipart/form-data">

            <label>Nama Ruangan</label>
            <input type="text" name="nama_ruangan" value="<?= $ruang['nama_ruangan'] ?>" required>

            <label>Keterangan</label>
            <textarea name="keterangan" required><?= $ruang['keterangan'] ?></textarea>

            <label>Kapasitas (Orang)</label>
            <input type="number" name="kapasitas" value="<?= $ruang['kapasitas'] ?>" required>

            <label>Foto Lama</label><br>
            <?php if ($ruang['foto']): ?>
                <img src="../uploads/ruangan/<?= $ruang['foto'] ?>">
            <?php endif; ?>
            <br><br>

            <label>Ganti Foto</label>
            <input type="file" name="foto">

            <button class="btn">Perbarui</button>
        </form>
    </div>

</div>

</body>
</html>
