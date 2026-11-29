<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head> 
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link rel="shortcut icon" href="../gambar/icon.ico"/>

<title>SS Rental</title>

<script language='JavaScript'>
var txt=" | SS Rental : Update Data Rental | ";
var kecepatan=450;var segarkan=null;function bergerak() { document.title=txt;
txt=txt.substring(1,txt.length)+txt.charAt(0);
segarkan=setTimeout("bergerak()",kecepatan);}bergerak();
</script>

	<style type="text/css">
		body {
			margin:0;
			padding:0;
			line-height: 1.5;
		}
		.menu-wrapper {
			margin:10px auto;
			position: relative;
			width:1200px;
		}
		.menu-wrapper ul{
			margin:0;
			padding:0;
			background-color: #50a3a2;
		}
			ul.menu-horizontal {
				width:100%;
				position: relative;
			}
			ul.menu-horizontal li {
				list-style: none;
			}
			/*Style menu horizontal #00913f */
			ul.menu-horizontal >li{
				display: inline-block;
			}
			ul.menu-horizontal li a{
				position: relative;
				display: block;
				padding:10px 20px;
				text-decoration: none;
				color:#eee;
			}
			ul.menu-horizontal li a:hover {
				background-color:#DD3D36;
				-webkit-transition:all 0.5s ease-in-out;
			}
			/*Style Tanda panah pada menu yang mempunyai sub menu #DD3D36 */
			ul.menu-horizontal >li >a >span.arrow {
				width:0;
				height: 0;
				border:5px solid transparent;
				border-top:7px solid #eee;
				position: absolute;
				right: 5px;
				top:17px;
				z-index: 
			}

			/*Style tanda panah pada sub menu level 1 dan level 2*/
			ul.menu-horizontal li ul li span.arrow {
				width:0;
				height: 0;
				border:5px solid transparent;
				border-left:7px solid #eee;
				position: absolute;
				right: 5px;
				top:17px;
				z-index: 
			}


			/*Menyembunyikan sub menu ketika tidak dihover*/
			ul.submenu {
				position: absolute;
				display: none;
			}

			ul.submenu li {
				position: relative;
			}

			/*untuk menciptakan efek animasi ketika dihover*/
			@-webkit-keyframes mantul-vertikal {
				0%{top: -300px;opacity: 0;}
				50%{top: 120%;opacity: 1;}
				75%{top: 80%;opacity: 1;}
				100%{opacity: 1;top:100%;}
			}
			@keyframes mantul-vertikal {
				0%{top: -300px;opacity: 0;}
				50%{top: 120%;opacity: 1;}
				75%{top: 80%;opacity: 1;}
				100%{opacity: 1;top:100%;}
			}
			@-webkit-keyframes mantul-horizontal {
				0%{left:300%;opacity: 0}
				50%{left: 80%;opacity: 1;}
				75%{left: 110%;opacity: 1;}
				100%{left:100%;opacity: 1}
			}
			@keyframes mantul-horizontal {
				0%{left:300%;opacity: 0}
				50%{left: 80%;opacity: 1;}
				75%{left: 110%;opacity: 1;}
				100%{left:100%;opacity: 1}
			}
			
			/*Menampilkan sub menu level 1 ketika menu di hover*/
			ul.menu-horizontal li:hover ul.level-1 {
				min-width: 150px;
				display: block;
				top:100%;
				-webkit-animation:mantul-vertikal 1s;
				animation:mantul-vertikal 1s;
			}

			/*Menampilkan sub menu level 1 ketika menu di hover*/
			ul.menu-horizontal li ul li:hover ul.level-2 {
				min-width: 150px;
				display: block;
				-webkit-animation:mantul-horizontal 1s;
				animation:mantul-horizontal 1s;
				top:0;
				left:100%;
			}

			/*Menampilkan sub menu level 1 ketika menu di hover*/
			ul.menu-horizontal li ul li ul li:hover ul.level-3 {
				min-width: 150px;
				display: block;
				-webkit-animation:mantul-horizontal 1s;
				animation:mantul-horizontal 1s;
				top:0;
				left:100%;

			}
	</style>

</head>
<body> 

<!-- <table width="10%" border="0" align="center" cellpadding="5" cellspacing="2">
  <tr>
    <td height="219" colspan="3"><img src="" width="214" height="210" align="middle" /></td>
  </tr>
</table> -->
<table width="343" border="0" align="center" cellpadding="0" cellspacing="1">
	<tr><td> <br/> </td></tr>
	<tr>
		<td width="341" align="center" valign="middle"><font size="+2"><b>SISTEM INFORMASI</b></font></td>
	</tr>
	<tr>
    <td align="center" valign="middle"><font size="+3"><b>SS Rental Game Console</b></font></td>
	</tr>
</table><br />
<table align="center">
	<tr>
		<td>
         <div class="menu-wrapper">
        	<ul class="menu-horizontal">
				<li><a href="beranda.php">Beranda</a></li>
				<li><a href="#">Petugas<span class="arrow"></span></a>
                		<ul class="submenu level-1">
                             <li><a href="registrasipetugas.php">Registrasi Petugas</a></li>
                             <li><a href="datapetugas.php">Data Petugas</a></li>
                      	</ul>
              </li>
                <li><a href="#">Console<span class="arrow"></span></a>
                		<ul class="submenu level-1">
                             <li><a href="registrasiconsole.php">Registrasi Console</a></li>
                             <li><a href="dataconsole.php">Data Console</a></li>
                      	</ul>
                </li>
               <li><a href="#">Pelanggan<span class="arrow"></span></a>
                      <ul class="submenu level-1">
                             <li><a href="registrasipelanggan.php">Registrasi Pelanggan</a></li>
                             <li><a href="datapelanggan.php">Data Pelanggan</a></li>

                             </li>
                      </ul>
               </li>
               <li><a href="#">Rent<span class="arrow"></span></a>
                		<ul class="submenu level-1">
                             <li><a href="registrasirental.php">Registrasi Rental</a></li>
                             <li><a href="datarental.php">Data Rental</a></li>
                             <!--<li><a href="#"> ... <span class="arrow"></span></a> </li> --> 
                      	</ul>
              </li>
				<li><a href="#">Laporan<span class="arrow"></a>
						<ul class="submenu level-1">
								<li><a href="lapdatapetugas.php">LD Petugas</a></li>
								<li><a href="lapdataconsole.php">LD Console</a></li>
								<li><a href="lapdatapelanggan.php">LD Pelanggan</a></li>
								<li><a href="lapdatarental.php">LD Perntalan</a></li>
                      	</ul>
				</li>
                <li><a href="about.php">About</a></li>
        	</ul>
        </div>
        </td>
	</tr>
</table>
<!-- Akhir dari menu dropdown-->
<br />

<!-- koneksi ken ka databse -->
  <?php
	$no_rental = $_GET['no_rental'];
	$conn = mysqli_connect ("localhost", "root", "", "rentalconsole");
	if (mysqli_connect_errno()) {
		echo "Koneksi ke Server gagal";
		exit();
	}
	$query = "SELECT tgl_pinjam, tgl_kembali, no_console, no_pelanggan, ket_rental FROM rental WHERE no_rental = '$no_rental' " ;
	$result = mysqli_query($conn, $query);
	if ($result) {
		$row = mysqli_fetch_array($result);
	}	
?>

<!-- Awal form input pasien-->
<form action="updaterental.php" method="post">
<table align="center" cellpadding="5">
	<tr>
			<th align="left"> Number </th>
			<td align="center"> :</td>
			<td >	<?php echo $no_rental; ?> 
					<input name="no_rental" type="hidden" 
					value="<?php echo $no_rental; ?>"> </td>
		</tr>	
	
	<tr>
		<th align="left"> Tanggal Pinjam </th>
		<td> : </td>
		<td>  
				<input name="tgl_pinjam" type="date" size="30" value="<?php echo $row['tgl_pinjam']; ?>" >
		</td>
	</tr>
	<tr>
		<th align="left"> Tanggal Kembali </th>
		<td> : </td>
		<td>  
				<input name="tgl_kembali" type="date" size="30" value="<?php echo $row['tgl_kembali']; ?>">
		</td>
	</tr>
	<tr>	
		<th align="left"> Kode Console </th>
		<td> : </td>
		<td>  
				
				<?php
					//file 
					$conn = mysql_connect("localhost","root","");
					mysql_select_db("rentalconsole",$conn);

				?>
					
				<?php
					//mencari semua data 
					$subquery = "select no_console from rental";
					$sql = "select * from console where no_console not in ({$subquery})";
					$result = mysql_query($sql);
				?>
				<?php
					while($console = mysql_fetch_array($result)){
						//membut checkbox
						
						echo '<input type="checkbox" name="no_console" value="'.$console['no_console'].'"/>';
						echo ' CG '.$console['no_console'].'</br>';
					}
				?>
				
				
			<!--	<input name="pass_petugas" type="password" size="20" value="<?php echo $row['user_petugas']; ?>">	-->  
		</td>
	</tr>
	<tr>	
		<th align="left"> ID Number </th>
		<td> : </td>
		<td>  
				<input name="no_pelanggan" type="text" size="20" value="<?php echo $row['no_pelanggan']; ?>" > 
		</td>
	</tr>
	<tr>	
		<th align="left"> Waktu / Keterangan </th>
		<td> : </td>
		<td>  
				<input name="ket_rental" type="text" size="40" height="30" value="<?php echo $row['ket_rental']; ?>" > 
		</td>
	</tr>
	<tr>	
		<td colspan="3"> <br/></td>
	</tr>
	<tr>	
		<td colspan="3" align="right"> 
			
			<input name="btnSubmit" value="Simpan" type="submit">&nbsp;&nbsp;
			<input name="btnReset" value="Clear" type="reset">
		
		</td>
	</tr>
</table>
</form>
<!-- Akhir dari form input petugas -->

<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<br />
<br />



</body>
</html>
