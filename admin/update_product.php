<?php
session_start();
if(isset($_SESSION['adm'])=="")
{
	header("location:index.php?m2=2");
	exit(0);
}
require_once("connect.php");
$a=$_REQUEST['u'];
$q=mysqli_query($cn,"select * from tbl_product where pid=$a")or die("QF update plants");
$data=mysqli_fetch_array($q);


if(isset($_REQUEST['Submit']))
{
	extract($_POST);
	$fn=$_FILES['sp']['name'];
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
		move_uploaded_file($_FILES['sp']['tmp_name'],$npath);
	}
	mysqli_query($cn,"update tbl_product set product_name='$pnm',category='$ctr',quantity='$qu',color='$co',instruction='$pin',purchase_price='$pp',sell_price='$spp',availability='$pa',image='$fn' where pid=$a")or die("QF update");
header("location:view_product.php");
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>ADMIN : GARDEN GALLERY</title>
<link href="nstyle.css" rel="stylesheet" type="text/css" />
<style type="text/css">
<!--
.style1 {color: #FF0000}
-->
</style>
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
<form id="form1" name="form1" method="post" action="" enctype="multipart/form-data" onsubmit="return f1();">
<table width="50%"  align="center">
	<tr>
        <td colspan="3"><span class="style1">*</span> means required fields. </td>
    </tr>
      <tr>
        <td>Product Name<span class="style1">*</span></td>
        <td>:</td>
        <td><input name="pnm" type="text" id="pnm" value="<?php echo $data['product_name']; ?>"/></td>
      </tr>
      <tr>
        <td>Category<span class="style1">*</span></td>
        <td>:</td>
        <td><select name="ctr" id="ctr">
          <option value="Select Category">Select Category</option>
		   <?php
		  require_once("connect.php");
		  $qs=mysqli_query($cn,"select * from prod_cat")or die ("QF");
		  while($datas=mysqli_fetch_array($qs))
		  {
		  ?>
          <option value="<?php echo $datas['cat_name'];?>" <?php if($data['category']==$datas['cat_name']) { ?>selected="selected"<?php } ?>><?php echo $datas['cat_name'];?></option>
          <?php
		  }
		  ?>
        </select></td>
      </tr>
      <tr>
        <td>Quantity</td>
        <td>:</td>
        <td><input name="qu" type="text" id="qu" value="<?php echo $data['quantity']; ?>"/></td>
      </tr>
      <tr>
        <td>Color<span class="style1">*</span></td>
        <td>:</td>
        <td><input name="co" type="text" id="co" value="<?php echo $data['color']; ?>"/></td>
      </tr>
      <tr>
        <td>Product Instruction<span class="style1">*</span></td>
        <td>:</td>
        <td><textarea name="pin" rows="6" id="pin"><?php echo $data['instruction']; ?></textarea></td>
      </tr>
      <tr>
        <td>Purchase price<span class="style1">*</span></td>
        <td>:</td>
        <td><input name="pp" type="text" id="pp" value="<?php echo $data['purchase_price']; ?>"/></td>
      </tr>
      <tr>
        <td>Selling price </td>
        <td>&nbsp;</td>
        <td><input name="spp" type="text" id="spp" value="<?php echo $data['sell_price']; ?>"/></td>
      </tr>
      <tr>
        <td>Product Availability<span class="style1">*</span></td>
        <td>:</td>
       <td><select name="pa" id="pa">
          <option value="Select Availability">Select Availability</option>
          <option value="YES" <?php if($data['availability']=="YES"){?>selected="selected"<?php }?>>YES</option>
          <option value="NO" <?php if($data['availability']=="NO"){?>selected="selected"<?php }?>>NO</option>
        </select></td>
      </tr>
      <tr>
        <td>Image<span class="style1">*</span></td>
        <td>:</td>
        <td><input name="sp" type="file" id="sp" />
        <img src="photos/<?php echo $data['image'];?>?url=photos/<?php echo $data['image'];?>" width="50" height="50" class="dg-picture-zoom"/></td>
      </tr>
      <tr>
        <td colspan="3"><div align="center">
          <input name="Submit" type="submit" class="btn" onclick="return f1();" value="UPDATE"/>
        </div>          <div align="center"></div></td>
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
	if(form1.pnm.value=="")
	{
		alert("Enter Product Name");
		form1.pnm.focus();
		return false;
	}
	else if(form1.ctr.value=="Select Category")
	{
		alert("Select Category");
		form1.ctr.focus();
		return false;
	}
	else if(form1.co.value=="")
	{
		alert("Enter color name");
		form1.co.focus();
		return false;
	}
	else if(form1.pin.value=="")
	{
		alert("Enter product instruction");
		form1.pin.focus();
		return false;
	}
	else if(form1.pp.value=="")
	{
		alert("Enter product price");
		form1.pp.focus();
		return false;
	}
	else if(form1.pa.value=="Select Availability")
	{
		alert("Select product availability");
		form1.pa.focus();
		return false;
	}
}	
</script>
