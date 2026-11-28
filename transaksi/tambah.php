<?php
session_start();

if(!isset($_SESSION['id_user'])){
    header("Location: ../auth/login.php");
    exit;
}

include '../config/koneksi.php';

if(isset($_POST['simpan'])){

    $id_user = $_SESSION['id_user'];
    $jenis = $_POST['jenis'];
    $nominal = $_POST['nominal'];
    $keterangan = trim($_POST['keterangan']);
    $tanggal = $_POST['tanggal'];

    $kategori = 6; // default = Lainnya

    $text = strtolower($keterangan);

    if(
        strpos($text,'makan') !== false ||
        strpos($text,'nasi') !== false ||
        strpos($text,'kopi') !== false
    ){
        $kategori = 1;
    }
    elseif(
        strpos($text,'bensin') !== false ||
        strpos($text,'transport') !== false ||
        strpos($text,'ojek') !== false
    ){
        $kategori = 2;
    }
    elseif(
        strpos($text,'kuliah') !== false ||
        strpos($text,'buku') !== false
    ){
        $kategori = 3;
    }
    elseif(
        strpos($text,'obat') !== false ||
        strpos($text,'rumah sakit') !== false
    ){
        $kategori = 4;
    }
    elseif(
        strpos($text,'game') !== false ||
        strpos($text,'film') !== false
    ){
        $kategori = 5;
    }

    mysqli_query($conn,"
    INSERT INTO transaksi
    (
        id_user,
        id_kategori,
        jenis,
        nominal,
        keterangan,
        tanggal
    )
    VALUES
    (
        '$id_user',
        '$kategori',
        '$jenis',
        '$nominal',
        '$keterangan',
        '$tanggal'
    )
    ");

    header("Location: data.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi</title>
    <style>
    @font-face{
        font-family:'SIM Sans';
        src:url('../fonts/dmsans.woff') format('woff');
        font-weight:100 1000;
        font-display:swap;
    }

    @font-face{
        font-family:'SIM Display';
        src:url('../fonts/archivoblack.woff') format('woff');
        font-weight:400;
        font-display:swap;
    }

    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family:'SIM Sans','Segoe UI',sans-serif;
        -webkit-tap-highlight-color:transparent;
    }

    /* font judul: Archivo Black, font isi: DM Sans (dari folder fonts/) */
    h2{
        font-family:'SIM Display','SIM Sans','Segoe UI',sans-serif;
        font-weight:400;
    }

    body{
        background: #F4F8EC;
        color:#14230D;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .container {
        width: 100%;
        max-width: 540px;
    }

    /* CARD CONTAINER */
    .card{
        background: #ffffff;
        border: 1px solid #E3EADB;
        border-radius: 40px;
        padding: 36px;
        box-shadow: 0 20px 40px -12px rgba(45, 90, 30, 0.12);
    }

    h2{
        font-size: 24px;
        color: #14230D;
        letter-spacing: -0.3px;
        margin-bottom: 28px;
        text-align: center;
    }

    /* garis bergelombang khas desain referensi */
    h2::after{
        content:"";
        display:block;
        width:64px;
        height:10px;
        margin:10px auto 0;
        background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='10' viewBox='0 0 16 10'%3E%3Cpath d='M0 5 Q4 -1 8 5 T16 5' fill='none' stroke='%232D5A1E' stroke-width='3' stroke-linecap='round'/%3E%3C/svg%3E");
        background-repeat:repeat-x;
        animation:wave 1.6s linear infinite;
    }

    @keyframes wave{
        to{ background-position:16px 0; }
    }

    /* FORM STYLING */
    .form-group {
        margin-bottom: 20px;
    }

    label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #3F6B2B;
        margin-bottom: 8px;
    }

    input[type="number"],
    input[type="date"],
    select,
    textarea {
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

    textarea {
        resize: vertical;
        min-height: 100px;
    }

    /* FOCUS STATE EFFECT */
    input:focus,
    select:focus,
    textarea:focus {
        background-color: #ffffff;
        border-color: #2D5A1E;
        box-shadow: 0 0 0 4px rgba(176, 232, 144, 0.45);
    }

    .hint-text {
        font-size: 12px;
        color: #6B7A60;
        margin-top: 6px;
        display: block;
    }

    /* ACTION BUTTONS GROUP */
    .button-group {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-top: 32px;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 52px;
        text-decoration: none;
        font-size: 15px;
        font-weight: 700;
        padding: 14px 24px;
        border-radius: 999px;
        border: none;
        cursor: pointer;
        transition: transform .25s cubic-bezier(.34,1.56,.64,1), background .2s;
        touch-action: manipulation;
    }

    .btn:active {
        transform: scale(.94);
    }

    .btn:focus-visible {
        outline: 3px solid #2D5A1E;
        outline-offset: 3px;
    }

    .btn-submit {
        background: #2D5A1E;
        color: #ffffff;
    }

    .btn-back {
        background: #E3EADB;
        color: #2D5A1E;
    }

    @media (hover:hover){
        .btn:hover { transform: translateY(-2px); }
        .btn:active { transform: scale(.94); }
        .btn-submit:hover { background: #3F6B2B; }
        .btn-back:hover { background: #B0E890; }
    }

    /* RESPONSIVE MOBILE */
    @media (max-width: 480px) {
        body {
            padding: 14px;
        }
        .card {
            padding: 28px 22px;
            border-radius: 32px;
        }
        .button-group {
            grid-template-columns: 1fr;
        }
        .btn-submit {
            order: 1; /* Tombol simpan tetap di atas saat mobile stacking */
        }
        .btn-back {
            order: 2;
        }
    }

    @media (prefers-reduced-motion: reduce){
        h2::after { animation: none; }
        .btn { transition: none; }
    }
    </style>
</head>
<body>

<div class="container">

    <div class="card">

        <h2>Tambah Transaksi</h2>

        <form method="POST">

            <div class="form-group">
                <label for="jenis">Jenis Transaksi</label>
                <select name="jenis" id="jenis" required>
                    <option value="pemasukan">Pemasukan</option>
                    <option value="pengeluaran">Pengeluaran</option>
                </select>
            </div>

            <div class="form-group">
                <label for="nominal">Nominal (Rp)</label>
                <input type="number" name="nominal" id="nominal" placeholder="Contoh: 50000" required>
            </div>

            <div class="form-group">
                <label for="keterangan">Keterangan</label>
                <textarea name="keterangan" id="keterangan" placeholder="Contoh: beli kopi di kantin" required></textarea>
                <small class="hint-text">* Sistem otomatis mendeteksi kategori berdasarkan kata kunci keterangan.</small>
            </div>

            <div class="form-group">
                <label for="tanggal">Tanggal</label>
                <input type="date" name="tanggal" id="tanggal" value="<?= date('Y-m-d'); ?>" required>
            </div>

            <div class="button-group">
                <a href="data.php" class="btn btn-back">
                    Kembali
                </a>
                <button type="submit" class="btn btn-submit" name="simpan">
                    Simpan Transaksi
                </button>
            </div>

        </form>

    </div>

</div>

</body>
</html>