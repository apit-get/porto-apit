<?php
	if (isset($_POST['btnSubmit'])) {
		
		$nama_pelanggan = $_POST['nama_pelanggan'];
		$kontak_pelanggan = $_POST['kontak_pelanggan'];
		$alamat_pelanggan = $_POST['alamat_pelanggan'];
		$ket_pelanggan = $_POST['ket_pelanggan'];
	
	$conn = mysqli_connect("localhost", "root", "", "rentalconsole");
		if (mysqli_connect_errno() ) {
			echo "Koneksi ke server gagal dilakukan .";
			exit();
		}	
	
	$sql = "INSERT INTO pelanggan (nama_pelanggan, kontak_pelanggan, alamat_pelanggan, ket_pelanggan)". 
			"VALUES ('$nama_pelanggan', '$kontak_pelanggan', '$alamat_pelanggan', '$ket_pelanggan')";
			
	mysqli_query($conn, $sql);
	echo"<script>confirm('Alhamdulillah Data Disimpan'); window.location='datapelanggan.php'</script>";
	
	}
	
	
?>