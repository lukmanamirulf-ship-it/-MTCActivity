<?php
require "config.php";


$pic = $_GET['pic'];
$equipment = $_GET['equipment'];
$deskripsi = $_GET['deskripsi'];
$downttime = $_GET['downtime'];
$duration = $_GET['duration'];


$sql = "INSERT INTO datalog (pic, equipment, deskripsi, downtime, duration ) VALUES ('$pic', '$equipment', '$deskripsi', '$downtime', '$duration')";

if (mysqli_query($db, $sql)) {
    echo "Data berhasil disimpan";
} else {
    echo "Data gagal disimpan";
}




?>