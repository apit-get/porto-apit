<!-- 137006063 CAA -->
<?php 
$strhtml = "<br/> <div align='center'><font size='36'><h3 align='center'>SS Rental Game Console</h3></font></div> ".
			"<div align='center'> <font size='8'>Jl. Cokroaminoto No. 56 Gayam Ciamis 46211</font> </div> <br/><br/> ";
require "koneksi.php";
$sql = $mysqli->query("SELECT * FROM pelanggan");

$strhtml .= ("<p>Data Pelanggan </p><table border='0' align='center' cellspacing='2' cellpadding='5' width='40%'>");
	$strhtml .= "<tr align='left'>";
	$strhtml .= "<td colspan='5'> <hr width='100%' align='right'> </td>" ;
	$strhtml .= "</tr>";
	$strhtml .= "<tr align='left'>";
		$strhtml .= "<th width='90' align='left'>ID Number</th>";
		$strhtml .= "<th width='160' align='left'>Nama Pelanggan</th>";
		$strhtml .= "<th width='140' align='left'>Kontak</th>";
		$strhtml .= "<th width='198' align='left'>Alamat</th>";
		$strhtml .= "<th width='200' align='left'>Keterangan</th>";
	$strhtml .= "</tr>";
	$strhtml .= "<tr align='left'>";
		$strhtml .= "<td colspan='5'> <hr width='100%' align='right'> </td>" ;
	$strhtml .= "</tr>";

	while ($data = mysqli_fetch_array($sql)) {
	$strhtml .= "<tr align='left'>";
		$strhtml .= "<td>L ".$data['no_pelanggan']."</td>";
		$strhtml .= "<td>$data[nama_pelanggan]</td>";
		$strhtml .= "<td >$data[kontak_pelanggan]</td>";
		$strhtml .= "<td >$data[alamat_pelanggan]</td>";
		$strhtml .= "<td >$data[ket_pelanggan]</td>";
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