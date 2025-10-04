<?php
include 'conn.php';

$id = $_GET['id'];
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM clas WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        header("Location: list.php"); // Redirect back to list
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>