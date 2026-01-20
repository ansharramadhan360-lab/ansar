<?php
session_start();

// cek apakah sudah login
if (!isset($_SESSION['login'])) {
    // pesan + redirect
    echo "<script>
        alert('Anda harus login terlebih dahulu!');
        window.location.href = 'login.php';
    </script>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Index</title>
</head>
<body>
    <h2>Halaman Index</h2>
    <p>Selamat datang, <b><?php echo $_SESSION['username']; ?></b></p>

    <p>Anda berhasil login dan dapat mengakses halaman ini.</p>
</body>
</html>
