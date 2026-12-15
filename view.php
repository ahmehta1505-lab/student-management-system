
<?php
include 'includes/db.php';

$sql = "SELECT * FROM students";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Students</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h2>Student Records</h2>

<table border="1" cellpadding="10">



<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Course</th>
    <th>Action</th>
</tr>

<?php
while ($row = mysqli_fetch_assoc($result)) {
?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['Name']; ?></td>
    <td><?php echo $row['Email']; ?></td>
    <td><?php echo $row['Phone']; ?></td>
    <td><?php echo $row['Course']; ?></td>
    <td>
    <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>

    |

    <a href="delete.php?id=<?php echo $row['id']; ?>"
       onclick="return confirm('Are you sure you want to delete this student?')">
       Delete
    </a>
</td>
</tr>

<?php
}
?>

</table>

</body>
</html>
