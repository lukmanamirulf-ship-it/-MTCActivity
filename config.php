<?php
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root'); // NAMA PHP MY ADMIN
define('DB_PASSWORD', ''); // PASWORD PHP MY ADMIN
define('DB_NAME', 'report_mtc'); //NAMA DATABASE

//HUBUNGKAN KE DATABASE
$db = mysqli_connect("localhost", "root", "", "report_mtc");

if ($db === false) {
    die("ERROR: Tidak dapat terhubung..." . mysqli_connect_error());
}
?>