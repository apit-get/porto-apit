<?php
if ( isset($_POST[ 'btnSubmit' ] ) ) {
	$data = $_POST['data'];
	
	$conn = mysqli_connect("localhost", "root", "", "rentalconsole");
	if (mysqli_connect_errno() ) {
		echo "Koneksi ke Server gagal";
		exit();
		}
		
	for ( $i=0;$i<sizeof($data);$i++) { 	
	$sql = "DELETE FROM pelanggan".
		"	WHERE no_pelanggan='$data[$i]' ";
			
	mysqli_query($conn, $sql);
	}
	
echo"<script>confirm('Emh Data Dihapus -_- '); window.location='datapelanggan.php'</script>";
}
?>