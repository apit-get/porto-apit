<?php
	if (isset($_POST['btnSubmit'])) {
		
		$tgl_pinjam = $_POST['tgl_pinjam'];
		$tgl_kembali = $_POST['tgl_kembali'];
		$no_console = $_POST['no_console'];
		$no_pelanggan = $_POST['no_pelanggan'];
		$ket_rental = $_POST['ket_rental'];
	
	$conn = mysqli_connect("localhost", "root", "", "rentalconsole");
		if (mysqli_connect_errno() ) {
			echo "Koneksi ke server gagal dilakukan .";
			exit();
		}	
	
	$sql = "INSERT INTO rental (tgl_pinjam, tgl_kembali, no_console, no_pelanggan, ket_rental)". 
			"VALUES ('$tgl_pinjam', '$tgl_kembali', '$no_console', '$no_pelanggan', '$ket_rental')";
			
	mysqli_query($conn, $sql);
	echo"<script>confirm('Alhamdulillah Data Disimpan'); window.location='datarental.php'</script>";
	
	}
	
	
?>