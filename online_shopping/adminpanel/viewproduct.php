<?php
include_once "../code.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show Products</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css"/>

    <link rel="stylesheet" href="../table.css">
</head>
<body>

<div class="container-fluid mt-5">
    <div class="card shadow-lg">
        <div class="card-header text-center" style="background-color:#c98895; color:white;">
            <h3>VIEW PRODUCT PAGE</h3>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th>P_id</th>
                        <th>Subcategory_id</th>
                        <th>P_name</th>
                        <th>P_price</th>
                        <th>P_quality</th>
                        <th>P_quantity</th>
                        <th>P_description</th>
                        <th>P_image</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $query = mysqli_query($connection, "SELECT * FROM products");
                foreach($query as $data) {
                ?>
                    <tr>
                        <td><?php echo $data['p_id']; ?></td>
                        <td><?php echo $data['subcategory_id']; ?></td>
                        <td><?php echo $data['p_name']; ?></td>
                        <td><?php echo $data['p_price']; ?></td>
                        <td><?php echo $data['p_quality']; ?></td>
                        <td><?php echo $data['p_quantity']; ?></td>
                        <td><?php echo $data['p_description']; ?></td>
                        <td>
                            <img src="../image/<?php echo $data['p_image']; ?>" width="100" height="100" class="img-thumbnail">
                        </td>
                        <td class="text-center">
                            <a href="#" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#delete<?php echo $data['p_id']; ?>">
                                <em class="fa fa-trash"></em>
                            </a>
                            <a href="#" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#update<?php echo $data['p_id']; ?>">
                                <em class="fa fa-edit"></em>
                            </a>
                        </td>
                    </tr>

                    <!-- Delete Modal -->
                    <div class="modal fade" id="delete<?php echo $data['p_id']; ?>" tabindex="-1">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <form action="code.php" method="post">
                            <div class="modal-header">
                              <h5 class="modal-title">Delete Product</h5>
                              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                              <p>Are you sure you want to delete <b><?php echo $data['p_name']; ?></b>?</p>
                              <input type="hidden" name="id" value="<?php echo $data['p_id']; ?>">
                            </div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                              <button type="submit" name="delete" class="btn btn-danger">Delete</button>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>

                    <!-- Update Modal -->
                    <div class="modal fade" id="update<?php echo $data['p_id']; ?>" tabindex="-1">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <form action="code.php" method="post">
                            <div class="modal-header">
                              <h5 class="modal-title">Update Product</h5>
                              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                              <input type="hidden" name="id" value="<?php echo $data['p_id']; ?>">
                              
                              <div class="mb-3">
                                <label class="form-label">Product Name:</label>
                                <input type="text" class="form-control" name="name" value="<?php echo $data['p_name']; ?>">
                              </div>
                              
                              <div class="mb-3">
                                <label class="form-label">Price:</label>
                                <input type="text" class="form-control" name="price" value="<?php echo $data['p_price']; ?>">
                              </div>
                              
                              <div class="mb-3">
                                <label class="form-label">Quantity:</label>
                                <input type="text" class="form-control" name="quantity" value="<?php echo $data['p_quantity']; ?>">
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
                <?php
                }
                ?> 
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
