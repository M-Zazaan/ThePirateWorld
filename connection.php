<?php

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "pak_search";

//to create connection
$conn = mysqli_connect($servername,$username,$password,$dbname);

if($conn)
{
	//echo "connection Success";
}
else
{
	//die("Connection Failed".mysql_connect_error());
}
?>