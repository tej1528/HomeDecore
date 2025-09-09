<?php
 include('./admin/conection.php');
 include('function.php');
 ?>

 
 <?php
if(isset($_POST['ContactData']))
{
        $Name = $_POST['Name'];
        $Mobile_no = $_POST['Mobile_no'];
        $Place = $_POST['Place'];
        $Message = $_POST['Message'];

        $insert_query = "INSERT INTO `contact_us_details`(Name,Mobile_no,Place,Message) 
        values('$Name','$Mobile_no','$Place','$Message')";

    $sql_execute=mysqli_query($conn,$insert_query);
    if($sql_execute)
    {
     echo "<script>alert('Successfully send Message')</script>";
     echo "<script>window.open('Contact_us.php','_self')</script>";
    }
    else
    {
     echo "<script>alert('Failed send Message')</script>";
    }
}     
?>
