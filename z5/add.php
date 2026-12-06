<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="pl" lang="pl">
<HEAD>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
</HEAD>
<BODY>
	<?php
		session_start();
		$user = htmlentities($_POST['user'], ENT_QUOTES, "UTF-8");
		$pass = htmlentities($_POST['pass'], ENT_QUOTES, "UTF-8"); 
		$pass_rep = htmlentities($_POST['pass_rep'], ENT_QUOTES, "UTF-8");
		// $link = mysqli_connect('localhost', 'srv129011_z3', 'WgYWDazA7pLAuVVerdbN', 'srv129011_z3');
		require_once __DIR__ . '/db_connect.php';
		
		mysqli_query($link, "SET NAMES 'utf8'");
		$result = mysqli_query($link, "SELECT username FROM users WHERE username = '$user'");

		if ($pass === $pass_rep && mysqli_num_rows($result) === 0) {
			mysqli_query($link, "INSERT INTO users (username, password) VALUES ('$user', '$pass')");
			mysqli_close($link);

			$userDir = __DIR__ . DIRECTORY_SEPARATOR . 'users' . DIRECTORY_SEPARATOR . $user;
			if (!is_dir($userDir)) {
				$created = mkdir($userDir, 0755);
				if (!$created) {
					error_log('Nie udało się utworzyć katalogu użytkownika.');
				}
			}

			header('Location: index.php');
			exit();
		} 
		else if ($pass !== $pass_rep) {
			$_SESSION['error'] = 'Hasła są różne';
			header('Location: register.php');
			exit();
		} 
		else {
			$_SESSION['error'] = 'Login zajęty';
			header('Location: register.php');
			exit();
		}
	?>
</BODY>
</HTML>