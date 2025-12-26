<?php
include_once('include/config.php');
if(isset($_POST['submit']))
{
$fname=$_POST['full_name'];
$address=$_POST['address'];
$city=$_POST['city'];
$gender=$_POST['gender'];
$email=$_POST['email'];
$password=$_POST['password'];
	if( strlen($password) < 6)
		{
			header("location: registration.php?error=1");

			
		}
		else{
			$query=mysqli_query($con,"insert into users(fullname,address,city,gender,email,password) values('$fname','$address','$city','$gender','$email','$password')");
			if($query)
			{
					setcookie("login", "true");
				header("location:index.php");
			}
		}

}
?>
