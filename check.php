<?php
session_start();

$con = mysqli_connect("localhost","root","","id_card");

if(!$con){
    die("Connection failed");
}

$id = $_POST['id'];
$password = $_POST['password'];

$query = "SELECT * FROM login WHERE Id='$id'";
$result = mysqli_query($con,$query);

if($row = mysqli_fetch_assoc($result)){


    if($password == $row['password']){

        $_SESSION['student'] = $row;
        header("Location: idcard.php");
        exit();

    } else {
        echo "<h3 style='color:red;text-align:center;'>Wrong Password</h3>";
    }

} else {
    echo "<h3 style='color:red;text-align:center;'>Invalid ID</h3>";
}
?>