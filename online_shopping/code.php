<?php
$connection=mysqli_connect("localhost","root","","onlineshop");
include_once "session.php";

// if($connection){
//     echo "connection";
// }



 //role base work
//register code 
if(isset($_POST['register'])) {
    $name =$_POST['user_name'];
    $email =$_POST['user_email'];
    $password =$_POST['user_password'];
   


    $insertquery= mysqli_query($connection , "insert into register(user_name,user_email,user_password) values ('$name','$email','$password')");

     if($insertquery){
        echo"<script>  
        alert('acc created successfully')
        location.assign('login.php')
        </script>";
    $_SESSION['message']="account created successfully! Thank you";
    header("location:login.php");
    }
    
}

//login code 
if(isset($_POST['login'])){
    
    $email=$_POST['user_email'];
    $password=$_POST['user_password'];
  
   
  
    $checkquery=mysqli_query($connection , "select * from register where user_email ='$email' AND user_password = '$password'");


    if(mysqli_num_rows($checkquery) > 0){
        $data = mysqli_fetch_assoc($checkquery);

        if($data['role']=="admin"){
            //  echo "Welcome Admin";
            $_SESSION['adminID']=$data['user_id'];
            $_SESSION['adminName']=$data['user_name'];
            header("location:adminpanel/public.php?index");
           
           
        }
        elseif($data['role']=="user"){
            // echo "Welcome User";
             $_SESSION['userID']=$data['user_id'];
             header("location:index.php");
          
        }
        else{
            echo "Invalid Role";
        }
    }
    else{
        echo "<script>
        alert('Your email or password is incorrect please try again!')
        location.assign('login.php')
        </script>";
    }

    // if($query){
    //     echo"<script>
    //     alert('data inserted successfully')
    //     location.assign('form.php')
    //     </script>";
    // }
}


// ================== DELETE register ==================
if (isset($_POST['delete'])) {
    $id = $_POST['id'];

    $query = "DELETE FROM register WHERE user_id='$id'";
    $run = mysqli_query($connection, $query);

    if ($run) {
        header("Location: adminpanel/public.php?index");
        exit();
    } else {
        header("Location: adminpanel/index.php?msg=delete_failed");
        exit();
    }
}

// ================== UPDATE register==================
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "UPDATE register 
              SET user_name='$name', user_email='$email', user_password='$password' 
              WHERE user_id='$id'";
    $run = mysqli_query($connection, $query);

    if ($run) {
        header("Location: adminpanel/public.php?index");
        exit();
    } else {
        header("Location: adminpanel/index.php?msg=update_fail");
        exit();
    }
}


  





  //add category with file uploading

  if (isset($_POST['addcategory'])) {
     $cat_name= $_POST['cat_name'];
     
     //file uploading

     $file_name=$_FILES['cat_image']['name'];
     $file_size=$_FILES['cat_image']['size'];
     $file_tmp=$_FILES['cat_image']['tmp_name'];
     $file_type = pathinfo($file_name , PATHINFO_EXTENSION);

     $destination = "image/".$file_name;
     if(move_uploaded_file($file_tmp,$destination)){

        $imagequery =mysqli_query($connection , "insert into category(cat_name,cat_image) values('$cat_name','$file_name')");

        if($imagequery){
            echo"<script>
        alert('Add category successfully!')
        location.assign('adminpanel/public.php?addcategory')
        </script>";
        }
     }
  }
  // add product code

if(isset($_POST['addproduct'])){
    $p_name=$_POST['p_name'];
    $p_price=$_POST['p_price'];
    $p_quality=$_POST['p_quality'];
    $p_quantity=$_POST['p_quantity'];
    $p_description=$_POST['p_description'];
    $choosecat=$_POST['choosecat'];

    // Generate unique 7-digit product ID
    function generateProductID($connection) {
        do {
            $product_id = str_pad(mt_rand(0, 9999999), 7, '0', STR_PAD_LEFT);
            $check = mysqli_query($connection, "SELECT * FROM products WHERE p_id='$product_id'");
        } while(mysqli_num_rows($check) > 0);
        return $product_id;
    }
    $unique_product_id = generateProductID($connection);

    //  file uploading
    $file_name=$_FILES['p_image']['name'];
    $file_size=$_FILES['p_image']['size'];
    $file_tmp=$_FILES['p_image']['tmp_name'];
    $file_type=pathinfo($file_name, PATHINFO_EXTENSION);

    $destination="image/".$file_name;

    if(move_uploaded_file($file_tmp,$destination)){
        echo "file uploaded";

        $imagequery = mysqli_query($connection,"insert into products(p_id, p_name, p_price, p_quality, p_quantity, p_description, p_image, subcategory_id ) values ('$unique_product_id', '$p_name','$p_price','$p_quality','$p_quantity','$p_description','$file_name','$choosecat')");
       
        if($imagequery){
            echo "<script>
            alert('Add product successfully!')
            location.assign('adminpanel/public.php?addproduct')
            </script>";
        }
    } 
}



 


// add to cart code
if(isset($_POST['addtocart'])){
     $customer_id=$_SESSION['userID'];
    $cartproducts_id = $_POST['cartpro_id'];
    $cartproducts_qty = $_POST['num-product'];
    $cartpro_price = $_POST['cartproprice'];

    // Check if product already exists in cart
    $check_cart = mysqli_query($connection, "SELECT * FROM add_to_cart WHERE customer_id='$customer_id' AND products_id='$cartproducts_id'");
    if (mysqli_num_rows($check_cart) > 0) {
        // If exists, update quantity
        $update_cart = mysqli_query($connection, "UPDATE add_to_cart SET products_qty = products_qty + $cartproducts_qty WHERE customer_id='$customer_id' AND products_id='$cartproducts_id'");
        if($update_cart){
            echo "<script>
            alert('Add to cart successfully')
            location.assign('shoping-cart.php')
            </script>";
        }
    }
    else{
    $addtocart=mysqli_query($connection,"insert into add_to_cart (customer_id,products_id,products_qty,products_price) values ('$customer_id','$cartproducts_id','$cartproducts_qty','$cartpro_price')");
    if($addtocart){
        echo "<script>
        alert('Add to cart successfully')
        location.assign('shoping-cart.php')
        </script>";
    }  
  } 
}


if (isset($_POST['cart_id'], $_POST['quantity'])) {
    $cart_id = intval($_POST['cart_id']);
    $qty = intval($_POST['quantity']);

    if ($qty > 0) {
        mysqli_query($connection, "UPDATE add_to_cart SET products_qty='$qty' WHERE cart_id='$cart_id'");
        echo "ok";
    } else {
        echo "invalid";
    }
} 


// final order place code

// ...existing code...

if (isset($_POST['checkout'])) {
    if (!isset($_SESSION['userID'])) {
        header("Location: login.php");
        exit();
    }

    $cust_id = $_SESSION['userID'];
    $payment_method = $_POST['payment_method'];
    $grand_total = $_SESSION['grand_total'] ?? 0;

    if ($grand_total <= 0) {
        echo "<script>alert('Your cart is empty!'); window.location='shoping-cart.php';</script>";
        exit();
    }

    // Function to generate unique 16-digit order number
    function generateOrderNumber($connection) {
        do {
            $order_number = str_pad(mt_rand(0, 9999999999999999), 16, '0', STR_PAD_LEFT);
            $check = mysqli_query($connection, "SELECT * FROM orders WHERE order_number='$order_number'");
        } while(mysqli_num_rows($check) > 0);
        return $order_number;
    }

    $cart_query = mysqli_query($connection, "SELECT * FROM add_to_cart WHERE customer_id = '$cust_id'");

    if (mysqli_num_rows($cart_query) > 0) {
        $order_number = generateOrderNumber($connection); // Generate once per order

        while ($cart_item = mysqli_fetch_assoc($cart_query)) {
            $prod_id = $cart_item['products_id'];
            $prod_price = $cart_item['products_price'];
            $prod_qty = $cart_item['products_qty'];
            $total_amount = $prod_price * $prod_qty;

            // Insert order with order_number
            $sql = "INSERT INTO orders (cust_id, prod_id, prod_price, prod_qty, total_amount, date_time, payment_method, payment_status, dispatch_status, order_number,return_status) 
                    VALUES ('$cust_id', '$prod_id', '$prod_price', '$prod_qty', '$total_amount', NOW(), '$payment_method', 'Pending', 'Pending', '$order_number','None')";
            mysqli_query($connection, $sql);
        }

        mysqli_query($connection, "DELETE FROM add_to_cart WHERE customer_id = '$cust_id'");

        echo "<script>alert('Your order has been placed successfully!'); window.location='order_list.php';</script>";
    } else {
        echo "<script>alert('Your cart is empty!'); window.location='shoping-cart.php';</script>";
    }
}







//////////////// update order code from admin panel

if (isset($_POST['update_order'])) {
    $order_id = $_POST['order_id'];
    $payment_status = $_POST['payment_status'];
    $dispatch_status = $_POST['dispatch_status'];

    $sql = "UPDATE orders SET payment_status=?, dispatch_status=? WHERE order_id=?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("ssi", $payment_status, $dispatch_status, $order_id);

    if ($stmt->execute()) {
        header("Location: adminpanel/public.php?order");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
}




//contact code
if(isset($_POST["contact"])){
$name = $_POST["name"];
$email = $_POST["email"];
$message = $_POST["message"];

$insertcontactQuery = mysqli_query($connection,"insert into contact(name,email,message) values ('$name','$email','$message')");

if($insertcontactQuery){
   echo " <script>
    alert('hello')
    location.assign('index.php')
   </script>";
}
}

//feedback code
if(isset($_POST['submit_feedback'])){
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $age = $_POST['age'];
    $email = $_POST['email'];
    $satisfaction = $_POST['satisfaction'];
    $expectations = $_POST['expectations'];
    $recommend = $_POST['recommend'];

    $insertfeedbackQuery = mysqli_query($connection,"insert into feedbacks(name,phone,age,email,satisfaction,expectations,recommend) values ('$name','$phone','$age','$email','$satisfaction','$expectations','$recommend')");

    if($insertfeedbackQuery){
        echo "<script>
        alert('Thank you for your feedback!')
        location.assign('index.php')
        </script>";
    }
}

// return and replace code

if (isset($_POST['return_request'])) {
    $order_id = $_POST['order_id'];
    $cust_id = $_SESSION['userID'];
    $request_type = $_POST['request_type'];
    $reason = $_POST['reason'];
    $request_date = date('Y-m-d H:i:s');

    // Check if order is within 7 days
    $order_query = mysqli_query($connection, "SELECT date_time FROM orders WHERE order_id='$order_id' AND cust_id='$cust_id'");
    $order = mysqli_fetch_assoc($order_query);
    $order_date = strtotime($order['date_time']);
    $today = time();
    $days_since = ($today - $order_date) / (60*60*24);

    if ($days_since <= 7) {
        // Insert return/replace request
        $insert = mysqli_query($connection, "INSERT INTO returns (order_id, customer_id, request_type, reason, request_date) VALUES ('$order_id', '$cust_id', '$request_type', '$reason', '$request_date')");
        // Update order return_status
        mysqli_query($connection, "UPDATE orders SET return_status='$request_type Requested' WHERE order_id='$order_id'");
        echo "<script>alert('Your request has been submitted!'); window.location='order_list.php';</script>";
    } else {
        echo "<script>alert('Return/Replace period expired!'); window.location='order_list.php';</script>";
    }
}
// ...existing code...
?>  