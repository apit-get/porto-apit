<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head> 

<title>SS Rental</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<link rel="shortcut icon" href="../gambar/Joystick.ico"/>
	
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
			/*Style menu horizontal*/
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
			/*Style Tanda panah pada menu yang mempunyai #00913f sub menu #DD3D36 #333 */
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
    <td align="center" valign="middle"><font size="+3"><b>SS Rental Game Console </b></font></td>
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
                             <li><a href="registrasirental.php">Registrasi Rental </a></li>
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

<?php
		$dbname = "rentalconsole";
		$host = "localhost";
		$username ="root";
		$passwd = "";
		
		$conn = mysqli_connect ($host, $username, $passwd, $dbname);
		if (mysqli_connect_errno() ) {
			echo "Koneksi ke server gagal dilakukan .";
			exit();
		}
		$query ="select * " .
				"from rental order by no_rental";
		$result = mysqli_query($conn, $query);
		
		if ($result) {
			?>

<!-- Awal tabel na-->
<table width="80%" height="365" border="3" align="center" cellpadding="5" cellspacing="20" background="#">			
	<tr>
            <td height="50" colspan="2" align="center" valign="middle" bgcolor="#FFFFFF"><p><strong><i><h2>Data Rental</h2></i> </strong></p></td>
	</tr>
	<tr>       
          <td height="71" colspan="2" align="center" valign="middle"  bgcolor="#FFFFFF"> <!-- Awal td tabel na-->
			

<form action="deleterental.php" method="post">			
<table border="1" align="center" cellspacing="5" cellpadding="5" >
						<tr>
							<th width="95"> Number</th>
							<th width="145"> Tgl. Pinjam </th>
							<th width="110"> Tgl. Kembali </th>
							<th width="110"> Kode </th>
							<th width="120"> ID Pelanggan </th>
							<th width="180"> Waktu / Keterangan </th>
							<th width="50"> ? </th> 
						</tr>
					<?php //awal dari sintak php2 deletepetugas
					while ($row = mysqli_fetch_row($result)) {
					?> 	<!-- Akhir dari sintak php2-->
					
						<tr align="center">
							<?php //awal sintak php3
							$no_rental = $row[0];
							$tgl_pinjam = $row[1];
							$tgl_kembali = $row[2];
							$no_console = $row[3];
							$no_pelanggan = $row[4];
							$ket_rental = $row[5];
							?> <!-- Akhir dari sintak php3-->
							<td> &nbsp  <?php echo $no_rental; ?> </td>
							<td> &nbsp <a href="form_updaterental.php?no_rental= <?php echo $no_rental;?>" style="text-decoration:none;"> <?php echo $tgl_pinjam; ?> </a></td>
							<td> &nbsp<?php echo $tgl_kembali; ?> </td>
							<td> GC &nbsp<?php echo $no_console; ?> </td>
							<td> L &nbsp<?php echo $no_pelanggan; ?> </td>
							<td> &nbsp<?php echo $ket_rental; ?>  </td>
							<td align="center"> <input name="data[]" type="checkbox" Value=" <?php echo $no_rental;?> " > </td>
						</tr>
						<?php //awal sintak php4
					}	
						?> 	<!-- Akhir dari sintak php4-->
						<tr><td colspan="7" align="center" border="0%">  </td>	</tr>
						<tr>	<td colspan="6" align="center">  <b>Keterangan :</b> Silakan pilih Tanggal Pinjam untuk edit   </td>
								<td align="center" cellspacing="3" > <input type="submit" name="btnSubmit" value="Hapus">		</td>
						</tr>
						
					</table>
<p>
  <?php 
			mysqli_free_result($result);
		}
	mysqli_close ($conn);	
	?>
</form>
<!-- Akhir td tabel na-->	
</td> </tr>	
</table> <!-- akhir table na coy -->

<!--	
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<br />
<br />
-->


</body>
</html>
