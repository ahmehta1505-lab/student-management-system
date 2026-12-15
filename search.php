
<?php
include 'includes/db.php';

$result = null;

if (isset($_POST['search'])) {

    $keyword = $_POST['keyword'];

    $sql = "SELECT * FROM students
            WHERE Name LIKE '%$keyword%'
            OR Email LIKE '%$keyword%'";

    $result = mysqli_query($conn, $sql);
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="css/style.css">
    <title>Search Student</title>
</head>
<body>

<h2>Search Student</h2>

<form method="POST">
    <input type="text" name="keyword"
           placeholder="Enter student name or email" required>

    <button type="submit" name="search">Search</button>
</form>

<br>

<?php if ($result !== null) { ?>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Course</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>

<tr>
    <td><?php echo htmlspecialchars($row['id']); ?></td>
    <td><?php echo htmlspecialchars($row['Name']); ?></td>
    <td><?php echo htmlspecialchars($row['Email']); ?></td>
    <td><?php echo htmlspecialchars($row['Phone']); ?></td>
    <td><?php echo htmlspecialchars($row['Course']); ?></td>
</tr>

<?php } ?>

</table>

<?php } ?>

</body>
</html>
