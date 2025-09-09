<?php
 include('../admin/conection.php');
 include('../function.php');
//  session_start();

?>

<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Bootstrap 5 Forgot Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>

  <body>
    <form method="post" action="ForgetQuery.php">
    <div class="container d-flex flex-column">
      <div class="row align-items-center justify-content-center
          min-vh-100">
        <div class="col-12 col-md-8 col-lg-4">
          <div class="card shadow-sm">
            <div class="card-body">
              <div class="mb-4">
                <h5>Forgot Password?</h5>
                <p class="mb-2">Enter your registered email ID to reset the password
                </p>
              </div>
              <form>
                <div class="mb-3">
                  <label for="username" class="form-label">username</label>
                  <input type="text" id="username" class="form-control" name="username" placeholder="Enter Your username"
                    required="">
                </div>
                <div class="mb-3">
                  <label for="password" class="form-label">reset password</label>
                  <input type="text" id="password" class="form-control" name="user_password" placeholder="Enter new password"
                    required="">
                </div>

                <div class="mb-3 d-grid">
                <input type="submit" value="reset password" class="btn btn-primary py-2 border-0" name="Forget">
                </div>
                <span>Don't have an account? <a href="user_login.php">sign in</a></span>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </body>
</form>
</html>


