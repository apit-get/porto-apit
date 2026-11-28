<?php 
include "librari/inc.koneksidb.php";
?>
<html>
<head>
<title>Tampilan Data Penyakit</title>
<style type="text/css">
<!--
.style1 {
	font-family: Geneva, Arial, Helvetica, sans-serif;
	color: #57E41B;
	font-weight: bold;
}
-->
</style>
</head>
<body>
<table width="953" border="0">
  <tr>
    <td width="189" height="218"><h2 class="style1">Penyakit Bebek</h2>
    <p><img src="img/bebek2.png" width="189" height="140"></p></td>
    <td width="26">&nbsp;</td>
    <td width="724"><p align="justify"><strong>Bebek</strong> atau <strong>Itik</strong> adalah nama umum untuk beberapa speies burung</a> dalam famili Anatidae. Bebek umumnya adalah burung akuatik yang sebagian besar berukuran lebih kecil dibandingkan kerabatnya, angsa dan angsa berleher pendek, dan dapat ditemukan pada perairan air tawar maupun air laut. Bebek merupakan hewan ternak yang banyak di kembangbiakan di Indonesia, banyak kebutuhan yang harus dipenuhi dalam menternakkannya. Salah satu kebutuhan yang mendesak saat ini adalah menentukan penyakit-penyakit yang ada pada peternakan bebek. Berikut ini adalah tabel daftar penyakit bebek.  </p>    </td>
  </tr>
</table>
<table width="512" border="1" align="center" cellpadding="2" cellspacing="1" bgcolor="#22B5DD">
  <tr bgcolor="#00FF00"> 
    <td colspan="4"><div align="center"><b>DAFTAR PENYAKIT</b></div></td>
  </tr>
  <tr bgcolor="#DBEAF5"> 
    <td width="23"><div align="center"><b>No</b></div></td>
    <td width="181"><div align="center"><b>Nama Penyakit</b></div></td>
    <td width="223"><div align="center"><b>Nama Latin </b></div></td>
    <td width="54" align="center"><div align="center"><strong>Pilih</strong></div></td>
  </tr>
  <?php 
	$sql = "SELECT * FROM penyakit ORDER BY kd_penyakit";
	$qry = mysql_query($sql, $koneksi) 
		 or die ("SQL Error".mysql_error());
	while ($data=mysql_fetch_array($qry)) {
	$no++;
  ?>
  <tr bgcolor="#FFFFFF"> 
    <td bgcolor="#FFFFFF"><?php echo $no; ?></td>
    <td><?php echo $data['nm_penyakit']; ?></td>
    <td bgcolor="#FFFFFF"><?php echo $data['nm_latin']; ?></td>
    <td align="center" bgcolor="#FFFFFF"><a href="?page=dafgejala&kdsakit=<?= $data['kd_penyakit'];?>">Lihat</a></td>
  </tr>
  <?php
  }
  ?>
</table>
</body>
</html>
