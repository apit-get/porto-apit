<?php
if ( isset($_POST[ 'btnSubmit' ] ) ) {
		$no_console = $_POST['no_console'];
		$nama_console = $_POST['nama_console'];
		$merk_console = $_POST['merk_console'];
		$ket_console = $_POST['ket_console'];
	
	$conn = mysqli_connect("localhost", "root", "", "rentalconsole");
	if (mysqli_connect_errno() ) {
		echo "Koneksi ke Server gagal";
		exit();
		}
	$sql = "UPDATE console SET nama_console='$nama_console', merk_console='$merk_console', ket_console='$ket_console' WHERE no_console='$no_console' ";
	
	
	mysqli_query($conn, $sql);
echo"<script>confirm('Oke Data Diperbaharui'); window.location='dataconsole.php'</script>";
}
?>