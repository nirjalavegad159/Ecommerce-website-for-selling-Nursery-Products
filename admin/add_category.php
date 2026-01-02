<?php
session_start();
if(isset($_SESSION['adm'])=="")
{
	header("location:index.php?m2=2");
	exit(0);
}
if(isset($_REQUEST['Submit']))
{
require("connect.php");
extract($_POST);
mysqli_query($cn,"insert into prod_cat(cat_name)values('$c')")or die("QF add category");
header("location:view_cat.php");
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
<p>
  <?php require_once("header.php");?>
</p>
<form id="form1" name="form1" method="post" action="" onsubmit="return f1();">
  <table width="50%"  align="center">
    <tr>
      <td colspan="3"><div align="center">Add Category </div></td>
    </tr>
    <tr>
      <td>Enter Product Category </td>
      <td>:</td>
      <td><input name="c" type="text" id="c" autofocus placeholder="Enter Category Name"  onkeyup="return u();" onkeypress="return (event.charCode > 64 && 
	event.charCode < 91) || (event.charCode > 96 && event.charCode < 123 || event.charCode==32  || event.charCode==13) " /></td>
    </tr>
    <tr>
      <td colspan="3">
        <div align="center">
          <input name="Submit" type="submit" class="btn"  onclick="return f1();" value="ADD"/>
        </div></td>
    </tr>
  </table><p class="hading">&nbsp;</p>
    <p class="hading">&nbsp;</p>
</form>
<p><?php require_once("footer.php");?></p>
</body>
</html>
<script>
function f1()
{
	if(form1.c.value=="")
	{
		alert("Enter Category Name");
		form1.c.focus();
		return false;
	}
}
function u()
{
	form1.c.value=form1.c.value.toUpperCase();
}
</script>