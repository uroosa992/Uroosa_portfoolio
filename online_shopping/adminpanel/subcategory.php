<?php
include_once "../code.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <!-- font awesome -->
      <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" />
    <link rel="stylesheet" href="../table.css">
    <title>show data</title>
    
</head>
<body>

<div style="margin-top:100px; ;" class="container">
    <h1 style=" text-align:center; background-color: #c98895; ">SUBCATEGORY DATA</h1>
    <div class="row">
        <div class="col-md-offset-1 col-md-10">
            <div class="panel">
                <div class="panel-heading">
                    <div class="row">
                        <div class="col col-sm-5 col-xs-12">
                           
                            <br>
                        </div>
                    </div>
                </div>
                <div class="panel-body table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Category Id</th>
                                <th scope="col">Name</th>  
                                <th scope="col">Image</th>      
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- phpcode -->
                            <?php
                            $query=mysqli_query($connection , "select * from subcategories");
                            foreach($query as $data){
                            ?>
                            <!-- phpcode -->
                            <tr>
                                <th scope="row"><?php echo $data['id']?></th>
                                <td><?php echo $data['category_id']?></td>
                                <td><?php echo $data['name']?></td>
                                <td><img src="../image/<?php echo $data['image']?>" width="100px" height="100px"></td>


                                <!-- start code delete and update -->
                                <td>
                            <ul class="action-list">
                    <!-- Delete Button with Icon -->
                       <li>
                            <a href="#" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#delete<?php echo $data['id']?>">
                            <em class="fa fa-trash"></em>
                            </a>
                      </li>

                    <!-- Update Button with Icon -->
                      <li>
                           <a href="#" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#update<?php echo $data['id']?>">
                          <em class="fa fa-edit"></em>
                           </a>
                        </li>
                     </ul>
                </td>
             </tr>

<!-- ================= Delete Modal ================= -->
<div class="modal fade" id="delete<?php echo $data['id']?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="code.php" method="post">
        <div class="modal-header">
          <h5 class="modal-title">Delete Box</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <h5>Are you sure you want to delete this data?</h5>
          <input type="hidden" name="id" value="<?php echo $data['id']?>">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" name="delete" class="btn btn-danger">Delete</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ================= Update Modal ================= -->
<div class="modal fade" id="update<?php echo $data['id']?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="code.php" method="post">
        <div class="modal-header">
          <h5 class="modal-title">Update Box</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <h5>Update Data</h5>
          <input type="hidden" name="id" value="<?php echo $data['id']?>">
          <br>
          <label class="form-label">Category Name:</label>
          <input type="text" class="form-control" name="name" value="<?php echo $data['name']?>">
          <br>
          
          
           
           
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" name="update" class="btn btn-success">Update</button>
        </div>
      </form>
    </div>
  </div>
</div>

                            </tr>
                              <?php
                            }
                              ?> 
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>







<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>