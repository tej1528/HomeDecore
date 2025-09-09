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
    margin-top: 90px;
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
                       
                        <h2 class="h4 text-center">login</h2>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-12">
                
                      <p class="text-center mt-4 mb-5">Or enter your details to login</p>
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

                     <!--password-->
                      <div class="col-12">
                        <div class="form-floating mb-3">
                          <input type="password" class="form-control" name="user_password" id="user_password" placeholder="password" required>
                          <label for="user_password" class="form-label">password</label>
                        </div>
                      </div>

                      <div class="col-12">
                        <div class="d-grid">
                        <input type="submit" value="login" class="bg-secondary py-2 border-0" name="user_login">
                        </div>
                      </div>
                    </div>
                  </form>
                  <div class="row">
                    <div class="col-12">
                      <p class="mb-0 mt-5 text-secondary text-center">you haven't an acount ?  <a href="user_registration.php" class="link-primary text-decoration-none">Register now</a></p>
                    </div>
                    <p class="mb-0 mt-5 text-secondary text-center">you have set new password ?   <a href="ForgetPassword.php" class="link-primary text-decoration-none">Forget password</a></p>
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


<?php
    if(isset($_POST['user_login']))
    {
        $user_username=$_POST['user_username'];
        $user_password=$_POST['user_password'];
        $select_query="select * from `usertbl` where username='$user_username'";
        $result=mysqli_query($conn,$select_query);
        $row_count=mysqli_num_rows($result);
        $row_data=mysqli_fetch_assoc($result);
        $user_ip=getIPAddress();
        

        //cartitem
        $select_query_cart="select * from `cart_details` where ip_address='$user_ip'";
        $select_cart=mysqli_query($conn,$select_query_cart);
        $row_count_cart=mysqli_num_rows($select_cart);

        if($row_count>0)
        {
            $_SESSION['username']=$user_username;
            if(password_verify($user_password, $row_data['user_password']))
            {
                 //echo "<script>alert('login succcessfully')</script>";
                 if($row_count==1 and $row_count_cart==0)
                 {
                    $_SESSION['username']=$user_username;
                    echo "<script>alert('login succcessfully')</script>";
                    echo "<script>window.open('MainPayment.php','_self')</script>";
                 }
                 else
                 {
                   // $_SESSION['username']=$user_username;
                    echo "<script>alert('login succcessfully')</script>";
                    echo "<script>window.open('Mainpayment.php','_self')</script>";
                 }
            }
            else
            {
                echo "<script>alert('invalid credentials')</script>";
            }
        }
        else
        {
            echo "<script>alert('invalid credential')</script>";
        }
    }

?>


