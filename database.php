<?php

$dbname = "mytestdb";
$dbpass = "";
$dbserver = "localhost";
$dbuser = "root";

$conn = mysqli_connect($dbserver, $dbuser, $dbpass, $dbname);

if (!$conn) {
    die("Error: Could not connect to the database. " . mysqli_connect_error());
}

?>