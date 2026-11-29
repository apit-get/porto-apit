<!-- 137006063 CAA -->
<?php 
$strhtml = "<br/> <div align='center'><font size='36'><h3 align='center'>SS Rental Game Console</h3></font></div> ".
			"<div align='center'> <font size='8'>Jl. Cokroaminoto No. 56 Gayam Ciamis 46211</font> </div> <br/><br/> ";
require "koneksi.php";
$sql = $mysqli->query("SELECT rental.no_rental as nomor, rental.tgl_pinjam as pinjam, rental.tgl_kembali as kembali, rental.no_console as nocon, pelanggan.nama_pelanggan as namap, rental.ket_rental as ketren FROM rental, pelanggan WHERE pelanggan.no_pelanggan=rental.no_pelanggan");

$strhtml .= ("<p>Data Perentalan </p><table border='0' align='center' cellspacing='2' cellpadding='5' width='40%'>");
	$strhtml .= "<tr align='left'>";
	$strhtml .= "<td colspan='6'> <hr width='100%' align='right'> </td>" ;
	$strhtml .= "</tr>";
	$strhtml .= "<tr align='left'>";
		$strhtml .= "<th  align='left'	width='80'>Nomor</th>";
		$strhtml .= "<th  align='left'	width='180'>Tanggal Pinjam</th>";
		$strhtml .= "<th  align='left'	width='180'>Tanggal Kembali</th>";
		$strhtml .= "<th align='left'	width='90'>Kode Console</th>";
		$strhtml .= "<th  align='left'	width='190'>Nama Pelanggan</th>";
		$strhtml .= "<th  align='left'	width='200'>Waktu / Keterangan</th>";
	$strhtml .= "</tr>";
	$strhtml .= "<tr align='left'>";
		$strhtml .= "<td colspan='6'> <hr width='100%' align='right'> </td>" ;
	$strhtml .= "</tr>";

	while ($data = mysqli_fetch_array($sql)) {
	$strhtml .= "<tr align='left'>";
		$strhtml .= "<td> ".$data['nomor']."</td>";
		$strhtml .= "<td> ".$data['pinjam']."</td>";
		$strhtml .= "<td> ".$data['kembali']."</td>";
		$strhtml .= "<td>GC ".$data['nocon']."</td>";
		$strhtml .= "<td> ".$data['namap']."</td>";
		$strhtml .= "<td> ".$data['ketren']."</td>";
	//	$strhtml .= "<td>$data['rental.tgl_pinjam']</td>";
	//	$strhtml .= "<td >$data['rental.tgl_kembali']</td>";
	//	$strhtml .= "<td >$data['rental.no_console']</td>";
	//	$strhtml .= "<td >$data['pelanggan.nama_pelanggan']</td>";
	//	$strhtml .= "<td >$data['rental.ket_rental']</td>";
	$strhtml .= "</tr>";
	} 
$strhtml .= "</table> <hr width='98%' align='right '> ";
$now = date("F j, Y, g:i a");
$strhtml .= " <p >Dicetak pada : $now <p> ".
			"<br/><br/></br></br> <p align='center'>Yang tertanda,</p>  <br/><br/> <hr align='center' width='20%'> ";

// Panggil mPdf
include("mpdf/mpdf.php");

// A4 maksudnya ukuran kertas
$mpdf = new mPDF('utf-8', 'A4', 0, '', 10, 10, 5, 1, 1, 1, '');
// $mpdf->WriteHTML($stylesheet,1);
$mpdf->WriteHTML($strhtml);
$mpdf->Output();
?>	