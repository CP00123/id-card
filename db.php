<?php

$con = mysqli_connect("localhost","root","","id_card");

if(!$con){
    die("Connection failed: " . mysqli_connect_error());
}
session_start();

$Id = $_POST['Id'];
$name = $_POST['name'];
$roll_no = $_POST['roll_no'];
$class = $_POST['class'];
$section = $_POST['section'];
$address = $_POST['address'];
$password = $_POST['password'];

$q = "INSERT INTO login (Id, name, roll_no, class, section, address,password) 
VALUES ('$Id', '$name', '$roll_no', '$class', '$section', '$address','$password')";

if(mysqli_query($con,$q)){
    echo "Successfully Inserted";
}else{
    echo "Error: " . mysqli_error($con);
}

mysqli_close($con);

?>
