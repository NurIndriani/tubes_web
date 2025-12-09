<?php
session_start();
require_once "includes/config.php";
require_once "includes/functions.php";

// Jika user sudah login
if (isset($_SESSION['login'])) {
    redirect($_SESSION['role'] == 'admin' ? "admin/dashboard.php" : "user/dashboard.php");
}

// Jika form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = e($_POST['nama']);
    $email = e($_POST['email']);
    $username = e($_POST['username']);
    $password = $_POST['password'];

    // Hapus role dari form (kalau user manipulasi)
    if (isset($_POST['role'])) unset($_POST['role']);

    // Paksa role mahasiswa (AMAN)
    $role = "mahasiswa";

    // Validasi input
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        set_error("Format email tidak valid!");
    } elseif (strlen($password) < 4) {
        set_error("Password minimal 4 karakter!");
    } else {

        // Cek email ATAU username sudah dipakai
        $cek = $conn->prepare("SELECT id_user FROM users WHERE email=? OR username=? LIMIT 1");
        $cek->bind_param("ss", $email, $username);
        $cek->execute();
        $hasil = $cek->get_result();

        if ($hasil->num_rows > 0) {
            set_error("Email atau username sudah terdaftar!");
        } else {

            // Hash password
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            // Simpan ke database
            $stmt = $conn->prepare("
                INSERT INTO users (nama, email, username, password, role)
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->bind_param("sssss", $nama, $email, $username, $password_hash, $role);

            // Debug Mode
            if ($stmt->execute()) {
                set_success("Akun berhasil dibuat! Silakan login.");
                redirect("login.php");
            } else {
                set_error("Gagal mendaftar. Error: " . $stmt->error);
            }
        }
    }
}

require_once "includes/header.php";
require_once "includes/navbar.php";
?>

<div class="container">
    <h2>Daftar Akun</h2>

    <div class="card">
        <form action="" method="POST">

            <label>Nama Lengkap</label>
            <input type="text" name="nama" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Username</label>
            <input type="text" name="username" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <!-- Role tersembunyi (wajib mahasiswa) -->
            <input type="hidden" name="role" value="mahasiswa">

            <button type="submit" class="btn btn-success">Daftar</button>

            <p>Sudah punya akun?
                <a href="login.php">Login di sini</a>
            </p>

        </form>
    </div>
</div>

<?php require_once "includes/footer.php"; ?>
