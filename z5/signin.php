<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="pl" lang="pl">
<HEAD>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
</HEAD>
<BODY>
	<?php
		session_start();
		$user = htmlentities($_POST['user'], ENT_QUOTES, "UTF-8");
		$pass = htmlentities($_POST['pass'], ENT_QUOTES, "UTF-8");

		require_once __DIR__ . '/db_connect.php';
		mysqli_query($link, "SET NAMES 'utf8'");
		$result = mysqli_query($link, "SELECT * FROM users WHERE username='$user'");
		$record = mysqli_fetch_array($result);
		mysqli_close($link);

		if (!$record)
		{
			$_SESSION['error'] = 'Błędny login lub hasło';
			header('Location: index.php');
			exit();
		}
		else
		{
			if ($record['password'] == $pass)
			{
				// $_SESSION['user_root_dir'] = __DIR__ . DIRECTORY_SEPARATOR . 'users' . DIRECTORY_SEPARATOR . $user;
				$_SESSION['user_root_dir'] = 'users' . DIRECTORY_SEPARATOR . $user;
				$_SESSION['user_id'] = (int) $record['id'];
				$_SESSION['username'] = $user;
				$_SESSION['loggedin'] = true;
				header('Location: panel.php');
				exit();
			}
			else
			{
				$_SESSION['error'] = 'Błędny login lub hasło';
				header('Location: index.php');
				exit();
			}
		}
	?>
</BODY>
</HTML>