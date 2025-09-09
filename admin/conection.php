<?php
	$servername="localhost";
	$username="root";
	$password="";
	$dbname="homedecorshop";
	$conn=mysqli_connect($servername,$username,$password,$dbname);
	
	if($conn)
	{
		//echo "connection ok";
	}
	else
	{
		die("not connected with database".mysqli_connect_error());
	}
?>