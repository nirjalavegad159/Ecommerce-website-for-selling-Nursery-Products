<?php
session_start();
if(isset($_REQUEST['Submit']))
{
    require_once("connect.php");
	extract($_POST);
	$q=mysqli_query($cn,"select * from tbl_admin where username='$unm' and password='$pwd'")or die ("QF");
	if(mysqli_num_rows($q))
	{
		$data=mysqli_fetch_array($q);
		$_SESSION['adm']=$data['adid'];// Assign Session value
		header("location:home.php");
	}
	else
	{
		//echo "User Name or Password Incorrect";
		header("location:index.php?m1=1");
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

<body>
<form id="form1" name="form1" method="post" enctype="multipart/form-data" action="" onsubmit="return f1()">
<p><br /></p>
<p><br /></p>
<p><br /></p>
<p><br /></p>
  <table width="40%"  align="center">
    <tr>
      <td colspan="3"><div align="center"><strong>
        Admin Login
		
      </strong></div></td>
	  <p><br /></p>
    </tr>
    <tr>
      <td width="35%">Enter username : </td>
      <td width="65%" colspan="2"><input name="unm" type="text" id="unm" placeholder="Enter User Name" autofocus/></td>
    </tr>
    <tr>
      <td>Enter password : </td>
      <td colspan="2"><input name="pwd" type="password" id="pwd" placeholder="Enter Password"/></td>
    </tr>
    <tr>
      <td colspan="3"><div align="center">
        <input name="Submit" type="submit" class="btn" id="Submit"  onclick="return f1();" value="LOGIN"/>      </td>
    </tr>
    <tr>
      <td colspan="3" ><a href="../index.php">Back to Website </a></td>
    </tr>
  </table>
  <div align="center">
</form>
</body>
</html>

<script>
function f1()
{
	if(form1.unm.value=="")
	{
		alert("Enter username Name");
		form1.unm.focus();
		return false;
	}
	else if(form1.pwd.value=="")
	{
		alert("Enter password");
		form1.pwd.focus();
		return false;
	}
}
</script>


<?php if(isset($_REQUEST['m1'])=="1") { ?>
<script>
alert("UserName or Password Incorrect");
</script>
<?php } ?>
<?php if(isset($_REQUEST['m2'])=="2") { ?>
<script>
alert("Login must required !!!!");
</script>
<?php } ?>