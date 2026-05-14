<?php
require("dbconnect.php");
$idemp = $_GET["idemp"];

$sql = "SELECT * FROM employees where id = $idemp";
$result = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($result);
$skills_arr = array("Java","PHP","Python","HTML");


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <title>แก้ไขข้อมูล</title>
</head>
<body>
    <div class="container">
 <h2 class='text-center my-3'>แบบฟอร์มแก้ไขข้อมูล</h2>
    <form action="updateData.php" method ="post">
        <input type='hidden' name='idemp' value='<?php echo  $row['id']?>'>
        <div class="form-group my-3"> 
            <label for='fname' class='my-2'>ชื่อพนักงาน</label>
            <input type="text" name="fname" class="form-control" value="<?php echo $row['fname']?>"/>
        </div>
       
        <div class="form-group my-3">  
            <label for='lname' class='my-2'>นามสกุลพนักงาน</label>
            <input type="text" name="lname"  class="form-control" value="<?php echo $row['lname']?>"/>
        </div>
         <div class="form-group my-3">  
            <label for='gender' class='my-2'>เพศ</label>
            <?php  
            switch($row['gender']){
                case 'male' :
                    echo "<input type='radio' name='gender' value='male' checked> ชาย" ;
                    echo "<input type='radio' name='gender' value='female'> หญิง";
                    echo "<input type='radio' name='gender' value='other'> อื่นๆ";
                    break;
                case 'female' :
                     echo "<input type='radio' name='gender' value='male' > ชาย" ;
                    echo "<input type='radio' name='gender' value='female' checked> หญิง";
                    echo "<input type='radio' name='gender' value='other'> อื่นๆ";
                    break;
                default:
                    echo "<input type='radio' name='gender' value='male' > ชาย" ;
                    echo "<input type='radio' name='gender' value='female' > หญิง";
                    echo "<input type='radio' name='gender' value='other' checked> อื่นๆ";
                break;
            }
            ?>
            
        </div>
         <div class="form-group my-3"> 
               <label for='skills' class='my-2'>ความสามารถ</label>
            <?php 
            $skills = explode(",",$row['skills']);
            foreach($skills_arr as $skill){
                if(in_array($skill,$skills)){
                    echo "<input type='checkbox' name='skills[]' value='$skill' checked > $skill";
                }else{
                    echo "<input type='checkbox' name='skills[]' value='$skill' > $skill";

                }
            }
            ?> 
         
           
            
        </div>
        <div> 
            <input type="submit" name="submit" value="อัปเดตข้อมูล" class='btn btn-success'></input>
            <input type="reset" name="submit" value="ล้างข้อมูล" class='btn btn-danger'></input>
    <a href="/phpbasic" class='btn btn-primary'>กลับหน้าแรก</a>

        </div>

</form>

</div>
   
</body>
</html>