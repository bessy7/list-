<?php
$servername = "localhost";
$username = "root"; // default XAMPP username
$password = "";     // default XAMPP password
$database = "student";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $database);

// Check connection
// if (!$conn) {
//     die("Connection failed: " . mysqli_connect_error());
// }
// echo "Connected successfully";

if(isset($_POST["signup"])){
    $name=$_POST["name"];
    $age=$_POST["age"];
$query="INSERT into clas (name,age)values('$name','$age')";
if(mysqli_query($conn,$query)){
    echo "Signup successfull";
}
else{
    echo "Error";
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <body>
    </head>
    <form action="sign.php" method="post">
        <label for="name">NAMe:</label>
        <input type="text" name="name">
        <label for="age">AGE</label>
        <input type="number" name="age">
        <input type="submit" name="signup" value="submit">
        
    </form>
</body>
</html>