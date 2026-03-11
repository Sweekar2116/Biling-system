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
        <title>Eletrical - Plumbing Website Template</title>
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
						
                            <a href="logout.php" class="position-relative me-4 my-auto">
              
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
            <h1 class="text-center text-white display-6">Cart</h1>
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item"><a href="#">Pages</a></li>
                <li class="breadcrumb-item active text-white">Cart</li>
            </ol>
        </div>
        <!-- Single Page Header End -->


        <!-- Cart Page Start -->
        <div class="container-fluid pt-5">
            <div class="container py-5">
			<div class="col-lg-12 mb-5">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                          <tr>
                            <th scope="col">Products</th>
                            <th scope="col">Name</th>
                            <th scope="col">Price</th>
                            <th scope="col">Quantity</th>
                            <th scope="col">Total</th>
                            <th scope="col">Remove</th>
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
									$cpid=$row1[1];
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
                                <td>
                                   
                                        <img src="../admin/product/<?php echo $image; ?>"  style="width: 80px; height: 80px;" alt="">
                                 
                                </td>
                                <td>
                                    <p class="mb-0 mt-4"><?php echo $name; ?></p>
                                </td>
                                <td>
                                    <p class="mb-0 mt-4">₹<?php echo $price; ?></p>
                                </td>
                                <td>
                                  <p class="mb-0 mt-4"><?php echo $qty; ?></p>
                                </td>
                                <td>
                                    <p class="mb-0 mt-4"><?php echo $tot; ?></p>
                                </td>
                                <td>
								<form method="post" action="#">
								
								<input type="text" name="cid[]" value="<?php echo $cid; ?>" required hidden="true">
                                    <button class="btn btn-md rounded-circle bg-light border mt-4" type="submit" name="delete">
                                        <i class="fa fa-times text-danger"></i>
                                    </button>
									</form>
                                </td>
                            </tr>
                            <?php
							}}
							?>
                           
                        </tbody>
						<?php
			if(isset($_POST['delete']))
			{
				foreach($_POST['cid'] as $key=>$value)
				{
					$cid=$value;
				}
				$query1="delete from cart where cid='".$cid."'";
				mysqli_query($con,$query1) or die(mysqli_error($con));
				echo "<script>
				alert('deleted.....');
				</script>";
				echo "<script> location.href='cart1.php';</script>";
			}
			?>
                    </table>
					    
                
                </div>  
                </div>
                
                <div class="col lg-4 ">
                  
                    <div class="col-sm-8 col-md-7 col-lg-6 col-xl-4">
                        <div class="bg-light rounded">
                            <div class="p-4">
                                <h1 class="display-6 mb-4">Cart <span class="fw-normal">Total</span></h1>
                                <div class="d-flex justify-content-between mb-4">
                                    <h5 class="mb-0 me-4">Subtotal:</h5>
                                    <p class="mb-0">₹.<?php echo $total; ?></p>
                                </div>
                                
                            </div>
                            <div class="py-4 mb-4 border-top border-bottom d-flex justify-content-between">
                                <h5 class="mb-0 ps-4 me-4">Total</h5>
                                <p class="mb-0 pe-4">₹.<?php echo $subtot; ?></p>
                            </div>
                            <button class="btn border-secondary rounded-pill px-4 py-3 text-primary text-uppercase mb-4 ms-4" ><a href="chackout.php">Proceed Checkout</a></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Cart Page End -->

 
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

