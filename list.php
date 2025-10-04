<?php
$servername="localhost";
$username="root";
$password="";
$database="student";

$conn=mysqli_connect($servername,$username,$password,$database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
$sql = "SELECT * FROM clas where age > 18";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>student record</h2>
    <table border="1" cellpadding="5" >
        <tr>
             <th>id</th> 
            <th>name</th>
            <th>age</th>
            <th>action</th>
        </tr>
        <?php
        if(mysqli_num_rows($result) > 0){
            while($row=mysqli_fetch_assoc($result)){
                echo "<tr>";
                    // echo "<td>" . $row["id"] . "</td>";
                    echo "<td>" . $row['id'] . "</td>";
                    echo "<td>" . $row['name'] . "</td>";
                    echo "<td>" . $row['age'] . "</td>";
                    echo"<td>";
                    echo "  <a href='delete.php?id=" . $row['id'] . " ' >
            <button onclick='return confirm(\"Are you sure?\")'>delete</button>
            </a>";
             echo "<a href='edit.php?id=" . $row['id'] . "'>
        <button>Edit</button>
      </a>";
            echo "</td>";
                echo "</tr>";
            }
            
        }
        else{
                echo "<td colspan='3'>No students found </td>";
            }
            
    //         echo "<a href='edit.php?age=" . $row['age'] . "'>
    //     <button>Edit</button>
    //   </a>";

        ?>
    </table>
</body>
</html>