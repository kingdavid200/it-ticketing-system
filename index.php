<?php
require_once "config.php";
require_once "session-checker.php";
$account_type = $_SESSION['accountType'];
$show_links = false;
$show_link1 = false;
$show_link2 = false;
if($account_type == 'ADMINISTRATOR') {
    $show_links = true;
} 
else if ($account_type == 'TECHNICAL') {
    $show_link2 = true;
}

else if ($account_type == 'USER') {
    $show_link1 = true;
}
?>
<html>
<title>IT Ticketing System</title>
<head>
<style>
body
{
	text-align: center;
		background-color: #e9ecef;

}

form
{
    background-color: #ffffff;
  width:600px;
  
  padding: 20px;
  border-radius: 5px;
  box-shadow: 0 0 10px rgba(0,0,0,0.2);
  margin: 0 auto;
}

a{
	display: inline-block;
  padding: 10px;
  background-color: grey;
  color: white;
  text-decoration: none;
  border-radius: 5px;
  font-size:20px;
}
a:hover{
	background-color:black;
}
</style>
</head>
<body>
	<center>
<form action = "<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method = "POST"><?php echo csrf_field(); ?>
	<h1 style="text-align:center;">IT Ticketing System </h1>
	<div>
		<h1>Welcome  <?php echo e($_SESSION['username']); ?>!</h1>
		<?php if($show_links): ?>
			<p style="text-align:center;font-size:30px;">Select a management system:</p>
				<a href="account-management.php">Account Management</a><br><br><br>
				<a href="equipment-management.php">Equipment Management</a><br><br>
				<a href="ticket-management.php">Ticket Management</a>
				<?php endif; ?>

		<?php if ($show_link1): ?>
            <a href="ticket-management.php">Ticket Management</a>
        <?php endif; ?>

        <?php if ($show_link2): ?>
        	<a href="equipment-management.php">Equipment Management</a><br><br>
            <a href="ticket-management.php">Ticket Management</a>
        <?php endif; ?>
<br><br>
		<br>
		<a href="logout.php">Logout</a>
	</div>
	</form>
</center>
</body>
</html>
