<?php
 include('../admin/conection.php');
 include('../function.php');
//  session_start();

?>

<?php
    if(isset($_POST['Forget']))
    {
        $username = $_POST['username'];
        $new_password = $_POST['user_password'];

        // Check if the username exists in the database
        $check_username_query = "SELECT * FROM usertbl WHERE username = '$username'";
        $check_username_result = mysqli_query($conn, $check_username_query);

        if(mysqli_num_rows($check_username_result) > 0)
        {
            // Username exists, proceed with password update
            $hash_password = password_hash($new_password, PASSWORD_DEFAULT);

            $update_query = "UPDATE usertbl SET user_password='$hash_password' WHERE username ='$username'";
            $sql_execute = mysqli_query($conn, $update_query);

            if($sql_execute)
            {
                echo "<script>alert('Password changed successfully')</script>";
                echo "<script>window.open('user_login.php','_self')</script>";
            }
            else
            {
                echo "<script>alert('Failed to change password')</script>";
                echo "<script>window.open('user_login.php','_self')</script>";
            }
        }
        else
        {
            // Username does not exist, show an error message
            echo "<script>alert('Invalid username')</script>";
            echo "<script>window.open('user_login.php','_self')</script>";
        }
    }
?>
