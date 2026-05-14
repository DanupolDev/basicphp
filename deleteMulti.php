<?php
require("dbconnect.php");
$id = $_POST["idcheckbox"] ??[] ; 

$sql = "DELETE FROM employees WHERE id in (".implode(",",$id) . ")";
$result = mysqli_query($conn,$sql);
if($result){
    header("location:index.php");
    exit(0);
}else{
    echo "error";
}
?>