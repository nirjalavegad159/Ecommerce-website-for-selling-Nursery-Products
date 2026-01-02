<?php
session_start();
if(isset($_SESSION['adm'])=="")
{
	header("location:index.php?m2=2");
	exit(0);
}
if(isset($_REQUEST['Submit']))
{
	require_once("connect.php");
	extract($_POST);
	
	foreach($c as $t)
	{
		mysqli_query($cn,"delete from prod_cat where cid=$t")or die ("QF");
	}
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
<form id="form1" name="form1" method="post" action="">
  <table width="50%" align="center">
    <tr>
      <td><input type="checkbox" name="checkbox" value="checkbox" onclick="selectall(this)"/></td>
      <td>NO.</td>
      <td>CATEGORY</td>
    </tr>
    <?php
	$no=1;
	require_once("connect.php");
	extract($_POST);
	$q=mysqli_query($cn,"select * from prod_cat")or die("QF view cat");
	while($data=mysqli_fetch_array($q))
	{
	?>
    <tr>
      <td><input name="c[]" type="checkbox" id="c[]" value="<?php echo $data['cid'];?>" /></td>
      <td><?php echo $no;?></td>
      <td><?php echo $data['cat_name'];?></td>
    </tr>
    <?php
	$no++;
	}
	?>
  </table>
  <?php if(mysqli_num_rows($q))
  {
  ?>
  <P align="center">
    <input type="submit" name="Submit" value="Delete"  onclick="return f1();"style="background-color:#ff9f40; color:#00350e; border-color:#00350e; border-style:double; font-size:20px "/>
  </p>
   <?php } else { ?>
  
 
  <p align="center"><font color="#FF0000"><b>No Data Found</b></font></p>
  <?php } ?>
 
</form><P><br /></p><P><br /></p>
<p><?php require_once("footer.php");?></p>
</body>
</html>
<script language="javascript">

function selectall(source) {
  checkboxes = document.getElementsByName('c[]');
  for(var i=0, n=checkboxes.length;i<n;i++) {
    checkboxes[i].checked = source.checked;
  }
}
function f1()
{
	return confirm("Are you sure to delete main category/categories");
}
</script>