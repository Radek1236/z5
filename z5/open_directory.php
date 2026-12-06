<?php
	declare(strict_types=1);
	session_start();
	if (empty($_SESSION['loggedin'])) {
		header('Location: index.php');
		exit;
	}
	
	$name = $_GET['name'];
	$path = $_SESSION['user_dir'] . DIRECTORY_SEPARATOR . $name;
	$items = array_diff(scandir($userDirPath), ['.', '..']);

	
	exit();
?>