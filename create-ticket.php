<?php
require_once "config.php";
require_once "session-checker.php";
require_role('USER');
$ticketNumber = date("YmdHis");
if(isset($_POST['btnsubmit']))
{
	$sql = "SELECT * FROM tbltickets WHERE ticketNumber = ?";
	if($stmt = mysqli_prepare($link, $sql))
	{
		mysqli_stmt_bind_param($stmt, "s", $_POST['txtticketnumber']);
		if(mysqli_execute($stmt))
		{
			$result = mysqli_stmt_get_result($stmt);
			if(mysqli_num_rows($result) == 0)
			{
				$sql = "INSERT INTO tbltickets (ticketNumber, problem, details, status, createdBy, dateCreated, timeCreated, asignedTo, dateAssigned, dateCompleted, approvedBy, dateApproved) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
				if($stmt = mysqli_prepare($link, $sql))
				{
					$dateCreated = date("d/m/y");
					$timeCreated = date("H:i:sa"); //$time = date("H:i:s")
					$status = "Pending";
					$asignedTo = "";
					$dateAssigned = "";
					$dateCompleted = "";
					$approvedBy = "";
					$dateApproved = "";
					mysqli_stmt_bind_param($stmt, "ssssssssssss", $_POST['txtticketnumber'], $_POST['cmbproblem'],$_POST['txtdetails'], $status, $_SESSION['username'], $dateCreated, $timeCreated, $asignedTo, $dateAssigned, $dateCompleted, $approvedBy, $dateApproved);
					if(mysqli_stmt_execute($stmt))
					{
						echo "<script>alert('New ticket was successfully created.')</script>";
       				 	echo "<script>window.location.href = 'ticket-management.php';</script>"; exit();
					}
				}
				else
				{
					echo "Error on insert statement";
				}
			}
			else
			{
				echo "Ticket Number already in use!";
			}
		}
		else
		{
			echo "Error on select statement";
		}
	}
	
}
?>
<html>
<title>Add New Ticket</title>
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

input, a{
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
<body>
<div class="wrapper">
	<h2>CREATE NEW TICKET FORM</h2>
	<p>Fill up this form and submit inorder to add new ticket</p><br>
	<form action = "<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method = "POST" class = "form"><?php echo csrf_field(); ?>
		<div class="input_field">
		<input type = "hidden" name = "txtticketnumber" value="<?php echo $ticketNumber; ?>">
		<label>Ticket Number: </label> <?php echo $ticketNumber; ?> <br><br><br>
		</div>
		<div class="input_field">
		<label>Problem: </label><select name = "cmbproblem" id = "cmbproblem" required>
			<option value = "">Select Problem Type</option>
			<option value = "Hardware">Hardware</option>
			<option value = "Software">Software</option>
			<option value = "Connection">Connection</option>
		</select><br><br><br>
		</div>
		<div class="input_field">
		<label>Details of the problem: </label><textarea name="txtdetails" rows="2" cols="20"> </textarea> <br><br><br>
		</div>

		<input type = "submit" name = "btnsubmit" value = "Submit"  class="submit" >
		<a href = "ticket-management.php">Cancel</a>
	</form>
</div>
</body>
</html>
