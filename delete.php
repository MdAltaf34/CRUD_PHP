<?php
include 'connection.php';
$id = $_GET['id'];
$query = "DELETE from student WHERE id='id'";
$data = mysqli_query($con, $query);
if ($data) {
?>
    <script type="text/javascript">
        alert("Data deleted successfully");
       
    </script>
<?php
} else {
?>
    <script type="text/javascript">
        alert("Please try again");
    </script>
<?php
}
?>