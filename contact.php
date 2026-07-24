<?php error_reporting(E_ERROR);?>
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
<!-- __________________________ Register Modal____________________________-->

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

<div class="content-section-a" style="background-color:#e1e1e1;">
	<br/>
	<br/>
	<br/>
	<br/>
 <div class="container" >
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data" name="contact_frm" target="_self">
<div class="container">
<h1>Contact us</h1>
<div class="row">
<div class="col-lg-6">
 <div class="form-group">
    <label for="Name">Name * </label>
    <input type="name" class="form-control" id="name" name="name" aria-describedby="name" placeholder="Enter full name" required>
    <small id="name" class="form-text text-muted">We'll never share your data with anyone else.</small>
  </div>
   <div class="form-group">
    <label for="Subject">Subject</label>
    <input type="subject" class="form-control" id="subject"  name="subject" aria-describedby="subject" placeholder="Enter subject" required>
    <small id="subject" class="form-text text-muted">Secure data.</small>
  </div>
</div>
<div class="col-lg-6">
<div class="form-group">
    <label for="Email">Email address</label>
    <input type="email" class="form-control" id="email" name="email" aria-describedby="email" placeholder="Enter email" required> 
    <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small>
  </div>
  <div class="form-group">
    <label for="Mobile">Mobile</label>
    <input type="tel" class="form-control bfh-phone" id="mobile" name="mobile" aria-describedby="mobile"   placeholder="Enter mobile number" data-format="+966 (ddd) ddd-dddd" required>
    <small id="mobile" class="form-text text-muted">We'll never share your mobile with anyone else.</small>
  </div>
</div>
<div class="col-lg-12">
 <label for="Mobile">Message</label>
<textarea  class="form-control" id="message"  name="message" cols="5" rows="5" required>

</textarea>
</div>
<div class="col-lg-12">
<br/>
<button type="submit" class="btn btn-default">Submit</button>
</div>
</div>
<br/>
<br/>
<br/>
<br/>
<div class="row">
<?php
if(!empty($_POST))
{
$name = $_POST['name'];
$email_address = $_POST['email'];
$subject=$_POST['subject'];
$phone = $_POST['mobile'];
$message = $_POST['message'];
 //echo  $name." ". $email_address." ".$subject." " .$phone." ".$message;
// Create the email and send the message
$to = 'moncomedu@gmail.com'; // Add your email address inbetween the '' replacing yourname@yourdomain.com - This is where the form will send a message to.
$email_subject = $subject." ".$name;
$email_body = "You have received a new message from your website contact form.\n\n"."Here are the details:\n\nName: $name\n\nEmail: $email_address\n\nPhone: $phone\n\nMessage:\n$message";
$headers = "From: noreply@yourdomain.com\n"; // This is the email address the generated message will be from. We recommend using something like noreply@yourdomain.com.
$headers .= "Reply-To: $email_address";   
mail($to,$email_subject,$email_body,$headers);
 

echo '<div class="alert alert-success">
<strong>Success!</strong> Thank you for Send Email.
</div>'; 


}
else {
	
echo '<div class="alert alert-danger">
<strong>Error!</strong> Please Fill all data.
</div>'; 
}
?>
</div>
</div>

</form>


<br/>
<br/>
</div>
</div>
</div>
	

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
