
<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
 <br><br>
    <title>Add Category</title>
  </head>
  <body>
    <h1 class=" text-center" style ="background-color:#c98895;">Add SubCategory page</h1>

    <div class="container mt-3">
        <div class="row">
            <div class="col-12">
                <form action="../code.php" method="post" enctype="multipart/form-data">
                    <label for="inputEmail4" class="form-label"><b>Add Category</b></label>
                <input type="text" name="cat_name" class="form-control">
                <br>
                <label for="inputEmail4" class="form-label"><b>Add Image</b></label>
                <input type="text" onclick="this.type='file'" name="cat_image" placeholder="Choose Image" class="form-control">
                <br>
                <button style="background-color:#c98895;" class="btn " type="submit" name="addcategory">+Add Category</button>
                </form>
            </div>
        </div>
    </div>

   
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

    
  </body>
</html>