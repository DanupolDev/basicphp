<?php 
require("dbconnect.php");
$fname = $_POST["fname"];
$idemp = $_POST["idemp"];
$lname = $_POST["lname"];
$gender = $_POST["gender"];
$skills = $_POST["skills"] ??[];
$skills_string = implode(",",$skills);

$sql = "UPDATE employees SET fname ='$fname', lname ='$lname', gender = '$gender', skills='$skills_string' where id=$idemp; ";

$result = mysqli_query($conn,$sql);
if($result){
    header('location:index.php');
    exit(0);
}else{
    echo "error". mysqli_error($conn);
}
?>