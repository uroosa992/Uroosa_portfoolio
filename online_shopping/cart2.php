	<!-- Cart -->
      <?php
include_once "code.php";
?>

	<div class="wrap-header-cart js-panel-cart">
		<div class="s-full js-hide-cart"></div>

		<div class="header-cart flex-col-l p-l-65 p-r-25">
			<div class="header-cart-title flex-w flex-sb-m p-b-8">
				<span class="mtext-103 cl2">
					Your Cart
				</span>

				<div class="fs-35 lh-10 cl2 p-lr-5 pointer hov-cl1 trans-04 js-hide-cart">
					<i class="zmdi zmdi-close"></i>
				</div>
			</div>
			<div class="header-cart-content flex-w js-pscroll">
				<ul class="header-cart-wrapitem w-full">
			     <?php
				if (isset($_SESSION['userID'])) {
					$user_id=$_SESSION['userID'];
					$sidecart=mysqli_query($connection,"select products.*,add_to_cart.* from products inner join add_to_cart on products.p_id=add_to_cart.product_id where add_to_cart.users_id =".$_SESSION['userID']."");
					if (mysqli_num_rows($sidecart)>0) {
						$_SESSION['grand_total']=0;
						foreach ($sidecart as $sidecartdata) {
							$_SESSION['sub_total']=$sidecartdata['product_qty']*$sidecartdata['product_price'];
							$_SESSION['grand_total']+=$_SESSION['sub_total'];
							?>
					<li class="header-cart-item flex-w flex-t m-b-12">
						<div class="header-cart-item-img">
							<img src="images/<?php echo $sidecartdata['p_image']?>" alt="IMG">
						</div>

						<div class="header-cart-item-txt p-t-8">
							<a href="#" class="header-cart-item-name m-b-18 hov-cl1 trans-04">
							<?php echo $sidecartdata['p_name']?>
							</a>

							<span class="header-cart-item-info">
							<?php echo $sidecartdata['product_qty']?> x <?php echo "$".$sidecartdata['product_price']?>
							</span>
						</div>
					</li>
					<?php		
						}
					}
				}
				?>
				</ul>
				<div class="w-full">
				<div class="header-cart-total w-full p-tb-40">
						Total: $<?php echo $_SESSION['g_total']?>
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