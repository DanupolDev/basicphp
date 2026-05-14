<?php
//เชื่อมฐานข้อมูล
require("dbconnect.php");

$fname = $_POST["fname"];
$lname = $_POST["lname"];
$gender = $_POST["gender"];
$emskills = implode(",",$_POST["skills"] ?? []);


$sql = "INSERT INTO employees(fname,lname,gender,skills) VALUES('$fname','$lname','$gender','$emskills')";

$result = mysqli_query($conn,$sql);
if($result){
    header("location:index.php");
    exit(0);
}else{
    echo mysqli_error($conn);
}
?>