<?php error_reporting(E_ERROR);?>
<?php require_once('Connections/conn.php'); ?>
<?php
if (!isset($_SESSION)) {
  session_start();
}

if (!function_exists("GetSQLValueString")) {
function GetSQLValueString($theValue, $theType, $theDefinedValue = "", $theNotDefinedValue = "") 
{
  if (PHP_VERSION < 6) {
    $theValue = get_magic_quotes_gpc() ? stripslashes($theValue) : $theValue;
  }

  $theValue = function_exists("mysql_real_escape_string") ? mysql_real_escape_string($theValue) : mysql_escape_string($theValue);

  switch ($theType) {
    case "text":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;    
    case "long":
    case "int":
      $theValue = ($theValue != "") ? intval($theValue) : "NULL";
      break;
    case "double":
      $theValue = ($theValue != "") ? doubleval($theValue) : "NULL";
      break;
    case "date":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;
    case "defined":
      $theValue = ($theValue != "") ? $theDefinedValue : $theNotDefinedValue;
      break;
  }
  return $theValue;
}
}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

  <title>GP Organizer</title>
<link rel="shortcut icon" href="img/favicon.ico">
    <!-- Bootstrap Core CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="css/landing-page.css" rel="stylesheet">

    <!-- Custom Fonts -->
<link rel="stylesheet" type="text/css" href="font-awesome/css/font-awesome.css">
<link href="https://fonts.googleapis.com/css?family=Lato:300,400,700,300italic,400italic,700italic" rel="stylesheet" type="text/css">
<link rel="stylesheet" type="text/css" href="css/style.css">
<link rel="stylesheet" type="text/css" href="css/animate.css">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

</head>
<style>
body{
background-image:url url(img/bag.jpg);
background-position: center center;
background-repeat: no-repeat;
background-attachment: fixed;
background-size: cover;
}
</style>
<body>
<!--           DO NOT REMOVE            -->
<!--    loginform renderBrowserView     -->
<!-- Required for SmartView Integration -->
<br/>
<br/>
<br/>
<div id="box_en_table">
<div class="box zoomIn animated">
<img  src="img/Logo.png" width="100px" height="100px"/>
<form  name="postForm"  id="Login" method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" style="direction:ltr"  >
<div class="form-signin">
<h4 class="form-signin-heading">Log in</h4>
<div id="error_msg" class="error"> <!-- %FORM-INPUT% --> </div>
<div style="margin-bottom: 10px" class="input-group">
<span class="input-group-addon" style="border-bottom-left-radius: 4px;border-bottom-right-radius: 0px;border-top-right-radius: 0px;border-top-left-radius: 4px;border-left-color: #ccc;border-left-style: solid;border-left-width: 1px;"> <i class="glyphicon glyphicon-user"></i>
</span>
<input id="Username" type="text" class="form-control" name="Username" value="" placeholder="Username" style="border-bottom-left-radius: 0px;border-top-left-radius: 0px;">
</div>
<br>
<div style="margin-bottom: 10px" class="input-group"> <span class="input-group-addon" style="border-bottom-left-radius: 4px;border-bottom-right-radius: 0px;border-top-right-radius: 0px;border-top-left-radius: 4px;border-left-color: #ccc;border-left-style: solid;border-left-width: 1px;"><i class="glyphicon glyphicon-lock"></i></span>
<input id="password" type="password" class="form-control" name="password" placeholder="" style="border-bottom-left-radius: 0px;border-top-left-radius: 0px;">
</div>

<br/>
<br/>
<button class="btn btn-lg btn-primary btn-block" type="submit">Enter</button>
<br>

<div>
<?php
if (!empty($_POST)) 
{
$loginUsername=$_POST['Username'];
$password=$_POST['password'];
  
		mysql_select_db($database_conn, $conn);
		$query_RS_User = "SELECT * FROM user where (user_login='$loginUsername' and user_pass='$password')";
		$RS_User = mysql_query($query_RS_User, $conn) or die(mysql_error());
		$row_RS_User = mysql_fetch_assoc($RS_User);
		$totalRows_RS_User = mysql_num_rows($RS_User);
		
		if($totalRows_RS_User===1)
		{
			$_SESSION['Name']=$row_RS_User['Name'];
			$_SESSION['UniverstyID']=$row_RS_User['UniverstyID'];
			$_SESSION['UserID']=$row_RS_User['ID'];
			$_SESSION['UserDepartment']=$row_RS_User['FKDepartmentID'];
			$_SESSION['user_Type']=$row_RS_User['user_Type'];
			$_SESSION['location']="";
			$user_Type=$row_RS_User['user_Type'];
			$allowed=$row_RS_User['allowed'];
			if($allowed==0)
			{
				echo '<div class="alert alert-danger">  <strong>Error!</strong>Sorry your account may be need to activate review the management!. </div>';
			}
			elseif($allowed==1 && $user_Type==1)
			{  
				  $_SESSION['location']= "student/profile.php";
				  header("Location: " . "index.php" );
				
			}
				elseif($allowed==1 && $user_Type==2)
			{
				 $_SESSION['location']= "supervisor/profile.php";
				  header("Location: " . "index.php" );
				 
			}
				elseif($allowed==1 && $user_Type==3)
			{
				 
				  $_SESSION['location']= "admin/profile.php";
				  header("Location: " . "index.php" );
			}
				elseif($allowed==1 && $user_Type==4)
			{
				 
				  $_SESSION['location']= "databaseadmin/profile.php";
				  header("Location: " . "index.php" );
			}
			else{echo '<div class="alert alert-danger">  <strong>Error!</strong>Some thing is wrong </div>';}
		}
		else
		{
		echo '<div class="alert alert-danger">  <strong>Error!</strong>Eror Username Or password </div>';
		}
}

?>

</div>
<a href="forgetpassword.php" class="forgot-password">
Forgot the password?
</a>
</div>
</form>




<div id="Social-networks"> 
<p><a href="#"> <i class="fa fa-facebook fa-2x" aria-hidden="true"></i></a></p>
<p><a href="#"> <i class="fa fa-twitter fa-2x" aria-hidden="true"></i></a></p>

<p><a href="#"><i class="fa fa-google-plus fa-2x" aria-hidden="true"></i> </a></p>
<p><a href="#"><i class="fa fa-youtube fa-2x" aria-hidden="true"></i> </a></p>

</div>
<style>
#Social-networks p{
border:1px #000;
border-radius:50%;
background-color:#156E00;
width:40px;
height:40px;
margin:5px;
}
#Social-networks p a{


color:#F00;
width:40px;
height:40px;
margin:5px;
}
#Social-networks p a i{


color:#FF0;
font-size:20px;
padding-top:10px;
}
#Social-networks p:hover{
background-color:#F00;

color:#FF0;
font-size:20px;
padding-top:10px;
}

</style>

      
   
</body>

</html>
 <!-- jQuery -->
    <script src="js/jquery.js"></script>

    <!-- Bootstrap Core JavaScript -->
    <script src="js/bootstrap.min.js"></script>
