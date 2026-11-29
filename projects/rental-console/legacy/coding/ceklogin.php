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

if (isset($_POST['login'])){
	$user = $_POST['user'];
	$pwd = $_POST['pwd'];
	
	//require('koneksi.php');
	
	$query = "select nama_petugas from petugas where user_petugas='$user' and pass_petugas= md5('$pwd')";
	$result = mysqli_query($conn, $query);
	$num = mysqli_num_rows($result);
	
/*	if ($num == 1) {
		list($nama) = mysqli_fetch_array($result);
		echo"<script>alert('Anda berhasil login ^.^!');window.location='coding/datarental.php'</script>";
		
	} else {
		header("Location:"."index.html");
		
	}
	
} 	*/ //akhir if pertama
include "koneksi.php";

function anti_injection($data){
  	$filter = mysql_real_escape_string(stripslashes(strip_tags(htmlspecialchars($data,ENT_QUOTES))));
  	return $filter;

if (!ctype_alnum($user) OR !ctype_alnum($pwd)){ echo"<script>alert('Maaf Anda tidak dapat login');
window.location='index.html'</script>";} //iyeu lamun t jadi login
 else { 
$pass5   = anti_injection(md5($pwd));
		
		echo"<script>alert('Anda berhasil login ^.^!');window.location='coding/datarental.php'</script>"; // iyeu lamun login
	}

?>