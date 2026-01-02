<?php 
session_start();
if(isset($_SESSION['adm'])=="")
{
	header("location:index.php?m2=2");
	exit(0);
}
require_once("connect.php");
$a=$_SESSION['adm'];
$q=mysqli_query($cn,"select admin_name from tbl_admin where adid=$a")or die ("QF");
$data=mysqli_fetch_array($q);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>ADMIN : GARDEN GALLERY</title>
<link href="nstyle.css" rel="stylesheet" type="text/css" />
</head>

<body>
<p>
  <?php require_once("header.php"); ?>
</p>

<p align="center">Welcome <?php echo $data['admin_name'];?></p>
<p><br /></p>
<p><br /></p>
<p><br /></p>
<p><br /></p>
<p><br /></p>
<p><br /></p>
<p><br /></p>
<p><br /></p>
<p><?php require_once("footer.php");?></p>
</body>
</html>
