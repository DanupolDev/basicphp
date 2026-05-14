<?php 
require('dbconnect.php');
$fname = $_POST["nameemployee"];
$sql = "SELECT * FROM employees WHERE fname like '%$fname%';";
$result = mysqli_query($conn,$sql);
// $row = mysqli_fetch_assoc($result);
$count = mysqli_num_rows($result);
$order = 1;
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <title>Document</title>
</head>
<body>
    <div class='container'>
        <h1 class='text-center'>ข้อมูลพนักงาน</h1>
        <hr/>
        <?php 
        if($count>0){
        ?>
 <form class="form-group" action="searchEmployees.php" method="post">
            <label>ค้นหาพนักงาน</label>
            <input type="text" placeholder="ป้อนชื่อพนักงาน" class="form-control my-2"  name="nameemployee"/>
            <input type="submit" value="ค้นหาข้อมูล" class="btn btn-dark"/>
        </form>
        <br/>
        <table class='table table-bordered table-striped'>
            <thead>
                <tr>
                    <th>
                        ลำดับ
                    </th>
                    <th>
                        ชื่อ
                    </th>
                    <th>
                        นามสกุล
                    </th>
                    <th>
                        เพศ
                    </th>
                    <th>
                        ทักษะ
                    </th>
                     <th>
                        แก้ไขข้อมูล
                    </th>
                    <th>
                        ลบข้อมูล
                    </th>
                    <th>
                        ลบข้อมูล (checkbox)
                    </th>
                   
                </tr>
            </thed>

            <tbody>
                <?php 
                    while($row = mysqli_fetch_assoc($result)){
                ?>
                <tr>
                    <td><?php echo $order; $order++;?></td>
                    <td><?php echo $row["fname"]; ?></td>
                    <td><?php echo $row["lname"]; ?></td>
                    <td><?php 
                    if($row["gender"] == "male"){
                         echo "ชาย";
                    }else if($row["gender"] == "female") {
                         echo "หญิง";
                    }else{
                        echo "อื่นๆ";
                    }
                    ?></td>
                    <td><?php echo $row["skills"]; ?></td>
                    <td>
                        <a class='btn btn-primary' href='editform.php?idemp=<?php echo $row['id']; ?>'> แก้ไขข้อมูล</a>
                    </td>
                    <td>
                        <a href="deleteQueryString.php?idemp=<?php echo $row["id"]?>" 
                        class="btn btn-danger"
                        onclick = "return confirm('ต้องการลบหรือไม่')"
                        >ลบข้อมูล</a>
                    </td>
                    <form action='deleteMulti.php' method='post'   id='formcheckbox'>
                        <td>
                            <input type='checkbox' 
                            class='' 
                            name='idcheckbox[]' 
                          
                            value='<?php echo $row['id']; ?>'
                            />
                        </td>
                    
                    
                </tr>

                <?php } ?>
            </tbody>
        </table>
        <?php
        } else {
        ?>

        <div class='alert alert-danger'> 
            ไม่มีข้อมูลหนักงาน !!
        </div>

        <?php
        } 
        ?>
       
    <a href="index.php" class='btn btn-success'> กลับหน้าแรก </a>
    <?php 
    if($count>0){
    ?>
    <input type='submit' value='ลบข้อมูล' class='btn btn-danger'/>
    <button class='btn btn-info' onclick='checkAll()'>เลือกทั้งหมด</button>
    <button class='btn btn-warning' onclick='unCheckAll()'>ไม่เลือกทั้งหมด</button>

    <?php }?>
    </form>
    
    </div>
</body>

<script>
    function checkAll(){
        let formEle = document.forms['formcheckbox'];
        for(i=0;i<formEle.length-1;i++){
            document.forms['formcheckbox'].elements[i].checked = true;
        }
    }
    function unCheckAll(){
        let formEle = document.forms['formcheckbox'];
        for(i=0;i<formEle.length-1;i++){
            document.forms['formcheckbox'].elements[i].checked = false;
        }
    }
</script>
</html>