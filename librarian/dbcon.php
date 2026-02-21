<?php
$con = mysqli_connect("localhost","root","","eb_lms");

if(!$con){
    die("Database connection failed: " . mysqli_connect_error());
}
?>