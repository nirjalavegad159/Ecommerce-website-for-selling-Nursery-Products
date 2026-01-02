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
	
	foreach($c as $p)
	{
		mysqli_query($cn,"delete from tbl_product where pid=$p")or die("QF");
	}
	header("location:view_product.php");
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>ADMIN : GARDEN GALLERY</title>
<link href="nstyle.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="css_zoom/dg-picture-zoom.css" />
	<script type="text/javascript" src="js_zoom/external/mootools-1.2.4-core-yc.js"></script>
	<script type="text/javascript" src="js_zoom/external/mootools-more.js"></script>
	<script type="text/javascript" src="js_zoom/dg-picture-zoom.js"></script>
	<script type="text/javascript" src="js_zoom/dg-picture-zoom-autoload.js"></script>

</head>

<body>
<p>
<?php require_once("header.php");?>
</p>
<form id="form1" name="form1" method="post" action="">
  <table width="100%" align="center">
    <tr>
      <td width="6%"><input name="checkbox2" type="checkbox" id="checkbox2"  value="checkbox" onclick="selectall(this)"/></td>
      <td width="7%">NO.</td>
      <td width="5%">Image</td>
      <td width="13%">Product Name </td>
      <td width="8%">Category</td>
      <td width="8%">Quantity</td>
      <td width="5%">Color</td>
      <td width="17%">Product Instruction </td>
      <td width="5%"> Purchas Price</td>
      <td width="17%">Selling Price </td>
      <td width="17%">Product Availability </td>
      <td width="9%" colspan="2">&nbsp;</td>
    </tr>
    <?php
	$no=1;
	require_once("connect.php");
	$q=mysqli_query($cn,"select * from tbl_product")or die("qf display");
	while($data=mysqli_fetch_array($q))
	{
	?>
    <tr>
      <td>
	  <input name="c[]" type="checkbox" id="c[]" value="<?php echo $data['pid'];?>"/></td>
      <td><?php echo $no;?></td>
      <td><img src="photos/<?php echo $data['image'];?>?url=photos/<?php echo $data['image'];?>" width="50" height="50" class="dg-picture-zoom"/></td>
      <td><?php echo $data['product_name'];?></td>
      <td><?php echo $data['category'];?></td>
      <td><?php echo $data['quantity'];?></td>
      <td><?php echo $data['color'];?></td>
      <td><?php echo $data['instruction'];?></td>
      <td><?php echo $data['purchase_price'];?></td>
      <td><?php echo $data['sell_price'];?></td>
      <td><?php echo $data['availability'];?></td>
      <td><a href="update_product.php ? u=<?php echo $data['pid'];?>" onclick="return f2();"class="btn">UPDATE</a></td>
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
    <input type="submit" name="Submit" value="Delete" onClick="return f1();" style="background-color:#ff9f40; color:#00350e; border-color:#00350e; border-style:double; font-size:20px "/>
  </p>
   <?php } else { ?>
  
 
  <p align="center"><font color="#FF0000"><b>No Data Found</b></font></p>
  <?php } ?>
 
</form><P><br /></p><P><br /></p>
<p><?php require_once("footer.php");?></p>
</body>
</html>
<script language="javascript">
 function selectall(source) 
{
  checkboxes = document.getElementsByName('c[]');
  for(var i=0, n=checkboxes.length;i<n;i++) 
 {
    checkboxes[i].checked = source.checked;
  }
}
function f1()
{
	return confirm("Are you sure to delete main category/categories");
}
function f2()
{
	var e=confirm("Are you sure you want to update record");
	if(e==false)
	{
		return false;
	}
}

</script>
