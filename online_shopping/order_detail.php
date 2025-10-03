<form action="return_request.php" method="post">
  <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
  
  <label>Reason for Return/Replace:</label>
  <textarea name="reason" required></textarea>
  
  <button type="submit" name="return_request" class="btn btn-danger">Submit Request</button>
</form>
