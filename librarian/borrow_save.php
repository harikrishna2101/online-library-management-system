<?php
include('dbcon.php');

$id        = $_POST['selector'] ?? [];
$member_id = $_POST['member_id'] ?? '';
$due_date  = $_POST['due_date'] ?? '';

// if no books selected
if(empty($id)){
    header("location: borrow.php");
    exit();
}

// ✅ INSERT INTO borrow table
mysqli_query($con,
    "INSERT INTO borrow (member_id,date_borrow,due_date)
     VALUES ('$member_id',NOW(),'$due_date')"
) or die(mysqli_error($con));

// ✅ GET LAST INSERTED ID (better than old select DESC)
$borrow_id = mysqli_insert_id($con);

// insert each selected book
$N = count($id);

for($i=0; $i<$N; $i++){

    mysqli_query($con,
        "INSERT INTO borrowdetails (book_id,borrow_id,borrow_status)
         VALUES ('$id[$i]','$borrow_id','pending')"
    ) or die(mysqli_error($con));
}

// redirect back
header("location: borrow.php");
exit();
?>