<?php 
include('header.php');
include('session.php');
include('navbar_books.php');
include('dbcon.php'); // ⭐ VERY IMPORTANT
?>

<div class="container">
<div class="margin-top">
<div class="row">	
<div class="span12">	

<div class="alert alert-danger">Add Books</div>
<p><a href="books.php" class="btn-default">
<i class="icon-arrow-left icon-large"></i>&nbsp;Back</a></p>

<div class="addstudent">
<div class="details">Please Enter Details Below</div>		

<form class="form-horizontal" method="POST" action="books_save.php">

<div class="control-group">
<label class="control-label">Book_title:</label>
<div class="controls">
<input type="text" class="span4" name="book_title" placeholder="Book Title" required>
</div>
</div>

<div class="control-group">
<label class="control-label">Category</label>
<div class="controls">
<select name="category_id" required>
<option value="">Select Category</option>

<?php
// ⭐ FIXED MYSQLI QUERY
$cat_query = mysqli_query($con,"SELECT * FROM category") or die(mysqli_error($con));
while($cat_row = mysqli_fetch_array($cat_query)){
?>
<option value="<?php echo $cat_row['category_id']; ?>">
<?php echo $cat_row['classname']; ?>
</option>
<?php } ?>

</select>
</div>
</div>

<div class="control-group">
<label class="control-label">Author:</label>
<div class="controls">
<input type="text" class="span4" name="author" placeholder="Author" required>
</div>
</div>

<div class="control-group">
<label class="control-label">Book Copies:</label>
<div class="controls">
<input type="number" class="span1" name="book_copies" required>
</div>
</div>

<div class="control-group">
<label class="control-label">Book Publication:</label>
<div class="controls">
<input type="text" class="span4" name="book_pub" placeholder="Book Publication" required>
</div>
</div>

<div class="control-group">
<label class="control-label">Publisher Name:</label>
<div class="controls">
<input type="text" class="span4" name="publisher_name" required>
</div>
</div>

<div class="control-group">
<label class="control-label">ISBN:</label>
<div class="controls">
<input type="text" class="span4" name="isbn" required>
</div>
</div>

<div class="control-group">
<label class="control-label">Copyright Year:</label>
<div class="controls">
<input type="text" name="copyright_year" required>
</div>
</div>

<div class="control-group">
<label class="control-label">Status:</label>
<div class="controls">
<select name="status" required>
<option value="">Select Status</option>
<option>New</option>
<option>Old</option>
<option>Lost</option>
<option>Damage</option>
<option>Subject for Replacement</option>
</select>
</div>
</div>

<div class="control-group">
<div class="controls">
<button name="submit" type="submit" class="btn btn-default">
<i class="icon-save icon-large"></i>&nbsp;Save
</button>
</div>
</div>

</form>
</div>

</div>
</div>
</div>
</div>

<?php include('footer.php') ?>