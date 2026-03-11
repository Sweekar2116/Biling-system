<?php
session_start();
if(isset($_SESSION['saiadmin']))
{
	error_reporting(1);
	include("config.php");
	if(!isset($_SESSION['username']))
	{
	unset($_SESSION['bno']);
	}
	if(!isset($_SESSION['phone']))
	{
	$sql2 = "SELECT bno from external_bill";
	$result2 = mysqli_query($con,$sql2);
	$count2=mysqlI_num_rows($result2);
	if($count2>0)
	{
		while($row2= mysqli_fetch_array($result2))
		{
			$bno=$row2[0];
		}
	}
	else
	{
		$bno=0;
	}
	$bno=$bno+1;
	$_SESSION['bno']=$bno;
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
		    
            <div class="col-12 grid-margin stretch-card">
			
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">billing</h4>
				  <form action="#" method="post">
				  <div class="row">
				  <div class="col-sm-12 col-md-3">
				     <div class="form-group ">
                     <label class="control-label">User Name</label>
                      <input type="text" class="form-control" name="username" id="exampleInputEmail3" placeholder pattern="[A-Za-z]+" title="letters only" required>
					  </div> 
					  </div>
					    <div class="col-sm-12 col-md-3">
				     <div class="form-group ">
                     <label class="control-label">Phone</label>
                      <input type="tel" class="form-control" name="phone" id="exampleInputEmail3" placeholder pattern="^\d{10}$" required >
					  </div>
					  </div>
					     <div class="col-sm-12 col-md-3">
				     <div class="form-group ">
                     <label class="control-label">Date</label>
                      <input type="date" class="form-control" name="date" id="exampleInputEmail3" placeholder>
					  </div>  
					  </div>
					<div class="col-sm-12 col-md-3">
				     <div class="form-group ">
                     <label class="control-label">Click  Save</label>
                     <button type="submit" name="save" class="form-control btn btn-success mr-2">save</button>
					  </div></div>
                
					</div>
                   </form>	
<?php
			if(isset($_POST['save']))
			{
				$username=$_POST['username'];
				$phone=$_POST['phone'];
				$date=$_POST['date'];
				$_SESSION['phone']=$phone;
				$_SESSION['date']=$date;
				$_SESSION['username']=$username;
				include("config.php");
				$query = "update external_bill set username='".$username."',date='".$date."', phone='".$phone."' where bno='".$_SESSION['bno']."'";
				mysqli_query($con,$query) or die(mysqli_error($con));
			}
			if(isset($_SESSION['phone']) && isset($_SESSION['date']))
			{
			?>




				   
          	   <br><br>
			   <div class="row">
			     <div class="form-group col-md-4">
                     <label class="control-label"><b style="color:red;">Name:&nbsp;&nbsp;<?php echo $_SESSION['username']; ?></b></label>
					 
                     
					  </div>
					  <div class="form-group col-md-4">
                     <label class="control-label"><b style="color:red;">Phone:&nbsp;&nbsp;<?php echo $_SESSION['phone']; ?></b></label>
                     
					  </div>
					  <div class="form-group col-md-4">
                     <label class="control-label"><b style="color:red;">Date:&nbsp;&nbsp;<?php echo $_SESSION['date'];?></b></label>
                     
					  </div>
					  </div>
					  <?php
			}
			?>
					  <div class="clearfix">
				     <div class="pull-left">
                    <h4 >Select Items</label>
					</div>
					</div>
					<div class="row">
					<div>
					<div class="form-group">
					<form action="select.php" method="post">
                      	<button type="submit" class="btn btn-success mr-2">select</button><br></br>  
						</form>
						
                     </div>  </div> 
                    </div>
					<?php
							if(isset($_SESSION['pid']))
							{
							include("config.php");
							$pid=$_SESSION['pid'];
							$sql1 = "SELECT * from addproduct where id='".$pid."'";
							$result1 = mysqli_query($con,$sql1);
							$count1=mysqlI_num_rows($result1);

							if($count1>0)
							{
								while($row1= mysqli_fetch_array($result1))
								{ 
									$sname=$row1[2];
									$price=$row1[5];
						?>
				<form action="#" method="post">
				<div class="row">
				<div>
				 <div class="form-group ">
                    
                      <input type="text" class="form-control" placeholder="item name" id="exampleInputEmail3" name="name" value="<?php echo $sname; ?>" readonly>
					  </div> 
					  </div> 
				<div>
				 <div class="form-group ">
                    
                      <input type="text" name="qty" class="form-control" placeholder="Qty" id="exampleInputEmail3" placeholder>
					  </div> 
					  </div> 
				<div>
				 <div class="form-group ">
                    
                      <input type="text" name="price" class="form-control" placeholder="Price" id="exampleInputEmail3" value="<?php echo $price; ?>" readonly>
					  </div> 
					  </div>
<div>					  
				  <div class="form-group ">
                    
                     <button type="submit" name="add" class="form-control btn btn-success mr-2">ADD</button>
					  </div> 
					  </div>
					  </div>
				</form>
				<?php
		}
		}
		}
		if(isset($_POST['add']))
		{
		if(isset($_SESSION['phone']))
		{
		error_reporting(1);
		include("config.php");
		$price=$_POST['price'];
		$sname=$_POST['name'];
		$qty=$_POST['qty'];
		$total=$price*$qty;
		$pname=$_SESSION['username'];
		$pphone=$_SESSION['phone'];
		$pdate=$_SESSION['date'];
		$query1 = "insert into external_bill(bno,username,phone,date,product,qty,price,total) values('".$_SESSION['bno']."','".$pname."','".$pphone."','".$pdate."','".$sname."','".$qty."','".$price."','".$total."')";
		
        mysqli_query($con,$query1) or die(mysqli_error($con));
		echo "<script> location.href='generatebillgst.php'; </script>"; 
		unset($_SESSION['pid']);
		}
		else
		{
			echo '<script>alert "please add name, phone and date."</script>';
		}
		}
	?>
				<div class="card-box mb-30">
				  <table class="table table-hover">
                      <thead>
                      <tr>
								<th>Sl.No</th>
								<th>Product</th>
								<th>Qty</th>
								<th>Price</th>
								<th>Total</th>
								<th>Delete</th>
							</tr>
							
                      </thead>
                      <tbody>
					  <?php
			$sql = "SELECT * from external_bill where bno='".$_SESSION['bno']."'";
	$result = mysqli_query($con,$sql);
	$count=mysqlI_num_rows($result);

	$tot=array();
	if($count>0)
	{
		$no=1;
		while($row = mysqli_fetch_array($result))
		{ 
			$rowid=$row[0];
			$bpname=$row[5];
			$bqty=$row[6];
			$bprice=$row[7];
			$btotal=$row[8];
			?>
				  <tr>
                        <td> <?php echo $no; ?></td>
                           <td> <?php echo $bpname; ?></td>						   						   
							 <td> <?php echo $bqty; ?></td>
							  <td> <?php echo $bprice; ?></td>
							  <td> <?php echo number_format($btotal,2); ?></td>
						<td>
								<form method="post" action="wdeleterow.php">
								<input type="text" name="bid[]" hidden="true" value="<?php echo $rowid?>">
								<button type="submit" name="delete" class="btn btn-warning">X</button>
								</form></td>
							</tr>
						  <?php 
					$no=$no+1;
					$tot[]=$btotal;
					}
					$totalamt=array_sum($tot);
	}
	else
	{
		$totalamt=0;
	}
	?>
                          
                       
						
					<tr>
						 <td colspan="4"><b>Total amount</b></td>
						                 <td><b>Rs.<?php echo number_format($totalamt,2); ?></b></td>
										 <form method="post" action="#"><td><button type="submit"  name="confirm"class="btn btn-success mr-2">confirm</button></td>
										 <td></td>
										 </form>
										 </tr> 	 
				   <?php
			if($totalamt!=0)
			{
				?>
                      </tbody>
                    </table>
                  </div>
				  <?php
				if(isset($_POST['confirm']))
				{
				error_reporting(1);
				include("config.php");
				$status="Confirm";
				$query = "update external_bill set status ='".$status."' where bno='".$_SESSION['bno']."'";
				mysqli_query($con,$query) or die(mysqli_error($con));
				unset($_SESSION['phone']);
				unset($_SESSION['date']);
				unset($_SESSION['username']);
				echo "<script> location.href='invoice.php'; </script>"; 
			}
			}
			?>
                </div>
              </div>
            </div>
				
            </div>  </div>   </div>   </div>  
          
        <!-- content-wrapper ends -->
        <!-- partial:../../partials/_footer.html -->
      
      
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