<?php


include_once "header.php";

include_once "cart.php";

include_once "code.php";

?>
<style>
	a{
		text-decoration: none;
	}
</style>
<br><br><br><br><br>


<!-- Product Detail -->
<br><br>
<?php
if (isset($_GET['id'])) {
	$id = $_GET['id'];

	$productQuery = mysqli_query($connection, "select * from products where p_id ='$id'");
	$dataProduct = mysqli_fetch_assoc($productQuery);
?>


	<form action="code.php" method="post">
		<input type="hidden" name="cartpro_id" value="<?php echo $_GET['id'] ?>">

		<section class="sec-product-detail bg0 p-t-65 p-b-60">
			<div class="container">
				<div class="row">
					<div class="col-md-6 col-lg-7 p-b-30">
						<div class="p-l-25 p-r-30 p-lr-0-lg">
							<div class="wrap-slick3 flex-sb flex-w">
								<div class="wrap-slick3-dots"></div>
								<div class="wrap-slick3-arrows flex-sb-m flex-w"></div>

								<div class="slick3 gallery-lb">
									<div class="item-slick3" data-thumb="image/<?php echo $dataProduct['p_image'] ?>">
										<div class="wrap-pic-w pos-relative">
											<img style="height:800px;" src="image/<?php echo $dataProduct['p_image'] ?>" alt="IMG-PRODUCT">

											<a class="flex-c-m size-108 how-pos1 bor0 fs-16 cl10 bg0 hov-btn3 trans-04" href="image/<?php echo $dataProduct['p_image'] ?>">
												<i class="fa fa-expand"></i>
											</a>
										</div>
									</div>

									<div class="item-slick3" data-thumb="image/<?php echo $dataProduct['p_image'] ?>">
										<div class="wrap-pic-w pos-relative">
											<img src="image/<?php echo $dataProduct['p_image'] ?>" alt="IMG-PRODUCT">

											<a class="flex-c-m size-108 how-pos1 bor0 fs-16 cl10 bg0 hov-btn3 trans-04" href="image/<?php echo $dataProduct['p_image'] ?>">
												<i class="fa fa-expand"></i>
											</a>
										</div>
									</div>

									<div class="item-slick3" data-thumb="image/<?php echo $dataProduct['p_image'] ?>">
										<div class="wrap-pic-w pos-relative">
											<img src="image/<?php echo $dataProduct['p_image'] ?>" alt="IMG-PRODUCT">

											<a class="flex-c-m size-108 how-pos1 bor0 fs-16 cl10 bg0 hov-btn3 trans-04" href="image/<?php echo $dataProduct['p_image'] ?>">
												<i class="fa fa-expand"></i>
											</a>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>

					<div class="col-md-6 col-lg-5 p-b-30">
						<div class="p-r-50 p-t-5 p-lr-0-lg">
							<h4 class="mtext-105 cl2 js-name-detail p-b-14">
								<?php echo $dataProduct['p_name'] ?>
							</h4>

							<span class="mtext-106 cl2">
								$<?php echo $dataProduct['p_price'] ?>
							</span>

							<p class="stext-102 cl3 p-t-23">
								<?php echo $dataProduct['p_description'] ?>
							</p>

							<p class="stext-102 cl3 p-t-23">
								<?php echo $dataProduct['p_quality'] ?>
							</p>

							<!--  -->
							<div class="p-t-33">


								<div class="flex-w flex-r-m p-b-10">
									<div class="size-204 flex-w flex-m respon6-next">
										<div class="wrap-num-product flex-w m-r-20 m-tb-10">
											<div class="btn-num-product-down cl8 hov-btn3 trans-04 flex-c-m">
												<i class="fs-16 zmdi zmdi-minus"></i>
											</div>

											<input class="mtext-104 cl3 txt-center num-product" type="number" name="num-product" value="1">

											<div class="btn-num-product-up cl8 hov-btn3 trans-04 flex-c-m">
												<i class="fs-16 zmdi zmdi-plus"></i>
											</div>
										</div>


										<!-- PRICE INPUT FIELD PRODUCT -->

										<input type="hidden" name="cartproprice" value="<?php echo $dataProduct['p_price'] ?>">


										<?php
										if (isset($_SESSION['userID'])) {
										?>
											<button type="submit" name="addtocart" class="flex-c-m stext-101 cl0 size-101 bg1 bor1 hov-btn1 p-lr-15 trans-04 js-addcart-detail">
												Add to cart
											</button>
										<?php
										} else {
										?>
											<button class="flex-c-m stext-101 cl0 size-101 bg1 bor1 hov-btn1 p-lr-15 trans-04 js-addcart-detail"><a href="login.php" class="text-white">LOGIN FIRST</a></button>
										<?php
										}
										?>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
		</section>
	</form>
<?php
}
?>



				

				

				

				

				
			
<?php
include_once "footer.php";
?>