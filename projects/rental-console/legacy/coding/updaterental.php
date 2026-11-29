<?php
if ( isset($_POST[ 'btnSubmit' ] ) ) {
		$no_rental = $_POST['no_rental'];
		$tgl_pinjam = $_POST['tgl_pinjam'];
		$tgl_kembali = $_POST['tgl_kembali'];
		$no_console = $_POST['no_console'];
		$no_pelanggan = $_POST['no_pelanggan'];
		$ket_rental = $_POST['ket_rental'];
	
	$conn = mysqli_connect("localhost", "root", "", "rentalconsole");
	if (mysqli_connect_errno() ) {
		echo "Koneksi ke Server gagal";
		exit();
		}
	$sql = "UPDATE rental SET tgl_pinjam='$tgl_pinjam', tgl_kembali='$tgl_kembali', no_console='$no_console', no_pelanggan='$no_pelanggan', ket_rental='$ket_rental' WHERE no_rental='$no_rental' ";
	
	
	mysqli_query($conn, $sql);
echo"<script>confirm('Oke Data Diperbaharui'); window.location='datarental.php'</script>";
}
?>