<?php
	if (isset($_POST['btnSubmit'])) {
		
		$nama_console = $_POST['nama_console'];
		$merk_console = $_POST['merk_console'];
		$ket_console = $_POST['ket_console'];
	
	$conn = mysqli_connect("localhost", "root", "", "rentalconsole");
		if (mysqli_connect_errno() ) {
			echo "Koneksi ke server gagal dilakukan .";
			exit();
		}	
	
	$sql = "INSERT INTO console (nama_console, merk_console, ket_console)". 
			"VALUES ('$nama_console', '$merk_console', '$ket_console')";
			
	mysqli_query($conn, $sql);
	echo"<script>confirm('Alhamdulillah Data Disimpan'); window.location='dataconsole.php'</script>";
	
	}
	
	
?>