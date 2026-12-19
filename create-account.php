<?php
require_once "config.php";
require_once "session-checker.php";
require_role('ADMINISTRATOR');
if (isset($_POST['btnsubmit']))
{
	//check if the username is existing
	$sql = "SELECT * FROM tblaccounts WHERE userName = ?";
	if($stmt = mysqli_prepare($link, $sql))
	{
		mysqli_stmt_bind_param($stmt, "s", $_POST['txtusername']);
		if(mysqli_execute($stmt))
		{
			$result = mysqli_stmt_get_result($stmt);
			if(mysqli_num_rows($result) == 0)
			{
				$sql = "INSERT INTO tblaccounts (username, password, accountType, accountStatus, createdBy, dateCreated, timeCreated) VALUES (?, ?, ?, ?, ?, ?, ?)";
				if($stmt = mysqli_prepare($link, $sql))
				{
					$status = "ACTIVE";
					$date = date("d/m/Y");
					$time = date("h:i:sa"); //$time = date("H:i:s");
					$hash = password_hash($_POST['txtpassword'], PASSWORD_DEFAULT);
					mysqli_stmt_bind_param($stmt, "sssssss", $_POST['txtusername'], $hash, 
						$_POST['cmbaccountType'], $status, $_SESSION['username'], $date, $time);
					if(mysqli_stmt_execute($stmt))
					{
						echo "User account added!";
						header("location: account-management.php");
						exit();
					}
					else
					{
						echo "Error on insert statement";
					}
				}
			}
			else
			{
				echo "Username already in use!";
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
<title>Add new account</title>
<body>
	<center><p><b>Fill Up This Form And Submit In Order To Add A New User</b></p></center><br><br>
	<form action = "<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method = "POST"><?php echo csrf_field(); ?>
		Username: <input type = "text" name = "txtusername" required> <br>
		Password: <input type = "password" name = "txtpassword" required> <br>
		Account type: <select name = "cmbaccountType" id = "cmbaccountType" required>
			<option value = "">--Select Account Type--</option>
			<option value = "ADMINISTRATOR">Administrator</option>
			<option value = "TECHNICAL">Technical</option>
			<option value = "USER">User</option>
		</select><br><br><br>
		<input type = "submit" name = "btnsubmit" value = "Submit">
		<a href = "account-management.php">Cancel</a>
	</form>
</body>
</html>
