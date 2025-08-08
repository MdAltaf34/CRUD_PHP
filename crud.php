<?php
include 'connection.php';



if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'])) {
$name = $_POST['name'];
$email = $_POST['email'];
$age = $_POST['age'];
$gender = $_POST['gender'];
$address = $_POST['address'];

if ($_POST['action'] == 'create') {
        $query = "INSERT INTO `students`(`name`,`email`,`age`,`gender`,`address`)VALUES('$name','$email','$age','$gender','$address')";
        $res = mysqli_query($con, $query);
echo "New record created successfully";
}

}

?>




