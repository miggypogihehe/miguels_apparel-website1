<?php
$conn = mysqli_connect("localhost","root","","miguel_apparel");

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}
?>