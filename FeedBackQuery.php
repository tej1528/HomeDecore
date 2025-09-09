<?php
 include('./admin/conection.php');
 include('function.php');
 ?>

 
 <?php
if(isset($_POST['FeedBack']))
{
        $Name = $_POST['Name'];
        $Message = $_POST['Message'];

        $insert_query = "INSERT INTO `feedback`(Name,Message) values('$Name','$Message')";

    $sql_execute=mysqli_query($conn,$insert_query);
    if($sql_execute)
    {
     echo "<script>alert('Thank You.!')</script>";
     echo "<script>window.open('index.php','_self')</script>";
    }
    else
    {
     echo "<script>alert('Please Try Again')</script>";
    }
}     
?>
