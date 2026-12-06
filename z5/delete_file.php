<?php
	declare(strict_types=1);
	session_start();
	if (empty($_SESSION['loggedin'])) {
		header('Location: index.php');
		exit;
	}
	
	$dirName = $_SESSION['current_dir_name'];
	$filename = $_POST['file_name'];
	$path = $_SESSION['current_user_dir'] . DIRECTORY_SEPARATOR . $filename;
	unlink($path);

	header('Location: panel.php?name=' . urlencode($dirName));
	exit();
?>