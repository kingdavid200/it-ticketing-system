<?php
require_once "config.php";
require_once "session-checker.php";
require_role('ADMINISTRATOR', 'TECHNICAL');
if (isset($_POST['btnsubmit']))
{
	//check if the username is existing
	$sql = "SELECT * FROM tblequipments WHERE AssetNumber = ?";
	if($stmt = mysqli_prepare($link, $sql))
	{
		mysqli_stmt_bind_param($stmt, "s", $_POST['txtassetNumber']);
		if(mysqli_execute($stmt))
		{
			$result = mysqli_stmt_get_result($stmt);
			if(mysqli_num_rows($result) == 0)
			{
				$sql = "INSERT INTO tblequipments (AssetNumber, SerialNumber, Type, Manufacturer, YearModel, Description, Department, Status, CreatedBy, DateCreated) VALUES (?,?,?,?,?,?,?,?,?,?)";
				if($stmt = mysqli_prepare($link, $sql))
				{
					$status = "WORKING";
					$date = date("d/m/Y");
					mysqli_stmt_bind_param($stmt, "ssssssssss",$_POST['txtassetNumber'], $_POST['txtserial'], $_POST['cmbaccountType'], $_POST['txtmanufacturer'], $_POST['txtyear'], $_POST['txtdescription'],  $_POST['cmbDepartment'], $status, $_SESSION['username'], $date);
					if(mysqli_stmt_execute($stmt))
					{
						echo "<script>alert('Equipment ". e($_POST['txtassetNumber']) ." was successfully created.')</script>";
       				 echo "<script>window.location.href = 'equipment-management.php';</script>"; exit();
					}
				}
				else
				{
					echo "Error on insert statement";
				}
			}
			else
			{
				echo "Asset already in exist!";
			}
		}
		else
		{
			echo "Error on select statement";
		}
	}
}
?>
<style>
	.my-class {
  background-color: #f8d7da;
  color: #721c24;
  padding: 10px;
  border: 1px solid #f5c6cb;
  border-radius: 5px;
}
	body
	{
		background-color: #e9ecef;
		background-attachment: fixed;
	}
	form 
	{
 		background-color: #ffffff;
  		width: 350px;
  		padding: 20px;
  		border-radius: 5px;
  		box-shadow: 0 0 10px rgba(0,0,0,0.2);
  		margin: 0 auto;
	}

input, a {
  background-color: grey;
  color: black;
  padding: 10px 20px;
  border: 20 ;
  border-radius: 3px;
  cursor: pointer;
}
p
{
	color:black;
	font-size:200%;
	text-align: center;
}

</style>
<html>
<title>Add New Equipment</title>
<body>
	<center><p><b>Fill Up This Form And Submit In Order To Add A New equipment</b></p></center><br><br>
	<form action = "<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method = "POST"><?php echo csrf_field(); ?>
		Asset Number: <input type = "number" name = "txtassetNumber" required> <br>

		Serial Number: <input type = "number" name = "txtserial" required> <br>

		Type of Equipment: <select name = "cmbaccountType" id = "cmbaccountType" required>
						<option value = "">--Select Type of Equipment--</option>
						<option value = "Monitor">Monitor</option>
						<option value = "CPU">CPU</option>
						<option value = "Keyboard">Keyboard</option>
						<option value = "Mouse">Mouse</option>
						<option value = "AVR">AVR</option>
						<option value = "MAC">MAC</option>
						<option value = "Printer">Printer</option>
						<option value = "Projector">Projector</option>
					  </select><br>

		Manufacturer: <input type = "text" name = "txtmanufacturer" required> <br>

		Year Model: <input type = "number" name = "txtyear" min="1999" max="9999" required> <br><br>

		Description: <textarea name="txtdescription" rows="2" cols="30"> </textarea> <br><br>

		Departments: <select name = "cmbDepartment" id = "cmbDepartment" required>
						<option value = "">--Select Branch--</option>
			<option value = "CAS">College of Arts and Sciences</option>
			<option value = "CJE">College of Criminal Justice Education</option>
			<option value = "CA">College of Accountancy</option>
			<option value = "SCS">School of Computer Science</option>
			<option value = "SBA">School of Business and Administration</option>
			<option value = "SE">School of Education</option>
			<option value = "SHTM">School of Hospitality and Tourism Management</option>
			<option value = "CASHIER">Cashier</option>
			<option value = "REGISTRAR">Registrar</option>
			<option value = "OSA">Office of Students Affair</option>
			<option value = "GUIDANCE">Guidance</option>
					</select><br>
		<input type = "submit"name = "btnsubmit" value = "Submit">

		<a href = "equipment-management.php">Cancel</a>
	</form>
</body>
</html>
