<?php
include 'conn.php';

$id=$_GET['id'];
$sql=$_GET['id'];
$sql = "SELECT * FROM clas WHERE id=$id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>

<form action="update_student.php?id=<?php echo $id; ?>" method="POST">
    Name: <input type="text" name="name" value="<?php echo $row['name']; ?>"><br>
    Age: <input type="number" name="age" value="<?php echo $row['age']; ?>"><br>
    <input type="submit" name="update" value="Update">
 </form>


