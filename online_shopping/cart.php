<?php
// header-cart popup (fixed & consistent)
// Save as cart.php and include in header

// make sure session is started before including this file
// include_once "code.php"; // already included in pages that include header

// enable error display during development (remove on production)
// error_reporting(E_ALL); ini_set('display_errors', 1);
// ensure DB connection and session are available
include_once "code.php";

?>
<!-- Cart -->
<style>
	a{ text-decoration: none; }
	.header-cart-item-img img{ width:60px; height:60px; object-fit:cover; }
	.header-cart-buttons .btn{ min-width:120px; }
</style>

<div class="wrap-header-cart js-panel-cart">
	<div class="s-full js-hide-cart"></div>

	<div class="header-cart flex-col-l p-l-65 p-r-25">
		<div class="header-cart-title flex-w flex-sb-m p-b-8">
			<span class="mtext-103 cl2">Your Cart</span>
			<div class="fs-35 lh-10 cl2 p-lr-5 pointer hov-cl1 trans-04 js-hide-cart">
				<i class="zmdi zmdi-close"></i>
			</div>
		</div>

		<div class="header-cart-content flex-w js-pscroll">
			<?php
			// ensure DB connection and session exist
			// if(!isset($connection)){
			//     // try to include connection if not present
			//     @include_once "code.php";
			// }

			$_SESSION['grand_total'] = 0; // always init

			if (isset($_SESSION['userID'])) {
				$user_id = (int) $_SESSION['userID'];

				// Use consistent column names (products_id, products_qty, products_price)
				$sidecart_q = mysqli_query($connection,
					"SELECT products.p_id, products.p_name, products.p_image,
					        add_to_cart.cart_id, add_to_cart.products_id, add_to_cart.products_qty, add_to_cart.products_price
				     FROM products
				     JOIN add_to_cart ON products.p_id = add_to_cart.products_id
				     WHERE add_to_cart.customer_id = $user_id
				     ORDER BY add_to_cart.cart_id DESC");

				if ($sidecart_q && mysqli_num_rows($sidecart_q) > 0) {
					echo '<ul class="header-cart-wrapitem w-full">';
					while ($side = mysqli_fetch_assoc($sidecart_q)) {
						$sub = (float)$side['products_qty'] * (float)$side['products_price'];
						$_SESSION['grand_total'] += $sub;
						// safe outputs
						$pimage = htmlspecialchars($side['p_image']);
						$pname  = htmlspecialchars($side['p_name']);
						$qty    = (int)$side['products_qty'];
						$price  = number_format((float)$side['products_price'],2);
						?>
						<li class="header-cart-item flex-w flex-t m-b-12">
							<div class="header-cart-item-img">
								<img src="image/<?php echo $pimage ?>" alt="IMG">
							</div>

							<div class="header-cart-item-txt p-t-8">
								<a href="#" class="header-cart-item-name m-b-18 hov-cl1 trans-04">
									<?php echo $pname ?>
								</a>

								<span class="header-cart-item-info">
									<?php echo $qty ?> x $<?php echo $price ?>
								</span>
							</div>
						</li>
						<?php
					}
					echo '</ul>';
				} else {
					echo '<p style="padding:10px;">Your cart is empty.</p>';
				}
			} else {
				echo '<p style="padding:10px;">Please <a href="login.php">login</a> to see your cart.</p>';
			}
			?>

			<div class="w-full">
				<div class="header-cart-total w-full p-tb-20">
					<strong>Total:</strong> $<?php echo number_format($_SESSION['grand_total'],2); ?>
				</div>

				<div class="header-cart-buttons flex-w w-full">
					<a href="shoping-cart.php" class="flex-c-m stext-101 cl0 size-107 bg3 bor2 hov-btn3 p-lr-15 trans-04 m-r-8 m-b-10">
						View Cart
					</a>

					<a href="shoping-cart.php" class="flex-c-m stext-101 cl0 size-107 bg3 bor2 hov-btn3 p-lr-15 trans-04 m-b-10">
						Check Out
					</a>
				</div>
			</div>

		</div>
	</div>
</div>
