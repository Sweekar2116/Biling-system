<?php
session_start();
if(isset($_SESSION['saiadmin'])){

	$saiadmin=$_SESSION['saiadmin'];
	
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
	  <?php
								if(isset($_GET['cid']))
									{
										$cid=$_GET['cid'];
									}
								include 'config.php';
								$sql1 = "select * from addproduct where id='".$cid."'";
								$result1 = mysqli_query($con,$sql1);
								$num1=mysqlI_num_rows($result1);
								$sl=0;
								if($num1 > 0)
								{ 
								while($row1 = mysqli_fetch_array($result1))
								{ 
								$sl+=1;
								$id=$row1[0];
								$brand1=$row1['brand'];
								$name=$row1['name'];
								$image=$row1['image'];
							
								
								$price=$row1['price'];
								$description=$row1['description'];
								}
								}
								?>
      <div class="main-panel">        
        <div class="content-wrapper">
          <div class="row">
            
            
            <div class="col-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">product details</h4>
                  <p class="card-description">
                    
                  </p>
                  <form class="forms-sample" method="post" action="#" enctype='multipart/form-data'>
				  <div class="form-group">
                      <label for="exampleInputName1">brand name</label>
					  <select  name="brand" class="form-control" id="exampleSelectbrandname">
					   <option value="<?php echo $brand1; ?>"><?php echo $brand1; ?></option>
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
								
								$brand=$row1[1];
							?>
					  
                          <option value="<?php echo $brand; ?>"><?php echo $brand; ?></option>
								<?php
								}
								}
								?>
                         
                        </select>
					  
                        
                     
                    </div>
                    <div class="form-group">
                      <label for="exampleInputName1">Name</label>
                      <input type="text" name="name" value="<?php echo $name;?>" class="form-control" id="exampleInputName1" placeholder="Name"  title="letters only" required>
                    </div>
                    <div class="form-group">
                      <label for="exampleInputEmail3">image</label>
                      <input type="file" name="image" value="<?php if($count>0){ echo $image; }?>" class="form-control" id="exampleInputEmail3" placeholder="Email">
					  <?php
								if($image!='')
								{
								?>
										<img src="product/<?php echo $image; ?>" style="width:100px;height:100px;"></img>
										<?php
								}
								?>
                    </div>
					 
                    <div class="form-group">
                      <label for="exampleInputPassword4">price</label>
                      <input type="number_format" name="price" value="<?php echo $price;?>" class="form-control" id="exampleInputPassword4" placeholder="price" >
                    </div>
					<div class="form-group">
                      <label for="exampleTextarea1">description</label>
                      <textarea class="form-control" name="description" id="exampleTextarea1" rows="4"><?php echo $description;?></textarea>
					   <button type="submit"  name="update" class="btn btn-primary mr-2">add</button>
                    </div>
					
                  </form>
				  <?php					 						 
if(isset($_POST['update']))
{
	error_reporting(1);
	include("config.php");
	    $brand=$_POST['brand'];
		$name=$_POST['name'];
		$price=$_POST['price'];
		$description=$_POST['description'];
		$fname = $_FILES["image"]["name"];
		$filename = $name.$fname;
		$tempname = $_FILES["image"]["tmp_name"];   
        $folder = "product/".$filename;
		
        if($filename=='')
								    {
								        $query = "update addproduct set brand='".$brand."',name='".$name."',price='".$price."',description='".$description."' where id='".$cid."'";
								
    									mysqli_query($con,$query) or die(mysqli_error($con));
    									
    									echo "<script>
    											alert('Updated Successfully...');
    										</script>";
    									echo "<script> location.href='addproduct.php'; </script>";    
								    }
								    else
								    {
							    if (move_uploaded_file($tempname, $folder))  
								{
									$query = "update addproduct set brand='".$brand."',name='".$name."',price='".$price."',description='".$description."',image='".$filename."' where id='".$cid."'";
								
									mysqli_query($con,$query) or die(mysqli_error($con));
									
									echo "<script>
											alert('Updated Successfully...');
										</script>";
									echo "<script> location.href='addproduct.php'; </script>";
								}
								else
								{
                                        echo "<script>
                            					alert('Upload Failed,IMAGE should be less than 2GB');
                            				</script>";
                            	}
								}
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
<?php
}
else{
	echo "<script> location.href='index.php'; </script>";
}
?>