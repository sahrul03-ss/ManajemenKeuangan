<?php
session_start();

if(!isset($_SESSION['id_user'])){
    header("Location: ../auth/login.php");
    exit;
}

include '../config/koneksi.php';

$id_user = $_SESSION['id_user'];

$bulan = date('m');
$tahun = date('Y');

if(isset($_POST['filter'])){
    $bulan = $_POST['bulan'];
    $tahun = $_POST['tahun'];
}

$data = mysqli_query($conn,"
SELECT transaksi.*, kategori.nama_kategori
FROM transaksi
JOIN kategori
ON transaksi.id_kategori = kategori.id_kategori
WHERE transaksi.id_user='$id_user'
AND MONTH(tanggal)='$bulan'
AND YEAR(tanggal)='$tahun'
ORDER BY tanggal DESC
");

$pemasukan = mysqli_query($conn,"
SELECT SUM(nominal) total
FROM transaksi
WHERE id_user='$id_user'
AND jenis='pemasukan'
AND MONTH(tanggal)='$bulan'
AND YEAR(tanggal)='$tahun'
");

$pengeluaran = mysqli_query($conn,"
SELECT SUM(nominal) total
FROM transaksi
WHERE id_user='$id_user'
AND jenis='pengeluaran'
AND MONTH(tanggal)='$bulan'
AND YEAR(tanggal)='$tahun'
");

$totalMasuk = mysqli_fetch_assoc($pemasukan)['total'] ?? 0;
$totalKeluar = mysqli_fetch_assoc($pengeluaran)['total'] ?? 0;

$saldo = $totalMasuk - $totalKeluar;

// Array pembantu untuk mengubah angka bulan menjadi nama bulan teks
$nama_bulan = [
    1 => "Januari", 2 => "Februari", 3 => "Maret", 4 => "April",
    5 => "Mei", 6 => "Juni", 7 => "Juli", 8 => "Agustus",
    9 => "September", 10 => "Oktober", 11 => "November", 12 => "Desember"
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laporan Bulanan</title>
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

/* font judul & angka: Archivo Black, font isi: DM Sans (dari folder fonts/) */
h2, .card-stat .amount{
    font-family:'SIM Display','SIM Sans','Segoe UI',sans-serif;
    font-weight:400;
}

body{
    background: #F4F8EC;
    color:#14230D;
    min-height: 100vh;
    padding: 40px 20px;
}

.container {
    max-width: 1100px;
    margin: 0 auto;
    display: flex;
    flex-direction: column;
    gap: 24px;
}

/* KARTU UTAMA */
.card{
    background: #ffffff;
    border: 1px solid #E3EADB;
    border-radius: 32px;
    padding: 28px;
    box-shadow: 0 16px 32px -14px rgba(45, 90, 30, 0.12);
}

/* FILTER HEADER COMPONENT */
.header-filter {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
}

h2 {
    font-size: 24px;
    color: #14230D;
    letter-spacing: -0.3px;
}

/* garis bergelombang khas desain referensi */
h2::after {
    content: "";
    display: block;
    width: 64px;
    height: 10px;
    margin-top: 10px;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='10' viewBox='0 0 16 10'%3E%3Cpath d='M0 5 Q4 -1 8 5 T16 5' fill='none' stroke='%232D5A1E' stroke-width='3' stroke-linecap='round'/%3E%3C/svg%3E");
    background-repeat: repeat-x;
    animation: wave 1.6s linear infinite;
}

@keyframes wave {
    to { background-position: 16px 0; }
}

.filter-form {
    display: flex;
    align-items: flex-end;
    gap: 12px;
    flex-wrap: wrap;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

label {
    font-size: 13px;
    font-weight: 700;
    color: #3F6B2B;
}

input[type="date"],
input[type="number"],
select {
    min-height: 48px;
    padding: 11px 16px;
    font-size: 16px;
    color: #14230D;
    background-color: #EEF3E6;
    border: 2px solid transparent;
    border-radius: 18px;
    outline: none;
    transition: all 0.2s ease;
}

input[type="number"] {
    width: 110px;
}

input[type="date"]:focus,
input[type="number"]:focus,
select:focus {
    background-color: #ffffff;
    border-color: #2D5A1E;
    box-shadow: 0 0 0 4px rgba(176, 232, 144, 0.45);
}

/* TOMBOL-TOMBOL */
.btn {
    min-height: 48px;
    padding: 12px 24px;
    font-size: 14px;
    font-weight: 700;
    border-radius: 999px;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: none;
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

.btn-filter {
    background: #2D5A1E;
    color: #ffffff;
}

.btn-dashboard {
    background: #E3EADB;
    color: #2D5A1E;
}

@media (hover: hover) {
    .btn:hover { transform: translateY(-2px); }
    .btn:active { transform: scale(.94); }
    .btn-filter:hover { background: #3F6B2B; }
    .btn-dashboard:hover { background: #B0E890; }
}

/* GRID MINI STATUS */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.card-stat {
    padding: 22px 26px;
}

.card-stat h3 {
    font-size: 14px;
    color: #5F6E55;
    font-weight: 700;
    margin-bottom: 6px;
}

.card-stat .amount {
    font-size: 22px;
    letter-spacing: -0.3px;
    overflow-wrap: anywhere;
}

.stat-masuk { background: #E3EADB; }
.stat-keluar { background: #FFE3EA; }
.stat-saldo { background: #B0E890; }

.stat-masuk .amount { color: #2D5A1E; }
.stat-keluar .amount { color: #B4254B; }
.stat-saldo .amount { color: #14230D; }

/* REPOSITORI TABEL */
.table-responsive {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    border-radius: 24px;
    border: 1px solid #E3EADB;
}

table {
    width: 100%;
    min-width: 560px;
    border-collapse: collapse;
    text-align: left;
}

th {
    background: #EEF3E6;
    color: #3F6B2B;
    font-size: 13px;
    font-weight: 700;
    padding: 16px;
    border-bottom: 2px solid #E3EADB;
}

td {
    padding: 16px;
    font-size: 14px;
    color: #14230D;
    border-bottom: 1px solid #EEF3E6;
    white-space: nowrap;
}

tr:last-child td {
    border-bottom: none;
}

tr:hover td, tr:active td {
    background-color: #F4F8EC;
}

/* BADGE JENIS */
.badge {
    display: inline-block;
    padding: 5px 14px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
}
.badge-pemasukan { background: #DDF3CC; color: #2D5A1E; }
.badge-pengeluaran { background: #FFD9E2; color: #9f1239; }

/* KONDISI JIKA DATA KOSONG */
.empty-row {
    text-align: center;
    color: #6B7A60;
    font-style: italic;
    padding: 32px !important;
    white-space: normal;
}

/* MOBILE RESPONSIVE */
@media (max-width: 768px) {
    body { padding: 16px 12px; }
    .card { border-radius: 28px; padding: 22px; }
    .card-stat { padding: 20px 22px; }
    .header-filter { flex-direction: column; align-items: flex-start; }
    .filter-form { width: 100%; }
    .form-group { flex: 1; min-width: 130px; }
    input[type="date"],
    input[type="number"],
    select { width: 100%; }
    .btn { flex: 1; }
    .stats-grid { grid-template-columns: 1fr; gap: 14px; }
}

@media (prefers-reduced-motion: reduce) {
    h2::after { animation: none; }
    .btn { transition: none; }
}
</style>
</head>
<body>

<div class="container">

    <div class="card">
        <div class="header-filter">
            <h2>Laporan Bulanan</h2>
            
            <form method="POST" class="filter-form">
                <div class="form-group">
                    <label for="bulan">Bulan</label>
                    <select name="bulan" id="bulan">
                        <?php for($i=1; $i<=12; $i++){ ?>
                            <option value="<?= $i ?>" <?= $bulan == $i ? 'selected' : '' ?>>
                                <?= $nama_bulan[$i] ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="tahun">Tahun</label>
                    <input type="number" name="tahun" id="tahun" value="<?= $tahun ?>" min="2000" max="2100">
                </div>

                <button type="submit" name="filter" class="btn btn-filter">Tampilkan</button>
                <a href="../dashboard.php" class="btn btn-dashboard">Dashboard</a>
            </form>
        </div>
    </div>

    <div class="stats-grid">
        <div class="card card-stat stat-masuk">
            <h3>Total Pemasukan</h3>
            <div class="amount">Rp <?= number_format($totalMasuk,0,',','.') ?></div>
        </div>

        <div class="card card-stat stat-keluar">
            <h3>Total Pengeluaran</h3>
            <div class="amount">Rp <?= number_format($totalKeluar,0,',','.') ?></div>
        </div>

        <div class="card card-stat stat-saldo">
            <h3>Saldo Bulan Ini</h3>
            <div class="amount">Rp <?= number_format($saldo,0,',','.') ?></div>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Kategori</th>
                        <th>Nominal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if(mysqli_num_rows($data) > 0){
                        while($row = mysqli_fetch_assoc($data)){ 
                            $badge_class = (strtolower($row['jenis']) == 'pemasukan') ? 'badge-pemasukan' : 'badge-pengeluaran';
                    ?>
                    <tr>
                        <td><?= date('d M Y', strtotime($row['tanggal'])); ?></td>
                        <td><span class="badge <?= $badge_class ?>"><?= ucfirst($row['jenis']); ?></span></td>
                        <td><?= htmlspecialchars($row['nama_kategori']); ?></td>
                        <td style="font-weight: 600;">Rp <?= number_format($row['nominal'],0,',','.') ?></td>
                    </tr>
                    <?php 
                        } 
                    } else { 
                    ?>
                    <tr>
                        <td colspan="4" class="empty-row">Tidak ada riwayat transaksi pada bulan ini.</td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>