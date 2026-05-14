<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <title>บันทึกข้อมูล</title>
</head>
<body>
    <div class="container">
 <h2 class='text-center my-3'>แบบฟอร์มบันทึกข้อมูล</h2>
    <form action="insertData.php" method ="post">
        <div class="form-group my-3"> 
            <label for='fname' class='my-2'>ชื่อพนักงาน</label>
            <input type="text" name="fname" class="form-control"/>
        </div>
       
        <div class="form-group my-3">  
            <label for='lname' class='my-2'>นามสกุลพนักงาน</label>
            <input type="text" name="lname"  class="form-control"/>
        </div>
         <div class="form-group my-3">  
            <label for='gender' class='my-2'>เพศ</label>
            <input type="radio" name='gender' value='male'> ชาย
            <input type="radio" name='gender' value='female'> หญิง
            <input type="radio" name='gender' value='other'> อื่นๆ 
            
        </div>
         <div class="form-group my-3">  
            <label for='skills' class='my-2'>ความสามารถ</label>
            <input type="checkbox" name='skills[]' value='Java'> Java
            <input type="checkbox" name='skills[]' value='PHP'>   PHP
            <input type="checkbox" name='skills[]' value='Python'> Python 
            <input type="checkbox" name='skills[]' value='HTML'> HTML 
            
        </div>
        <div> 
            <input type="submit" name="submit" value="บันทึกข้อมูล" class='btn btn-success'></input>
            <input type="reset" name="submit" value="ล้างข้อมูล" class='btn btn-danger'></input>
    <a href="/phpbasic" class='btn btn-primary'>กลับหน้าแรก</a>

        </div>

</form>

</div>
   
</body>
</html>