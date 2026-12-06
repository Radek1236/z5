<?php
	declare(strict_types=1);
	session_start();
	if (empty($_SESSION['loggedin'])) {
		header('Location: index.php');
		exit;
	}
	
	$name = $_POST['directory_name'];
	$path = $_SESSION['current_user_dir'] . DIRECTORY_SEPARATOR . $name;
	if (file_exists($path)) {
		$_SESSION['error'] = 'Element o takiej nazwie już istnieje';
	}

	if (!mkdir($path, 0755)) {
		$_SESSION['error'] = 'Nie udało się utworzyć katalogu';
		error_log('Nie udało się utworzyć katalogu: ' . $path);
	}
	
	header('Location: panel.php');
	exit();
?>