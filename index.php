<!DOCTYPE html>
<?php 
// Include the database connection file
include ('dbconnect.php'); ?>
<html>
<head>
<title>Spy Agency Database</title>
</head>
	
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lato&display=swap" rel="stylesheet">


<body>

<p> 

Select Desired Operation(s): 

</p>

<ul>

<li><a href="drop.php"> Drop Tables </a> </li>
<li><a href="create.php"> Create Tables </a> </li>
<li><a href="populate.php"> Populate Tables </a> </li>
<li><a href="queries.php"> Query Tables </a> </li>
<li><a href="read.php"> Read and Insert</a> </li>
<li><a href="update.php"> Update Record</a> </li>
<li><a href="delete.php"> Delete Record</a> </li>
<li><a href="search.php"> Search Database</a> </li>


</ul>

</body>
</html>


