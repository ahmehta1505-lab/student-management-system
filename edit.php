
<?php
include 'includes/db.php';

// Get student ID
$id = $_GET['id'];

// Get student details
$sql = "SELECT * FROM students WHERE id = $id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

// Update student
if (isset($_POST['update'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];

    $sql = "UPDATE students SET
            Name='$name',
            Email='$email',
            Phone='$phone',
            Course='$course'
            WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        header("Location: view.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="css/style.css">
    <title>Edit Student</title>
</head>
<body>

<h2>Edit Student Details</h2>

<form method="POST">

    Name:
    <input type="text" name="name"
    value="<?php echo htmlspecialchars($row['Name']); ?>" required>
    <br><br>

    Email:
    <input type="email" name="email"
    value="<?php echo htmlspecialchars($row['Email']); ?>" required>
    <br><br>

    Phone:
    <input type="text" name="phone"
    value="<?php echo htmlspecialchars($row['Phone']); ?>" required>
    <br><br>

    Course:
    <input type="text" name="course"
    value="<?php echo htmlspecialchars($row['Course']); ?>" required>
    <br><br>

    <button type="submit" name="update">Update Student</button>

</form>

</body>
</html>
