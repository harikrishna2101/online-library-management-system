<?php 
include('dbcon.php'); // database connection

if (isset($_POST['submit'])){

    $book_title     = $_POST['book_title'];
    $category_id    = $_POST['category_id'];
    $author         = $_POST['author'];
    $book_copies    = $_POST['book_copies'];
    $book_pub       = $_POST['book_pub'];
    $publisher_name = $_POST['publisher_name'];
    $isbn           = $_POST['isbn'];
    $copyright_year = $_POST['copyright_year'];
    $status         = $_POST['status'];

    // ✅ UPDATED MYSQLI INSERT (PHP-8 compatible)
    mysqli_query($con,
        "INSERT INTO book 
        (book_title,category_id,author,book_copies,book_pub,publisher_name,isbn,copyright_year,date_added,status)
        VALUES
        ('$book_title','$category_id','$author','$book_copies','$book_pub','$publisher_name','$isbn','$copyright_year',NOW(),'$status')"
    ) or die(mysqli_error($con));

    header('location:books.php');
    exit();
}
?>