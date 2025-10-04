<?php
include 'conn.php';
if(isset($_POST['update'])){
    $name= $_POST['name'];
    $age=$_POST['age'];
    $id=$_GET['id'];

    $sql="update clas set name='$name',age=$age where id=$id";
    if(mysqli_query($conn,$sql)){
        header("location:list.php");
        exit();
    }
    else{
        echo "Error updating record" . mysqli_error($conn);
    }
}
mysqli_close($conn);
?>