<?php
require_once "config.php";
require_once "session-checker.php";
require_role('ADMINISTRATOR', 'TECHNICAL');
?>
<html>
<title>Equipment management page</title>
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
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: .2rem; 
  	min-width: 5px; 
  	border-spacing: 10px;
 }
 a:link, a:visited {
  background-color: grey;
  color: white;
  padding: 10px;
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
  border: 1px solid black;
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
		
	}
	?>
	<form action = "<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method = "POST"><?php echo csrf_field(); ?>
		<p style="text-align:left;"><a href = "add-equipment.php">Add new equipment</a>
		<a href = "index.php">Content List</a>
		<a href = "logout.php">Logout</a>

		<p style="text-align:right;"> <input type = "text" name = "txtsearch">
		<input type = "submit" name = "btnsearch" value = "Search">
	</form>
</body>
</center>
</html>
<?php
	function buildTable($result){
	if(mysqli_num_rows($result) > 0){
		echo "<table class='container'>";
		echo "<tr>";
		echo "<th>Asset Number</th> <th>Serial Number</th> <th>Type</th><th>Manufacturer</th> <th>Year Model</th> <th>Description</th><th>Department</th> <th>Status</th> <th>Created By</th><th>Date Created</th>";
		echo "</tr>";
		while($row = mysqli_fetch_array($result)){
			echo "<tr>";
			echo"<td>" . e($row['AssetNumber']) . "</td>";
				echo"<td>" . e($row['SerialNumber']) . "</td>";
				echo"<td>" . e($row['Type']) . "</td>";
				echo"<td>" . e($row['Manufacturer']) . "</td>";
				echo"<td>" . e($row['YearModel']) . "</td>";
				echo"<td>" . e($row['Description']) . "</td>";
				echo"<td>" . e($row['Department']) . "</td>";
				echo"<td>" . e($row['Status']) . "</td>";
				echo"<td>" . e($row['CreatedBy']) . "</td>";
				echo"<td>" . e($row['DateCreated']) . "</td>";
			echo "<td> 
					<a class='btn btn-dark' href='update-equipment.php?AssetNumber=" . e($row['AssetNumber']) . "'>Update</a> 
				 </td>";
			echo "<td> 
					<form method='post' action='delete-equipment.php'>" . csrf_field() . "
						<input type='hidden' name='txtassetnumber' value='". e($row['AssetNumber']) ."'>
						<button type='submit' name='btndelete' value='Delete' onclick=\"return confirm('Are you sure you want to delete equipment? ". e($row['AssetNumber']) ."?')\" class='btn btn-danger'>DELETE</button>
					</form>
				 </td>";
			echo "</tr>";
		}
		echo "</table>";
	}
	else{
		echo "No records found";
	}
}

	//display table
	
//search
if(isset($_POST['btnsearch']))
{
	$sql = "SELECT * FROM tblequipments WHERE type LIKE ? OR assetNumber LIKE ? ORDER BY serialNumber";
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
	$sql = "SELECT * FROM tblequipments ORDER BY assetNumber";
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
		echo "Error on equipments load";
	}
		
	
}

?>
