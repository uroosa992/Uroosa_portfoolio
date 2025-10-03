<?php if(isset($_GET['msg'])): ?>
<div class="alert alert-info alert-dismissible fade show" role="alert">
  <?php echo htmlspecialchars($_GET['msg']); ?>
  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php
include_once "../code.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- font awesome -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" />
    <link rel="stylesheet" href="../table.css">
    <title>Show Data</title>

    <style>
        body {
            background: #f8f9fa;
        }
        h1 {
            text-align: center;
            background-color: #c98895;
            padding: 15px;
            border-radius: 8px;
            color: black;
        }
        .panel {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 3px 10px rgba(0,0,0,0.1);
        }
        table {
            width: 100%;
        }
        table th, table td {
            text-align: center;
            vertical-align: middle;
        }
        .action-list {
            display: flex;
            gap: 8px;
            justify-content: center;
            padding-left: 0;
            list-style: none;
        }
        .modal-dialog {
            max-width: 600px; /* Modal ki width control */
        }
    </style>
</head>
<body>

<div class="container my-5">
    <h1>USERS DATA</h1>
    <br><br>
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="panel">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Password</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query=mysqli_query($connection , "SELECT * FROM register");
                            foreach($query as $data){
                            ?>
                            <tr>
                                <th scope="row"><?php echo $data['user_id']?></th>
                                <td><?php echo $data['user_name']?></td>
                                <td><?php echo $data['user_email']?></td>
                                <td><?php echo $data['user_password']?></td>
                                <td>
                                    <ul class="action-list">
                                        <!-- Delete -->
                                        <li>
                                            <a href="#" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#delete<?php echo $data['user_id']?>">
                                                <em class="fa fa-trash"></em>
                                            </a>
                                        </li>
                                        <!-- Update -->
                                        <li>
                                            <a href="#" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#update<?php echo $data['user_id']?>">
                                                <em class="fa fa-edit"></em>
                                            </a>
                                        </li>
                                    </ul>
                                </td>
                            </tr>

                            <!-- Delete Modal -->
                            <div class="modal fade" id="delete<?php echo $data['user_id']?>" tabindex="-1">
                              <div class="modal-dialog">
                                <div class="modal-content">
                                  <form action="../code.php" method="post">
                                    <div class="modal-header bg-danger text-white">
                                      <h5 class="modal-title">Delete User</h5>
                                      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                      <p>Are you sure you want to delete this user?</p>
                                      <input type="hidden" name="id" value="<?php echo $data['user_id']?>">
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
                            <div class="modal fade" id="update<?php echo $data['user_id']?>" tabindex="-1">
                              <div class="modal-dialog">
                                <div class="modal-content">
                                  <form action="../code.php" method="post">
                                    <div class="modal-header bg-success text-white">
                                      <h5 class="modal-title">Update User</h5>
                                      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                      <input type="hidden" name="id" value="<?php echo $data['user_id']?>">
                                      <div class="mb-3">
                                        <label class="form-label">Name</label>
                                        <input type="text" class="form-control" name="name" value="<?php echo $data['user_name']?>">
                                      </div>
                                      <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="text" class="form-control" name="email" value="<?php echo $data['user_email']?>">
                                      </div>
                                      <div class="mb-3">
                                        <label class="form-label">Password</label>
                                        <input type="text" class="form-control" name="password" value="<?php echo $data['user_password']?>">
                                      </div>
                                    </div>
                                    <div class="modal-footer">
                                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
