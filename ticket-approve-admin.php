<?php
require_once "config.php";
require_once "session-checker.php";
require_role('ADMINISTRATOR');


if(isset($_POST['btnapproved'])) {

    $ticketNumber = trim($_POST['txtticketnumber']);

    $sql = "SELECT status FROM tbltickets WHERE ticketNumber = ?";
    $stmt = mysqli_prepare($link, $sql);
    mysqli_stmt_bind_param($stmt, "s", $ticketNumber);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_array($result, MYSQLI_ASSOC);

    if ($row['status'] == 'For Approval') {
        $newstatus = "Closed";
        $dateapproved = date("Y-m-d");
        $approvedby = $_SESSION['username'];

        $sql = "UPDATE tbltickets SET status = ?, approvedBy = ?, dateApproved = ? WHERE ticketNumber = ?";
        $stmt2 = mysqli_prepare($link, $sql);
        if($stmt2) {
            mysqli_stmt_bind_param($stmt2, "ssss", $newstatus, $approvedby, $dateapproved, $ticketNumber);
            if(mysqli_stmt_execute($stmt2)) {
                $sql = "INSERT INTO tbllogs (dateLog, timeLog, ID, performedBy, action, module) VALUES (?, ?, ?, ?, ?, ?)";
                $stmt3 = mysqli_prepare($link, $sql);
                if($stmt3) {
                    $date = date("m/d/y");
                    $time = date("h:i:sa");
                    $module = "Tickets";
                    $action = "Closed";
                    mysqli_stmt_bind_param($stmt3, "ssssss", $date, $time, $ticketNumber, $_SESSION['username'], $action, $module);
                    mysqli_stmt_execute($stmt3);

                    echo "<script>alert('Ticket ". e($ticketNumber) ." was successfully approved.')</script>";
                    echo "<script>window.location.href = 'ticket-management.php';</script>"; exit();
                } else {
                    echo "<script>alert('Error on insert statement: ".mysqli_error($link)."')</script>";
                }
            } else {
                echo "<script>alert('Error on update statement: ".mysqli_error($link)."')</script>";
            }
        } else {
            echo "<script>alert('Error on prepare statement: ".mysqli_error($link)."')</script>";
        }
    } else {
        echo "<script>alert('Ticket ". e($ticketNumber) ." was not for approval.')</script>";
        echo "<script>window.location.href = 'ticket-management.php';</script>"; exit();

    }
}
?>
