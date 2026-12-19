<?php
require_once "config.php";
require_once "session-checker.php";
require_role('ADMINISTRATOR', 'USER');

// a USER may only touch tickets they created (stops editing other people's tickets by changing the number)
if($_SESSION['accountType'] === 'USER' && ($_GET['ticketNumber'] ?? null) !== null)
{
	$own = mysqli_prepare($link, "SELECT 1 FROM tbltickets WHERE ticketNumber = ? AND createdBy = ?");
	$tn = trim($_GET['ticketNumber'] ?? null);
	mysqli_stmt_bind_param($own, "ss", $tn, $_SESSION['username']);
	mysqli_stmt_execute($own);
	if(mysqli_num_rows(mysqli_stmt_get_result($own)) === 0)
	{
		http_response_code(403);
		exit('You can only change your own tickets.');
	}
}
if(isset($_POST['btnsubmit']))
{ //update
    $sql = "UPDATE tbltickets SET problem = ?, details = ? WHERE ticketNumber = ?";
    if($stmt = mysqli_prepare($link, $sql))
    {
        mysqli_stmt_bind_param($stmt, "sss", $_POST['cmbproblem'], $_POST['txtdetails'], $_GET['ticketNumber']);
        if(mysqli_stmt_execute($stmt))
        {
            $sql = "INSERT INTO tbllogs (dateLog, timeLog, ID, performedBy, action, module) VALUES (?, ?, ?, ?, ?, ?)";
                if($stmt = mysqli_prepare($link, $sql))
                {
                    $date = date("d/m/Y");
                    $time = date("h:i:sa");
                    $module = "Tickets";
                    $action = "Update";
                    mysqli_stmt_bind_param($stmt, "ssssss", $date, $time, $_GET['ticketNumber'], $_SESSION['username'], $action, $module);
                    if(mysqli_stmt_execute($stmt))
                    {
                        echo "<script>alert('Ticket was successfully updated.')</script>";
                        echo "<script>window.location.href = 'ticket-management.php';</script>"; exit();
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
    if(isset($_GET['ticketNumber']) && !empty(trim($_GET['ticketNumber']))){
        $sql = "SELECT * FROM tbltickets WHERE ticketNumber = ? ";
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "s", $_GET['ticketNumber']);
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
<title>Update Ticket Form - IT Ticketing System</title>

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
    color:white;
    font-size:200%;
    text-align: center;
}

</style>
<body>
<div class="wrapper">
    <h2>UPDATE TICKET FORM</h2>
    <p>Change the value on the form and submit to update the ticket</p><br>
    <form action="<?php echo htmlspecialchars(basename($_SERVER['REQUEST_URI'])); ?>" method="POST" class="form"><?php echo csrf_field(); ?>
        <div class="input_field">
        <label>Ticket Number: </label> <?php echo e($accounts['ticketNumber']); ?> <br><br>
        </div> 
        <div class="input_field">
        Problem: </label><select name = "cmbproblem" id = "cmbproblem" required>
            <option value = "<?php echo e($accounts['problem']); ?>"><?php echo e($accounts['problem']); ?></option>
            <option value = "Hardware">Hardware</option>
            <option value = "Software">Software</option>
            <option value = "Connection">Connection</option>
        </select><br><br>
        </div>
        <div class="input_field">
        <label>Details of the problem: </label><textarea name="txtdetails" rows="2" cols="20"> <?php echo e($accounts['details']); ?> </textarea> <br><br>
        </div>
            <input type = "submit" name = "btnsubmit" value = "Update" class="submit">
            <input type="button" onclick="window.location.replace('ticket-management.php')" value="Cancel" class="submit">
    </form>
</div>
</body>
</html>
