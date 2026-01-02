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
$fn=$_FILES['sp']['name'];
$path="photos/";
$npath=$path.$fn;
move_uploaded_file($_FILES['sp']['tmp_name'],$npath);
mysqli_query($cn,"insert into tbl_product(product_name,category,quantity,color,instruction,purchase_price,sell_price,availability,image)values('$pnm','$ctr','$qu','$co','$pin','$pp','$spp','$pa','$fn')")or die("plant QF");
header("location:view_product.php");
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>ADMIN : GARDEN GALLERY</title>
<style type="text/css">
<!--
.style1 {color: #FF0000}
-->
</style>
<link href="nstyle.css" rel="stylesheet" type="text/css" />
</head>

<body>
<p>
	<?php require_once("header.php");?>
</p>
  <form action="" method="post" enctype="multipart/form-data" name="form1" id="form1" onsubmit="return f1();">
    <table width="50%"  align="center">
      <tr>
        <td colspan="3"><span class="style1">*</span> means required fields. </td>
      </tr>
      <tr>
        <td colspan="3"><div align="center">ADD PRODUCT</div></td>
      </tr>
      <tr>
        <td >Product Name <span class="style1">*</span></td>
        <td>:</td>
        <td><input name="pnm" type="text" id="pnm" placeholder="Enter product name" autofocus/></td>
      </tr>
      <tr>
        <td>Category<span class="style1">*</span></td>
        <td>:</td>
        <td><select name="ctr" id="ctr">
          <option value="Select Category">Select Category</option>
          <?php
		  require_once("connect.php");
		  $q=mysqli_query($cn,"select * from prod_cat")or die ("QF");
		  while($data=mysqli_fetch_array($q))
		  {
		  ?>
          <option value="<?php echo $data['cat_name'];?>"><?php echo $data['cat_name'];?></option>
          <?php
		  }
		  ?>
        </select></td>
      </tr>
      <tr>
        <td>Quantity</td>
        <td>:</td>
        <td><input name="qu" type="text" id="qu" placeholder="Enter product quantity"/></td>
      </tr>
      <tr>
        <td>Color<span class="style1">*</span></td>
        <td>:</td>
        <td><input name="co" type="text" id="co" placeholder="Enter product color" onkeypress="return (event.charCode > 64 && 
	event.charCode < 91) || (event.charCode > 96 && event.charCode < 123 || event.charCode==32  || event.charCode==13) " /></td>
      </tr>
      <tr>
        <td>Product Instruction<span class="style1">*</span></td>
        <td>:</td>
        <td><textarea name="pin" rows="6" id="pin" placeholder="Enter product instruction"></textarea></td>
      </tr>
      <tr>
        <td>Purchase Price<span class="style1">*</span></td>
        <td>:</td>
        <td><input name="pp" type="text" id="pp" placeholder="Enter purchase price" onkeypress="return (event.charCode >= 48 && 
	event.charCode <= 57  || event.charCode==13)" /></td>
      </tr>
      <tr>
        <td>Selling  Price<span class="style1">*</span></td>
        <td>:</td>	
        <td><input name="spp" type="text" id="spp" placeholder="Enter selling price" onkeypress="return (event.charCode >= 48 && 
	event.charCode <= 57  || event.charCode==13)" /></td>
      </tr>
      <tr>
        <td>Product Availability<span class="style1">*</span></td>
        <td>:</td>
        <td><select name="pa" id="pa">
          <option value="Select Availability">Select Availability</option>
          <option value="YES">YES</option>
          <option value="NO">NO</option>
        </select></td>
      </tr>
      <tr>
        <td>Image</td>
        <td>:</td>
        <td><input name="sp" type="file" id="sp" /></td>
      </tr>
      <tr>
        <td colspan="3"><div align="center">
          <input name="Submit" type="submit" class="btn"  onclick="return f1();" value="ADD"/>
        </div>          <div align="center"></div></td>
      </tr>
    </table>
    <p class="hading">&nbsp;</p>
    <p class="hading">&nbsp;</p>
  </form>
  <p>
  <?php require_once("footer.php");?> 
  </p>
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
		alert("Enter purchase price");
		form1.pp.focus();
		return false;
	}
	else if(form1.spp.value=="")
	{
		alert("Enter selling price");
		form1.spp.focus();
		return false;
	}
	else if(form1.pa.value=="Select Availability")
	{
		alert("Select product availability");
		form1.pa.focus();
		return false;
	}
	else if(form1.sp.value=="")
	{
		alert("select image");
		form1.sp.focus();
		return false;
	}
}
</script>
