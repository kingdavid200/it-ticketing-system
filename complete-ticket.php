<?php
require_once "config.php";
require_once "session-checker.php";
require_role('TECHNICAL');
if (isset($_SESSION['username'])) {
    if (isset($_POST['btncomplete'])) {
        $status = 'For Approval';
        $update_sql = "UPDATE tbltickets SET status = ?, dateCompleted = ? WHERE ticketNumber = ?";
        $datecompleted = date("m/d/y");
        if (isset($_GET['ticketNumber']) && !empty(trim($_GET['ticketNumber']))) {
            if ($stmt = mysqli_prepare($link, $update_sql)) {
                mysqli_stmt_bind_param($stmt, "sss", $status, $datecompleted, $_GET['ticketNumber']);
                if (mysqli_stmt_execute($stmt)) {
                    $insert_sql = "INSERT INTO tbllogs (dateLog, timeLog, ID, performedBy, action, module) VALUES (?, ?, ?, ?, ?, ?)";
                    if ($stmt = mysqli_prepare($link, $insert_sql)) {
                        $module = "Tickets";
                        $action = "Update(Completed)";
                        $date = date("m/d/y");
                        $time = date("h:i:s a");
                        mysqli_stmt_bind_param($stmt, "ssssss", $date, $time, $_GET['ticketNumber'], $_SESSION['username'], $action, $module);
                        if (mysqli_stmt_execute($stmt)) {
                            echo "<script>alert('Ticket " . e($_GET['ticketNumber']) . " was successfully completed.')</script>";
                            echo "<script>window.location.href = 'ticket-management.php';</script>"; exit();
                        } else {
                            echo "Error on insert logs";
                        }
                    } else {
                        echo "Error on insert logs statement";
                    }
                } else {
                    echo "Error on update statement";
                }
            } else {
                echo "Error on update statement";
            }
        } else {
            echo "Error: ticketNumber is not set or is empty.";
        }
    } else {
        if (isset($_GET['ticketNumber']) && !empty(trim($_GET['ticketNumber']))) {
            $sql = "SELECT * FROM tbltickets WHERE ticketNumber = ? ";
            if ($stmt = mysqli_prepare($link, $sql)) {
                mysqli_stmt_bind_param($stmt, "s", $_GET['ticketNumber']);
                if (mysqli_stmt_execute($stmt)) {
                    $result = mysqli_stmt_get_result($stmt);
                    $accounts = mysqli_fetch_array($result, MYSQLI_ASSOC);
                } else {
                    echo "Error on select statement";
                }
            }
        } else {
            echo "Error: ticketNumber is not set or is empty.";
        }
    }
} else {
    echo "Error: You need to log in to access this page.";
}
?>
