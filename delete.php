
<?php

include 'includes/db.php';

$id = $_GET['id'];

$sql = "DELETE FROM students WHERE id = $id";

if (mysqli_query($conn, $sql)) {
    header("Location: view.php");
    exit();
} else {
    echo "Error: " . mysqli_error($conn);
}

?>

