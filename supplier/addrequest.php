<?php session_start();
if(!isset($_SESSION['saisupplier']))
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
  <title>Sai Durga supplier</title>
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
                <span class="nav-profile-name">supplier</span>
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
                  supplier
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
            <a class="nav-link" data-toggle="collapse" href="addrequest.php" aria-expanded="false" aria-controls="auth">
              <i class="fa fa-first-order menu-icon"></i>
              <span class="menu-title">add request</span>
              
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
            
            
            <div class="col-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Add Request</h4>
                  <p class="card-description">
                    
                  </p>
                  <form class="forms-sample" method="post" action="#">
				 
					
					<div class="form-group">
                      <label for="exampleInputName1">brand</label>
					  <select name="pbrand" class="form-control" id="exampleSelectbrandname">
                       
                        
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
					  
                          <option value="<?php echo $brand; ?>"><?php echo $brand; ?></option>
								<?php
								}
								}
								?>
                         
						  
						  
                        </select>
					  
                        
                     
                    </div>
					<div class="form-group">
                      <label for="exampleInputName1">item name</label>
					  <select name="itemname" class="form-control" id="exampleSelectitemname">
                          
                              <?php
								include 'config.php';
								$sql1 = "select * from addproduct";
								$result1 = mysqli_query($con,$sql1);
								$num1=mysqlI_num_rows($result1);
								$sl=0;
								if($num1 > 0)
								{ 
								while($row1 = mysqli_fetch_array($result1))
								{ 
								$sl+=1;
								$id=$row1[0];
								$name=$row1['name'];
							?>
					  
                          <option value="<?php echo $name; ?>"><?php echo $name; ?></option>
								<?php
								}
								}
								?>
						  
                        </select>
					  
                        
                     
                    </div>
					<div class="form-group">
                      <label for="exampleInputEmail3">stock</label>
                      <input type="text" name="stock" class="form-control" id="exampleInputEmail3" placeholder="stock">
                    </div>
					<div class="form-group">
                      <label for="exampleInputEmail3">date</label>
                      <input type="date" name="date" class="form-control" id="exampleInputEmail3" placeholder="date">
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
	
	
		$pbrand=$_POST['pbrand'];
		$itemname=$_POST['itemname'];
		$stock=$_POST['stock'];
		$date=$_POST['date'];

		$query = "INSERT INTO request(pbrand,itemname,stock,date)VALUES('".$pbrand."','".$itemname."','".$stock."','".$date."')";
           
            mysqli_query($con,$query) or die(mysqli_error($con));
		
		
		echo "<script>
				alert('addrequest Added Successfully');
			</script>";
			echo "<script> location.href='addrequest.php'; </script>";

}
?>
                </div>
              </div>
            </div>
            
            
            <div class="col-lg-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Add Request Details</h4>
                  
                  <div class="table-responsive">
                    <table class="table table-hover">
                      <thead>
                        <tr>
                          <th>s.no</th>
                          <th>pbrand</th>
                          <th>itemname</th>
						  <th>stock</th>
						  <th>date</th>
						  <th>action</th>
						   
						  
                        </tr>
                      </thead>
                      <tbody>
                        
                        
                        <?php
								include 'config.php';
								$sql1 = "select * from request";
								$result1 = mysqli_query($con,$sql1);
								$num1=mysqlI_num_rows($result1);
								$sl=0;
								if($num1 > 0)
								{ 
								while($row1 = mysqli_fetch_array($result1))
								{ 
								$sl+=1;
								$id=$row1[0];
								$pbrand=$row1['pbrand'];
								$itemname=$row1['itemname'];
                                $stock=$row1['stock'];
								$date=$row1['date'];
								

								
								
								?>
								<tr>
                          <td> <?php echo $sl; ?></td>
                          <td><?php echo $pbrand; ?></td>
						  <td> <?php echo $itemname; ?></td>
                          <td> <?php echo $stock; ?></td>
						  <td> <?php echo $date; ?></td>
						  
						  <td>
						   <form  method="post"  action="#" >
						  <input type="text" name="id[]" value="<?php echo $id; ?>" hidden="true">
						  <button type="submit"  name="delete" class="btn btn-primary mr-2">delete</button>
						  </form>
						  </td>
						 </tr>
						 <?php
								}
								}
								?>
                        
                      </tbody>
                    </table>
<?php
if(isset($_POST['delete']))
{
	foreach ($_POST['id'] as $key => $value) 
	{	
		$selectano=$value;	
	}
	$query1 = "delete from request where id='".$selectano."'";
	mysqli_query($con,$query1) or die(mysqli_error($con));
	echo "<script> location.href='addrequest.php'; </script>";
}
?>
                  </div>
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
