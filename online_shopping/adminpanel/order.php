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

    <style>
        .orders-container {
            max-width: 200% !important;  /* container ko zyada wide kar diya */
        }
        table th, table td {
            white-space: nowrap; /* text wrap na ho */
            vertical-align: middle;
        }
        .action-form select {
            width: 140px;
        }
    </style>
</head>
<body>

<div class="container-fluid orders-container" style="margin-top:60px;">
   <h1 class="text-center text-black py-2 mb-4" style="background-color: #c98895;">ORDERS DATA</h1>
   <div class="row">
        <div class="col-12">
            <div class="shadow-sm p-3 bg-white rounded">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped text-center align-middle">
                        <thead class="table-light text-black">
                            <tr>
                                <th>Order ID</th>
                                <th>Customer ID</th>
                                <th>Product ID</th> 
                                <th>Product Price</th>   
                                <th>Product Qty</th>   
                                <th>Total Amount</th>        
                                <th>Date Time</th>
                                <th>Payment Method</th>
                                <th>Payment Status</th>
                                <th>Dispatch Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = mysqli_query($connection , "SELECT * FROM orders");
                            foreach($query as $data){
                            ?>
                            <tr>
                                <td><?php echo $data['order_id']?></td>
                                <td><?php echo $data['cust_id']?></td>
                                <td><?php echo $data['prod_id']?></td>
                                <td><?php echo $data['prod_price']?></td>
                                <td><?php echo $data['prod_qty']?></td>
                                <td><?php echo $data['total_amount']?></td>
                                <td><?php echo $data['date_time']?></td>
                                <td><?php echo $data['payment_method']?></td>
                                <td><?php echo $data['payment_status']?></td>
                                <td><?php echo $data['dispatch_status']?></td>
                                <td>
                                    <form action="../code.php" method="post" class="d-flex align-items-center justify-content-center gap-2 action-form">
                                        <input type="hidden" name="order_id" value="<?php echo $data['order_id']; ?>">
                                        <input type="hidden" name="update_order" value="1">

                                        <!-- Payment Status -->
                                        <select name="payment_status" class="form-select form-select-sm">
                                            <option value="Pending" <?php if($data['payment_status']=="Pending") echo "selected"; ?>>Pending</option>
                                            <option value="Paid" <?php if($data['payment_status']=="Paid") echo "selected"; ?>>Paid</option>
                                            <option value="Failed" <?php if($data['payment_status']=="Failed") echo "selected"; ?>>Failed</option>
                                        </select>

                                        <!-- Dispatch Status -->
                                        <select name="dispatch_status" class="form-select form-select-sm">
                                            <option value="Pending" <?php if($data['dispatch_status']=="Pending") echo "selected"; ?>>Pending</option>
                                            <option value="Dispatched" <?php if($data['dispatch_status']=="Dispatched") echo "selected"; ?>>Dispatched</option>
                                            <option value="Delivered" <?php if($data['dispatch_status']=="Delivered") echo "selected"; ?>>Delivered</option>
                                            <option value="Rejected" <?php if($data['dispatch_status']=="Rejected") echo "selected"; ?>>Rejected</option>
                                        </select>

                                        <!-- Update Button -->
                                        <button style="background-color:#c98895; color:white;" type="submit" class="btn btn-sm">Update</button>
                                    </form>
                                </td>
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
