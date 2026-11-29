<?php
include "koneksi.php";
function anti_injection($data){
  	$filter = mysql_real_escape_string(stripslashes(strip_tags(htmlspecialchars($data,ENT_QUOTES))));
  	return $filter;
}
$username 	= anti_injection($_POST['user']);
$password   = anti_injection($_POST['pwd']);
if (!ctype_alnum($username) OR !ctype_alnum($password)){ echo"<script>alert('Maaf Anda tidak dapat login');
window.location='../index.html'</script>";} //iyeu lamun t jadi login
 else { 
$pass5   = anti_injection(md5($password));
		
		echo"<script>alert('Anda berhasil login ^.^!');window.location='datarental.php'</script>"; // iyeu lamun login
	}
?>