<?php
session_start();
include('dbcon.php');

// LOGIN LOGIC
if(isset($_POST['submit'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($con,$query) or die(mysqli_error($con));

    $num_row = mysqli_num_rows($result);
    $row = mysqli_fetch_array($result);

    if($num_row > 0){
        $_SESSION['id'] = $row['user_id'];
        header("Location: dashboard.php");
        exit();
    }
}
?>

<?php include('header.php'); ?>

<!-- ⭐ NAVBAR DIRECTLY HERE -->
<div class="top-navbar">
    <div class="nav-title">
        Online Library Management System
    </div>
</div>

<style>
.top-navbar{
    width:100%;
    background:#f5f5f5;
    padding:15px 20px;
    border-bottom:1px solid #ddd;
}

.nav-title{
    font-size:34px;
    font-weight:bold;
    color:#2c7be5;
    letter-spacing:2px;
}
</style>

<div class="container">
    <div class="margin-top">
        <div class="row"> 
            <div class="span12">

                <div class="login">
                    <div class="log_txt">
                        <p><strong>Please Enter the Details Below..</strong></p>
                    </div>

                    <form class="form-horizontal" method="POST">

                        <div class="control-group">
                            <label class="control-label">Username</label>
                            <div class="controls">
                                <input type="text" name="username" required>
                            </div>
                        </div>

                        <div class="control-group">
                            <label class="control-label">Password</label>
                            <div class="controls">
                                <input type="password" name="password" required>
                            </div>
                        </div>

                        <div class="control-group">
                            <div class="controls">
                                <button name="submit" type="submit" class="btn">Submit</button>
                            </div>
                        </div>

<?php
if(isset($_POST['submit']) && $num_row == 0){
    echo '<div class="alert alert-danger">Access Denied</div>';
}
?>

                    </form>
                </div>

            </div>      
        </div>
    </div>
</div>

<?php include('footer.php'); ?>