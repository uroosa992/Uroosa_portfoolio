<?php
include_once "session.php";
include_once "code.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<title>Home</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
<!--===============================================================================================-->	
	<link rel="icon" type="image/png" href="images/icons/favicon.png"/>
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/bootstrap/css/bootstrap.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/font-awesome-4.7.0/css/font-awesome.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/iconic/css/material-design-iconic-font.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/linearicons-v1.0.0/icon-font.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/animate/animate.css">
<!--===============================================================================================-->	
	<link rel="stylesheet" type="text/css" href="vendor/css-hamburgers/hamburgers.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/animsition/css/animsition.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/select2/select2.min.css">
<!--===============================================================================================-->	
	<link rel="stylesheet" type="text/css" href="vendor/daterangepicker/daterangepicker.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/slick/slick.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/MagnificPopup/magnific-popup.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/perfect-scrollbar/perfect-scrollbar.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="css/util.css">
	<link rel="stylesheet" type="text/css" href="css/main.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<!--===============================================================================================-->
</head>
<body class="animsition">
	
	<!-- Header -->
	<header>
		<!-- Header desktop -->
		<div class="container-menu-desktop">
			<!-- Topbar -->
			

			<div class="wrap-menu-desktop">
				<nav class="limiter-menu-desktop container">
					
					<!-- Logo desktop -->		
					
						<h4 style="text-decoration:none;  font-size:30px;">OnlineShop</h4>
					

					<!-- Menu desktop -->
					<div class="menu-desktop">
						<ul class="main-menu">
							<li >
								<a href="index.php">Home</a>
							</li>

							<li>
						        <a href="about.php">About</a>	
                            </li>
							<li >
								<a href="shoping-cart.php">Features</a>
							</li>
							<li >
								<a href="feedback.php">Feedback</a>
							</li>
	 
					<li class="dropdown">
  <a href="#" class="flex-c-m trans-04 p-lr-25">Category</a>
  <ul class="sub-menu">
    <li>
      <a href="arts.php">Arts</a>
      <ul class="sub-menu">
        <li><a href="painting.php">Paintings</a></li>
        <li><a href="craft.php">Crafts</a></li>
        <li><a href="decoration.php">Decorations</a></li>
      </ul>
    </li>

    <li>
      <a href="giftarticles.php">Gift Articles</a>
      <ul class="sub-menu">
        <li><a href="showpieces.php">Showpieces</a></li>
        <li><a href="photoframes.php">Photo Frames</a></li>
        <li><a href="keychains.php">Keychains</a></li>
      </ul>
    </li>

    <li>
      <a href="greeting_cards.php">Greeting Cards</a>
      <ul class="sub-menu">
        <li><a href="eidcards.php">Eid Cards</a></li>
        <li><a href="birthdaycards.php">Birthday Cards</a></li>
       
       
      </ul>
    </li>

    <li>
      <a href="dolls.php">Dolls</a>
      <ul class="sub-menu">
        <li><a href="softtoys.php">Soft Toys</a></li>
        <li><a href="barbiedolls.php">Barbie Dolls</a></li>
     
      </ul>
    </li>

    <li>
      <a href="handbag.php">Hand Bags</a>
      <ul class="sub-menu">
        <li><a href="casualbags.php">Casual Bags</a></li>
        <li><a href="partybags.php">Party Bags</a></li>
       
      </ul>
    </li>

    <li>
      <a href="wallets.php">Wallets</a>
      <ul class="sub-menu">
        <li><a href="menwallets.php">Men Wallets</a></li>
        <li><a href="womenwallets.php">Women Wallets</a></li>
      
      </ul>
    </li>

    <li>
      <a href="beauty_products.php">Beauty Products</a>
      <ul class="sub-menu">
        <li><a href="makeup.php">Makeup</a></li>
        <li><a href="skincare.php">Skincare</a></li>
        <li><a href="haircare.php">Haircare</a></li>
      </ul>
    </li>
  </ul>
</li>
<li>
								<a href="contact.php">Contact</a>		
							</li> 
							 <?php
                            if(isset($_SESSION['userID'])){
                                ?>
                                 <li>
								<a href="logout.php">Logout</a>
							</li>
                                <?php
                            }else{
                                ?>

                                <li>
								<a href="login.php">Login</a>
							</li>

                            <?php
                            }
                            ?>
					</div>	

					<!-- Icon header -->
					<div class="wrap-icon-header flex-w flex-r-m">
						<div class="icon-header-item cl2 hov-cl1 trans-04 p-l-22 p-r-11 js-show-modal-search">
							<i class="zmdi zmdi-search"></i>
						</div>

						<div class="icon-header-item cl2 hov-cl1 trans-04 p-l-22 p-r-11 icon-header-noti js-show-cart" data-notify="
						<?php
						$count = 0;
						if(isset($_SESSION['userID'])){
							$allcartData= mysqli_query($connection,"select * from add_to_cart where customer_id  = '".$_SESSION['userID']."' ");

							foreach($allcartData as $cartData){
								$count++;
							}
						}

						echo $count;
						?>">		
						<i class="zmdi zmdi-shopping-cart"></i>
						</div>


						<a href="#" class="dis-block icon-header-item cl2 hov-cl1 trans-04 p-l-22 p-r-11 icon-header-noti" data-notify="0">
							<i class="zmdi zmdi-favorite-outline"></i>
						</a>
					</div>
				</nav>
			</div>	
		</div>

		<!-- Header Mobile -->
		<div class="wrap-header-mobile">
			<!-- Logo moblie -->		
			<div class="logo-mobile">
				<a href="index.html"><img src="images/icons/logo-01.png" alt="IMG-LOGO"></a>
			</div>

			<!-- Icon header -->
			<div class="wrap-icon-header flex-w flex-r-m m-r-15">
				<div class="icon-header-item cl2 hov-cl1 trans-04 p-r-11 js-show-modal-search">
					<i class="zmdi zmdi-search"></i>
				</div>

				<div class="icon-header-item cl2 hov-cl1 trans-04 p-r-11 p-l-10 icon-header-noti js-show-cart" data-notify="2">
					<i class="zmdi zmdi-shopping-cart"></i>
				</div>

				<a href="#" class="dis-block icon-header-item cl2 hov-cl1 trans-04 p-r-11 p-l-10 icon-header-noti" data-notify="0">
					<i class="zmdi zmdi-favorite-outline"></i>
				</a>
			</div>

			<!-- Button show menu -->
			<div class="btn-show-menu-mobile hamburger hamburger--squeeze">
				<span class="hamburger-box">
					<span class="hamburger-inner"></span>
				</span>
			</div>
		</div>


		<!-- Menu Mobile -->
		

		<!-- Modal Search -->
		<div class="modal-search-header flex-c-m trans-04 js-hide-modal-search">
			<div class="container-search-header">
				<button class="flex-c-m btn-hide-modal-search trans-04 js-hide-modal-search">
					<img src="images/icons/icon-close2.png" alt="CLOSE">
				</button>

				<form class="wrap-search-header flex-w p-l-15">
					<button class="flex-c-m trans-04">
						<i class="zmdi zmdi-search"></i>
					</button>
					<input class="plh3" type="text" name="search" placeholder="Search...">
				</form>
			</div>
		</div>
	</header>
