<?php error_reporting(E_ERROR);?>
<?php
if (!empty($_POST)) 
{
$selected_val = $_POST['optradio'];  // Storing Selected Value In Variable
//echo "You have selected :" .$selected_val;  // Displaying Selected Value

switch ($selected_val) {
case "Student":
   header("Location: register.php");
				die();
    break;
case "Supervisor":
   header("Location: sp-register.php");
				die();
    break;
	case "Admin":
   header("Location: sp-register.php");
				die();
    break;
	case "Database Admin":
   header("Location: sp-register.php");
				die();
    break;
}
}
else
{
	
	    echo '<script type="text/javascript">
      alert("You didnot select any value!")
        window.location.href= "index.php"
        </script>';   
}
?>