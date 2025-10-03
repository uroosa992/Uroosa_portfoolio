<?php
include_once "../code.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show Data</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" />

    <style>
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        h1.page-title {
            background-color: #c98895;
            color: black;
           
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 30px;
        }
        table thead th {
            background-color: #000 !important;
            color: #fff !important;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        table tbody td {
            font-size: 15px;
            color: #212529;
        }
        .btn {
            border-radius: 4px;
        }
        .btn-sm {
            padding: 5px 10px;
            font-size: 14px;
        }
        .img-thumbnail {
            border: 1px solid #ddd;
        }
    </style>
</head>
<body>

<div class="container" style="margin-top:100px;">
   <h1 class="text-center page-title">VIEW CATEGORY PAGE</h1>
    <div class="row">
        <div class="col-md-12">
            <div class="panel shadow-sm p-3 bg-white rounded">
                <div class="panel-body table-responsive">
                    <table class="table table-bordered table-striped align-middle text-center">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Category Name</th>
                                <th>Category Image</th>       
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = mysqli_query($connection , "SELECT * FROM category");
                            foreach($query as $data){
                            ?>
                            <tr>
                                <td><?php echo $data['cat_id']?></td>
                                <td><?php echo $data['cat_name']?></td>
                                <td>
                                    <img src="../image/<?php echo $data['cat_image']?>" 
                                         class="img-thumbnail" style="width:100px; height:100px; object-fit:cover;">
                                </td>
                                <td>
                                    <a href="#" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#delete<?php echo $data['cat_id']?>">
                                        <em class="fa fa-trash"></em>
                                    </a>
                                    <a href="#" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#update<?php echo $data['cat_id']?>">
                                        <em class="fa fa-edit"></em>
                                    </a>
                                </td>
                            </tr>

<!-- ================= Delete Modal ================= -->
<div class="modal fade" id="delete<?php echo $data['cat_id']?>" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="code.php" method="post">
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title">Delete Category</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <p>Are you sure you want to delete <strong><?php echo $data['cat_name']?></strong>?</p>
          <input type="hidden" name="id" value="<?php echo $data['cat_id']?>">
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
<div class="modal fade" id="update<?php echo $data['cat_id']?>" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="code.php" method="post" enctype="multipart/form-data">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title">Update Category</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" value="<?php echo $data['cat_id']?>">
          
          <div class="mb-3">
            <label class="form-label">Category Name:</label>
            <input type="text" class="form-control" name="name" value="<?php echo $data['cat_name']?>">
          </div>

          <div class="mb-3">
            <label class="form-label">Category Image:</label>
            <input type="file" class="form-control" name="image">
            <small>Current: <img src="../image/<?php echo $data['cat_image']?>" width="50" height="50" class="rounded"></small>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" name="update" class="btn btn-success">Update</button>
        </div>
      </form>
    </div>
  </div>
</div>

                            <?php } ?> 
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
