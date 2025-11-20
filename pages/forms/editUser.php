<!DOCTYPE html>
<html>
<head>
	 <meta name="viewport" content="width=device-width, initial-scale=1">
	<title>EPSA Hawassa Hub </title>
	<meta charset="utf-8">
	<script type="text/javascript" src="js/filter.js"></script>
	<link rel="stylesheet" type="text/css" href="tableCss.css">
	<link rel="stylesheet" type="text/css" href="css/divide.css">
	    <link rel="stylesheet" href="css/rightMenu.css">
  <script src="js/rightMenu.js"></script>

</head>

<?php
include "db.php";
include "navigationBarForManagement.php";
$query = "select * from users";
$data = mysql_query($query);
?>

<body>
	<div id="container" >

		 <div class="divide" style="width: 84%;height:100% ">
		
		<h3 style="margin-left: 10%">Update user data</h3>
		<input style="margin-left: -4%;width: 96%" type="text" id="myInput" onkeyup="myFunction()" placeholder="Search by user name.." title="Type in a name">
<table border="1" cellpadding="5"  id="tableID" style="margin-left: -4%">
<tr>
<th>First name</th> <th>Second name</th> <th>Last name</th> <th>Role</th><th>Username</th> <th>Status</th>  <th colspan="2">Action</th>
</tr>
<?php while($rec = mysql_fetch_array($data))
 { 
 $empID = $rec['empID'];
$query2 = "select * from address where id='$empID'";
$data2 = mysql_query($query2);
$rec2 = mysql_fetch_array($data2)
 	?>
<tr>
<td> <?php echo $rec2['fn']; ?> </td>
<td> <?php echo $rec2['sn']; ?> </td>
<td> <?php echo $rec2['ln']; ?> </td>
<td> <?php echo $rec['role']; ?> </td>
<td> <?php echo $rec['un']; ?> </td>
<td> <?php echo $rec['status']; ?> </td>



<td> <a href="editUserData.php?id=<?php echo $rec['un']; ?>">Edit</a> </td>
<td> <a href="resetPW.php?id=<?php echo $rec['un']; ?>">Reset PW</a> </td>
</tr>
<?php } ?>
</table>
<br>
&nbsp;
</div>
<div>
 <div id="mySidenav" class="sidenav" style="float: left;">
  <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
  <center><h3>Menu</h3></center>
  <hr>
 <a href="userRegistration.php" > Add new user</a>
 <a href="addmessage.php"> Manager</a>
 <a href="address.php"> HR</a>
 <a href="carRegistration.php"> Car</a>
 <a href="fixedAssetList.php"> Storekeeper</a>

  </div>
     <span style="font-size:30px;cursor:pointer" onclick="openNav()">&#9776; Menu</span>

</div>
</div>
 <?php include "copyRight.html" ?>
</body>
</html>
