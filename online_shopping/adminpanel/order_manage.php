<?php
include_once "../code.php";

$order = null;

if(isset($_GET['id']) && is_numeric($_GET['id'])){
    $order_id = $_GET['id'];
    $getOrder = mysqli_query($connection, "SELECT * FROM orders WHERE id = '$order_id'");

    if($getOrder && mysqli_num_rows($getOrder) > 0){
        $order = mysqli_fetch_assoc($getOrder);
    }
}
?>

<?php if(!empty($order)): ?>
<form method="post" action="update_order.php">
  <input type="hidden" name="order_id" value="<?php echo $order['order_gid']; ?>">

  <select name="payment_status">
      <option value="Pending" <?php if($order['payment_status']=='Pending') echo 'selected'; ?>>Pending</option>
      <option value="Paid" <?php if($order['payment_status']=='Paid') echo 'selected'; ?>>Paid</option>
      <option value="Failed" <?php if($order['payment_status']=='Failed') echo 'selected'; ?>>Failed</option>
  </select>

  <select name="dispatch_status">
      <option value="Processing" <?php if($order['dispatch_status']=='Processing') echo 'selected'; ?>>Processing</option>
      <option value="Shipped" <?php if($order['dispatch_status']=='Shipped') echo 'selected'; ?>>Shipped</option>
      <option value="Delivered" <?php if($order['dispatch_status']=='Delivered') echo 'selected'; ?>>Delivered</option>
  </select>

  <button type="submit" name="update_order">Update</button>
</form>
<?php else: ?>
<p>Order not found!</p>
<?php endif; ?>
