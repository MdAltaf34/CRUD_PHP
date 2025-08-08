<?php include 'connection.php';
$id = $_GET['id'];
$select = "SELECT * FROM student WHERE id='id'";
$data = mysqli_query($con, $select);
$row = mysqli_fetch_array($data);

?>
<div>
    <form action="" method="post">
        <input value="<?php echo $row['firstname'] ?>" type="text" id="name" name="name" placeholder="Nmae" required> <br>
        <input value="<?php echo $row['email'] ?>" type="email" id="email" name="email" placeholder="email" required> <br>
        <input value="<?php echo $row['age'] ?>" type=" number" name="age" placeholder="age"> <br>
        <input value="<?php echo $row['gender'] ?>" type=" number" name="age" placeholder="age"> <br>
        <input value="<?php echo $row['address'] ?>" type="textarea" name="address" placeholder="address"> <br>

        <input type="submit" name="update_btn" value="Update">
        <button> <a href="view.php"> Back</a></button>
    </form>
</div>
<?php
if (isset($_POST['update_btn'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $address = $_POST['address'];

   
    $query = "INSERT INTO `students`(`name`,`email`,`age`,`gender`,`address`)VALUES('$name','$email','$age','$gender','$address')";

    $res = mysqli_query($con, $query);
}
?>


