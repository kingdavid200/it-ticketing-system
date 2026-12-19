<?php
require_once "config.php";
require_once "session-checker.php";
require_role('ADMINISTRATOR');
if(isset($_POST['btnsubmit'])){ // update
    $ticketNumber = trim($_GET['ticketNumber']);
    $asignedTo = $_POST['txtasignedTo'];
    $dateAssigned = date("m/d/y");

    $sql = "UPDATE tbltickets SET asignedTo = ?, dateAssigned = ?, status = 'On going' WHERE ticketNumber = ?";
    if($stmt = mysqli_prepare($link, $sql)){
        mysqli_stmt_bind_param($stmt, "sss", $asignedTo, $dateAssigned, $ticketNumber);
        if(mysqli_stmt_execute($stmt)){
            $sql = "INSERT INTO tbllogs (dateLog, timeLog, ID, performedBy, action, module) VALUES (?, ?, ?, ?, ?, ?)";
            if($stmt = mysqli_prepare($link, $sql)){
                $date = date("m/d/y");
                $time = date("h:i:sa");
                $module = "Tickets";
                $action = "Update(Assign)";
                mysqli_stmt_bind_param($stmt, "ssssss", $date, $time, $ticketNumber, $_SESSION['username'], $action, $module);
                if(mysqli_stmt_execute($stmt)){
                    echo "<script>alert('Ticket ". e($ticketNumber) ." was successfully Assigned.')</script>";
                    echo "<script>window.location.href = 'ticket-management.php';</script>"; exit();
                }
                else{
                    echo "Error on insert logs";
                }
            }
            else{
                echo "Error on insert logs prepare statement";
            }
        }
        else{
            echo "Error on update statement";
        }
    }
    else{
        echo "Error on update prepare statement";
    }
}
else{ // retrieve ticket details
    if(isset($_GET['ticketNumber']) && !empty(trim($_GET['ticketNumber']))){
        $sql = "SELECT * FROM tbltickets WHERE ticketNumber = ?";
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "s", $_GET['ticketNumber']);
            if(mysqli_stmt_execute($stmt)){
                $result = mysqli_stmt_get_result($stmt);
                $accounts = mysqli_fetch_array($result, MYSQLI_ASSOC);
            }
            else{
                echo "Error on select statement";
            }
        }
        else{
            echo "Error on select prepare statement";
        }
    }
    else{
        echo "Invalid ticket number";
    }
}
?>

<html>
<head>
    <title>Update Ticket Form - Ticket Management System</title>
    <style>
        body
         {
		background-color: #e9ecef;
                background-size: cover;
                background-attachment: fixed;
                text-align: center;
            }
.formGroup
    {
    background-color: white;
    width: 350px;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.2);
    margin: 200 auto;
    }

    button{
                background-color: grey;
                color: white;
                padding: 14px 25px;
                text-align: center;
                text-decoration: none;
                display: inline-block;
                border-radius: 10px;
            }
            button:hover{
                background-color: black;
            }
    </style>
<body>
<form action="<?php echo htmlspecialchars(basename($_SERVER['REQUEST_URI'])); ?>" method="POST"><?php echo csrf_field(); ?>
    <div class="container">
        <div class="form">
            <div class="formGroup">
                <p>Ticket Number: <?php echo e($accounts['ticketNumber']); ?></p>
            
            
            
                <p>Problem of the Ticket: <?php echo e($accounts['problem']); ?></p>
            

            
                <p>Detail of the Ticket: <?php echo e($accounts['details']); ?></p>
            

            
                <label for="txtasignedTo"><p>Assign To: </label>
                <select name="txtasignedTo">
                    <?php
                    $sql = "SELECT username, accountType FROM tblaccounts WHERE accountType = 'TECHNICAL'";
                    $stmt = mysqli_prepare($link, $sql);
                    mysqli_stmt_execute($stmt);
                    $result = mysqli_stmt_get_result($stmt);
                    while($row = mysqli_fetch_assoc($result)) {
                        $selected = ($row['username'] == $accounts['asignedTo']) ? "selected" : "";
                        echo "<option value='" . e($row['username']) . "' " . $selected . ">" . e($row['username']) . " (" . e($row['accountType']) . ")" . "</option>";
                    }
                    ?>
                </select>
            
                <br><br><br><br>
              
	        
	            <button class="btn2" type = "submit" name = "btnsubmit" value = "Update">Assign</button> 
	            <button type="button" class="btn2" onclick="window.location.replace('ticket-management.php')" value="Cancel">Back</button>
	        </div>
	      </form>
	</body>
	</html>
