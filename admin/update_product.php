<?php
    include('conection.php');
?>

<?php

    if(isset($_POST['updata']))
    {
        $product_id = $_POST['product_id'];
        $product_price= $_POST["product_price"];
        $product_title= $_POST["product_title"];
        $product_description=$_POST["product_description"];
    
        $query = "UPDATE `products` SET product_title='$product_title',product_price='$product_price',product_description='$product_description' WHERE product_id='$product_id'";
        $result = mysqli_query($conn,$query);
        if($result)
        {
            echo "<script>alert('Update Records')</script>";
             echo "<script>window.open(`adminindex.php`,`_self`)</script>";
        }
        else
        {
            echo "<script>alert('Not Update')</script>";
            echo "<script>window.open(`update_product.php`,`_self`)</script>";
        }
    }
    ?>

<html>
<head>
    <title>update</title>

    <!-- bootstrap link -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" 
  rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" 
  crossorigin="anonymous">

  <style>
  body{
    overflow-x: hidden;
    margin-top: 100px;
    }
</style>

</head>

<body class="container">
    <h3 style="color:dark;margin-left:460px">Update Methods</h3>
    <form action="update_product.php" method="POST">

        <input class="form-control" id="product_id" name="product_id" type="hidden" value="<?php echo @$_GET['product_id'] ?>"></input>

        <div class="form-group">
        <label class="form-label text-dark mt-5">product title</label>
        <input class="form-control"  name="product_title" id="product_title" type="text" value="<?php echo @$_GET['product_title'] ?>"></input>
        </div>

        <div class="form-group">
        <label class="form-label text-dark" style="margin-top: 30px;">price</label>
        <input class="form-control" name="product_price" id="product_price" type="text" value="<?php echo @$_GET['product_price'] ?>"></input>
        </div>

        <div class="form-group">
        <label class="form-label text-dark" style="margin-top: 30px;">product_description</label>
        <input class="form-control" name="product_description" id="product_description" type="text" value="<?php echo @$_GET['product_description'] ?>"></input>
        </div>

        <div class="form-group">
        <label class="form-label text-dark" style="margin-top: 30px;">product_keyword</label>
        <input class="form-control" name="product_keyword" id="product_keyword" type="text" value="<?php echo @$_GET['product_keyword'] ?>"></input>
        </div>

        <div class="form-group" style="margin-top: 30px;">
            <button type="submit" class="btn btn-success mt-3" name="updata">Save</button>
        </div>
    </form>
</body>





