<?php
require_once "config.php";
require_once "session-checker.php";
?>
<html>
<title>Ticket Management Page - IT Ticketing System</title>
<style>
			body {
		background-color: #e9ecef;
				background-size: cover;
				background-attachment: fixed;
				text-align: center;
			}
			
			table {
				display: flex;
  				justify-content: center;
  				align-items: center;
				padding-bottom: 10px;
				border-top: none;
				border-bottom: none !important;
				color: black;
				font-size: 15px;
				text-transform: uppercase;
				letter-spacing: .2rem; 
				min-width: 5px; 
			}
			
			a:link, a:visited {
				background-color: grey;
				color: white;
				padding: 14px 25px;
				text-align: center;
				text-decoration: none;
				display: inline-block;
				border-radius: 10px;
			}
			a:hover, a:active {
				background-color: black;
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
			th {
				background-color: grey;
				font-weight: ;
				color: black;
				border-radius: 10px;
				text-align: left;
				padding: 8px;
				border: 0px solid grey;
			}

			td {
				text-align: center;
				color:black;
				padding: 8px;
				border: 0px solid #ddd;

				
			}
			
			
			
			h1, h4 {
				color: black;
			}
		</style>
<body>
<div class="start">
	<h1>IT Ticketing System</h1>
</div>
<div class="welcome">
	<?php
		//check if there is a session created
		if(isset($_SESSION['username']))
		{
			echo "<h1>Welcome, " . e($_SESSION['username']) . "</h1>";
			echo "<h4>Account type: " . e($_SESSION['accountType']) . "</h4>";
		}
	?>
</div>
	<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST"><?php echo csrf_field(); ?>
				<p style="text-align:left;">

					<?php
						if(isset($_SESSION['username']) && $_SESSION['accountType'] === 'USER')
							{
								echo '<a href = "create-ticket.php">Create New Ticket</a>';
							}
					?>
					<a href="index.php">Content List</a>
					<a href="logout.php">Logout</a>
				</p>

				<p style="text-align:right;">
					Search: 
					<input type="text" name="txtsearch">
					<input type="submit" name="btnsearch" value="Search">
				</p>
			</form>

</body>

</html>

<?php
function buildTable($result){
    if(mysqli_num_rows($result) > 0){
        echo "<table>";
        echo "<tr>";
        echo "<th>Ticket Number</th> <th>Problem</th> <th>Date</th> <th>Time</th> <th>Ticket Status</th> ";
         if(isset($_SESSION['accountType']) && ($_SESSION['accountType'] === 'ADMINISTRATOR' || $_SESSION['accountType'] === 'USER')){
        echo "<th>Action</th>";
   		 }
        if(isset($_SESSION['accountType']) && $_SESSION['accountType'] === 'ADMINISTRATOR'){
            echo "<th>Admin Action</th>";
        }
        if(isset($_SESSION['accountType']) && $_SESSION['accountType'] === 'TECHNICAL'){
            echo "<th>Technical Action</th>";
        }
        echo "</tr>";
        while($row = mysqli_fetch_array($result)){
            echo "<tr>";
            echo "<td>" . e($row['ticketNumber']) . "</td>";
            echo "<td>" . e($row['problem']) . "</td>";
            echo "<td>" . e($row['dateCreated']) . "</td>";
            echo "<td>" . e($row['timeCreated']) . "</td>";
            echo "<td>" . e($row['status']) . "</td>";
            if(isset($_SESSION['accountType']) && ($_SESSION['accountType'] == 'ADMINISTRATOR' )){
            echo "<td> 
                    <form method='post' action='delete-ticket.php'>" . csrf_field() . "
                        <input type='hidden' name='txtticketnumber' value='". e($row['ticketNumber']) ."'>
                        <button class='btn btn-dark' type='submit' name='btndelete' value='Delete' onclick=\"return confirm('Are you sure you want to delete ticket? ". e($row['ticketNumber']) ."?')\" class='btn btn-danger'>Delete</button>
                        <a class='btn btn-dark' href='update-ticket.php?ticketNumber=" . e($row['ticketNumber']) . "'>Update</a>&nbsp;";
            echo "&nbsp;<button type='button' class='btn btn-primary' onclick=\"openModal('myDetailModal')\" value='Detail'>Detail</button>";
            echo "</form></td>";
        	}
        	if(isset($_SESSION['accountType']) && $_SESSION['accountType'] == 'USER'){
                echo "<td> 
                    <form method='post' action='delete-ticket.php'>" . csrf_field() . "
                        <input type='hidden' name='txtticketnumber' value='". e($row['ticketNumber']) ."'>
                        <button class='btn btn-dark' type='submit' name='btndelete' value='Delete' onclick=\"return confirm('Are you sure you want to delete ticket? ". e($row['ticketNumber']) ."?')\" class='btn btn-danger'>Delete</button>
                        <a class='btn btn-dark' href='update-ticket.php?ticketNumber=" . e($row['ticketNumber']) . "'>Update</a>";
            echo "</form></td>";
            }
            if(isset($_SESSION['accountType']) && $_SESSION['accountType'] == 'ADMINISTRATOR'){
                echo "<td>";
                echo "<form method='post' action='ticket-approve-admin.php'>" . csrf_field() . "
                        <input type='hidden' name='txtticketnumber' value='". e($row['ticketNumber']) ."'>
                        <button class='btn btn-dark' type='submit' name='btnapproved' value='Approve' onclick=\"return confirm('Confirm to approve the ticket? ". e($row['ticketNumber']) ."?')\" class='btn btn-success'>Approve</button>";
               	echo " <a class='btn btn-dark' href='ticket-assign-admin.php?ticketNumber=" . e($row['ticketNumber']) . "'>Assign</a>";
                echo "</form>";
                echo "</td>";
            }
           	if (isset($_SESSION['accountType']) && $_SESSION['accountType'] == 'TECHNICAL') {
                echo "<td>";
                echo "<form method='post' action='complete-ticket.php?ticketNumber=". e($row['ticketNumber']) ."'>" . csrf_field() . "
                        <input type='hidden' name='txtticketnumber' value='". e($row['ticketNumber']) ."'>
                        <button class='btn btn-dark' type='submit' name='btncomplete' value='Completed' onclick=\"return confirm('Confirm to complete the ticket? ". e($row['ticketNumber']) ."?')\" class='btn btn-success'>Complete</button>
                      </form>";
                echo "</td>";
            }
            echo "</tr>";
        }
        echo "</table>";
    }
    else{
        echo "No records found";
    }
}


?>

<?php
if(isset($_POST['btnsearch']))
{
    $searchValue = '%' . $_POST['txtsearch'] . '%';
    $accountType = $_SESSION['accountType'];
    
    if ($accountType == 'USER') {
				$sql = "SELECT * FROM tbltickets WHERE createdBy = ? AND (ticketNumber LIKE ? OR problem LIKE ? OR status LIKE ?) ORDER BY ticketNumber DESC";
				$params = array($_SESSION['username'], $searchValue, $searchValue, $searchValue);
				} else if ($accountType == 'TECHNICAL') {
				$sql = "SELECT * FROM tbltickets WHERE asignedTo = ? AND (ticketNumber LIKE ? OR problem LIKE ? OR status LIKE ?) ORDER BY ticketNumber DESC";
				$params = array($_SESSION['username'], $searchValue, $searchValue, $searchValue);
				} else if ($accountType == 'ADMINISTRATOR') {
				$sql = "SELECT * FROM tbltickets WHERE ticketNumber LIKE ? OR problem LIKE ? OR status LIKE ? ORDER BY ticketNumber DESC";
				$params = array($searchValue, $searchValue, $searchValue);
				}
    
    if($stmt = mysqli_prepare($link, $sql))
    {
        mysqli_stmt_bind_param($stmt, str_repeat('s', count($params)), ...$params);
        if(mysqli_stmt_execute($stmt))
        {
            $result = mysqli_stmt_get_result($stmt);
            buildTable($result);
        }
    }
    else
    {
        echo "Error on accounts load";
    }
}


else //load data to the table
{
if ($_SESSION['accountType'] == 'ADMINISTRATOR') {
    $sql = "SELECT * FROM tbltickets ORDER BY dateCreated , timeCreated ";
} else if ($_SESSION['accountType'] == 'TECHNICAL') {
    $sql = "SELECT * FROM tbltickets WHERE asignedTo = ? ORDER BY dateCreated , timeCreated ";
} else {
    $sql = "SELECT * FROM tbltickets WHERE createdBy = ? ORDER BY dateCreated , timeCreated ";
}

if ($stmt = mysqli_prepare($link, $sql)) {
    if ($_SESSION['accountType'] == 'TECHNICAL') {
        $searchValue = $_SESSION['username'];
        mysqli_stmt_bind_param($stmt, "s", $searchValue);
    } else if ($_SESSION['accountType'] == 'USER') {
        $searchValue = $_SESSION['username'];
        mysqli_stmt_bind_param($stmt, "s", $searchValue);
    }
    if (mysqli_stmt_execute($stmt)) {
        $result = mysqli_stmt_get_result($stmt);
        buildTable($result);
    }
} else {
    echo "Error on accounts load";
}
}
?>



<?php  // FOR DETAIL MODAL?>

     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" crossorigin="anonymous"></script>
	<style>
		.modal {
		  display: none; /* Hide by default */
  position: fixed; /* Fixed position */
  z-index: 1; /* Set on top of other elements */
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  overflow: auto; /* Enable scrolling */
  background-color: rgba(0,0,0,0.4); 
		}
		
		.modal-content1 {
		  background-color: grey;
  margin: 20% auto; /* 15% from the top and centered horizontally */
  padding: 20px;
  border: 1px solid #888;
  width: 100%; /* Width of the modal */
  max-width: 2000px; /* Maximum width */
		}
		
		.close {
		  color: grey;
  float: right;
  font-size: 28px;
  font-weight: bold;
		}
		
		.close:hover,
		.close:focus {
		  color: black;
  text-decoration: none;
  cursor: pointer;
		}
	</style>
</head>
<body>
	<div id="myDetailModal" class="modal">
	  <div class="modal-content1">
	    <?php
  function modalTable($result){
    if(mysqli_num_rows($result) > 0){
      echo "<table>";
      echo "<tr>";
      echo "<th>Ticket Number</th><th>Problem</th><th>Date</th><th>Time</th><th>Ticket Status</th><th>Details</th><th>Assigned To</th><th>Date Assigned</th><th>Date Completed</th><th>Approved By</th><th>Date Approved</th>";
      echo "</tr>";
      while($row = mysqli_fetch_array($result)){
        echo "<tr>";
        echo "<td>" . e($row['ticketNumber']) . "</td>";
        echo "<td>" . e($row['problem']) . "</td>";
        echo "<td>" . e($row['dateCreated']) . "</td>";
        echo "<td>" . e($row['timeCreated']) . "</td>";
        echo "<td>" . e($row['status']) . "</td>";
        echo "<td>" . e($row['details']) . "</td>";
        echo "<td>" . e($row['asignedTo']) . "</td>";
        echo "<td>" . e($row['dateAssigned']) . "</td>";
        echo "<td>" . e($row['dateCompleted']) . "</td>";
        echo "<td>" . e($row['approvedBy']) . "</td>";
        echo "<td>" . e($row['dateApproved']) . "</td>";
        
        echo "</tr>";
      }
      echo "</table>";
    }
    else{
      echo "No records found";
    }
  }

  

  // the detail view lists every ticket, so only administrators get it
  $sql = "SELECT * FROM tbltickets ORDER BY ticketNumber";
  if($_SESSION['accountType'] === 'ADMINISTRATOR' && $stmt = mysqli_prepare($link, $sql))
  {
    if(mysqli_stmt_execute($stmt))
    {
      $result = mysqli_stmt_get_result($stmt);
      modalTable($result);
    }
  }
  else if($_SESSION['accountType'] === 'ADMINISTRATOR')
  {
    echo "Error on tickets load";
  }
?>
          <script>
// Get the modal
var modal = document.getElementById("myDetailModal");

// Get the button that opens the modal
var btn = document.querySelector("button");

// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close")[0];

// When the user clicks the button, open the modal
function openModal() {
  modal.style.display = "block";
}

// When the user clicks on <span> (x), close the modal
function closeModal() {
  modal.style.display = "none";
}

// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
  if (event.target == modal) {
    modal.style.display = "none";
  }
}
</script>
