<?php
$connection = mysqli_connect("localhost", "root", "", "dp_apotek");
if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}
?>