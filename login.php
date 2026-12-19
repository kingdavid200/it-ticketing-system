<?php
require_once "config.php";
session_start();
if (isset($_SESSION['username'])) {
	header("Location: index.php");
	exit();
}
if (isset($_POST['btnlogin']))
{
	// look the account up by username only, then verify the password hash
	$sql = "SELECT userName, passWord, accountType FROM tblaccounts WHERE userName = ? AND accountStatus = 'ACTIVE'";
	if ($stmt = mysqli_prepare($link, $sql))
	{
		mysqli_stmt_bind_param($stmt, "s", $_POST['txtusername']);
		if (mysqli_stmt_execute($stmt))
		{
			$result = mysqli_stmt_get_result($stmt);
			$account = mysqli_fetch_array($result, MYSQLI_ASSOC);
			if ($account && password_verify($_POST['txtpassword'], $account['passWord']))
			{
				// new session id on login (prevents session fixation)
				session_regenerate_id(true);
				$_SESSION['username'] = $account['userName'];
				$_SESSION['accountType'] = $account['accountType'];
				header("Location: index.php");
				exit();
			}
			else
			{
				// same message for unknown user, wrong password and inactive account
				echo "<script>alert('incorrect login credentials or account is inactive')</script>";
			}
		}
	}
	else
	{
		echo "error on the selected statement";
	}
}
?>
<style>
	body
	{
		text-align: center;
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
input
{
	padding: 10px;
  width: 100%;
  border: none;
  border-radius: 5px;
  margin-bottom: 20px;
  box-sizing: border-box;
  font-size: 16px;
  background-color: #f2f2f2;
}
h3
{
	 display: inline-block;
	 width: 80%;
  padding: 10px 20px;
  font-size: 16px;
  font-weight: bold;
  text-align: center;
  text-decoration: none;
  text-transform: uppercase;
  color: grey;
  background-color: grey;
  border: none;
  border-radius: 5px;
  box-shadow: 0 3px 6px;
  transition: all 0.2s ease-in-out;
}
h3:hover {
  background-color: black;
  cursor: pointer;
}
</style>
<html>
<title>Login - IT Ticketing System</title>
<center>
<h1>IT Ticketing System</h1></center><br><br>
<h2>Login</h2>
<body>
	<br><br><br><center><form action = "<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method = "POST">
		Username<br><input type = "text" name = "txtusername" required><br><br>
		Password<br><input type = "password" name = "txtpassword" required><br><br>
		<h3><input type = "submit" name = "btnlogin" value = "login"></h3>
	</form></center>

</body>
</html>
