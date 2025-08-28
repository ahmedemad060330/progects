<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Noto+Kufi+Arabic:wght@100..900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="dataforstudent.css">

  <title>data</title>
</head>
<body>
  <?php
if($_SERVER['REQUEST_METHOD']=='POST'){
  $id=$_POST['id'];
  $name=$_POST['name'];
}

$server='localhost';
$username='root';
$pass='';
$dbname='Fcu';
$con=mysqli_connect($server,$username,$pass,$dbname);


$Query="Select * from students where id='$id' and name='$name'";
$res=mysqli_query($con,$Query);


?>
  <div class="data">
  
  <h2>بيانات الطالب</h2>
  <h3 style="color: red; margin-right: 35px;font-size:medium ">
  <?php
if(mysqli_num_rows($res)>0){

  while($rows=mysqli_fetch_array($res)){

    echo"اسم الطالب : ".$rows['name']."<br>";
    echo"رقم الطالب : ".$rows['id']."<br>";

        echo"البرنامج : ".$rows['program']."<br>";
    echo"المعدل التراكمي  : ".$rows['cgba']."<br>";
    if($rows['cgba']>=3.5){
      echo"التقدير التراكمي: ممتاز";
    }else if($rows['cgba']>=3 and $rows['cgba']<3.5){
            echo"التقدير التراكمي: جيد جدا";

    }elseif($rows['cgba']>=2.5 and $rows['cgba']<3){
      echo"التقدير التراكمي: جيد ";

    }elseif($rows['cgba']>=2 and $rows['cgba']<2.5){
      echo"التقدير التراكمي : مقبول";

    }elseif($rows['cgba']>=1 and $rows['cgba']<2)
{echo'التقدير التراكمي : ضعيف ';

    }else{
      echo"ضعيف جدا";
    }
  }

}


else
  {header('location:error.php'); }
?>


</h3>

</div>
</body>
</html>