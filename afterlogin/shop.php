<?php session_start();
if(!isset($_SESSION['saiuser']))
{
	echo"<script>location.href='index.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <title>Fruitables - Vegetable Website Template</title>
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
            <h1 class="text-center text-white display-6"> ABOUTUS</h1>
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item"><a href="#">Pages</a></li>
                <li class="breadcrumb-item active text-white">Aboutus</li>
            </ol>
        </div>
        <!-- Single Page Header End -->

        <!-- Single Product Start -->
        <div class="container-fluid py-5 mt-5">
            <div class="container py-5">
                <div class="row g-4 mb-5">
                    <div class="col-lg-8 col-xl-9">
                        <div class="row g-4">
                            <div class="col-lg-6">
                                <div class="border rounded">
                                    <a href="#">
                                        <img src="1img/whatsapp-img-ba1587b7.jpg" class="img-fluid rounded" alt="Image">
                                    </a>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <h4 class="fw-bold mb-3">Company Information</h4>
                               
                                <h5 class="fw-bold mb-3">SHRI SAI DURGA ELECTRICALS</h5>
                                <div class="d-flex mb-4">
                                    <i class="fa fa-star text-secondary"></i>
                                    <i class="fa fa-star text-secondary"></i>
                                    <i class="fa fa-star text-secondary"></i>
                                    <i class="fa fa-star text-secondary"></i>
                                    <i class="fa fa-star"></i>
                                </div>
                                <h5 class="fw-bold mb-3">ADDRESS</h5>
                                <p class="mb-4">No 10 12 573 Aibha Complex, JM Road, Bunder, Mangalore - 575001 (Opp Hotel Blue Star)</p>
                                <h5 class="fw-bold mb-3">TIMEING</h5>
                                <p class="mb-4">Opens at 8:30 am tomorrow :Mon - Sat:- 8:30 am - 9:00 pm,Sun:- 8:30 am - 12:30 pm</p>
                                <h5 class="fw-bold mb-3">CONTACT</h5>
                                <p class="mb-4">08511706281</p>
                    
                               
                            </div>
                            <div class="col-lg-12">
                                <nav>
                                    <div class="nav nav-tabs mb-3">
                                        <button class="nav-link active border-white border-bottom-0" type="button" role="tab"
                                            id="nav-about-tab" data-bs-toggle="tab" data-bs-target="#nav-about"
                                            aria-controls="nav-about" aria-selected="true">Description</button>
                                        <button class="nav-link border-white border-bottom-0" type="button" role="tab"
                                            id="nav-mission-tab" data-bs-toggle="tab" data-bs-target="#nav-mission"
                                            aria-controls="nav-mission" aria-selected="false">Reviews</button>
                                    </div>
                                </nav>
                                <div class="tab-content mb-5">
                                    <div class="tab-pane active" id="nav-about" role="tabpanel" aria-labelledby="nav-about-tab">
                                        <p>SHRI SAI DURGA ELECTRICALS in Bunder, Mangalore is known to satisfactorily cater to the demands of its customer base. The business came into existence in 2008 and has, since then, been a known name in its field. It stands located at No 10 12 573 Aibha Complex, Opp Hotel Blue Star, JM Road, Bunder-575001. Opp Hotel Blue Star is a prominent landmark in the area and this establishment is in close proximity to the same. It has earned stamps like Jd Verified, Jd Pay substantiating the credentials of the business.The business strives to make for a positive experience through its offerings. The accepted modes of payment such as Cash, Cheques make every business transaction easy and seamless, contributing to making the entire process even more effective.
                                             </p>
                                        <p>
                                            Customer centricity is at the core of SHRI SAI DURGA ELECTRICALS in Bunder, Mangalore and it is this belief that has led the business to build long-term relationships. Ensuring a positive customer experience, making available goods and/or services that are of top-notch quality is given prime importance.
                                        </p>

                                        <p>
                                            India’s leading B2B market place, Jd Mart ensures engaging in business activities is a seamless process for small and medium enterprises as well as large businesses. In a wake to enable these businesses to reach their audience, this portal lets them showcase their offerings in terms of the products and/or services through a digital catalogue.


                                        </p>
                                        <p>
                                            Kindly scroll up for the address and contact details of SHRI SAI DURGA ELECTRICALS in Mangalore
                                        </p>
                                        <div class="px-2">
                                            <div class="row g-4">
                                                <div class="col-6">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="nav-mission" role="tabpanel" aria-labelledby="nav-mission-tab">
                                        <div class="d-flex">
                                            <img src="img/avatar.jpg" class="img-fluid rounded-circle p-3" style="width: 100px; height: 100px;" alt="">
                                            <div class="">
                                                <p class="mb-2" style="font-size: 14px;">April 12, 2024</p>
                                                <div class="d-flex justify-content-between">
                                                    <h5>Rakesh M R</h5>
                                                    <div class="d-flex mb-3">
                                                        <i class="fa fa-star text-secondary"></i>
                                                        <i class="fa fa-star text-secondary"></i>
                                                        <i class="fa fa-star text-secondary"></i>
                                                        <i class="fa fa-star text-secondary"></i>
                                                        <i class="fa fa-star"></i>
                                                    </div>
                                                </div>
                                                <p>Excellent service providers in Mangalore </p>
                                            </div>
                                        </div>
                                        <div class="d-flex">
                                            <img src="img/avatar.jpg" class="img-fluid rounded-circle p-3" style="width: 100px; height: 100px;" alt="">
                                            <div class="">
                                                <p class="mb-2" style="font-size: 14px;">April 12, 2024</p>
                                                <div class="d-flex justify-content-between">
                                                    <h5>Sam Peters</h5>
                                                    <div class="d-flex mb-3">
                                                        <i class="fa fa-star text-secondary"></i>
                                                        <i class="fa fa-star text-secondary"></i>
                                                        <i class="fa fa-star text-secondary"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                    </div>
                                                </div>
                                                <p class="text-dark"> very good products </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="nav-vision" role="tabpanel">
                                        <p class="text-dark">Tempor erat elitr rebum at clita. Diam dolor diam ipsum et tempor sit. Aliqu diam
                                            amet diam et eos labore. 3</p>
                                        <p class="mb-0">Diam dolor diam ipsum et tempor sit. Aliqu diam amet diam et eos labore.
                                            Clita erat ipsum et lorem et sit</p>
                                    </div>
                                </div>
                            </div>
                            
                              
                                   
                                       
                                
                                       
                               
                                      
                                        
                                       </div>
                               
                                    
                                       </div>
									   </div>
                                   
                           
                        </div>
                    </div>
                </div>
               
                <div class="container-fluid vesitable py-5">
            <div class="container py-5">
                <h1 class="mb-0">Best Quality Items</h1>
                <div class="owl-carousel vegetable-carousel justify-content-center">
				
				<?php
								include 'config.php';
								$sql1 = "select * from addproduct where best='Best'";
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
								$name=$row1['name'];
								$price=$row1['price'];
								$image=$row1['image'];
								$description=$row1['description'];
								?>
							
                    <div class="border border-primary rounded position-relative vesitable-item">
                        <div class="vesitable-img">
                            <img src="../admin/product/<?php echo $image; ?>"  height="336px" weight="235px" class="img-fluid w-100 rounded-top" alt=""style="width:250px;height:285px;">
                        </div>
                        <div class="text-white bg-primary px-3 py-1 rounded position-absolute" style="top: 10px; right: 10px;"><?php echo $brand; ?></div>
                        <div class="p-4 rounded-bottom">
                            <h4><?php echo $name; ?></h4>
                         
                        </div>
                    </div>
                    <?php
								}
								}
								?>
                   
                   

                  
                  
                </div>
            </div>
        </div>
        <!-- Single Product End -->
    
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
