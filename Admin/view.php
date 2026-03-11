<?php session_start();
if(!isset($_SESSION['saiadmin']))
{
	echo"<script>location.href='index.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Sai Durga Admin</title>
  <!-- base:css -->
  <link rel="stylesheet" href="vendors/typicons.font/font/typicons.css">
  <link rel="stylesheet" href="vendors/css/vendor.bundle.base.css">
  <!-- endinject -->
  <!-- plugin css for this page -->
  <link rel="stylesheet" href="vendors/select2/select2.min.css">
  <link rel="stylesheet" href="vendors/select2-bootstrap-theme/select2-bootstrap.min.css">
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href="css/vertical-layout-light/style.css">
  <!-- endinject -->
  <link rel="shortcut icon" href="images/favicon.png" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>
  <div class="container-scroller">
    <!-- partial:../../partials/_navbar.html -->
   <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
        <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
          <a class="navbar-brand brand-logo" href="index.html"><img src="images/logo1.png" alt="logo"/></a>
          <a class="navbar-brand brand-logo-mini" href="index.html"><img src="images/logo-mini.svg" alt="logo"/></a>
          <button class="navbar-toggler navbar-toggler align-self-center d-none d-lg-flex" type="button" data-toggle="minimize">
            <span class="typcn typcn-th-menu"></span>
          </button>
        </div>
        <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
          
          <ul class="navbar-nav navbar-nav-right">
            
           
            
            <li class="nav-item nav-profile dropdown">
              <a class="nav-link dropdown-toggle  pl-0 pr-0" href="#" data-toggle="dropdown" id="profileDropdown">
                <i class="typcn typcn-user-outline mr-0"></i>
                <span class="nav-profile-name">Admin</span>
              </a>
              <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
                <a class="dropdown-item">
                <i class="typcn typcn-power text-primary"></i>
                Logout
                </a>
              </div>
            </li>
          </ul>
          <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
            <span class="typcn typcn-th-menu"></span>
          </button>
        </div>
      </nav>
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
      <!-- partial:../../partials/_settings-panel.html -->
      <div class="theme-setting-wrapper">
          
          <div id="theme-settings" class="settings-panel">
            <i class="settings-close typcn typcn-delete-outline"></i>
            <p class="settings-heading">SIDEBAR SKINS</p>
            <div class="sidebar-bg-options" id="sidebar-light-theme">
              <div class="img-ss rounded-circle bg-light border mr-3"></div>
              Light
            </div>
            <div class="sidebar-bg-options selected" id="sidebar-dark-theme">
              <div class="img-ss rounded-circle bg-dark border mr-3"></div>
              Dark
            </div>
            <p class="settings-heading mt-2">HEADER SKINS</p>
            <div class="color-tiles mx-0 px-4">
              <div class="tiles success"></div>
              <div class="tiles warning"></div>
              <div class="tiles danger"></div>
              <div class="tiles primary"></div>
              <div class="tiles info"></div>
              <div class="tiles dark"></div>
              <div class="tiles default border"></div>
            </div>
          </div>
        </div>
      <!-- partial -->
      <!-- partial:../../partials/_sidebar.html -->
      
      <nav class="sidebar sidebar-offcanvas" id="sidebar">
        <ul class="nav">
          <li class="nav-item">
            <div class="d-flex sidebar-profile">
              <div class="sidebar-profile-image">
                <img src="images/faces/face29.png" alt="image">
                <span class="sidebar-status-indicator"></span>
              </div>
              <div class="sidebar-profile-name">
                <p class="sidebar-name">
                  Sai Durga Electrical
                </p>
                <p class="sidebar-designation">
                  admin
                </p>
              </div>
            </div>
            
            <p class="sidebar-menu-title">Dash menu</p>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="home.php">
           <i class="fa fa-home menu-icon" ></i>
              <span class="menu-title">Dashboard <span class="badge badge-primary ml-3">New</span></span>
            </a>
          </li>
		  
		  <li class="nav-item">
            <a class="nav-link" href="addbrand.php">
             <i class="fa fa-plus menu-icon" ></i>
              <span class="menu-title">Add Brand</span>
            
            </a>
            
			
          </li>
          
          <li class="nav-item">
            <a class="nav-link" href="addproduct.php">
             <i class="fa fa-plus menu-icon" ></i>
              <span class="menu-title">Add Product</span>
            
            </a>
            
			
          </li>
          <li class="nav-item">
            <a class="nav-link"  href="addemployee.php">
              <i class="fa fa-plus-square menu-icon" ></i>
              <span class="menu-title">Add Employee</span>
              
            </a>
            
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="addsalary.php" aria-expanded="false" aria-controls="tables">
              <i class="fa fa-address-card menu-icon" ></i>
              <span class="menu-title">Add Salary</span>
              
            </a>
            
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="managesuppliers.php" aria-expanded="false" aria-controls="icons">
              <i class="typcn typcn-compass menu-icon"></i>
              <span class="menu-title"> Manage Supliers</span>
              
            </a>
            
          </li>
		  <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="addstock.php" aria-expanded="false" aria-controls="icons">
              <i class="typcn typcn-compass menu-icon"></i>
              <span class="menu-title"> add stock</span>
              
            </a>
            
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="minimumstockdisplay.php" aria-expanded="false" aria-controls="icons">
              <i class="typcn typcn-compass menu-icon"></i>
              <span class="menu-title"> minimum stock display</span>
              
            </a>
            
          </li>
          
          <li class="nav-item">
            <a class="nav-link" href="generatebillgst.php">
              <i class="typcn typcn-document-text menu-icon"></i>
              <span class="menu-title">generate bill/gst</span>
            </a>
          </li>
		  <li class="nav-item">
            <a class="nav-link" href="report.php">
              <i class="fa fa-bug menu-icon" ></i>
              <span class="menu-title">report</span>
            </a>
          </li>
		  <li class="nav-item">
            <a class="nav-link" href="vieworder.php">
              <i class="typcn typcn-document-text menu-icon"></i>
              <span class="menu-title">view order</span>
            </a>
          </li>
		  <li class="nav-item">
            <a class="nav-link" href="viewuserdetails.php">
             <i class="fa fa-info-circle menu-icon"></i>
              <span class="menu-title">view user details</span>
            </a>
          </li>
		  <li class="nav-item">
            <a class="nav-link" href="viewfeedback.php">
              <i class="fa fa-commenting-o menu-icon"></i>
              <span class="menu-title">view feedback</span>
            </a>
          </li>
		  <li class="nav-item">
            <a class="nav-link" href="logout.php">
              <i class="fa fa-sign-out menu-icon"></i>
              <span class="menu-title">logout</span>
            </a>
          </li>
		  
        </ul>
        
      </nav>
      
      <!-- partial -->
      <div class="main-panel">        
        <div class="content-wrapper">
          <div class="row">
            
            
            
            
            
            <div class="col-lg-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Orders</h4>
                  
                  <div class="table-responsive">
                    <table class="table table-hover">
                      <thead>
                        <tr>
                          <th>s.no</th>
                          <th>order NO</th>
                          <th>image</th>
                          <th>product name</th>
						  <th>quantity</th>
						  <th>user ID</th>
						  <th>payment method</th>
						  <th>action</th>
						   
						  
                        </tr>
                      </thead>
                      <tbody>
					  <?php
	  if(isset($_GET['vid']))
	  {
		  $vid=$_GET['vid'];
	  }
								include 'config.php';
								$sql1 = "select ordertb.*,addproduct.* FROM ordertb INNER JOIN addproduct ON ordertb.id=addproduct.id  where ordertb.orderno='".$vid."'";
								$result1 = mysqli_query($con,$sql1);
								$num1=mysqlI_num_rows($result1);	
								$sl=0;
								if($num1 > 0)
								{ 
								while($row1 = mysqli_fetch_array($result1))
								{ 
								$sl+=1;
								
								$id=$row1[0];
								$orderid=$row1['orderid'];
								$orderno=$row1['orderno'];
								$qty=$row1['qty'];
								$userid=$row1['userid'];
								$paymentmethod=$row1['paymentmethod'];
								$status=$row1['status'];
								$image=$row1['image'];
								$name=$row1['name'];
								
								?>
					 <tr>
                          <td> <?php echo $sl; ?></td>
                           <td> <?php echo $orderno; ?></td>
                         <td> <img src="product/<?php echo $image; ?>"</td>						   
                         <td> <?php echo $name; ?></td>						   
							 <td> <?php echo $qty; ?></td>
							  <td> <?php echo $userid; ?></td>
							  <td> <?php echo $paymentmethod; ?></td>
                           <td><form action="#" method="post" >
								<input type="text" name="id[]" value="<?php echo $orderno; ?>" hidden="true">
								<?php if($status==''){?>
								<button type="submit" name="accept" class="btn btn-outline-success">PAID</button>
								<?php  } else if($status=='Accepted'){?>
								PAID
								<?php } ?>
								
								</form>
								</td>
							
								
							</tr>
							<?php
							}
						}
						?>
						 
                        
                      </tbody>
					
                    </table>
                  </div>
                </div>
              </div>
            </div>
            
            
            
            
            
          </div>
		  <?php 
					if(isset($_POST['accept']))
					{
						foreach ($_POST['id'] as $key => $value) 
						{	
							$id1=$value;	
						}
						//$_SESSION['salesno']=$salesno;
						include 'config.php';
						$status="Accepted";
						$sql1 = "UPDATE ordertb SET status='".$status."' WHERE orderno='".$id1."'";
					
					
					// Execute query
					mysqli_query($con, $sql1);
					echo "<script>
								alert('Payment paid');
							</script>";
							echo "<script> location.href='vieworder.php'; </script>";
					}
					?>
        </div>
        <!-- content-wrapper ends -->
        <!-- partial:../../partials/_footer.html -->
        <footer class="footer">
            <div class="d-sm-flex justify-content-center justify-content-sm-between">
              <span class="text-center text-sm-left d-block d-sm-inline-block">Copyright © <a href="https://www.bootstrapdash.com/" target="_blank">saidurgaelectrical.com</a> 2024</span>
              <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center">designed by <a href="https://www.bootstrapdash.com/" target="_blank">sweekar shreeja </a></span>
            </div>
          </footer>
        <!-- partial -->
      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->
  <!-- base:js -->
  <script src="../../vendors/js/vendor.bundle.base.js"></script>
  <!-- endinject -->
  <!-- inject:js -->
  <script src="../../js/off-canvas.js"></script>
  <script src="../../js/hoverable-collapse.js"></script>
  <script src="../../js/template.js"></script>
  <script src="../../js/settings.js"></script>
  <script src="../../js/todolist.js"></script>
  <!-- endinject -->
  <!-- plugin js for this page -->
  <script src="../../vendors/typeahead.js/typeahead.bundle.min.js"></script>
  <script src="../../vendors/select2/select2.min.js"></script>
  <!-- End plugin js for this page -->
  <!-- Custom js for this page-->
  <script src="../../js/file-upload.js"></script>
  <script src="../../js/typeahead.js"></script>
  <script src="../../js/select2.js"></script>
  <!-- End custom js for this page-->
</body>

</html>
