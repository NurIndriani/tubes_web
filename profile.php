<?php
require_once "../includes/auth.php";
require_user();
require_once "../includes/config.php";
require_once "../includes/functions.php";
require_once "../includes/header.php";
require_once "../includes/navbar.php";

$id_user = $_SESSION['id_user'];

// ambil data
$stmt = $conn->prepare("SELECT nama, email FROM users WHERE id_user = ? LIMIT 1");
$stmt->bind_param("i", $id_user);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// update profile
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $nama = e($_POST['nama']);
        $email = e($_POST['email']);

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            set_error("Email tidak valid!");
        } else {
            // cek email duplikat (kecuali milik sendiri)
            $chk = $conn->prepare("SELECT id_user FROM users WHERE email = ? AND id_user != ? LIMIT 1");
            $chk->bind_param("si", $email, $id_user);
            $chk->execute();
            if ($chk->get_result()->num_rows > 0) {
                set_error("Email sudah dipakai user lain.");
            } else {
                $u = $conn->prepare("UPDATE users SET nama=?, email=? WHERE id_user=?");
                $u->bind_param("ssi", $nama, $email, $id_user);
                if ($u->execute()) {
                    set_success("Profil diperbarui.");
                    $_SESSION['nama'] = $nama;
                    redirect("profile.php");
                } else set_error("Gagal memperbarui profil.");
            }
        }
    } elseif (isset($_POST['change_pass'])) {
        $old = $_POST['old_password'];
        $new = $_POST['new_password'];
        if (strlen($new) < 4) { set_error("Password baru minimal 4 karakter."); }
        else {
            // ambil current hash
            $s = $conn->prepare("SELECT password FROM users WHERE id_user = ? LIMIT 1");
            $s->bind_param("i", $id_user);
            $s->execute();
            $hash = $s->get_result()->fetch_assoc()['password'];
            if (!password_verify($old, $hash)) {
                set_error("Password lama salah.");
            } else {
                $newhash = password_hash($new, PASSWORD_DEFAULT);
                $u = $conn->prepare("UPDATE users SET password = ? WHERE id_user = ?");
                $u->bind_param("si", $newhash, $id_user);
                if ($u->execute()) { set_success("Password berhasil diubah."); redirect("profile.php"); }
                else set_error("Gagal mengganti password.");
            }
        }
    }
}
?>

<div class="container">
    <h2>Profil Saya</h2>

    <div class="card">
        <h3>Edit Profil</h3>
        <form method="post">
            <label>Nama</label>
            <input type="text" name="nama" value="<?= e($user['nama']); ?>" required>
            <label>Email</label>
            <input type="email" name="email" value="<?= e($user['email']); ?>" required>
            <button type="submit" name="update_profile" class="btn btn-success">Simpan Perubahan</button>
        </form>
    </div>

    <div class="card" style="margin-top:18px;">
        <h3>Ganti Password</h3>
        <form method="post">
            <label>Password Lama</label>
            <input type="password" name="old_password" required>
            <label>Password Baru</label>
            <input type="password" name="new_password" required>
            <button type="submit" name="change_pass" class="btn">Ganti Password</button>
        </form>
    </div>
</div>

<?php require_once "../includes/footer.php"; ?>
