<!DOCTYPE HTML>
<html>
 <head>
  <title>ADD WEBSITE TO THE PIRTAE WORLD</title>
  <meta charset="UTF-8">
  <meta name="viewport" content="decice-width,initial scale=1.0">
  <link rel="stylesheet" href="css/style3.css">
 </head>
 <body>
 <h1 id="addwebsite"><p align="center">Add a Website</p></h1>
 <form action="" method="POST" enctype="multipart/form-data">
  <table border="0" width="60%" align="center" cellspacing="10">
   <tr>
    <td> Website Title</td>
	<td><input type="text" name="websitetitle"></td>
   </tr>
   <tr>
    <td> Website Link</td>
	<td><input type="text" name="websitelink"></td>
   </tr>
   <tr>
    <td> Website Keywords</td>
	<td><input type="text" name="websitekeywords"></td>
   </tr>
   <tr>
    <td> Website Description</td>
	<td><textarea name="websitedescription" id="desc"></textarea></td>
   </tr>
   <tr>
    <td> Website Images</td>
	<td><input type="file" name="websiteImages"></td>
   </tr>
   <tr>
	<td colspan="2" align="center"><input type="submit" id="addbtn" name="addwebsite" value="Submit">
	    &nbsp &nbsp
	 <input type="reset" name="reset" id="cancelbtn">
	</td>
   </tr>
  </table>
 </form>
     <br><br><br><center><p class="copyright">© ThePirateWorld 2021. All Rights Reserved.</p></center>
</body>
</html>
<?php
include("connection.php");
if($_POST['addwebsite'])
{
	$website_title = $_POST['websitetitle'];
	$website_link = $_POST['websitelink'];
	$website_keywords = $_POST['websitekeywords'];
	$website_description = $_POST['websitedescription'];
	$filename = $_FILES["websiteImages"]["name"];
	$tempname = $_FILES["websiteImages"]["tmp_name"];
	
	$folder = "website_images/".$filename;
	move_uploaded_file($tempname, $folder);
	
	
	
	if($website_title!="" && $website_link!="" && $website_keywords!="" && $website_description!="" && $filename!="")
	{
		$query = "INSERT INTO add_website values ('$website_title','$website_link','$website_keywords','$website_description','$folder')";
		$data = mysqli_query($conn, $query);
		
		if($data)
		{
			echo "<script>alert('Website Inserted')</script>";
		}
		else
		{
			echo "<script>alert('Website Fail')</script>";
		}
	}
	
}
?>