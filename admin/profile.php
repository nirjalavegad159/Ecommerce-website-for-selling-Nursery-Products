<?php
session_start();
if(isset($_SESSION['adm'])=="")
{
	header("location:index.php?m2=2");
	exit(0);
}
require_once("connect.php");
$a=$_SESSION['adm'];
$q=mysqli_query($cn,"select * from tbl_admin where adid=$a")or die ("QF");
$data=mysqli_fetch_array($q);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>ADMIN : GARDEN GALLERY</title>
<link href="nstyle.css" rel="stylesheet" type="text/css" />
 <!--FOR ZOOM-->
<link rel="stylesheet" href="css_zoom/dg-picture-zoom.css" />
	<script type="text/javascript" src="js_zoom/external/mootools-1.2.4-core-yc.js"></script>
	<script type="text/javascript" src="js_zoom/external/mootools-more.js"></script>
	<script type="text/javascript" src="js_zoom/dg-picture-zoom.js"></script>
	<script type="text/javascript" src="js_zoom/dg-picture-zoom-autoload.js"></script>
	 
<!--ZOOM OVER-->

</head>


<body>
<p>
  <?php require_once("header.php");?>
</p>
<form id="form1" name="form1" method="post" action="">
  <table width="50%"  align="center">
    <tr>
      <td colspan="3"><div align="center">Admin Profile </div></td>
    </tr>
    <tr>
      <td>Name</td>
      <td>:</td>
      <td><?php echo $data['admin_name'];?></td>
    </tr>
    <tr>
      <td>Mobile No. </td>
      <td>:</td>
      <td><?php echo $data['mobileno'];?></td>
    </tr>
    <tr>
      <td>Email ID </td>
      <td>:</td>
      <td><?php echo $data['emailid'];?></td>
    </tr>
    <tr>
      <td>Photo</td>
      <td>:</td>
      <td><img src="photos/<?php echo $data['image'];?>?url=photos/<?php echo $data['image'];?>" width="100" height="100" class="dg-picture-zoom"/></td>
    </tr>
    <tr>
      <td colspan="3"><div align="center"><a href="edit_profile.php" class="btn">Edit Profile </a></div></td>
    </tr>
  </table>
  </form>
  <P><br /></p><P><br /></p>
<p><?php require_once("footer.php");?></p>
<p>&nbsp; </p>
</body>
</html>
