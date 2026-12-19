<?php
require_once "config.php";
require_once "session-checker.php";
require_role('ADMINISTRATOR', 'USER');

// a USER may only touch tickets they created (stops editing other people's tickets by changing the number)
if($_SESSION['accountType'] === 'USER' && ($_POST['txtticketnumber'] ?? null) !== null)
{
	$own = mysqli_prepare($link, "SELECT 1 FROM tbltickets WHERE ticketNumber = ? AND createdBy = ?");
	$tn = trim($_POST['txtticketnumber'] ?? null);
	mysqli_stmt_bind_param($own, "ss", $tn, $_SESSION['username']);
	mysqli_stmt_execute($own);
	if(mysqli_num_rows(mysqli_stmt_get_result($own)) === 0)
	{
		http_response_code(403);
		exit('You can only change your own tickets.');
	}
}
if(isset($_POST['btndelete'])) {
	$ticketNumber = trim($_POST['txtticketnumber']);
	$sql = "DELETE FROM tbltickets WHERE ticketNumber = ?";
	
	if($stmt = mysqli_prepare($link, $sql)) {
		mysqli_stmt_bind_param($stmt, "s", $ticketNumber);
		
		if(mysqli_stmt_execute($stmt)) {
			$sql = "INSERT INTO tbllogs (dateLog, timeLog, ID, performedBy, action, module) VALUES (?, ?, ?, ?, ?, ?)";
			
			if($stmt = mysqli_prepare($link, $sql)) {
				$date = date("d/m/Y");
				$time = date("h:i:sa");
				$action = "Delete";
				$module = "Ticket";
				
				mysqli_stmt_bind_param($stmt, "ssssss", $date, $time, $ticketNumber, $_SESSION['username'], $action, $module);
				
				if(mysqli_stmt_execute($stmt)) {
					echo "<script>alert('Ticket ". e($ticketNumber) ." was successfully deleted.')</script>";
					echo "<script>window.location.href = 'ticket-management.php';</script>"; exit();
				} else {
					echo "Error on insert logs";
				}
			}
		} else {
			echo "Error on delete statement";
		}
	}
}
