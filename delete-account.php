<?php
require_once "config.php";
require_once "session-checker.php";
require_role('ADMINISTRATOR');
if(isset($_POST['btndelete'])){
	$sql = "DELETE FROM tblaccounts WHERE userName = ?";
	if($stmt = mysqli_prepare($link, $sql))
	{
		$key = trim($_POST['txtusername']);
		mysqli_stmt_bind_param($stmt, "s", $key);
		if(mysqli_stmt_execute($stmt))
		{
			$sql = "INSERT INTO tbllogs (dateLog, timeLog, ID, performedBy, action, module) VALUES (?, ?, ?, ?, ?, ?)";
				if($stmt = mysqli_prepare($link, $sql))
				{
					$date = date("d/m/Y");
					$time = date("h:i:sa");
					$action = "Delete";
					$module = "accounts";
					mysqli_stmt_bind_param($stmt, "ssssss", $date, $time, $_POST['txtusername'], $_SESSION['username'], $action, $module);
					if(mysqli_stmt_execute($stmt))
					{
						echo "<script>alert('Account ". e($_POST['txtusername']) ." was successfully deleted.')</script>";
       				 echo "<script>window.location.href = 'account-management.php';</script>"; exit();
					}
					else
					{
						echo "Error on insert logs";
					}
				}
		}
		else
		{
			echo "Error on delete statement";
		}
	}
}
?>
