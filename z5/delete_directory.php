<?php
	declare(strict_types=1);
	session_start();
	if (empty($_SESSION['loggedin'])) {
		header('Location: index.php');
		exit;
	}
	
	$name = $_POST['directory_name'];
	$path = $_SESSION['user_root_dir'] . DIRECTORY_SEPARATOR . $name;
	$items = array_diff(scandir($path), ['.', '..']);
	foreach ($items as $name):
		unlink($path . DIRECTORY_SEPARATOR . $name);
	endforeach;

	if (!rmdir($path)) {
		$_SESSION['error'] = 'Nie udało się usunąć katalogu';
		error_log('Nie udało się usunąć katalogu: ' . $path);
	}
	
	header('Location: panel.php');
	exit();
?>