<?php
session_start();
if(!isset($_SESSION['saiuser']))
{
			echo "<script> location.href='../beforelogin/loginregister.php'; </script>";
}

?>
<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <title>Eletrical - >Cable Meters Website Template</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta content="" name="keywords">
        <meta content="" name="description">

        <!-- Google Web Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Raleway:wght@600;800&display=swap" rel="stylesheet"> 

        <!-- Icon Font Stylesheet -->
        <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

        <!-- Libraries Stylesheet -->
        <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">
        <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">


        <!-- Customized Bootstrap Stylesheet -->
        <link href="css/bootstrap.min.css" rel="stylesheet">

        <!-- Template Stylesheet -->
        <link href="css/style.css" rel="stylesheet">
    </head>

    <body>

        <!-- Spinner Start -->
        <div id="spinner" class="show w-100 vh-100 bg-white position-fixed translate-middle top-50 start-50  d-flex align-items-center justify-content-center">
            <div class="spinner-grow text-primary" role="status"></div>
        </div>
        <!-- Spinner End -->


        <!-- Navbar start -->
        <div class="container-fluid fixed-top">
            <div class="container topbar bg-primary d-none d-lg-block">
                <div class="d-flex justify-content-between">
                    <div class="top-info ps-2">
                        <small class="me-3"><i class="fas fa-map-marker-alt me-2 text-secondary"></i> <a href="#" class="text-white">J.M. Road,Kasaba Bazar,Bunder,Mangaluru,Karnataka-575001,India</a></small>
                        <small class="me-3" style="padding-left:525px;"><i class="fas fa-envelope me-2 text-secondary"></i><a href="#" class="text-white">ssde.mangalore@gmail.com</a></small>
                    </div>
                    
                </div>
            </div>
            <div class="container px-0">
                <nav class="navbar navbar-light bg-white navbar-expand-xl">
                    <a href="index.php" class="navbar-brand"><h1 class="text-primary display-6"><img src="img\new.png" alt="logo" height="70" width="150"></h1></a>
                    <button class="navbar-toggler py-2 px-3" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                        <span class="fa fa-bars text-primary"></span>
                    </button>
                    <div class="collapse navbar-collapse bg-white" id="navbarCollapse">
                        <div class="navbar-nav mx-auto">
                            <a href="index.php" class="nav-item nav-link">HOME</a>
                            <a href="shop.php" class="nav-item nav-link">ABOUT US</a>
                            
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle active" data-bs-toggle="dropdown">PRODUCTS</a>
                                <div class="dropdown-menu m-0 bg-secondary rounded-0">
                                   
                                    <?php
								include 'config.php';
								$sql1 = "select * from addbrand";
								$result1 = mysqli_query($con,$sql1);
								$num1=mysqlI_num_rows($result1);
								$sl=0;
								if($num1 > 0)
								{ 
								while($row1 = mysqli_fetch_array($result1))
								{ 
								$sl+=1;
								$id=$row1[0];
								$brand=$row1['brand'];
								
								
								?>
                                    <a href="cart.php?pid=<?php echo $brand; ?>" class="dropdown-item"><?php echo $brand; ?></a>
                                    <?php
								}
								}
								?>
                                </div>
								
                            </div>
							 <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle active" data-bs-toggle="dropdown">PAGES</a>
                                <div class="dropdown-menu m-0 bg-secondary rounded-0">
                                    <a href="cart1.php" class="dropdown-item">Cart</a>
                                    <a href="chackout.php" class="dropdown-item">Checkout</a>
                                 
                                    
                                  
                                </div>
								</div>
                            <a href="contact.php" class="nav-item nav-link">CONTACT</a>
							 <a href="My Order.php" class="nav-item nav-link">MY ORDER</a>
							   <a href="billing.php" class="nav-item nav-link">VIEW INVOICE</a>
                        </div>
                        <div class="d-flex m-3 me-0">
                            <a href="colorlib-regform-34" class="position-relative me-4 my-auto">
<button class="btn border-secondary rounded-pill px-2 py-2 text-primary text-uppercase mb-4 ms-4" type="button">LogOut</button>
						</a>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
        <!-- Navbar End -->


        <!-- Modal Search Start -->
        <div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-fullscreen">
                <div class="modal-content rounded-0">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Search by keyword</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body d-flex align-items-center">
                        <div class="input-group w-75 mx-auto d-flex">
                            <input type="search" class="form-control p-3" placeholder="keywords" aria-describedby="search-icon-1">
                            <span id="search-icon-1" class="input-group-text p-3"><i class="fa fa-search"></i></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal Search End -->


        <!-- Single Page Header start -->
        <div class="container-fluid page-header py-5">
            <h1 class="text-center text-white display-6">Checkout</h1>
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item"><a href="#">Pages</a></li>
                <li class="breadcrumb-item active text-white">Checkout</li>
            </ol>
        </div>
        <!-- Single Page Header End -->

         <?php
			include 'config.php';
			$sql = "SELECT orderno from ordertb";
			$result = mysqli_query($con,$sql);
			$num=mysqlI_num_rows($result);
			
			if($num > 0)
			{ 
			while($row = mysqli_fetch_array($result))
			{ 
			$orderno=$row[0];
			}
			}
			else
			{
				$orderno="O000";
			}
			$orderno++;
			?>
        <!-- Checkout Page Start -->
        <div class="container-fluid py-5">
            <div class="container py-5">
			<?php
								include 'config.php';
								$sql1 = "select * from address where userid='".$_SESSION['saiuser']."'";
								$result1 = mysqli_query($con,$sql1);
								$count=mysqlI_num_rows($result1);
								$sl=0;
								if($count > 0)
								{ 
								while($row1 = mysqli_fetch_array($result1))
								{ 
								$sl+=1;
								$id=$row1[0];
								$name=$row1[1];
								$email=$row1[2];
								$phone=$row1[3];
								$pincode=$row1[4];
								$address=$row1[5];
								}
								}
								?>
                <h1 class="mb-4">Billing details</h1>
									<form method="post" action="#">
                    <div class="row g-5">
                        <div class="col-md-12 col-lg-6 col-xl-7">
                            <div class="row">
                                <div class="col-md-12 col-lg-6">
                                    <div class="form-item w-100">
                                        <label class="form-label my-3">UserName<sup>*</sup></label>
                                        <input type="text" name="name" value="<?php if($count>0) { echo $name;} ?>" class="form-control"pattern="[A-Za-z]+" title="letters only" required>
                                    </div>
                                </div>
                                <div class="col-md-12 col-lg-6">
                                    <div class="form-item w-100">
                                        <label class="form-label my-3">email<sup>*</sup></label>
                                        <input type="email" name="email" value="<?php if($count>0) { echo $email;} ?>"class="form-control" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,4}$" title="xyz@something.com" required >
                                    </div>
                                </div>
                            </div>
							  <div class="row">
                                <div class="col-md-12 col-lg-6">
                                    <div class="form-item w-100">
                                        <label class="form-label my-3">mobile no<sup>*</sup></label>
                                        <input type="tel" name="phone" value="<?php if($count>0) { echo $phone;} ?>" class="form-control"pattern="^\d{10}$" title="10 numeric characters only">
                                    </div>
                                </div>
                                <div class="col-md-12 col-lg-6">
                                    <div class="form-item w-100">
                                        <label class="form-label my-3">pin code<sup>*</sup></label>
                                        <input type="text" name="pincode" value="<?php if($count>0) { echo $pincode;} ?>" class="form-control">
                                    </div>
                                </div>
                            </div>
                            <div class="form-item">
                                <label class="form-label my-3">Address<sup>*</sup></label>
                                <textarea name="address" class="form-control"><?php if($count>0) { echo $address;} ?></textarea>
                            </div>
                              <div class="row g-4 text-center align-items-center justify-content-center pt-4">
                                <button type="submit" name="save" class="btn border-secondary py-3 px-4 text-uppercase w-100 text-primary">save address</button>
                            </div>
                        </div>
						</form>
						<?php
						if(isset($_POST['save']))
						{
							include 'config.php';
							$name=$_POST['name'];
							$email=$_POST['email'];
							$phone=$_POST['phone'];
							$address=$_POST['address'];
							$pincode=$_POST['pincode'];
							if ($count > 0)
							{
								$sql2 = "update address set name='".$name."',email='".$email."',phone='".$phone."',address='".$address."',pincode='".$pincode."' where userid='".$_SESSION['saiuser']."'";
								$result2 = mysqli_query($con,$sql2);	
								echo "<script>
										alert('Address Updated');
									</script>";
									echo "<script> location.href='chackout.php'; </script>";
							}
							else
							{
								$sql3 = "insert into address (name,email,phone,address,pincode,userid)values('".$name."','".$email."','".$phone."','".$address."','".$pincode."','".$_SESSION['saiuser']."')";
								$result3 = mysqli_query($con,$sql3);	
								echo "<script>
										alert('Address Added');
									</script>";
									echo "<script> location.href='chackout.php'; </script>";
							}
						}
						
					?>
                        <div class="col-md-12 col-lg-6 col-xl-5">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th scope="col">Products</th>
                                            <th scope="col">Name</th>
                                            <th scope="col">Price</th>
                                            <th scope="col">Quantity</th>
                                            <th scope="col">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
									<?php
						include 'config.php';
						$sql1 = "SELECT cart.cid, cart.id, cart.qty, cart.userid, addproduct.id, addproduct.image,  addproduct.name, addproduct.price, addproduct.description FROM cart INNER JOIN addproduct ON cart.id=addproduct.id where cart.userid='".$_SESSION['saiuser']."'";
						$result1 = mysqli_query($con,$sql1);
						$num1=mysqlI_num_rows($result1);
						$sl=0;
						$total=0;
						$tot=0;
						$subtot=0;
						if($num1 > 0)
							{ 
								while($row1 = mysqli_fetch_array($result1))
								{ 
									$cid=$row1[0];
									$id=$row1[1];
									$qty=$row1['qty'];
									$userid=$row1['userid'];
									$id=$row1['id'];
									$image=$row1['image'];
									$name=$row1['name'];
									$price=$row1['price'];
									$description=$row1['description'];
									$tot=$qty*$price;
									$total=$total+$tot;
									$subtot=$total;
									$_SESSION['tot']=$subtot;
								?>
                                        <tr>
                                            <th scope="row">
                                                <div class="d-flex align-items-center mt-2">
                                                    <img src="../admin/product/<?php echo $image; ?>" class="img-fluid rounded-circle" style="width: 90px; height: 90px;" alt="">
                                                </div>
                                            </th>
                                            <td class="py-5"><?php echo $name; ?></td>
                                            <td class="py-5">₹.<?php echo $price; ?></td>
                                            <td class="py-5"><?php echo $qty; ?></td>
                                            <td class="py-5">₹.<?php echo $tot; ?></td>
                                        </tr>
                                        <?php
							}}
							?>
                                        <tr>
                                            <th scope="row">
                                            </th>
                                            <td class="py-5"></td>
                                            <td class="py-5"></td>
                                            <td class="py-5">
                                                <p class="mb-0 text-dark py-3"><b>SUBTOTAL</b></p>
                                            </td>
                                            <td class="py-5">
                                                <div class="py-3 border-bottom border-top">
                                                    <p class="mb-0 text-dark">₹.<?php echo $total; ?></p>
                                                </div>
                                            </td>
                                        </tr>
                                        
                                        <tr>
                                            <th scope="row">
                                            </th>
											 <td class="py-5"></td>
                                            <td class="py-5"></td>
                                            <td class="py-5">
                                                <p class="mb-0 text-dark text-uppercase py-3"><b>TOTAL</b></p>
                                            </td>
                                           
                                            <td class="py-5">
                                                <div class="py-3 border-bottom border-top">
                                                    <p class="mb-0 text-dark">₹.<?php echo $subtot; ?></p>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <form method="post" action="#">
                            <div class="row g-4 text-center align-items-center justify-content-center border-bottom py-3">
                                <div class="col-12">
                                    <div class="form-check text-start my-3">
                                        <input type="checkbox" class="form-check-input  border-2 " id="Delivery-1" name="payment" value="cash_On_Delivery" required>
                                        <label class="form-check-label" for="Delivery-1">Cash On Delivery</label>
                                    </div>
                                </div>
                            </div>
							  
                            <div class="row g-4 text-center align-items-center justify-content-center pt-4">
                                <button type="submit" name="submit" class="btn border-secondary py-3 px-4 text-uppercase w-100 text-primary">Place Order</button>
                            </div>
                        </div>
                    </div>
                </form>
				<?php
								if(isset($_POST['submit']))
								{
								error_reporting(1);
								include 'config.php';
								
								$sql1 = "SELECT cid, id, qty  FROM cart where userid='".$_SESSION['saiuser']."'";
								$result1 = mysqli_query($con,$sql1);
								$num1=mysqlI_num_rows($result1);
								$sl=0;
								$total=0;
								if($num1 > 0)
								{ 
								while($row1 = mysqli_fetch_array($result1))
								{ 
									$cid=$row1[0];
									$pid=$row1[1];
									$qty=$row1[2];
									$payment=$_POST['payment'];
									$query = "insert into ordertb(orderno,id,qty,userid,paymentmethod) values('".$orderno."','".$pid."','".$qty."','".$_SESSION['saiuser']."','".$payment."')";
										   
								mysqli_query($con,$query) or die(mysqli_error($con));
										
										
								}
								$query1 = "Delete from cart where userid='".$_SESSION['saiuser']."'";
										   
											mysqli_query($con,$query1) or die(mysqli_error($con));
								echo "<script>
												alert('Product placce ordered');
											</script>";
											echo "<script> location.href='index.php'; </script>";
								}
								}
								
								
									?>
            </div>
        </div>
        <!-- Checkout Page End -->

  <!-- Footer Start -->
      
        <div class="container-fluid bg-dark text-white-50 footer pt-5 mt-5">
            <div class="container py-5">
                <div class="pb-4 mb-4" style="border-bottom: 1px solid rgba(226, 175, 24, 0.5) ;">
                    <div class="row g-4">
                        <div class="col-lg-3">
                            <a href="#">
                                <h1 class="text-primary mb-0"><img src="img\new.png" alt="logo" height="70" width="150"></h1>
                        
                            </a>
                        </div>
                        <div class="col-lg-6">
                            <div class="position-relative mx-auto">
                                <input class="form-control border-0 w-100 py-3 px-4 rounded-pill" type="number" placeholder="Get in touch">
                               <a href="https://web.WhatsApp.com/9343347707">  <button type="submit" class="btn btn-primary border-0 border-secondary py-3 px-4 position-absolute rounded-pill text-white" style="top: 0; right: 0;">WhatsApp</button></a>
                            </div>
                        </div>
                        
                    </div>
                </div>
                <div class="row g-5">
                    <div class="col-lg-3 col-md-6">
                        <div class="footer-item">
                            <h4 class="text-light mb-3">Why People Like us!</h4>
                            <p class="mb-4">SHRI SAI DURGA ELECTRICALS in Bunder, Mangalore is known to satisfactorily cater to the demands of its customer base. The business came into existence in 2008 and has, since then, been a known name in its field. 
                                It stands located at No 10 12 573 Aibha Complex, Opp Hotel Blue Star, JM Road, Bunder-575001.  </p>
                           
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="d-flex flex-column text-start footer-item">
                            <h4 class="text-light mb-3">Shop Info</h4>
                            <a class="btn-link" href="shop.php">About Us</a>
                            <a class="btn-link" href="contact.php">Contact Us</a>
                            
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="d-flex flex-column text-start footer-item">
                            <h4 class="text-light mb-3">Account</h4>
                            <a class="btn-link" href="contact.php">My Account</a>
                            <a class="btn-link" href="cart1.php">Shopping Cart</a>
                            <a class="btn-link" href="My Order.php"> My Order History</a>
							<a class="btn-link" href="billing.php">Invoice details</a>


                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="footer-item">
                            <h4 class="text-light mb-3">Contact</h4>
                            <p>Address:J.M. Road,Kasaba Bazar,Bunder,Mangaluru,Karnataka-575001,India </p>
                            <p>Email:ssde.mangalore@gmail.com</p>
                            <p>Phone: 9343347707</p>
                            <p>Payment Accepted</p>
                            <ul>
							<li>cash on delivery</li>
							</ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer End -->

        <!-- Copyright Start -->
        <div class="container-fluid copyright bg-dark py-4">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        <span class="text-light"><a href="#"><i class="fas fa-copyright text-light me-2"></i>Sai Durga Electrical, All right reserved.</span>
                    </div>
                    <div class="col-md-6 my-auto text-center text-md-end text-white">
                        <!--/*** This template is free as long as you keep the below author’s credit link/attribution link/backlink. ***/-->
                        <!--/*** If you'd like to use the template without the below author’s credit link/attribution link/backlink, ***/-->
                        <!--/*** you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". ***/-->
                       
                    </div>
                </div>
            </div>
        </div>
        <!-- Copyright End -->


        <!-- Back to Top -->
        <a href="#" class="btn btn-primary border-3 border-primary rounded-circle back-to-top"><i class="fa fa-arrow-up"></i></a>   

        
    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/lightbox/js/lightbox.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
    </body>

</html>
