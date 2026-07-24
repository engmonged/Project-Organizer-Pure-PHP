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
	<a  name="services"></a>
    
<div class="content-section-a">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-sm-12">
                
                    <div class="clearfix"></div>
                  <h2 class="section-heading">Abstract</h2>
				  
                    <p class="lead" align="justify">
Graduation year is of critical importance as students have to achieve last milestone, completing a senior project, to finish their degree. In FCITR, Some students face difficulty in choosing the project while some face difficulty in finding the right way that can lead to successful implementation of project. Previous years completed projects can help to some extent to resolve above mentioned problems. This web-based system provides the archive of previous years completed project reports. It can give some ideas to students for finding suitable project. Guidance to students will also be provided by giving access to various guidelines and templates and tracking of the project. Communication between supervisor and students will also be facilitated in this system.	To develop web based senior project students guidance and archiving system for FCITR, this project uses Rational Unified Process (RUP)	which involves four main phases, namely the Inception, Elaboration, the Construction and the Transition. With this method, the project is expected to be developed in a short period of time. In the early period, this project had successfully gathered the requirements of the project through the online questionnaires for the students and the interview for the students in our university.	The outcomes from the requirements gathering and the analysis of the literature review	, become the basis for the user design phase of this project.	Consequently, the UML use case diagram, sequence diagrams, activity diagrams, the system architecture and the database design have been completed.	In the coming semester, this project will continue on the construction and the Transition phases. It is hoped that this website will be beneficial to students and supervisors in the future. Keywords: Web Based, Guidance, Graduation Projects, Archiving, RUP, UML.

Home  Terms of Use  Privacy Policy  Help Center  Mobile App  Advertising Contact Us © 2016 , Group.
Follow</p>
                </div>
               
            </div>

        </div>
        <!-- /.container -->

    </div>
    <!-- /.content-section-a -->

    <div class="content-section-b">

        <div class="container">

            <div class="row">  
			<div class="overlay" onClick="style.pointerEvents='none'"></div>
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3678.4040352349725!2d38.96381828503654!3d22.78748808507267!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x15c0be71ff7faccd%3A0x37c728e19e148a02!2z2YPZhNmK2Kkg2KfZhNit2KfYs9io2KfYqiDZiNiq2YLZhtmK2Kkg2KfZhNmF2LnZhNmI2YXYp9iqINio2LHYp9io2Lo!5e0!3m2!1sar!2ssa!4v1492611755595" width="100%" height="450" frameborder="0" style="border:0" allowfullscreen></iframe>
			
            </div>
<style>
.overlay {
   background:transparent; 
   position:relative; 
   width:640px;
   height:480px; /* your iframe height */
   top:480px;  /* your iframe height */
   margin-top:-480px;  /* your iframe height */
}</style>
        </div>
        <!-- /.container -->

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
