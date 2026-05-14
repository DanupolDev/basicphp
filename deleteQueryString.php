<?php

require("dbconnect.php");

$idemp = $_GET["idemp"];
$sql = "DELETE from employees where id=$idemp";
$result = mysqli_query($conn,$sql);

if($result){  
    header("location:index.php");
    exit(0);
}else{
    echo "เกิดข้อผิดพลาด";
}

?>