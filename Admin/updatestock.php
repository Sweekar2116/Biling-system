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
              <i class="typcn typcn-device-desktop menu-icon"></i>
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
              <i class="typcn typcn-film menu-icon"></i>
              <span class="menu-title">Add Product</span>
            </a>
          </li>
		  <li class="nav-item">
            <a class="nav-link" href="addstock.php">
             <i class="fa fa-plus menu-icon" ></i>
              <span class="menu-title">Add Stock</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link"  href="addemployee.php" >
              <i class="typcn typcn-chart-pie-outline menu-icon"></i>
              <span class="menu-title">Add Employee</span>
              
            </a>
            
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="addsalary.php" aria-expanded="false" aria-controls="tables">
              <i class="typcn typcn-th-small-outline menu-icon"></i>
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
            <a class="nav-link" data-toggle="collapse" href="suppliersrequest.php" aria-expanded="false" aria-controls="icons">
              <i class="typcn typcn-compass menu-icon"></i>
              <span class="menu-title">view suppliers request</span>
              
            </a>
			
            
          </li>
		  
		   
		  
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="orderdetails.php" aria-expanded="false" aria-controls="auth">
              <i class="typcn typcn-user-add-outline menu-icon"></i>
              <span class="menu-title">order details</span>
              
            </a>
            
          </li>
          
          <li class="nav-item">
            <a class="nav-link" href="generatebillgst.php">
              <i class="typcn typcn-document-text menu-icon"></i>
              <span class="menu-title">generate bill/gst</span>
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
              <i class="typcn typcn-document-text menu-icon"></i>
              <span class="menu-title">view user details</span>
            </a>
          </li>
		  <li class="nav-item">
            <a class="nav-link" href="viewfeedback.php">
              <i class="typcn typcn-document-text menu-icon"></i>
              <span class="menu-title">view feedback</span>
            </a>
          </li>
		  <li class="nav-item">
            <a class="nav-link" href="logout.php">
              <i class="typcn typcn-document-text menu-icon"></i>
              <span class="menu-title">logout</span>
            </a>
          </li>
		  
        </ul>
        
      </nav>
      
      <!-- partial -->
      <div class="main-panel">        
        <div class="content-wrapper">
          <div class="row">
            <?php
								if(isset($_GET['cid']))
								{
									$cid=$_GET['cid'];
								}
								include 'config.php';
								$sql1 = "select * from addstock where id='".$cid."'";
								$result1 = mysqli_query($con,$sql1);
								$num1=mysqlI_num_rows($result1);
								$sl=0;
								if($num1 > 0)
								{ 
								while($row1 = mysqli_fetch_array($result1))
								{ 
								$sl+=1;
								$id=$row1[0];
								$pname=$row1['pname'];
								$date=$row1['date'];
								$quantity=$row1['quantity'];
								}
								}
								
								?>

            
            <div class="col-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">add stock</h4>
                  <p class="card-description">
                    
                  </p>
                  <form class="forms-sample" method="post" action="#">
				 
					
					
					<div class="form-group">
                      <label for="exampleInputName1">Stock Name</label>
					  <input type="text" name="pname"  class="form-control" value="<?php echo $pname; ?>" id="exampleInputEmail3" placeholder="date">
                        
                     
                    </div>
					
					<div class="form-group">
                      <label for="exampleInputEmail3">date</label>
                      <input type="date" name="date" class="form-control" value="<?php echo $date; ?>" id="exampleInputEmail3" placeholder="date">
                    </div>
					<div class="form-group">
                      <label for="exampleInputEmail3">Quantity</label>
                      <input type="text" name="quantity" class="form-control" value="<?php echo $quantity; ?>" id="exampleInputEmail3" placeholder="quantity">
                    </div>
                    
                    
                    
					
                     
					
					  
					  
					
					<div class="form-group">
                      
					   <button type="submit" name="submit" class="btn btn-primary mr-2">add</button>
                    </div>
					
                    
                    
                    
                    
                  </form>
				  <?php
if(isset($_POST['submit']))
{
	error_reporting(1);
	include("config.php");
	
		
		$pname=$_POST['pname'];
		$date=$_POST['date'];
		$quantity=$_POST['quantity'];

		$query = "update addstock set pname='".$pname."',date='".$date."',quantity='".$quantity."'
		where id='".$cid."'";
           
            mysqli_query($con,$query);
		echo "<script>
				alert('updated Successfully');
			</script>";
			echo "<script> location.href='addstock.php'; </script>";

}
?>
                </div>
              </div>
            </div>
            
            
          
            
            
            
            
            
          </div>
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
