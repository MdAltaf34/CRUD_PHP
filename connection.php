<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "student_DB";


$con = mysqli_connect($host, $user, $pass, $db);
if (!$con) {
    echo "DB NOT  Connected";
}
?>