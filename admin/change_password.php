<?php
session_start();
if(isset($_SESSION['adm'])=="")
{
	header("location:index.php?m2=2");
	exit(0);
}
if(isset($_REQUEST['Submit']))
{
	$a=$_SESSION['adm'];
	require_once("connect.php");
	extract($_POST);//auto variable
	$q=mysqli_query($cn,"select * from tbl_admin where password='$cp' and adid=$a")or die("QF");
	if(mysqli_num_rows($q))
	{
		mysqli_query($cn,"update tbl_admin set password='$np' where adid=$a")or die("QF2");
		header("location:admin_logout.php");
	}
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>ADMIN : GARDEN GALLERY</title>
<link href="nstyle.css" rel="stylesheet" type="text/css" />
</head>
<p>
	<?php require_once("header.php");?>
</p>
<body>
<form id="form1" name="form1" method="post" action="" onsubmit="return f1()">
  <table width="50%"  align="center">
  <tr>
    <td>Current password </td>
    <td>:</td>
    <td><input name="cp" type="text" id="cp" onblure="return f2()"/></td>
  </tr>
  <tr>
    <td>New password </td>
    <td>:</td>
    <td><input name="np" type="text" id="np" />   </td>
  </tr>
  <tr>
    <td>Re-enter new password </td>
    <td>:</td>
    <td><input name="rp" type="text" id="rp" /></td>
  </tr>
  <tr>
    <td colspan="3" ><div align="center">
      <input name="Submit" type="submit" class="btn" onclick="return f1()" value="Change" />
    </div>    
    </div></td>
  </tr>
</table>
  
</form>
<P><br /></p>
<P><br /></p>
<p><?php require_once("footer.php");?></p>
</body>
</html>
<script>
function f1()
{
	if(form1.cp.value=="")
	{
		alert("Enter current password");
		form1.cp.focus();
		return false;
	}
	else if(form1.np.value=="")
	{
		alert("Enter new password");
		form1.np.focus();
		return false;
	}
	else if(form1.rp.value=="")
	{
		alert("Enter re-enter new password");
		form1.rp.focus();
		return false;
	}
}
function f2()
{
	if(form1.np.value!=form1.rp.value)
	{
		alert("New passwerd and Re-enter password not match");
		form1.np.value='';
		form1.rp.value='';
		form1.np.focus;
		return false;
	}
}
</script>
<?php if(isset($_REQUEST['msg1'])=="1") { ?>
<script>
alert("Current Password Invalid");
</script>
<?php } ?>
