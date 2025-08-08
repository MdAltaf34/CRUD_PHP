<?php
include 'connection.php';
?>
<a href="index.html">Home</a>

<table border="1px">
    <tr>
        <th>name</th>
        <th>email</th>
        <th>age</th>
        <th>gender</th>
        <th>address</th>
        <th colspan="2">action</th>
    </tr>
    <?php
    $query = "SELECT * FROM student";
    $data = mysqli_query($con, $query);
    $result = mysqli_num_rows($data);
    if ($result) {
        while ($row = mysqli_fetch_array($data)) {
    ?>
            <tr>
                <td>
                    <?php echo $row['name']; ?>
                </td>
                <td>
                    <?php echo $row['email']; ?>
                </td>
                <td>
                    <?php echo $row['age']; ?>
                </td>
                <td>
                    <?php echo $row['gender']; ?>
                </td>
                <td>
                    <?php echo $row['address']; ?>
                </td>
                <td><a href="update.php?id=<?php echo $row['id']; ?>">Edit</a>

                </td>
                <td>
                    <a onclick="return confirm('Are sure you want to delete')" href="delete.php?id=<?php echo $row['id']; ?>"> Delete</a>
                </td>
            </tr>
        <?Php
        }
    } else {
        ?>
        <tr>
            <td>NO RECORD</td>
        </tr>
    <?php
    }
    ?>
</table>