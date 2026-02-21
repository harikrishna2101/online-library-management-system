<?php 
include('dbcon.php'); // database connection

if (isset($_POST['submit'])){

    $firstname  = $_POST['firstname'];
    $lastname   = $_POST['lastname'];
    $gender     = $_POST['gender'];
    $address    = $_POST['address'];
    $contact    = $_POST['contact'];
    $type       = $_POST['type'];
    $year_level = $_POST['year_level'];

    // UPDATED MYSQLI INSERT (PHP-8 COMPATIBLE)
    mysqli_query($con,
        "INSERT INTO member(firstname,lastname,gender,address,contact,type,year_level)
         VALUES('$firstname','$lastname','$gender','$address','$contact','$type','$year_level')"
    ) or die(mysqli_error($con));

    header('location:member.php');
    exit();
}
?>