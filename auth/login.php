<?php
session_start();
include '../config/koneksi.php';

if(isset($_SESSION['id_user'])){
    header("Location: ../dashboard.php");
    exit;
}

if(isset($_POST['login'])){

    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = trim($_POST['password']);

    if(empty($username) || empty($password)){
        $error = "Username dan password wajib diisi!";
    } else {

        $query = mysqli_query($conn, "SELECT * FROM user WHERE username='$username'");

        if(mysqli_num_rows($query) == 1){
            $user = mysqli_fetch_assoc($query);

            if(password_verify($password, $user['password'])){
                $_SESSION['id_user']  = $user['id_user'];
                $_SESSION['nama']     = $user['nama'];
                $_SESSION['username'] = $user['username'];

                header("Location: ../dashboard.php");
                exit;
            } else {
                $error = "Password yang Anda masukkan salah!";
            }
        } else {
            $error = "Username tidak terdaftar dalam sistem!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aplikasi Keuangan</title>
    <style>
    @font-face {
        font-family: 'SIM Sans';
        src: url('../fonts/dmsans.woff') format('woff');
        font-weight: 100 1000;
        font-display: swap;
    }

    @font-face {
        font-family: 'SIM Display';
        src: url('../fonts/archivoblack.woff') format('woff');
        font-weight: 400;
        font-display: swap;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'SIM Sans', 'Segoe UI', sans-serif;
        -webkit-tap-highlight-color: transparent;
    }

    /* font judul: Archivo Black, font isi: DM Sans (keduanya dari folder fonts/) */
    h2 {
        font-family: 'SIM Display', 'SIM Sans', 'Segoe UI', sans-serif;
        font-weight: 400;
    }

    body {
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background: #F4F8EC;
        color: #14230D;
        padding: 20px;
    }

    .container {
        width: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    /* CARD HIJAU SOFT */
    .card {
        width: 100%;
        max-width: 420px;
        padding: 40px 36px;
        background: #ffffff;
        border: 1px solid #E3EADB;
        border-radius: 40px;
        box-shadow: 0 20px 40px -12px rgba(45, 90, 30, 0.12);
        animation: fadeIn 0.5s ease-in-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(15px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    h2 {
        text-align: center;
        margin-bottom: 6px;
        font-size: 26px;
        color: #14230D;
        letter-spacing: -0.3px;
    }

    /* garis bergelombang khas desain referensi */
    h2::after {
        content: "";
        display: block;
        width: 64px;
        height: 10px;
        margin: 10px auto 0;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='10' viewBox='0 0 16 10'%3E%3Cpath d='M0 5 Q4 -1 8 5 T16 5' fill='none' stroke='%232D5A1E' stroke-width='3' stroke-linecap='round'/%3E%3C/svg%3E");
        background-repeat: repeat-x;
        animation: wave 1.6s linear infinite;
    }

    @keyframes wave {
        to { background-position: 16px 0; }
    }

    .subtitle {
        text-align: center;
        font-size: 14px;
        color: #6B7A60;
        margin: 10px 0 32px;
    }

    /* FORM STYLING */
    .form-group {
        margin-bottom: 20px;
    }

    label {
        display: block;
        margin-bottom: 8px;
        font-size: 13px;
        font-weight: 700;
        color: #3F6B2B;
    }

    input {
        width: 100%;
        min-height: 50px;
        padding: 13px 18px;
        font-size: 16px;
        color: #14230D;
        background-color: #EEF3E6;
        border: 2px solid transparent;
        border-radius: 18px;
        outline: none;
        transition: all 0.2s ease;
    }

    input:focus {
        background-color: #ffffff;
        border-color: #2D5A1E;
        box-shadow: 0 0 0 4px rgba(176, 232, 144, 0.45);
    }

    /* TOMBOL UTAMA */
    .btn-submit {
        width: 100%;
        min-height: 52px;
        padding: 15px 24px;
        margin-top: 10px;
        border-radius: 999px;
        border: none;
        cursor: pointer;
        font-size: 15px;
        font-weight: 700;
        background: #2D5A1E;
        color: white;
        transition: transform 0.25s cubic-bezier(.34,1.56,.64,1), background 0.2s;
        touch-action: manipulation;
    }

    .btn-submit:active {
        transform: scale(0.96);
    }

    .btn-submit:focus-visible {
        outline: 3px solid #B0E890;
        outline-offset: 3px;
    }

    @media (hover: hover) {
        .btn-submit:hover {
            background: #3F6B2B;
            transform: translateY(-2px);
        }
        .btn-submit:active {
            transform: scale(0.96);
        }
    }

    /* LINKS FOOTER */
    .form-footer {
        text-align: center;
        margin-top: 24px;
        font-size: 14px;
        color: #6B7A60;
    }

    .form-footer a {
        color: #2D5A1E;
        text-decoration: none;
        font-weight: 700;
        transition: color 0.2s;
    }

    .form-footer a:hover {
        color: #3F6B2B;
        text-decoration: underline;
    }

    /* ALERTS */
    .success {
        background: #DDF3CC;
        color: #2D5A1E;
        padding: 12px 16px;
        border-radius: 16px;
        margin-bottom: 20px;
        font-size: 14px;
        font-weight: 600;
    }

    .error {
        background: #FFD9E2;
        color: #9f1239;
        padding: 12px 16px;
        border-radius: 16px;
        margin-bottom: 20px;
        font-size: 14px;
        font-weight: 600;
    }

    @media (max-width: 480px) {
        body {
            padding: 14px;
        }
        .card {
            padding: 32px 22px;
            border-radius: 32px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        h2::after, .card { animation: none; }
        .btn-submit { transition: none; }
    }
    </style>
</head>
<body>

<div class="container">

    <div class="card">

    <div style="margin-bottom: 20px;">
    <a href="../index.php" style="text-decoration: none; color: #6B7A60; font-size: 13px; display: inline-flex; align-items: center; gap: 6px; font-weight: 600; transition: color 0.2s;" onmouseover="this.style.color='#2D5A1E'" onmouseout="this.style.color='#6B7A60'">
        ← Kembali ke Beranda
    </a>
</div>

        <h2>Selamat Datang</h2>
        <p class="subtitle">Silakan login untuk mengakses akun Anda</p>

        <?php if(isset($_SESSION['success'])){ ?>
            <div class="success">
                <?= $_SESSION['success']; ?>
            </div>
        <?php unset($_SESSION['success']); } ?>

        <?php if(isset($error)){ ?>
            <div class="error">
                <?= $error ?>
            </div>
        <?php } ?>

        <form method="POST">

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" placeholder="Masukkan username" required autocomplete="off">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" placeholder="••••••••" required>
            </div>

            <button type="submit" name="login" class="btn-submit">
                Masuk ke Dashboard
            </button>

            <div class="form-footer">
                Belum punya akun? <a href="register.php">Daftar di sini</a>
            </div>

        </form>

    </div>

</div>

</body>
</html>