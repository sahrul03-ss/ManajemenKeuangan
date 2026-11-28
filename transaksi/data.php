<?php
session_start();

if(!isset($_SESSION['id_user'])){
    header("Location: ../auth/login.php");
    exit;
}

include '../config/koneksi.php';

$id_user = $_SESSION['id_user'];

$data = mysqli_query($conn,"
SELECT transaksi.*,
       kategori.nama_kategori
FROM transaksi
JOIN kategori
ON transaksi.id_kategori = kategori.id_kategori
WHERE transaksi.id_user='$id_user'
ORDER BY tanggal DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Transaksi</title>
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
    padding: 40px 20px;
}

.container {
    max-width: 1100px;
    margin: 0 auto;
}

/* CARD LAYOUT */
.card{
    background: #ffffff;
    border: 1px solid #E3EADB;
    border-radius: 36px;
    padding: 32px;
    box-shadow: 0 20px 40px -14px rgba(45, 90, 30, 0.12);
}

/* HEADER & BUTTONS */
.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 24px;
}

h2{
    font-size: 24px;
    color: #14230D;
    letter-spacing: -0.3px;
}

/* garis bergelombang khas desain referensi */
h2::after{
    content:"";
    display:block;
    width:64px;
    height:10px;
    margin-top:10px;
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='10' viewBox='0 0 16 10'%3E%3Cpath d='M0 5 Q4 -1 8 5 T16 5' fill='none' stroke='%232D5A1E' stroke-width='3' stroke-linecap='round'/%3E%3C/svg%3E");
    background-repeat:repeat-x;
    animation:wave 1.6s linear infinite;
}

@keyframes wave{
    to{ background-position:16px 0; }
}

.action-buttons {
    display: flex;
    gap: 12px;
}

.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 46px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 700;
    padding: 12px 24px;
    border-radius: 999px;
    transition: transform .25s cubic-bezier(.34,1.56,.64,1), background .2s, color .2s;
    touch-action: manipulation;
}

.btn:active,
.btn-action:active {
    transform: scale(.94);
}

.btn:focus-visible,
.btn-action:focus-visible {
    outline: 3px solid #2D5A1E;
    outline-offset: 2px;
}

.btn-primary {
    background: #2D5A1E;
    color: #ffffff;
}

.btn-secondary {
    background: #E3EADB;
    color: #2D5A1E;
}

@media (hover:hover){
    .btn:hover { transform: translateY(-2px); }
    .btn:active, .btn-action:active { transform: scale(.94); }
    .btn-primary:hover { background: #3F6B2B; }
    .btn-secondary:hover { background: #B0E890; }
}

/* RESPONSIVE TABLE CONTAINER */
.table-responsive {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    border-radius: 24px;
    border: 1px solid #E3EADB;
}

table{
    width:100%;
    min-width: 760px;
    border-collapse: collapse;
    text-align: left;
    background: #ffffff;
}

th{
    background: #EEF3E6;
    color: #3F6B2B;
    font-size: 13px;
    font-weight: 700;
    padding: 16px;
    border-bottom: 2px solid #E3EADB;
}

td{
    padding: 16px;
    font-size: 14px;
    color: #14230D;
    border-bottom: 1px solid #EEF3E6;
    vertical-align: middle;
}

tr:last-child td {
    border-bottom: none;
}

tr:hover td, tr:active td {
    background-color: #F4F8EC;
}

/* BADGES FOR TRANSACTION TYPE */
.badge {
    display: inline-block;
    padding: 6px 14px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
}
.badge-pemasukan {
    background: #DDF3CC;
    color: #2D5A1E;
}
.badge-pengeluaran {
    background: #FFD9E2;
    color: #9f1239;
}

/* ACTION LINKS (EDIT/DELETE) */
.btn-action {
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    padding: 10px 16px;
    min-height: 40px;
    border-radius: 999px;
    transition: transform .25s cubic-bezier(.34,1.56,.64,1), background .2s;
    display: inline-flex;
    align-items: center;
    touch-action: manipulation;
}

.btn-edit {
    color: #2D5A1E;
    background: #DDF3CC;
    margin-right: 4px;
}

.btn-delete {
    color: #B4254B;
    background: #FFD9E2;
}

@media (hover:hover){
    .btn-edit:hover { background: #B0E890; }
    .btn-delete:hover { background: #FFC2D1; }
}

.nominal-text {
    font-weight: 700;
    color: #14230D;
    white-space: nowrap;
}

/* MOBILE OPTIMIZATION */
@media (max-width: 640px) {
    body {
        padding: 16px 12px;
    }
    .card-header {
        flex-direction: column;
        align-items: flex-start;
    }
    .action-buttons {
        width: 100%;
    }
    .btn {
        flex: 1;
        justify-content: center;
        text-align: center;
    }
    .card {
        padding: 22px;
        border-radius: 28px;
    }
}

@media (prefers-reduced-motion: reduce){
    h2::after { animation: none; }
    .btn, .btn-action { transition: none; }
}
</style>
</head>
<body>

<div class="container">

    <div class="card">
        
        <div class="card-header">
            <h2>Data Transaksi Keuangan</h2>
            <div class="action-buttons">
                <a href="../dashboard.php" class="btn btn-secondary">
                    Dashboard
                </a>
                <a href="tambah.php" class="btn btn-primary">
                    + Tambah Transaksi
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Kategori</th>
                        <th>Nominal</th>
                        <th>Keterangan</th>
                        <th style="text-align: center; width: 160px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while($row = mysqli_fetch_assoc($data)){
                        // Menentukan kelas warna badge berdasarkan jenis transaksi
                        $jenis_lower = strtolower($row['jenis']);
                        $badge_class = ($jenis_lower == 'pemasukan') ? 'badge-pemasukan' : 'badge-pengeluaran';
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= date('d M Y', strtotime($row['tanggal'])); ?></td>
                        <td>
                            <span class="badge <?= $badge_class; ?>">
                                <?= ucfirst($row['jenis']); ?>
                            </span>
                        </td>
                        <td><?= htmlspecialchars($row['nama_kategori']); ?></td>
                        <td class="nominal-text">
                            Rp <?= number_format($row['nominal'], 0, ',', '.'); ?>
                        </td>
                        <td style="color: #6B7A60; font-style: <?php echo empty($row['keterangan']) ? 'italic' : 'normal'; ?>;">
                            <?= !empty($row['keterangan']) ? htmlspecialchars($row['keterangan']) : '-'; ?>
                        </td>
                        <td style="text-align: center;">
                            <a href="edit.php?id=<?= $row['id_transaksi']; ?>" class="btn-action btn-edit">
                                Edit
                            </a>
                            <a href="hapus.php?id=<?= $row['id_transaksi']; ?>" 
                               class="btn-action btn-delete"
                               onclick="return confirm('Apakah Anda yakin ingin menghapus data transaksi ini?')">
                                Hapus
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

    </div>

</div>

</body>
</html>