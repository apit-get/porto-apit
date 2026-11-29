<?php
if ( isset($_POST[ 'btnSubmit' ] ) ) {
		$id_petugas = $_POST['id_petugas'];
		$nama_petugas = $_POST['nama_petugas'];
		$user_petugas = $_POST['user_petugas'];
		$pass_petugas = $_POST['pass_petugas'];
		$kontak = $_POST['kontak'];
		$alamat = $_POST['alamat'];
	
	$conn = mysqli_connect("localhost", "root", "", "rentalconsole");
	if (mysqli_connect_errno() ) {
		echo "Koneksi ke Server gagal";
		exit();
		}
	$sql = "UPDATE petugas SET nama_petugas='$nama_petugas', user_petugas='$user_petugas', pass_petugas='$pass_petugas', kontak_petugas='$kontak', alamat_petugas='$alamat' WHERE id_petugas='$id_petugas' ";
	
	
	mysqli_query($conn, $sql);
echo"<script>confirm('Oke Data Diperbaharui'); window.location='datapetugas.php'</script>";
}
?>