<?php
session_start();
if(isset($_SESSION['adm'])=="")
{
	header("location:index.php?m2=2");
	exit(0);
}
require_once("connect.php");
$a=$_SESSION['adm'];
$q=mysqli_query($cn,"select * from tbl_admin where adid=$a")or die ("QF1");
$data=mysqli_fetch_array($q);
if(isset($_REQUEST['Submit']))
{
	extract($_POST);
	$fn=$_FILES['pic']['name'];
	if($fn=="")
	{
		$fn=$data['image'];
	}
	else
	{
		//old file remove
		$path="photos/";
		$ofn=$data['image'];
		$opath=$path.$ofn;
		unlink($opath);
		//new upload
		$npath=$path.$fn;
		move_uploaded_file($_FILES['pic']['tmp_name'],$npath);
	}
	mysqli_query($cn,"update tbl_admin set image='$fn', admin_name='$nm',mobileno='$mob',emailid='$em' where adid=$a")or die ("QF2");
	header("location:profile.php");
}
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
  <?php require_once("header.php");
?>
</p>
<form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">
  <label></label>
  <table width="50%"  align="center">
    <tr>
      <td colspan="3"><div align="center">Edit - Admin Profile </div></td>
    </tr>
    <tr>
      <td>Name</td>
      <td>:</td>
      <td><input name="nm" type="text" id="nm"  value="<?php echo $data['admin_name'];?>"/></td>
    </tr>
    <tr>
      <td>Mobile No. </td>
      <td>:</td>
      <td><input name="mob" type="text" id="mob" value="<?php echo $data['mobileno'];?>" maxlength="10"	 pattern="[6-9]{1}[0-9]{9}"/></td>
    </tr>
    <tr>
      <td>Email ID </td>
      <td>:</td>
      <td><input name="em" type="email" id="em" value="<?php echo $data['emailid'];?>"/></td>
    </tr>
    <tr>
      <td>Photo</td>
      <td>:</td>
      <td><input name="pic" type="file" id="pic" />
      <img src="photos/<?php echo $data['image'];?>?url=photos/<?php echo $data['image'];?>" width="50" height="50" class="dg-picture-zoom"/></td>
    </tr>
    <tr>
      <td colspan="3"><div align="center">
        <input name="Submit" type="submit" class="btn" value="Update" />
      </div></td>
    </tr>
  </table><p class="hading">&nbsp;</p>
    <p class="hading">&nbsp;</p>
</form>
<p><?php require_once("footer.php");?></p>

</body>
</html>
