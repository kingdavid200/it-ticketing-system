<?php
require_once "config.php";
require_once "session-checker.php";
require_role('ADMINISTRATOR');
if(isset($_POST['btnsubmit']))
{ //update
	// leave the password unchanged when the field is blank; otherwise store a new hash
	if(trim($_POST['txtpassword']) === '')
	{
		$sql = "UPDATE tblaccounts SET accountType = ?, accountStatus = ? WHERE userName = ?";
		$stmt = mysqli_prepare($link, $sql);
		if($stmt) mysqli_stmt_bind_param($stmt, "sss", $_POST['cmbusertype'], $_POST['rbstatus'], $_GET['userName']);
	}
	else
	{
		$sql = "UPDATE tblaccounts SET passWord = ?, accountType = ?, accountStatus = ? WHERE userName = ?";
		$stmt = mysqli_prepare($link, $sql);
		$hash = password_hash($_POST['txtpassword'], PASSWORD_DEFAULT);
		if($stmt) mysqli_stmt_bind_param($stmt, "ssss", $hash, $_POST['cmbusertype'], $_POST['rbstatus'], $_GET['userName']);
	}
	if($stmt)
	{
		if(mysqli_stmt_execute($stmt))
		{
			$sql = "INSERT INTO tbllogs (dateLog, timeLog, ID, performedBy, action, module) VALUES (?, ?, ?, ?, ?, ?)";
				if($stmt = mysqli_prepare($link, $sql))
				{
					$date = date("d/m/Y");
					$time = date("h:i:sa");
					$module = "Accounts";
					$action = "Update";
					mysqli_stmt_bind_param($stmt, "ssssss", $date, $time, $_GET['userName'], $_SESSION['username'], $action, $module);
					if(mysqli_stmt_execute($stmt)){
						echo "<script>alert('Account ". e($_GET['userName']) ." was successfully updated.')</script>";
       				 echo "<script>window.location.href = 'account-management.php';</script>"; exit();
				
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
else{ //loading current value of account
	if(isset($_GET['userName']) && !empty(trim($_GET['userName']))){
		$sql = "SELECT * FROM tblaccounts WHERE userName = ?";
		if($stmt = mysqli_prepare($link, $sql)){
			mysqli_stmt_bind_param($stmt, "s", $_GET['userName']);
			if(mysqli_stmt_execute($stmt)){
				$result = mysqli_stmt_get_result($stmt);
				$account = mysqli_fetch_array($result, MYSQLI_ASSOC);
			}
			else{
				echo "Error on select statement";
			}
		}
	}
}
?>
<html>
<title>Update Account Form - IT Ticketing System</title>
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

input, a {
  background-color: grey;
  color: white;
  padding: 10px 20px;
  border: 20 ;
  border-radius: 10px;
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
	<p>Change the value on the form and submit to update the account</p>
	<form action="<?php echo htmlspecialchars(basename($_SERVER['REQUEST_URI'])); ?>" method="POST"><?php echo csrf_field(); ?>
		Username: <?php echo e($_GET['userName']); ?> <br><br><br>
		New password: <input type = "password" name = "txtpassword" placeholder = "Leave blank to keep current" autocomplete = "new-password"> <br><br><br>
		Current Usertype: <?php echo e($account['accountType']); ?> <br><br><br>
		Change to: <select name = "cmbusertype" id = "cmbusertype" required>
			<option value = "">--Select User type--</option>
			<option value = "ADMINISTRATOR">Administrator</option>
			<option value = "TECHNICAL">Technical</option>
			<option value = "USER">User</option>
		</select><br><br><br>
		<?php 

			$status = $account['accountStatus'];
			if($status == 'ACTIVE')
			{
				?> <input type = "radio" name = "rbstatus" value = "ACTIVE" checked>ACTIVE<br>
				<input type = "radio" name = "rbstatus" value = "INACTIVE">INACTIVE<br> <?php
			}
			else
			{
				?> <input type = "radio" name = "rbstatus" value = "ACTIVE">ACTIVE<br>
				<input type = "radio" name = "rbstatus" value = "INACTIVE" checked>INACTIVE<br> <?php
			}
		?>

		<input type = "submit" name = "btnsubmit" value = "Update">
		<a href = "account-management.php">Cancel</a>
	</form>
</body>
</html>
