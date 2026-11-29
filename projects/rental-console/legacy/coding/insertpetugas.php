<?php
	if (isset($_POST['btnSubmit'])) {
		
		$nama_petugas = $_POST['nama_petugas'];
		$user_petugas = $_POST['user_petugas'];
		$pass_petugas = $_POST['pass_petugas'];
		$kontak = $_POST['kontak'];
		$alamat = $_POST['alamat'];
	
	$conn = mysqli_connect("localhost", "root", "", "rentalconsole");
		if (mysqli_connect_errno() ) {
			echo "Koneksi ke server gagal dilakukan .";
			exit();
		}	
	
	$sql = "INSERT INTO petugas (nama_petugas, user_petugas, pass_petugas, kontak_petugas, alamat_petugas)". 
			"VALUES ('$nama_petugas', '$user_petugas', '$pass_petugas', '$kontak', '$alamat')";
			
	mysqli_query($conn, $sql);
	echo"<script>confirm('Alhamdulillah Data Disimpan'); window.location='datapetugas.php'</script>";
	
	}
	
	
?>