<?php 
session_start();
?>


<html lang="en" id="customer" >
<head>
  <meta charset="UTF-8">
  <title>Sai Durga Electricals</title>
  <link rel='stylesheet' href='https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-alpha.6/css/bootstrap.min.css'><link rel="stylesheet" href="style1.css">
<style>

button {
  margin: 20px;
}
.custom-btn {
  width: 130px;
  height: 40px;
  color: #fff;
  border-radius: 5px;
  padding: 10px 25px;
  font-family: 'Lato', sans-serif;
  font-weight: 500;
  background: transparent;
  cursor: pointer;
  transition: all 0.3s ease;
  position: relative;
  display: inline-block;
   box-shadow:inset 2px 2px 2px 0px rgba(255,255,255,.5),
   7px 7px 20px 0px rgba(0,0,0,.1),
   4px 4px 5px 0px rgba(0,0,0,.1);
  outline: none;
}
.btn-12{
  position: relative;
  right: 20px;
  bottom: 20px;
  border:none;
  box-shadow: none;
  width: 130px;
  height: 40px;
  line-height: 42px;
  -webkit-perspective: 230px;
  perspective: 230px;
}
.btn-12 span {
  background: rgb(0,172,238);
background: linear-gradient(0deg, rgba(0,172,238,1) 0%, rgba(2,126,251,1) 100%);
  display: block;
  position: absolute;
  width: 130px;
  height: 40px;
  box-shadow:inset 2px 2px 2px 0px rgba(255,255,255,.5),
   7px 7px 20px 0px rgba(0,0,0,.1),
   4px 4px 5px 0px rgba(0,0,0,.1);
  border-radius: 5px;
  margin:0;
  text-align: center;
  -webkit-box-sizing: border-box;
  -moz-box-sizing: border-box;
  box-sizing: border-box;
  -webkit-transition: all .3s;
  transition: all .3s;
}
.btn-12 span:nth-child(1) {
  box-shadow:
   -7px -7px 20px 0px #fff9,
   -4px -4px 5px 0px #fff9,
   7px 7px 20px 0px #0002,
   4px 4px 5px 0px #0001;
  -webkit-transform: rotateX(90deg);
  -moz-transform: rotateX(90deg);
  transform: rotateX(90deg);
  -webkit-transform-origin: 50% 50% -20px;
  -moz-transform-origin: 50% 50% -20px;
  transform-origin: 50% 50% -20px;
}
.btn-12 span:nth-child(2) {
  -webkit-transform: rotateX(0deg);
  -moz-transform: rotateX(0deg);
  transform: rotateX(0deg);
  -webkit-transform-origin: 50% 50% -20px;
  -moz-transform-origin: 50% 50% -20px;
  transform-origin: 50% 50% -20px;
}
.btn-12:hover span:nth-child(1) {
  box-shadow:inset 2px 2px 2px 0px rgba(255,255,255,.5),
   7px 7px 20px 0px rgba(0,0,0,.1),
   4px 4px 5px 0px rgba(0,0,0,.1);
  -webkit-transform: rotateX(0deg);
  -moz-transform: rotateX(0deg);
  transform: rotateX(0deg);
}
.btn-12:hover span:nth-child(2) {
  box-shadow:inset 2px 2px 2px 0px rgba(255,255,255,.5),
   7px 7px 20px 0px rgba(0,0,0,.1),
   4px 4px 5px 0px rgba(0,0,0,.1);
 color: transparent;
  -webkit-transform: rotateX(-90deg);
  -moz-transform: rotateX(-90deg);
  transform: rotateX(-90deg);
}






</style>
</head>
<body>
<!-- partial:index.partial.html -->
<div id="printableArea">

<div class="container" >
  <div class="invoice">
  <?php
include("config.php");
$sql = "SELECT bno,username,phone,date, product,qty,price,total from external_bill where bno='".$_SESSION['bno']."'";
	$result = mysqli_query($con,$sql);
	$count=mysqlI_num_rows($result);
	if($count>0)
	{
		while($row = mysqli_fetch_array($result))
		{ 
			$bno=$row[0];
			$username=$row[1];
			$phone=$row[2];
			$date=$row[3];
			$product=$row[4];
			$qty=$row[5];
			$price=$row[6];
			$total=$row[7];
	  }
	}
?>
    <div class="row">
      <div class="col-7">
        <img src="images/logo1.png" class="logo" style="height:80px;width:200px;">
      </div>
      <div class="col-5">
        <h3 class="document-type display-4"><b>#BT0<?php echo $bno; ?></b></h3>
        <p class="text-center" style="padding-left:35%;"><strong><?php echo $date; ?></strong></p>
      </div>
    </div>
    <div class="row">
      <div class="col-7">
        <p>
          <strong>SAI DURGA ELECTRICALS</strong><br>
          J.M. Road,Kasaba Bazar,Bunder,Mangaluru<br>
        08511706281
        </p>
      </div>
      <div class="col-5">
        <br><br><br>
        <p>
          <strong style="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $username; ?></strong><br>
         Mobile No: <em><?php echo $phone; ?></em><br>
         Supply:Mangalore<br>
         
        </p>
      </div>
    </div>
    <br>
    <br>
    
    <br>
	 <?php
			error_reporting(1);
			include("config.php");

			$sql = "SELECT * from external_bill where bno='".$_SESSION['bno']."'";
			$result = mysqli_query($con,$sql);
			$count=mysqlI_num_rows($result);

			$tot=array();
			$q=array();
			if($count>0)
			{
				$no=1;
				while($row = mysqli_fetch_array($result))
				{ 
					$rowid=$row[0];
					$bservice=$row[6];
					$bqty=$row[7];
					$bprice=$row[8];
					$bdeliverydate=$row[9];
					$btotal=$row[10];
					$tot[]=$btotal;
					$q[]=$bqty;
					$totalamt=array_sum($tot);
					$totalqty=array_sum($q);
				}
			}
			?>
	  
	 		
		
                     
    <table class="table table-striped">
      <thead>
        <tr>
          <th>SI.NO</th>
          <th>Products</th>
          
          <th>Qty</th>
		  <th>Price</th>
          <th>Total</th>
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
		$sl=0;
		while($row = mysqli_fetch_array($result))
		{ 
			$sl+=1;
			$bpname=$row[5];
			$bqty=$row[6];
			$bprice=$row[7];
			$btotal=$row[8];
			?>
        <tr>
          <td><?php echo $no; ?></td>
          <td><?php echo $bpname; ?></td>
          <td><?php echo $bqty; ?></td>
          <td><?php echo $bprice; ?></td>
          <td><?php echo $btotal; ?></td>
        </tr>
         <?php
								$no=$no+1;
								$tot[]=$btotal;
								}?>
	  
	  <?php
			
	  $totalamt=array_sum($tot);
		
	}
	else
	{
		$totalamt=0;
		echo "<script>alert('Bill Not Updated');</script>";
		echo "<script> location.href='externalbooking.php'; </script>";
	}
			?>
      </tbody>
    </table>
    <div class="row">
      <div class="col-8">
      </div>
      <div class="col-4">
        <table class="table table-sm text-right" style="margin-left:-70px;">
		
          <tr>
		 
           <td><strong>Sub Total</strong></td>
		   
            <td class="text-right">Rs.<?php echo $totalamt; ?></td>
			
          </tr>
          
		
        </table>
      </div>
    </div>
    
   
    
   
    <br>
    <h4><center><b>Thank U For Your Payement</center></b></h4>
   
  </div>
 
</div>
</div>

 

 
  <button  type="submit"  name="submit" class="custom-btn btn-12"  onclick="printDiv('printableArea')"><span>Click!</span><span>Print</span></button>
<!-- partial -->
   <script>
function printDiv(divName) {
     var printContents = document.getElementById(divName).innerHTML;
     var originalContents = document.body.innerHTML;

     document.body.innerHTML = printContents;

     window.print();

     document.body.innerHTML = originalContents;
}
</script>
  <script type="text/javascript">
      function createPDF() {
  var sTable = document.getElementById('customer').innerHTML;

  var style = "<style>";
  style = style + "table {width: 100%;font: 17px Calibri;}";
  style = style + "table, th, td {border: solid 1px #DDD; border-collapse: collapse;";
  style = style + "padding: 2px 3px;text-align: center;}";
  style = style + "</style>";
  var win = window.open('', '', 'height=700,width=700');
  win.document.write('<html><head>');
  win.document.write('<title>localhost:5000</title>'); 
  win.document.write(style);          
  win.document.write('</head>');
  win.document.write('<body>');
  win.document.write(sTable);         
  win.document.write('</body></html>');
  win.document.close();     
  win.print();    
	  }
    </script>
</body>
</html>
