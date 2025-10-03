<?php
include_once "../code.php";
?>

<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Add Product</title>
  </head>
  <body>
    <br><br>
    <h1 class=" text-center" style ="background-color:#c98895;">Add Product page</h1>

    <div class="container mt-3">
        <div class="row">
            <div class="col-12">
                <form action="../code.php" method="post" enctype="multipart/form-data">
                <label for="inputEmail4" class="form-label"><b>Add Product Name</b></label>
                <input type="text" name="p_name" class="form-control">
                <br>
                <label for="inputEmail4" class="form-label"><b>Add Product Price</b></label>
                <input type="text" name="p_price" class="form-control">
                <br>
                <label for="inputEmail4" class="form-label"><b>Add Product Quality </b></label>
                <input type="text" name="p_quality" class="form-control">
                <br>
                <label for="p_quantity" class="form-label"><b>Add Product Quantity</b></label>
                <input type="number" name="p_quantity" class="form-control">
                  <br>

              <label for="p_description" class="form-label"><b>Add Product Description</b></label>
              <textarea name="p_description" class="form-control" ></textarea>
                <br>

                <br>
                <label for="inputEmail4" class="form-label"><b>Select Category</b></label>
                <select class="form-select" aria-label="Default select example" name="choosecat">
  <option selected disabled>Select Category</option>
  <?php
  $selectcatquery= mysqli_query($connection,"select * from category");
  foreach($selectcatquery as $catData){
    ?>
     <option value="<?php echo $catData['cat_id']?>"><?php echo $catData['cat_name']?></option>
    <?php
  } 
  
  ?>
 
</select>
<br>
                <label for="inputEmail4" class="form-label"><b>Add Product Image</b></label>
                <!-- <input type="text" onclick="this.type='file'" name="p_image" placeholder="Choose Image" class="form-control"> -->
                <input type="file" name="p_image" class="form-control">

                <br>
                <button style="background-color:#c98895;" class="btn " type="submit" name="addproduct">+Add Product</button>
                </form>
            </div>
        </div>
    </div>

   
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

    
  </body>
</html>