<?php
require("dbconnect.php");

$id = $_POST["idemployee"];

$sql = "DELETE from employees where id= $id";

$result = mysqli_query($conn,$sql);

if($result){
    header("location:index.php");
    exit(0);
}else{
    echo "เกิดข้อผิดพลาด";
}


?>