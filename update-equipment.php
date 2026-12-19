<?php
require_once "config.php";
require_once "session-checker.php";
require_role('ADMINISTRATOR', 'TECHNICAL');
if(isset($_POST['btnsubmit']))
{ //update
	$sql = "UPDATE tblequipments SET SerialNumber = ?, Type = ?, Manufacturer = ?, YearModel = ?, Description = ?, Department = ?, Status = ? WHERE AssetNumber = ?";
	if($stmt = mysqli_prepare($link, $sql))
	{
		mysqli_stmt_bind_param($stmt, "ssssssss", $_POST['txtserialnumber'], $_POST['cmbequipmentType'], $_POST['txtmanufacturer'], $_POST['txtyear'], $_POST['txtdescription'], $_POST['cmbdepartment'],  $_POST['rbstatus'], $_GET['AssetNumber']);
		if(mysqli_stmt_execute($stmt))
		{
			$sql = "INSERT INTO tbllogs (dateLog, timeLog, ID, performedBy, action, module) VALUES (?, ?, ?, ?, ?, ?)";
				if($stmt = mysqli_prepare($link, $sql))
				{
					$date = date("d/m/Y");
					$time = date("h:i:sa");
					$module = "Equipments";
					$action = "Update";
					mysqli_stmt_bind_param($stmt, "ssssss", $date, $time, $_GET['AssetNumber'], $_SESSION['username'], $action, $module);
					if(mysqli_stmt_execute($stmt))
					{
						echo "<script>alert('Equipment was successfully updated.')</script>";
       				 	echo "<script>window.location.href = 'equipment-management.php';</script>"; exit();
					}
					else
					{
						echo "Error on insert logs";
					}
				}
		}
		else{
			echo "Error on update statement";
		}
	}
}	
else{ 
	if(isset($_GET['AssetNumber']) && !empty(trim($_GET['AssetNumber']))){
		$sql = "SELECT * FROM tblequipments WHERE AssetNumber = ?";
		if($stmt = mysqli_prepare($link, $sql)){
			mysqli_stmt_bind_param($stmt, "s", $_GET['AssetNumber']);
			if(mysqli_stmt_execute($stmt)){
				$result = mysqli_stmt_get_result($stmt);
				$accounts= mysqli_fetch_array($result, MYSQLI_ASSOC);
			}
			else{
				echo "Error on select statement";
			}
		}
	}
}
?>
<html>
<title>Update Equipments Form - IT Ticketing System</title>

<style>
	body
	{
		background-color: #e9ecef;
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

input {
  background-color: grey;
  color: white;
  padding: 10px 20px;
  border: 20 ;
  border-radius: 3px;
  cursor: pointer;
}
p
{
	color:white;
	font-size:200%;
	text-align: center;
}

</style>
<body>
	<p>Change the value on the form and submit to update the equipment</p>
	<form action="<?php echo htmlspecialchars(basename($_SERVER['REQUEST_URI'])); ?>" method="POST"><?php echo csrf_field(); ?>

		Asset Number: <?php echo e($accounts['AssetNumber']); ?> <br>
		Serial Number: <input type = "text" name = "txtserialnumber" value="<?php echo e($accounts['SerialNumber']); ?>" required> <br><br> 

			Equiptment Type: <select name = "cmbequipmentType" id = "cmbequipmentType" required>
			<option value = "">--Select Equipment Type--</option>
			<option value="Monitor"<?php if ($accounts['Type'] == 'Monitor') { echo ' selected'; } ?>>Monitor</option>
	    	<option value="CPU"<?php if ($accounts['Type'] == 'CPU') { echo ' selected'; } ?>>CPU</option>
    		<option value="Keyboard"<?php if ($accounts['Type'] == 'Keyboard') { echo ' selected'; } ?>>Keyboard</option>
    		<option value="Mouse"<?php if ($accounts['Type'] == 'Mouse') { echo ' selected'; } ?>>Mouse</option>
   			<option value="AVR"<?php if ($accounts['Type'] == 'AVR') { echo ' selected'; } ?>>AVR</option>
   			<option value="MAC"<?php if ($accounts['Type'] == 'MAC') { echo ' selected'; } ?>>MAC</option>
   			<option value="Printer"<?php if ($accounts['Type'] == 'Printer') { echo ' selected'; } ?>>Printer</option>
    		<option value="Projector"<?php if ($accounts['Type'] == 'Projector') { echo ' selected'; } ?>>Projector</option>
</select><br><br> 

		Manufacturer: <input type = "text" name = "txtmanufacturer" required value="<?php echo e($accounts['Manufacturer']); ?>"> <br><br> 

		Year Model:  <input type = "number" name = "txtyear" min="1990" max="9999" required value="<?php echo e($accounts['YearModel']); ?>"> <br><br> 

		Description: <textarea name="txtdescription" rows="2" cols="20"><?php echo e($accounts['Description']); ?></textarea> <br><br> 

		Department: <select name = "cmbdepartment" id = "cmbdepartment" required><br><br>
   		   	 	<option value = "">--Select Branch--</option>
   				<option value = "CAS"<?php if ($accounts['Department'] == 'CAS') echo ' selected'; ?>>College of Arts and Sciences</option>
  				<option value = "CJE"<?php if ($accounts['Department'] == 'CJE') echo ' selected'; ?>>College of Criminal Justice Education</option>
    			<option value = "CA"<?php if ($accounts['Department'] == 'CA') echo ' selected'; ?>>College of Accountancy</option>
    			<option value = "SCS"<?php if ($accounts['Department'] == 'SCS') echo ' selected'; ?>>School of Computer Science</option>
    			<option value = "SBA"<?php if ($accounts['Department'] == 'SBA') echo ' selected'; ?>>School of Business and Administration</option>
    			<option value = "SE"<?php if ($accounts['Department'] == 'SE') echo ' selected'; ?>>School of Education</option>
    			<option value = "SHTM"<?php if ($accounts['Department'] == 'SHTM') echo ' selected'; ?>>School of Hospitality and Tourism Management</option>
    			<option value = "CASHIER"<?php if ($accounts['Department'] == 'CASHIER') echo ' selected'; ?>>Cashier</option>
    			<option value = "REGISTRAR"<?php if ($accounts['Department'] == 'REGISTRAR') echo ' selected'; ?>>Registrar</option>
    			<option value = "OSA"<?php if ($accounts['Department'] == 'OSA') echo ' selected'; ?>>Office of Students Affair</option>
    			<option value = "GUIDANCE"<?php if ($accounts['Department'] == 'GUIDANCE') echo ' selected'; ?>>Guidance</option>
</select><br><br> 	
		<?php 
			$status = $accounts['Status'];
			if($status == 'WORKING')
			{
				?> 
				<input type = "radio" name = "rbstatus" value = "WORKING" checked>WORKING<br>
				<input type = "radio" name = "rbstatus" value = "ON REPAIR">ON REPAIR<br> 
				<input type = "radio" name = "rbstatus" value = "RETIRED">RETIRED<br> 
				<?php

			}
			else if($status == 'ON REPAIR')
			{
				?> 
				<input type = "radio" name = "rbstatus" value = "WORKING">WORKING<br>
				<input type = "radio" name = "rbstatus" value = "ON REPAIR" checked>ON REPAIR<br>
				<input type = "radio" name = "rbstatus" value = "RETIRED" >RETIRED<br>
				<?php
			}
			else
			{
				?> 
				<input type = "radio" name = "rbstatus" value = "WORKING">WORKING<br>
				<input type = "radio" name = "rbstatus" value = "ON REPAIR">ON REPAIR<br>
				<input type = "radio" name = "rbstatus" value = "RETIRED" checked>RETIRED<br>
				<?php
			}
		?>
		<input type = "submit" name = "btnsubmit" value = "Update">
		<input class="button" type="button" onclick="window.location.replace('equipment-management.php')" value="Cancel" />
		
	</form>
</body>
</html>
