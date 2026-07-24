<?php error_reporting(E_ERROR);?>
<?php require_once('Connections/conn.php'); ?>
<?php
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
<link rel="stylesheet" type="text/css" href="css/login.css">
    <!-- Custom Fonts -->
      <link rel="stylesheet" type="text/css" href="font-awesome/css/font-awesome.css">
    <link href="https://fonts.googleapis.com/css?family=Lato:300,400,700,300italic,400italic,700italic" rel="stylesheet" type="text/css">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

</head>

<body>

    <!-- Navigation -->
    <nav class="navbar navbar-default navbar-fixed-top topnav" role="navigation">
        <div class="container topnav">
            <!-- Brand and toggle get grouped for better mobile display -->
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
            <a class="navbar-brand topnav"  href="index.php"><span><img id="brandimg" src="img/Logo.png" width="32" height="32" alt="home"> </span>GP Organizer</a> 
            </div>
            <!-- Collect the nav links, forms, and other content for toggling -->
            <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                <ul class="nav navbar-nav navbar-right">
                    <li>
                        <a href="index.php">Home</a>
                    </li>
                    <li>
                        <a href="about.php">About</a>
                    </li>
                    <li>
                        <a href="Contact.php">Contact</a>
                    </li>


	<li class="dropdown">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"> <i class="fa fa-user" aria-hidden="true"></i> Users <span class="caret"></span></a>
          <ul class="dropdown-menu">
<li><a href="login.php">Login</a></li> 
<li><a href="logout.php">Log Out</a></li>
<li role="separator" class="divider"></li>
<li><a href="#" data-toggle="modal" data-target="#Register">Register</a></li>
<li><a href="resetpassword.php">Reset Passsword </a></li>
<?php 
if (!isset($_SESSION)) {
  session_start();
}
if (isset($_SESSION)&& isset($_SESSION['location']) && isset($_SESSION['Name'])) {
 echo '<li role="separator" class="divider"></li>';
echo '<li><a href="'.$_SESSION['location'].'"> Welcome: ' .$_SESSION['Name'] . "</a></li>";
echo '<li role="separator" class="divider"></li>';
echo '<li><a href="'.$_SESSION['location'].'">DashBoard </a></li>';
}
?>
   
          </ul>
                </ul>
            </div>
            <!-- /.navbar-collapse -->
        </div>
        <!-- /.container -->
    </nav>

    <!-- Header -->
    <a name="about"></a>
    <div class="intro-header">
        <div class="container">

            <div class="row">
                <div class="col-lg-12">
                    <div class="intro-message">
                           <h1>GP Organizer</h1>
                        <h3>WEB BASED SENIOR PROJECT STUDENT GUIDANCE

AND ARCHIVING SYSTEM IN FCITR</h3>
                        <hr class="intro-divider">
                     
                    </div>
                </div>
            </div>

        </div>
        <!-- /.container -->
    </div>
    <!-- /.intro-header -->
    <!-- /.intro-header -->

<style>.modal-open .modal{
margin-top:5%;
}</style>
<div class="modal fade in"  id="Register" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title"><i class="fa fa-paper-plane-o" aria-hidden="true"></i> Select Type <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span></h4>
        
        </button>
      </div>
      <div class="modal-body">
       
		<form name="regselect" action="registersector.php" method="POST"> 
		
		<div class="container">
		<h4>Please Select Registration Type</h4>
<div class="radio">
<label><input type="radio" name="optradio" id="optradio" value="Student">Student</label>
</div>
<div class="radio">
<label><input type="radio" name="optradio"  id="optradio" value="Supervisor">Supervisor</label>
</div>
<div class="radio">
<label><input type="radio" name="optradio"  id="optradio" value="Admin">Admin</label>
</div>
<div class="radio">
<label><input type="radio" name="optradio"  id="optradio" value="Database Admin">Database Admin</label>
</div>
</div>
      </div>
      <div class="modal-footer">
     
		<button type="submit" class="btn btn-primary">Select</button>
		
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
		</form>
      </div>
    </div>
  </div>
</div>

<!-- __________________________End Register Modal____________________________-->
    <!-- Page Content -->

	<a  name="services"></a>
    <div class="content-section-a">

              <div class="row">
              <div class="container">


<div class="panel panel-primary" >
        
    
	<div class="panel-heading">
        	<h3 class="panel-title">Supervisor Registration Form</h3>
	</div>
	   <div class="panel-body">
	<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
<div class="col-md-12 col-sm-12">
<div class="form-group col-md-6 col-sm-6">
            <label for="EmployeeID">Supervisor ID *</label>
            <input type="number" class="form-control input-sm" id="EmployeeID" name="EmployeeID" placeholder="1554" required>
        </div>
        
	<div class="form-group col-md-6 col-sm-6">
            <label for="name">Name*	</label>
            <input type="text" class="form-control input-sm" id="name" name="name" placeholder="Dr Nada El Ofi" required>
        </div>
        <div class="form-group col-md-6 col-sm-6">
            <label for="email">Email*</label>
            <input type="email" name="email" class="form-control input-sm" id="email" placeholder="mmm@vb.cv" required>
        </div>
		 <div class="form-group col-md-6 col-sm-6">
            <label for="mobile">Mobile*</label>
            <input type="tel" class="form-control input-sm bfh-phone" data-format="966 (ddd) ddd-dddd"  name="mobile" id="mobile" placeholder="966545248216" required>
        </div>
 <div class="form-group col-md-6 col-sm-6">
            <label for="email">User Name*</label>
            <input type="text" name="username" class="form-control input-sm" id="username" placeholder="dtv$adc" required>
        </div>
		 <div class="form-group col-md-6 col-sm-6">
            <label for="email">User Password*</label>
            <input type="password" name="userpassword" class="form-control input-sm" id="userpassword"  required>
        </div>
       
<div class="form-group col-md-6 col-sm-6">
	      <label for="Expertise">Expertise *</label>	 
		   <input type="text" class="form-control input-sm" id="Expertise" name="Expertise" placeholder="Expertise" required >
	</div>
	
		<div class="form-group col-md-6 col-sm-6">
          <label for="Adim">Department *</label>	 
		 
           <select  class="form-control input-sm"  name="FKDepartmentID" id="FKDepartmentID">
           <option value="1">IT</option>
<option value="2">CS</option>
<option value="3">IS</option>
             
           </select>
        </div>
		<div class="form-group col-md-6 col-sm-6">
          <label for="Adim">Type *</label>	 
		 
           <select  class="form-control input-sm"  name="isadmin" id="isadmin">
           <option value="2">Supervisor</option>
             <option value="3">Adimn</option>
               <option value="4">Database Admin</option>
             
           </select>
        </div>
        <div class="form-group col-md-6 col-sm-6">
	      <label for="Prefix">Prefix *</label>	 
		   <input type="text" class="form-control input-sm btn-danger" id="Expertise" name="Prefix" placeholder="Prefix" required >
	</div>
		<div class="form-group col-md-6 col-sm-6">
<?php
if (!empty($_POST)) 
{
$UniverstyID=$_POST['EmployeeID'];
$Name=$_POST['name'];
$user_login=$_POST['username'];
$user_pass=$_POST['userpassword'];
$user_email=$_POST['email'];
$PhoneNo=$_POST['mobile'];
$Expertise=$_POST['Expertise'];
$Prefix=$_POST['Prefix'];
$FKDepartmentID=$_POST['FKDepartmentID'];
$isadmin=$_POST['isadmin'];
echo $isadmin;
$user_registered =  date("Y-m-d H:i:s"); 
if($Prefix!="scdr")
	{
	echo '<div class="alert alert-danger">
	<strong>Error!</strong>Sorry You ar Not allowed to register .!</div>';
	}
	else{

		
		$allowed='0';
		if($isadmin=='2')
		{$allowed='1';}
				if($isadmin=='3'){$allowed='0';}
				else if($isadmin=='4'){$allowed='0';}
				else{$v=0;}
							mysql_select_db($database_conn, $conn);
		$sql = "INSERT INTO user (UniverstyID,           user_login,user_email,allowed,Name,user_pass,user_registered,user_Type,PhoneNo,MatriculationBumber,FKDepartmentID,GPA,Expertise,user_url) VALUES ('$UniverstyID','$user_login','$user_email','$allowed','$Name','$user_pass','$user_registered','$isadmin','$PhoneNo','','$FKDepartmentID','','$Expertise','')";
		$ss = mysql_query($sql, $conn);
					if($ss==1)
					{

						if($allowed=="0")
						{
						echo '<div class="alert alert-success">
						<strong>Success!</strong> Thank you for registration, Please wait we will inform you by email wen we agree your account.
						</div>'; 
						}
						else
						{
						echo '<div class="alert alert-success">
						<strong>Success!</strong> Thank you for registration.
						</div>'; 
						}
					}
				else
				{
				echo '<div class="alert alert-danger">
				<strong>Error!</strong> '.mysql_error().
				'</div>';
				}
		}
}

?>	
</div>
		<div class="form-group col-md-6 col-sm-6">
        <br/>
		 <button class="btn btn-primary" type="submit">Register</button>
</div>

</div>
</form>

            </div>

        </div>
        <!-- /.container -->
<br/>
<br/>
<br/>

<br/>
<br/>
    </div>
    <!-- /.content-section-a -->


	<a  name="contact"></a>
    <div class="banner">

        <div class="container">

            <div class="row">
                <div class="col-lg-6">
                    <h2>Communicate with us:</h2>
                </div>
                <div class="col-lg-6">
                    <ul class="list-inline banner-social-buttons">
                        <li>
                            <a href="https://twitter.com" class="btn btn-default "><i class="fa fa-twitter fa-fw"></i></a>
                        </li>
                        <li>
                            <a href="https://www.facebook.com/" class="btn btn-default "><i class="fa fa-facebook" aria-hidden="true"></i></a>
                        </li>
                        <li>
                            <a href="https://plus.google.com/?hl=ar" class="btn btn-default "><i class="fa fa-google-plus" aria-hidden="true"></i></a>                       </li>
                             <li>
                            <a href="https://www.instagram.com/" class="btn btn-default "><i class="fa fa-instagram" aria-hidden="true"></i></a>                       </li>
                    </ul>
                                    </div>
            </div>

        </div>
        <!-- /.container -->

    </div>
    <!-- /.banner -->

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <ul class="list-inline">
                        <li>
                            <a href="index.php">Home</a>
                        </li>
                        <li class="footer-menu-divider">&sdot;</li>
                        <li>
                            <a href="about.php">About</a>
                        </li>
                      
                       
                        <li class="footer-menu-divider">&sdot;</li>
                        <li>
                            <a href="contact.php">Contact</a>
                        </li>
                    </ul>
                   <p class="copyright text-muted small">Copyright &copy; GP Projects Group 2017. All Rights Reserved</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- jQuery -->
    <script src="js/jquery.js"></script>

    <!-- Bootstrap Core JavaScript -->
    <script src="js/bootstrap.min.js"></script>

</body>

</html>
