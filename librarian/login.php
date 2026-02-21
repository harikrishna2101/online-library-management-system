<?php
session_start();
include('dbcon.php');

if(isset($_POST['submit'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? AND password=?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if($row){
        $_SESSION['id'] = $row['user_id'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Access Denied";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Librarian Login</title>

<style>

body{
    background:#eee;
    font-family:Arial;
    margin:0;
}

/* center login */
.login-wrapper{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

/* login card */
.login-card{
    width:420px;
}

/* header */
.login-header{
    background:#8b1a1a;
    color:#fff;
    padding:15px;
    font-size:18px;
}

/* ⭐ BACKGROUND IMAGE (LOCAL FILE) */


input{
    width:100%;
    padding:8px;
    margin:10px 0;
    border-radius:4px;
    border:none;
}

button{
    padding:10px 20px;
    border:none;
    border-radius:20px;
    cursor:pointer;
}

</style>
</head>

<body>

<div class="login-wrapper">

<div class="login-card">

<div class="login-header">
Please Enter the Details Below..
</div>

<div class="login-body">

<?php if(isset($error)){ ?>
<div style="color:red;"><?php echo $error; ?></div>
<?php } ?>

<form method="post">

<label>USERNAME</label>
<input type="text" name="username" required>

<label>PASSWORD</label>
<input type="password" name="password" required>

<center>
<button type="submit" name="submit">Submit</button>
</center>

</form>

</div>
</div>
</div>

</body>
</html>