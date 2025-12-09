<?php
require_once "../includes/auth.php";
require_admin();
require_once "../includes/config.php";

$id = $_GET['id'];

// ambil data untuk hapus foto
$ruangan = $conn->query("SELECT foto FROM ruangan WHERE id_ruangan=$id")->fetch_assoc();

if ($ruangan['foto'] && file_exists("../uploads/ruangan/" . $ruangan['foto'])) {
    unlink("../uploads/ruangan/" . $ruangan['foto']);
}

$conn->query("DELETE FROM ruangan WHERE id_ruangan = $id");

set_success("Data ruangan berhasil dihapus!");
redirect("ruangan.php");
