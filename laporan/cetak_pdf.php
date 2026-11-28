<a
href="cetak_pdf.php"
class="btn">

Cetak PDF

</a>


<?php

session_start();

require '../vendor/autoload.php';

use Dompdf\Dompdf;

include '../config/koneksi.php';

$id_user =
$_SESSION['id_user'];

$data = mysqli_query($conn,"
SELECT *
FROM transaksi
WHERE id_user='$id_user'
");

$html = "

<h2>Laporan Keuangan</h2>

<table border='1'
width='100%'
cellpadding='5'>

<tr>

<th>Tanggal</th>
<th>Jenis</th>
<th>Nominal</th>
<th>Keterangan</th>

</tr>

";

while($row=mysqli_fetch_assoc($data)){

$html .= "

<tr>

<td>".$row['tanggal']."</td>

<td>".$row['jenis']."</td>

<td>".$row['nominal']."</td>

<td>".$row['keterangan']."</td>

</tr>

";

}

$html .= "</table>";

$pdf = new Dompdf();

$pdf->loadHtml($html);

$pdf->setPaper(
'A4',
'portrait'
);

$pdf->render();

$pdf->stream(
'laporan_keuangan.pdf',
['Attachment'=>false]
);