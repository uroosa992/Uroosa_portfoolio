<?php
include_once "../code.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders Data</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" />
    <link rel="stylesheet" href="../table.css">
</head>
<body>

<div class="container" style="margin-top:100px;">
   <h1 class="text-center text-black py-2" style="background-color: #c98895;">FEEDBACK DATA</h1>
   <div class="row mt-4">
        <div class="col-md-12">
            <div class="panel shadow-sm p-3 bg-white rounded">
                <div class="panel-body table-responsive">
                    <table class="table table-bordered table-striped align-middle text-center">
                        <thead class="table-light text-black">
                            <tr>
                                <th scope="col"> ID</th>
                                <th scope="col">Name</th>
                                <th scope="col">Phone</th> 
                                <th scope="col">Age</th>   
                                <th scope="col">Email</th>   
                                <th scope="col">Satisfaction</th>        
                                <th scope="col">Expectation</th>
                                <th scope="col">Recommended</th>
                                <th scope="col">Created At</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = mysqli_query($connection , "SELECT * FROM feedbacks");
                            foreach($query as $data){
                            ?>
                            <tr>
                                <td><?php echo $data['id']?></td>
                                <td><?php echo $data['name']?></td>
                                <td><?php echo $data['phone']?></td>
                                <td><?php echo $data['age']?></td>
                                <td><?php echo $data['email']?></td>
                                <td><?php echo $data['satisfaction']?></td>
                                <td><?php echo $data['expectations']?></td>
                                <td><?php echo $data['recommend']?></td>
                                <td><?php echo $data['created_at']?></td>
                            </tr>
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
