<?php 

define("DB_HOST", "localhost");
define("DB_NAME", "rentalconsole");
define("DB_USER", "root");
define("DB_PASS", "");

$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($mysqli->connect_errno) {
    echo "Failed to connect to MySQL: (" . $mysqli->connect_errno . ") " . $mysqli->connect_error;
}

	// $query = "select nama_petugas from petugas where user_petugas='$user' and pass_petugas= md5('$pwd')";
	// $result = mysqli_query($conn, $query);
	// $num = mysqli_num_rows($result);
	
/* Please remove on production */
mysqli_report(MYSQLI_REPORT_ERROR);
