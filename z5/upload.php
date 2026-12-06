<?php
	declare(strict_types=1);
	session_start();
	if (empty($_SESSION['loggedin'])) {
		header('Location: index.php');
		exit;
	}

	$dirName = $_SESSION['current_dir_name'];
	$targetFile = $_SESSION['current_user_dir'] . DIRECTORY_SEPARATOR. basename($_FILES["fileToUpload"]["name"]);
	if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $targetFile)) {
		header('Location: panel.php?name=' . urlencode($dirName) . '&uploaded=1');
	} else { 
		$_SESSION['error'] = 'Nie udało się dodać pliku';
		header('Location: panel.php?name=' . rawurlencode($dirName));
	}
	exit;
?>