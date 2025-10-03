<?php
include_once "header.php";
include_once "cart.php";
include_once "code.php";
?>
<head>
    <style>
        .orders-table {
            width: 95%;
            margin: 40px auto;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 2px 8px #eee;
        }
        .orders-table th, .orders-table td {
            padding: 14px 18px;
            border-bottom: 1px solid #eee;
            text-align: center;
        }
        .orders-table th {
            background: #f7f7f7;
            font-weight: bold;
            font-size: 16px;
        }
        .orders-table tr:hover {
            background: #f0f8ff;
        }
        .return-form select, .return-form input[type="text"] {
            padding: 7px 12px;
            margin-right: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .return-form button {
            padding: 7px 18px;
            background: #007bff;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .return-form button:hover {
            background: #0056b3;
        }
        .expired {
            color: #888;
            font-style: italic;
        }
        .container {
            max-width: 1200px;
            margin: auto;
        }
    </style>
</head>
<body>
    <!-- Title page -->
    <section class="bg-img1 txt-center p-lr-15 p-tb-92" >
        <h2 class="ltext-105 cl0 txt-center">
            My Orders
        </h2>
    </section>
    <div class="container">
        <table class="orders-table">
            <tr>
                <th>Order Number</th>
                <th>Date</th>
                <th>Status</th>
                <th>Return/Replace</th>
                <th>Request Info</th>
            </tr>
            <?php
            $query = mysqli_query($connection, "SELECT * FROM orders WHERE cust_id='$user_id' ORDER BY date_time DESC");
            if (mysqli_num_rows($query) == 0) {
                echo "<tr><td colspan='5'>No orders found.</td></tr>";
            }
            while($order = mysqli_fetch_assoc($query)) {
                $order_date = strtotime($order['date_time']);
                $today = time();
                $days_since = ($today - $order_date) / (60*60*24);

                // Check if return/replace request exists
                $return_info = '';
                $return_query = mysqli_query($connection, "SELECT * FROM returns WHERE order_id='{$order['order_id']}'");
                if (mysqli_num_rows($return_query) >
                
                0) {
                    $return_row = mysqli_fetch_assoc($return_query);
                    $return_info = "<strong>Type:</strong> {$return_row['request_type']}<br>
                                    <strong>Reason:</strong> {$return_row['reason']}<br>
                                    <strong>Status:</strong> {$return_row['status']}";
                }

                echo "<tr>
                    <td>{$order['order_number']}</td>
                    <td>" . date('d M Y', $order_date) . "</td>
                    <td>{$order['return_status']}</td>
                    <td>";
                if ($days_since <= 7 && $order['return_status'] == 'None') {
                    echo "<form class='return-form' method='post' action='code.php'>
                        <input type='hidden' name='order_id' value='{$order['order_id']}'>
                        <select name='request_type'>
                            <option value='Return'>Return</option>
                            <option value='Replace'>Replace</option>
                        </select>
                        <input type='text' name='reason' placeholder='Reason' required>
                        <button type='submit' name='return_request'>Request</button>
                    </form>";
                } else if ($order['return_status'] != 'None') {
                    echo "<span style='color:green;'>{$order['return_status']}</span>";
                } else {
                    echo "<span class='expired'>Request period expired</span>";
                }
                echo "</td>
                    <td>{$return_info}</td>
                </tr>";
            }
            ?>
        </table>
    </div>
<?php include_once "footer.php"; ?>