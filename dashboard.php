<?php
session_start();

if(!isset($_SESSION['id_user'])){
    header("Location: auth/login.php");
    exit;
}

include 'config/koneksi.php';

$id_user = $_SESSION['id_user'];

$pemasukan = mysqli_query($conn,"
SELECT SUM(nominal) as total
FROM transaksi
WHERE id_user='$id_user'
AND jenis='pemasukan'
");
$data_pemasukan = mysqli_fetch_assoc($pemasukan);
$total_pemasukan = $data_pemasukan['total'] ?? 0;

$pengeluaran = mysqli_query($conn,"
SELECT SUM(nominal) as total
FROM transaksi
WHERE id_user='$id_user'
AND jenis='pengeluaran'
");
$data_pengeluaran = mysqli_fetch_assoc($pengeluaran);
$total_pengeluaran = $data_pengeluaran['total'] ?? 0;

$saldo = $total_pemasukan - $total_pengeluaran;

if($saldo < 0){
    $rekomendasi = "Defisit. Kurangi pengeluaran.";
    $status_kelas = "status-danger";
}elseif($saldo < 100000){
    $rekomendasi = "Hati-hati, saldo mulai tipis.";
    $status_kelas = "status-warning";
}else{
    $rekomendasi = "Keuangan stabil. Pertahankan.";
    $status_kelas = "status-success";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Keuangan</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
@font-face{
    font-family:'SIM Sans';
    src:url('fonts/dmsans.woff') format('woff');
    font-weight:100 1000;
    font-display:swap;
}

@font-face{
    font-family:'SIM Display';
    src:url('fonts/archivoblack.woff') format('woff');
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
.logo, h2{
    font-family:'SIM Display','SIM Sans','Segoe UI',sans-serif;
    font-weight:400;
}

body{
    background: #F4F8EC;
    color:#14230D;
    min-height: 100vh;
}

/* TOP NAV */
.navbar{
    position:sticky;
    top:0;
    z-index:100;
    background: rgba(244, 248, 236, 0.85);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border-bottom: 1px solid #E3EADB;
}

.navbar-inner{
    max-width:1200px;
    margin:auto;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:16px 24px;
}

.logo{
    font-size:18px;
    color:#2D5A1E;
    letter-spacing: -0.3px;
}

.menu{
    display:flex;
    gap:8px;
    flex-wrap:wrap;
}

.menu a{
    text-decoration:none;
    font-size:13px;
    font-weight: 600;
    padding:11px 18px;
    border-radius:999px;
    color:#5F6E55;
    transition: background .25s ease, color .25s ease, transform .25s cubic-bezier(.34,1.56,.64,1);
    touch-action: manipulation;
}

.menu a:active{
    transform: scale(.94);
}

.menu a:focus-visible{
    outline: 3px solid #2D5A1E;
    outline-offset: 2px;
}

.menu a:hover, .menu a.active{
    background:#B0E890;
    color:#2D5A1E;
}

/* LAYOUT */
.wrapper{
    max-width:1200px;
    margin:40px auto;
    padding:0 24px;
    display:grid;
    grid-template-columns: repeat(12, 1fr);
    gap:24px;
}

/* CARD STYLE */
.card{
    background: #ffffff;
    border: 1px solid #E3EADB;
    border-radius: 32px;
    padding: 26px;
    box-shadow: 0 16px 32px -14px rgba(45, 90, 30, 0.12);
    transition: transform .3s cubic-bezier(.34,1.56,.64,1), box-shadow .3s ease;
}

.card:active{
    transform: scale(.985);
}

@media (hover:hover){
    .card:hover{
        transform: translateY(-4px);
        box-shadow: 0 22px 36px -14px rgba(45, 90, 30, 0.18);
    }
}

/* GRID SIZE */
.welcome{ grid-column: span 12; }
.box{ grid-column: span 4; }
.mid{ grid-column: span 6; }
.full{ grid-column: span 12; }

/* SPESIFIKASI WARNA KARTU */
.box-pemasukan { background: #E3EADB; }
.box-pengeluaran { background: #FFE3EA; }
.box-saldo { background: #B0E890; }

.box-pemasukan h2 { color: #2D5A1E !important; }
.box-pengeluaran h2 { color: #B4254B !important; }
.box-saldo h2 { color: #14230D !important; }

h2{
    font-size: 26px;
    margin-top: 8px;
    letter-spacing: -0.3px;
    overflow-wrap: anywhere;
}

/* garis bergelombang khas desain referensi */
.welcome h2::after{
    content:"";
    display:block;
    width:64px;
    height:10px;
    margin-top:12px;
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='10' viewBox='0 0 16 10'%3E%3Cpath d='M0 5 Q4 -1 8 5 T16 5' fill='none' stroke='%232D5A1E' stroke-width='3' stroke-linecap='round'/%3E%3C/svg%3E");
    background-repeat:repeat-x;
    animation:wave 1.6s linear infinite;
}

@keyframes wave{
    to{ background-position:16px 0; }
}

h3{
    font-size: 14px;
    color: #5F6E55;
    font-weight: 700;
}

p{
    margin-top:8px;
    font-size:15px;
    color:#5F6E55;
    line-height:1.6;
}

/* DINAMIS STATUS REKOMENDASI */
.status-box {
    padding: 14px 18px;
    border-radius: 20px;
    margin-top: 12px;
    font-weight: 600;
}
.status-success { background: #DDF3CC; color: #2D5A1E; }
.status-warning { background: #FFEFB8; color: #7A5200; }
.status-danger { background: #FFD9E2; color: #9f1239; }

/* TABLE STYLE */
.table-container {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    margin-top: 16px;
}

table{
    width:100%;
    border-collapse: collapse;
    min-width: 440px;
}

th{
    text-align:left;
    font-size:13px;
    font-weight: 700;
    color:#5F6E55;
    padding:14px;
    border-bottom: 2px solid #E3EADB;
}

td{
    padding:16px 14px;
    font-size:14px;
    color:#14230D;
    border-bottom: 1px solid #EEF3E6;
    white-space: nowrap;
}

tr:hover td, tr:active td {
    background-color: #F4F8EC;
}

/* BADGE UNTUK JENIS TRANSAKSI */
.badge {
    display: inline-block;
    padding: 5px 14px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
    text-transform: capitalize;
}
.badge-pemasukan { background: #DDF3CC; color: #2D5A1E; }
.badge-pengeluaran { background: #FFD9E2; color: #9f1239; }

/* CHART */
canvas{
    width:100%!important;
    margin-top: 15px;
}

/* MOBILE */
@media(max-width:900px){
    .wrapper {
        gap: 16px;
        margin: 20px auto;
        padding: 0 16px;
    }
    .welcome, .box, .mid {
        grid-column: span 12;
    }
    .navbar-inner{
        flex-direction:column;
        gap:14px;
        text-align: center;
    }
    .menu{
        justify-content:center;
    }
    .card{
        padding: 22px;
        border-radius: 28px;
    }
}

@media (prefers-reduced-motion: reduce){
    .welcome h2::after{ animation:none; }
    .card, .menu a{ transition:none; }
}
</style>
</head>

<body>

<div class="navbar">
    <div class="navbar-inner">
        <div class="logo">SIM Keuangan AI</div>
        <div class="menu">
            <a href="dashboard.php" class="active">Dashboard</a>
            <a href="transaksi/data.php">Transaksi</a>
            <a href="laporan/harian.php">Harian</a>
            <a href="laporan/bulanan.php">Bulanan</a>
            <a href="laporan/tahunan.php">Tahunan</a>
            <a href="auth/logout.php" style="color: #f43f5e;">Logout</a>
        </div>
    </div>
</div>

<div class="wrapper">

    <div class="card welcome">
        <h2>Halo, <?= htmlspecialchars($_SESSION['nama'] ?? 'User'); ?> 👋</h2>
        <p>Pantau arus kas dan kesehatan keuanganmu hari ini secara real-time.</p>
    </div>

    <div class="card box box-pemasukan">
        <h3>Total Pemasukan</h3>
        <h2>Rp <?= number_format($total_pemasukan,0,',','.'); ?></h2>
    </div>

    <div class="card box box-pengeluaran">
        <h3>Total Pengeluaran</h3>
        <h2>Rp <?= number_format($total_pengeluaran,0,',','.'); ?></h2>
    </div>

    <div class="card box box-saldo">
        <h3>Saldo Akhir</h3>
        <h2>Rp <?= number_format($saldo,0,',','.'); ?></h2>
    </div>

    <div class="card mid">
        <h3>Analisis & Rekomendasi</h3>
        <div class="status-box <?= $status_kelas; ?>">
            <?= $rekomendasi; ?>
        </div>
    </div>

    <div class="card mid">
        <h3>Visualisasi Grafik</h3>
        <canvas id="grafikKeuangan"></canvas>
    </div>

    <div class="card full">
        <h3>Riwayat Transaksi Terbaru</h3>

        <div class="table-container">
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
                    $transaksi = mysqli_query($conn,"
                    SELECT transaksi.*, kategori.nama_kategori
                    FROM transaksi
                    JOIN kategori ON transaksi.id_kategori = kategori.id_kategori
                    WHERE transaksi.id_user='$id_user'
                    ORDER BY transaksi.id_transaksi DESC
                    LIMIT 5
                    ");

                    while($row = mysqli_fetch_assoc($transaksi)){
                        $badge_class = ($row['jenis'] == 'pemasukan') ? 'badge-pemasukan' : 'badge-pengeluaran';
                    ?>
                    <tr>
                        <td><?= date('d M Y', strtotime($row['tanggal'])); ?></td>
                        <td><span class="badge <?= $badge_class; ?>"><?= $row['jenis']; ?></span></td>
                        <td><?= htmlspecialchars($row['nama_kategori']); ?></td>
                        <td style="font-weight: 600;">Rp <?= number_format($row['nominal'],0,',','.'); ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
// font grafik mengikuti font halaman
Chart.defaults.font.family = "'SIM Sans', 'Segoe UI', sans-serif";
Chart.defaults.color = '#5F6E55';

const ctx = document.getElementById('grafikKeuangan').getContext('2d');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ["Pemasukan", "Pengeluaran"],
        datasets: [{
            label: 'Total Rupiah',
            data: [<?= $total_pemasukan ?>, <?= $total_pengeluaran ?>],
            backgroundColor: ['#2D5A1E', '#F28CA6'],
            borderRadius: 16,
            borderSkipped: false,
            barThickness: 40
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: '#E3EADB' }
            },
            x: {
                grid: { display: false }
            }
        }
    }
});
</script>

</body>
</html>