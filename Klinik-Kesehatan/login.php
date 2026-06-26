<?php
// Ini adalah kode PHP untuk memeriksa apakah tombol login sudah diklik
$pesan_error = "";

if (isset($_POST['submit'])) {
    $username = $_POST['user'];
    $password = $_POST['pass'];

    // Ini uji coba simulasi login sederhana (Nanti kita hubungkan ke Database)
    if ($username == "poltak" && $password == "charitas2026") {
        echo "<script>alert('Login Berhasil! Selamat Datang, " . $username . "');</script>";
    } else {
        $pesan_error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Klinik Sehat</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f7f6;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .box-login {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            width: 320px;
        }
        h2 { text-align: center; color: #2c3e50; margin-bottom: 20px; }
        .input-group { margin-bottom: 15px; }
        .input-group label { display: block; margin-bottom: 5px; color: #555; }
        .input-group input { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        .btn-submit { width: 100%; padding: 10px; background-color: #3498db; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .btn-submit:hover { background-color: #2980b9; }
        .error { color: red; font-size: 14px; text-align: center; margin-bottom: 10px; }
        .back { text-align: center; margin-top: 15px; font-size: 14px; }
        .back a { color: #3498db; text-decoration: none; }
    </style>
</head>
<body>

    <div class="box-login">
        <h2>Login Pasien</h2>
        
        <?php if($pesan_error != ""): ?>
            <div class="error"><?php echo $pesan_error; ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="input-group">
                <label>Username</label>
                <input type="text" name="user" required placeholder="Masukkan username">
            </div>
            <div class="input-group">
                <label>Password</label>
                <input type="password" name="pass" required placeholder="Masukkan password">
            </div>
            <button type="submit" name="submit" class="btn-submit">Masuk</button>
        </form>

        <div class="back">
            <a href="index.html">← Kembali ke Beranda</a>
        </div>
    </div>

</body>
</html>