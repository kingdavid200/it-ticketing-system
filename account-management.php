<?php
require_once "config.php";
require_once "session-checker.php";
require_role('ADMINISTRATOR');
?>
<html>
<title>Account management page</title>
<link rel ="stylesheet"href="style.css">
<style>
	body
	{

		background-color: #e9ecef;
		background-size: cover;
			background-attachment: fixed;
		
	}
table
 {
 	padding-bottom: 10px;
    border-top: none;
    border-bottom: none !important;
    color: black;
    font-size: 15px;
    text-transform: uppercase;
    letter-spacing: .2rem; 
  	min-width: 5px; 
 }
 
 a:link, a:visited {
  background-color: grey;
  color: white;
  padding: 14px 25px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  border-radius: 10px;
}
th {
  background-color: black;
  font-weight: bold;
  color:white;
  text-align: left;
  padding: 8px;
  border: 1px solid grey;
}

td {
  text-align: left;
  padding: 8px;
  border: 1px solid #ddd;
}
a:hover, a:active {
  background-color: black;
}
h1, h4
{
	color:black;
}
button{
	display: inline-block;
  padding: 10px;
  background-color: grey;
  text-align: center;
  color: white;
  text-decoration: none;
  border-radius: 10px; 
}
button:hover{
	background-color: black;
}
</style>
<center>
<body>
	<?php
	//check if there is a session created
	if(isset($_SESSION['username']))
	{
		echo "<h1>Welcome " . e($_SESSION['username']) . "</h1>";
		echo "<h4>Signed In As " . e($_SESSION['accountType']) . "</h4>";
	}
	?>
	<form action = "<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method = "POST"><?php echo csrf_field(); ?>
		<p style="text-align:left;"><a href = "create-account.php">Creat a new account</a>
		<a href = "index.php">Content List</a>
		<a href = "logout.php">Logout</a>

		<p style="text-align:right;">Search: <input type = "text" name = "txtsearch">
		<input type = "submit" name = "btnsearch" value = "Search">
	</form>
</body>
</center>
</html>
<?php
	function buildTable($result)
	{
		if(mysqli_num_rows($result) > 0)
		{
			//create the table
			
			echo"<table>";
			
			//table header
			echo"<tr>";
			echo"<th>username</th><th>Usertype</th><th>Status</th><th>Created By</th><th>Date Created</th><th>Time Created</th><th>Action</th>";
			echo"</tr>";
			echo"<br>";
			//display data out of the table
			while($row = mysqli_fetch_array($result))
			{
				echo"<tr>";
				echo"<td>" . e($row['userName']) . "</td>";
				echo"<td>" . e($row['accountType']) . "</td>";
				echo"<td>" . e($row['accountStatus']) . "</td>";
				echo"<td>" . e($row['createdBy']) . "</td>";
				echo"<td>" . e($row['dateCreated']) . "</td>";
				echo"<td>" . e($row['timeCreated']) . "</td>";
				echo "<td> 
					<a class='btn btn-dark' href='update-account.php?userName=" . e($row['userName']) . "'>Update</a> 
				 </td>";
			echo "<td> 
					<form method='post' action='delete-account.php'>" . csrf_field() . "
						<input type='hidden' name='txtusername' value='". e($row['userName']) ."'>
						<button type='submit' name='btndelete' value='Delete' onclick=\"return confirm('Are you sure you want to delete account? ". e($row['userName']) ."?')\" class='btn btn-danger'>DELETE</button>
					</form>
				 </td>";
			echo "</tr>";
		}
			

		}
		else
		{
			echo"no records found";
		}
	}
	//display table
//search
if(isset($_POST['btnsearch']))
{
	$sql = "SELECT * FROM tblaccounts WHERE username LIKE ? OR accountType LIKE ? ORDER BY userName";
	if($stmt = mysqli_prepare($link, $sql))
	{
		$searchValue = '%' . $_POST['txtsearch'] . '%';
		mysqli_stmt_bind_param($stmt, "ss", $searchValue, $searchValue);
		if(mysqli_stmt_execute($stmt))
		{
			$result = mysqli_stmt_get_result($stmt);
			buildTable($result);
		}
	}
	else
	{
		echo "Error on accounts load";
	}
		
}
else //load data to the table
{
	$sql = "SELECT * FROM tblaccounts ORDER BY userName";
	if($stmt = mysqli_prepare($link, $sql))
	{
		if(mysqli_stmt_execute($stmt))
		{
			$result = mysqli_stmt_get_result($stmt);
			buildTable($result);
		}
	}
	else
	{
		echo "Error on accounts load";
	}
		
	
}
?>
