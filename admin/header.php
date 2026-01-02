 <!-- SmartMenus core CSS (required) -->
    <link href="css/sm-core-css.css" rel="stylesheet" type="text/css" />

    <!-- "sm-blue" menu theme (optional, you can use your own CSS, too) -->
    <link href="css/sm-blue/sm-blue.css" rel="stylesheet" type="text/css" />




    <!-- YOU DO NOT NEED THIS - demo page content styles -->
    <link href="libs/demo-assets/demo.css" rel="stylesheet" type="text/css" />
	

    <!-- jQuery -->
    <script type="text/javascript" src="libs/jquery/jquery.js"></script>

    <!-- SmartMenus jQuery plugin -->
    <script type="text/javascript" src="jquery.smartmenus.js"></script>

    <!-- SmartMenus jQuery init -->
    <script type="text/javascript">
    	$(function() {
    		$('#main-menu').smartmenus({
    			subMenusSubOffsetX: 1,
    			subMenusSubOffsetY: -8
    		});
    	});
    </script>




    <!-- YOU DO NOT NEED THIS - demo page themes switcher -->
    <script type="text/javascript" src="libs/demo-assets/themes-switcher.js"></script>
	
	
	
	<nav id="main-nav">
      <!-- Sample menu definition -->
      <ul id="main-menu" class="sm sm-blue">
        <li><a href="home.php">Home</a></li>
        <li><a href="#">Main Category</a>
          <ul>
            <li><a href="add_category.php">Add Category</a></li>
            <li><a href="view_cat.php">View Category</a></li>
             
          </ul>
        </li>
        <li><a href="#">Product</a>
          <ul>
            <li><a href="add_product.php">Add Product</a></li>
            <li><a href="view_product.php">View Product</a></li>
          </ul>
        </li>
		<li><a href="view_feedback.php">Customer Feedback</a></li>
		<li><a href="#">Cart Detail</a></li>
		<li><a href="view_user.php">View User</a></li>
        <li><a href="#">Profile</a>
          <ul>
            <li><a href="profile.php">View Profile</a></li>
            <li><a href="change_password.php">Change Pssword</a></li>  
          </ul>
        </li>
		<li><a href="admin_logout.php">Logout</a></li>
      </ul>
    </nav>
	
	
	
 