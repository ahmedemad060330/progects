<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Noto+Kufi+Arabic:wght@100..900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="form.css">
  <title>System student Admin</title>
</head>
<body>
<?php
$server='localhost';
$username='root';
$pass='';
$dbname='Fcu';
$con= mysqli_connect($server,$username,$pass,$dbname);
$res=mysqli_query($con,"select * from students");
$id='';
$name='';
$program='';
$cgba='';

if(isset($_POST['id'])){
$id=$_POST['id'];
}
if(isset($_POST['name'])){
$name=$_POST['name'];
}
if(isset($_POST['program'])){
$program=$_POST['program'];
}
if(isset($_POST['cgba'])){
$cgba=$_POST['cgba'];
}
$sqls="";
if(isset($_POST['add'])){
  $sqls="insert into students (id,name,program,cgba) value($id,'$name','$program','$cgba')";
  mysqli_query($con,$sqls);
  header("location: index.php");
}
if(isset($_POST['del'])){
  $sqls="delete from students where id='$id' and name='$name'";
  mysqli_query($con,$sqls);
  header("location: index.php");
}
?>







<aside>
  <form action="" method="post" id="form">
    <img src="https://lela.org/wp-content/uploads/2020/02/studentguy.png" alt="logo" width="100"><br>

<label for="num"> رقم الطالب</label><br>
<input type="number" name="id" id="num"><br>
<label for="txt">اسم الطالب</label><br>
<input type="text" name="name" id="txt"><br>
<label for="pro">البرنامج</label><br>
<input type="text" name="program" id="pro"><br>
<label for="c">المعدل التراكمي</label><br>
<input type="text" name="cgba" id="c"><br>


<button type="submit" name="add">إضافة طالب</button>
<button type="submit" name="del">حذف طالب</button>

  </form>

  </form>
</aside>

<main>
<table id="tbl">
<tr>
  <th>رقم الطالب</th>
    <th>اسم الطالب</th>
      <th>البرنامج</th>
        <th>المعدل التراكمي</th>
</tr>

<?php
while($rows=mysqli_fetch_array($res)){
echo"<tr>";
echo"<td>".$rows['id']."</td>";
echo"<td>".$rows['name']."</td>";
echo"<td>".$rows['program']."</td>";
echo"<td>".$rows['cgba']."</td>";
echo"</tr>";

}

?>

</table>

</main>


<a href="student.php">انقر</a>


  
</body>
</html>