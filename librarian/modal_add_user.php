<?php include('dbcon.php'); ?> <!-- database connection -->

<div id="add_user" class="modal hide fade" tabindex="-1" role="dialog">
    <div class="modal-body">
        <div class="alert alert-info"><strong>Add User</strong></div>

        <form class="form-horizontal" method="post">

            <div class="control-group">
                <label class="control-label">Username</label>
                <div class="controls">
                    <input type="text" name="username" placeholder="Username" required>
                </div>
            </div>

            <div class="control-group">
                <label class="control-label">Password</label>
                <div class="controls">
                    <input type="password" name="password" placeholder="Password" required>
                </div>
            </div>

            <div class="control-group">
                <label class="control-label">Firstname</label>
                <div class="controls">
                    <input type="text" name="firstname" placeholder="Firstname" required>
                </div>
            </div>

            <div class="control-group">
                <label class="control-label">Lastname</label>
                <div class="controls">
                    <input type="text" name="lastname" placeholder="Lastname" required>
                </div>
            </div>

            <div class="control-group">
                <div class="controls">
                    <button name="submit" type="submit" class="btn btn-success">
                        <i class="icon-save icon-large"></i>&nbsp;Save
                    </button>
                </div>
            </div>

        </form>
    </div>

    <div class="modal-footer">
        <button class="btn" data-dismiss="modal">
            <i class="icon-remove icon-large"></i>&nbsp;Close
        </button>
    </div>
</div>

<?php
// ===== INSERT USER (UPDATED FOR PHP 8) =====
if (isset($_POST['submit'])){

    $username  = $_POST['username'];
    $password  = $_POST['password'];
    $firstname = $_POST['firstname'];
    $lastname  = $_POST['lastname'];

    $query = "INSERT INTO users (username,password,firstname,lastname)
              VALUES ('$username','$password','$firstname','$lastname')";

    mysqli_query($con,$query) or die(mysqli_error($con));
}
?>