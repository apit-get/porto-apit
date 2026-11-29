<?php
if ( isset($_POST[ 'btnSubmit' ] ) ) {
		$no_pelanggan = $_POST['no_pelanggan'];
		$nama_pelanggan = $_POST['nama_pelanggan'];
		$kontak_pelanggan = $_POST['kontak_pelanggan'];
		$alamat_pelanggan = $_POST['alamat_pelanggan'];
		$ket_pelanggan = $_POST['ket_pelanggan'];
		
	$conn = mysqli_connect("localhost", "root", "", "rentalconsole");
	if (mysqli_connect_errno() ) {
		echo "Koneksi ke Server gagal";
		exit();
		}
	$sql = "UPDATE pelanggan SET nama_pelanggan='$nama_pelanggan', kontak_pelanggan='$kontak_pelanggan', alamat_pelanggan='$alamat_pelanggan', ket_pelanggan='$ket_pelanggan' WHERE no_pelanggan='$no_pelanggan' ";
	
	
	mysqli_query($conn, $sql);
echo"<script>confirm('Oke Data Diperbaharui'); window.location='datapelanggan.php'</script>";
}
?>