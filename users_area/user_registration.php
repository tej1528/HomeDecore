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
    <title>Document</title>

     <!-- bootstrap link -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" 
  rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" 
  crossorigin="anonymous">

  <!--font awesome link-->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" 
  integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA=="
   crossorigin="anonymous" referrerpolicy="no-referrer" />
   <style>
.loginp{
    margin-top: 30px;
}
body{
    overflow-x: hidden;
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
                       
                        <h2 class="h4 text-center">User Registration</h2>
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
                          <input type="text" class="form-control" name="user_username" id="user_username" placeholder="user Name" required>
                          <label for="user_username" class="form-label">user Name</label>
                        </div>
                      </div>

                      <!--email-->
                    <div class="col-12">
                        <div class="form-floating mb-3">
                          <input type="email" class="form-control" name="user_email" id="user_email" placeholder="email" required>
                          <label for="user_email" class="form-label"> email</label>
                        </div>
                      </div>

                       <!--Image-->
                    <div class="col-12">
                        <div class="form-floating mb-3">
                          <input type="file" class="form-control" name="user_image" id="user_image" required>
                        </div>
                      </div>

                     <!--password-->
                      <div class="col-12">
                        <div class="form-floating mb-3">
                          <input type="password" class="form-control" name="user_password" id="user_password" placeholder="password" required>
                          <label for="user_password" class="form-label">password</label>
                        </div>
                      </div>

                      <!--Cpassword-->
                      <div class="col-12">
                        <div class="form-floating mb-3">
                          <input type="password" class="form-control" name="conf_user_password" id="conf_user_password" placeholder="Confirm password" required>
                          <label for="conf_user_password" class="form-label">Confirm password</label>
                        </div>
                      </div>

                      
                    <!--address-->
                      <div class="col-12">
                        <div class="form-floating mb-3">
                          <input type="text" class="form-control" name="user_address" id="user_address" placeholder="address" required>
                          <label for="user_address" class="form-label">address</label>
                        </div>
                      </div>

                    <!--contact-->
                    <div class="col-12">
                        <div class="form-floating mb-3">
                          <input type="text" class="form-control" name="user_contact" id="user_contact" placeholder="contact" required>
                          <label for="user_contact" class="form-label">contact</label>
                        </div>
                      </div>


                      <div class="col-12">
                        <div class="d-grid">
                        <input type="submit" value="register" class="bg-secondary py-2 border-0" name="user_register">
                        </div>
                      </div>
                    </div>
                  </form>

                  <div class="row">
                    <div class="col-12">
                      <p class="mb-0 mt-5 text-secondary text-center">Already have an acount ?  <a href="user_login.php" class="link-primary text-decoration-none">login now</a></p>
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
    if(isset($_POST['user_register']))
    {
        $user_username=$_POST['user_username'];
        $user_email=$_POST['user_email'];
        $user_image=$_FILES['user_image']['name'];
        $user_image_tmp=$_FILES['user_image']['tmp_name'];
        $user_password=$_POST['user_password'];
        $hash_password=password_hash( $user_password,PASSWORD_DEFAULT);
        $conf_user_password=$_POST['conf_user_password'];
        $user_address=$_POST['user_address'];
        $user_contact=$_POST['user_contact'];
        $user_ip=getIPAddress();

        //username alreay exit that time show alert message
        $select_query="select * from `usertbl` where username='$user_username' or user_email='$user_email'";
        $result=mysqli_query($conn,$select_query);
        $rows_count=mysqli_num_rows($result);
        if($rows_count>0)
        {
            echo "<script>alert('username and email_id is already exit')</script>";
        }
        else if($user_password!= $conf_user_password)
        {
            echo "<script>alert('password is not match')</script>";
        }
        else
        {
        //insert query insert register data in database
        move_uploaded_file($user_image_tmp,"./user_images/$user_image");
        $insert_query="insert into `usertbl` (username,user_email,user_password,user_image,user_ip,user_address,user_mobile	)
        values('$user_username','$user_email','$hash_password','$user_image','$user_ip','$user_address','$user_contact')";
        $sql_execute=mysqli_query($conn,$insert_query);
        echo "<script>alert('your registration sucessfully')</script>";
        echo "<script>window.open('user_login.php','_self')</script>";
    }
}
?>