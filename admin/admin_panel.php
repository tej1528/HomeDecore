<?php
 include('../admin/conection.php');
 include('../function.php');
 session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin registration</title>

  <!-- bootstrap link -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" 
  rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" 
  crossorigin="anonymous">
<style>
    body
    {
        overflow: hidden;
    }
</style>
</head>
<body>



<!-- Registration 8 - Bootstrap Brain Component -->
<section class="bg-light p-3 p-md-4 p-xl-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-xxl-11">
        <div class="card border-light-subtle shadow-sm">
          <div class="row g-0">
            <div class="col-12 col-md-6">
              <img class="img-fluid rounded-start w-100 h-100 object-fit-cover" loading="lazy" src="../img/user9.avif" alt="Welcome back you've been missed!">
            </div>
            <div class="col-12 col-md-6 d-flex align-items-center justify-content-center">
              <div class="col-12 col-lg-11 col-xl-10">
                <div class="card-body p-3 p-md-4 p-xl-5">
                  <div class="row">
                    <div class="col-12">
                      <div class="mb-5">
                       
                        <h2 class="h4 text-center">Admin Registration</h2>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-12">
                
                      <p class="text-center mt-4 mb-5">Or enter your details to Registration</p>
                    </div>
                  </div>
                  <form action="" method="post">
                    <div class="row gy-3 overflow-hidden">

                    <!--username-->
                    <div class="col-12">
                        <div class="form-floating mb-3">
                          <input type="text" class="form-control" name="admin_name" id="username" placeholder="Admin Name" required>
                          <label for="username" class="form-label">Admin Name</label>
                        </div>
                      </div>

                      <!--email-->
                    <div class="col-12">
                        <div class="form-floating mb-3">
                          <input type="email" class="form-control" name="admin_email" id="email" placeholder="email" required>
                          <label for="email" class="form-label"> email</label>
                        </div>
                      </div>

                     <!--password-->
                      <div class="col-12">
                        <div class="form-floating mb-3">
                          <input type="password" class="form-control" name="admin_password" id="password" placeholder="password" required>
                          <label for="password" class="form-label">password</label>
                        </div>
                      </div>

                      <!--Cpassword-->
                      <div class="col-12">
                        <div class="form-floating mb-3">
                          <input type="password" class="form-control" name="admin_cpassword" id="cpassword" placeholder="Confirm password" required>
                          <label for="cpassword" class="form-label">Confirm password</label>
                        </div>
                      </div>


                      <div class="col-12">
                        <div class="d-grid">
                        <input type="submit" value="register" class="bg-secondary py-2 border-0" name="admin_registration">
                        </div>
                      </div>
                    </div>
                  </form>

                  <div class="row">
                    <div class="col-12">
                      <p class="mb-0 mt-5 text-secondary text-center">Already have  an acount ?  <a href="admin_login.php" class="link-primary text-decoration-none">login now</a></p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
</body>
</html>

<!--registration data fatch into database-->
<?php
    if(isset($_POST['admin_registration']))
    {
        $admin_name=$_POST['admin_name'];
        $admin_email=$_POST['admin_email'];
        $admin_password=$_POST['admin_password'];
        $admin_cpassword=$_POST['admin_cpassword'];
        $user_ip=getIPAddress();

        //username alreay exit that time show alert message
        $select_query="select * from `admin_tables` where admin_name='$admin_name' or admin_email='$admin_email'";
        $result=mysqli_query($conn,$select_query);
        $rows_count=mysqli_num_rows($result);
        if($rows_count>0)
        {
            echo "<script>alert('username and email_id is already exit')</script>";
        }
        else if($admin_password!= $admin_cpassword)
        {
            echo "<script>alert('password is not match')</script>";
        }
        else
        {
        //insert query insert register data in database
        $insert_query="insert into `admin_tables` (admin_name,admin_email,admin_password,admin_cpassword,user_ip)
        values('$admin_name','$admin_email','$admin_password','$admin_cpassword','$user_ip')";
        $sql_execute=mysqli_query($conn,$insert_query);
       
        echo "<script>alert('admin registration sucessfully')</script>";
        echo "<script>window.open('admin_login.php','_self')</script>";
    }
}
?>
