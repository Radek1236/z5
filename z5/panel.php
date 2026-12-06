<?php
	declare(strict_types=1);
	session_start();
	if (empty($_SESSION['loggedin'])) {
		header('Location: index.php');
		exit;
	}
	
	require_once __DIR__ . '/db_connect.php';

	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		header('Content-Type: application/json; charset=utf-8');

		$ipGuest = $_SERVER['REMOTE_ADDR'];
		$browser = get_browser(null, true);
		$system = $browser['platform'] ?? 'Nieznany';

		$patterns = [
			'Edge'    => '/Edg(?:e|A|iOS)?\/([\d.]+)/i',
			'Opera'   => '/(?:OPR|Opera)\/([\d.]+)/i',
			'Chrome'  => '/(?:Chrome|CriOS)\/([\d.]+)/i',
			'Firefox' => '/(?:Firefox|FxiOS)\/([\d.]+)/i',
			'Safari'  => '/Version\/([\d.]+).*Safari/i',
			'Internet Explorer' => '/(?:MSIE\s|rv:)([\d.]+).*Trident/i',
		];

		$ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
		$guestBrowserName = 'Nieznana';
		foreach ($patterns as $name => $pattern) {
			if (preg_match($pattern, $ua, $matches)) {
				$guestBrowserName = $name . ' ' . $matches[1];
				break;
			}
		}

		$screenResolution = $_POST['screen_resolution'] ?? '';
		$windowResolution = $_POST['window_resolution'] ?? '';
		$colorDepth = filter_input(INPUT_POST, 'color_depth', FILTER_VALIDATE_INT);
		$cookiesEnabled = filter_input(INPUT_POST, 'cookies_enabled', FILTER_VALIDATE_INT);
		$javaEnabled = filter_input(INPUT_POST, 'java_enabled', FILTER_VALIDATE_INT);
		$language = $_POST['language'] ?? '';

		if ($cookiesEnabled !== 0 && $cookiesEnabled !== 1) {
			$cookiesEnabled = null;
		}

		$stmt = mysqli_prepare(
			$link,
			"INSERT INTO goscieportalu
					(ipaddress, browser, system, screen_resolution, window_resolution,
					color_depth, cookies_enabled, java_enabled, language)
			VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
		);

		mysqli_stmt_bind_param(
			$stmt,
			"sssssiiis",
			$ipGuest,
			$guestBrowserName,
			$system,
			$screenResolution,
			$windowResolution,
			$colorDepth,
			$cookiesEnabled,
			$javaEnabled,
			$language
		);
		
		// if (!mysqli_stmt_execute($stmt)) {
		// 	http_response_code(500);
		// 	echo json_encode(['status' => 'error', 'message' => mysqli_stmt_error($stmt)]);
		// 	exit;
		// }
		
		// mysqli_stmt_close($stmt);

		// $datetime = date('Y-m-d H:i:s');
		// $loc = ip_details($ipGuest)->loc ?? '';
		// $locHtml = '<a class="text-decoration-none" href="https://google.pl/maps/place/' . rawurlencode($loc) . '">' . htmlspecialchars($loc, ENT_QUOTES, 'UTF-8') . '</a>';

		// echo json_encode([
		// 	'status' => 'OK',
		// 	'data' => [
		// 		htmlspecialchars($ipGuest, ENT_QUOTES, 'UTF-8'),
		// 		htmlspecialchars($datetime, ENT_QUOTES, 'UTF-8'),
		// 		$locHtml,
		// 		htmlspecialchars($guestBrowserName, ENT_QUOTES, 'UTF-8'),
		// 		htmlspecialchars($system, ENT_QUOTES, 'UTF-8'),
		// 		htmlspecialchars($screenResolution, ENT_QUOTES, 'UTF-8'),
		// 		htmlspecialchars($windowResolution, ENT_QUOTES, 'UTF-8'),
		// 		$colorDepth,
		// 		$cookiesEnabled,
		// 		$javaEnabled,
		// 		htmlspecialchars($language, ENT_QUOTES, 'UTF-8')
		// 	]
		// ]);
		exit;
	}

	mysqli_close($link);
	
	$error = $_SESSION['error'] ?? '';
	unset($_SESSION['error']);

	$imageTypes = [
		'image/jpeg', 'image/png', 'image/gif',
		'image/webp', 'image/avif', 'image/bmp',
		'image/svg+xml', 'image/tiff',
	];

	$videoTypes = [
		'video/mp4', 'video/webm', 'video/ogg',
	];

	$audioTypes = [
		'audio/mpeg', 'audio/ogg', 'audio/wav',
		'audio/mp4', 'audio/aac', 'audio/webm',
	];

	$documentTypes = [
		'application/pdf', 'text/plain', 'text/html',
		'text/css', 'text/csv', 'application/json',
		'application/xml', 'text/xml',
	];

	$userDirPath = $_SESSION['user_root_dir'];
	$_SESSION['current_user_dir'] = $userDirPath;
	$dirName = $_GET['name'] ?? '';
	$_SESSION['current_dir_name'] = $dirName;

	$isRootDirectory = ($dirName === '');
	if (!$isRootDirectory) {
		$userDirPath .= DIRECTORY_SEPARATOR . $dirName;
		$_SESSION['current_user_dir'] = $userDirPath;
	}

	$items = array_diff(scandir($userDirPath), ['.', '..']);
?>

<!DOCTYPE html>
<html lang="pl">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="description" content="Twój Opis">
	<meta name="author" content="Twoje dane">
	<meta name="keywords" content="Twoje słowa kluczowe">
	<title>Nazwisko</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
	<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.24/css/dataTables.bootstrap5.min.css">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
	<style type="text/css" class="init"></style>
	<link rel="stylesheet" type="text/css" href="twoj_css.css">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" crossorigin="anonymous"></script>
	<script type="text/javascript" language="javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>
	<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
	<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap5.min.js"></script>
	<script type="text/javascript" src="twoj_js.js"></script>
</head>
<body onload="myLoadHeader()">
	<div id='myHeader'> </div>
	<main>
		<section class="sekcja1">
			<div class="container-fluid d-flex align-items-center gap-2">	
				<?php if ($isRootDirectory): ?>
					<button class="btn btn-primary" type="button" id="openCreateDialog">
						<i class="bi bi-folder-plus fs-4"></i>
					</button>
				<?php endif; ?>

				<?php if (!$isRootDirectory): ?>
					<a class="btn btn-secondary" href="panel.php">
						<i class="bi bi-folder2 fs-4"></i>
						<i class="bi bi-arrow-up fs-4"></i>
					</a>
				<?php $isRootDirectory = true; endif; ?>

				<form action="upload.php" method="post" enctype="multipart/form-data" id="uploadForm">
					<label for="fileToUpload" id="uploadBtn" class="btn btn-primary">
						<i class="bi bi-cloud-arrow-up fs-4"></i>
					</label>

					<input
						type="file"
						name="fileToUpload"
						id="fileToUpload"
						hidden
						onchange="startUpload(this.form)"
					>
				</form>
				
				<div id="uploadOverlay" class="d-none position-fixed top-0 start-0 w-100 h-100 bg-dark bg-opacity-50 d-flex justify-content-center align-items-center" style="z-index: 9999;">
					<div class="bg-white p-4 rounded shadow text-center">
						<div class="spinner-border text-primary mb-3" style="width: 3rem; height: 3rem;" role="status">
							<span class="visually-hidden">Wysyłanie...</span>
						</div>
						<h6 class="mb-1">Wysyłanie pliku...</h6>
						<small class="text-muted">Proszę nie zamykać i nie odświeżać strony</small>
					</div>
				</div>

				<?php if ($error !== ''): ?>
					<p class="alert alert-danger">
						<?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
					</p>
				<?php endif; ?>

				<div class="modal fade" id="createDialog" tabindex="-1">
					<div class="modal-dialog modal-dialog-centered">
						<div class="modal-content border-0 shadow">
							<form action="create_directory.php" method="post">
								<div class="modal-header">
									<h5 class="modal-title" id="createDialogLabel">
										Utwórz nowy katalog
									</h5>
									<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
								</div>

								<div class="modal-body">
									<label for="directoryName" class="form-label">Nazwa katalogu</label>
									<input type="text" class="form-control" id="directoryName" name="directory_name" required maxlength="20" placeholder="Wpisz nazwę katalogu">
								</div>

								<div class="modal-footer">
									<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Anuluj</button>
									<button type="submit" class="btn btn-primary">
										<i class="bi bi-plus-lg me-1"></i> Utwórz
									</button>
								</div>
							</form>
						</div>
					</div>
				</div> 
			</div> 
			
			<div class="container-fluid">
				<table id="list" class="table table-striped w-auto">
					<thead>
						<tr>
							<th></th>
							<th></th>
							<!-- <th>Typ</th> -->
						</tr>
					</thead>
					<tbody>
						<?php foreach ($items as $name):
							$itemPath = $userDirPath . DIRECTORY_SEPARATOR . $name;
							
							if (is_dir($itemPath)) {
								$type = 'Katalog';
							} else {
								$finfo = new finfo(FILEINFO_MIME_TYPE);
								$type = $finfo->file($itemPath);
							}

							$itemPath = htmlspecialchars($itemPath, ENT_QUOTES, 'UTF-8');
							$name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8')
						?>
						<tr>
							<td class="align-middle">
								<div class="d-flex align-items-center">
									<?php if ($type === 'Katalog'): ?>
										<a class="text-decoration-none d-inline-block " href="panel.php?name=<?= $name ?>">
											<?= $name ?>
										</a>
									<?php else: ?>
										<?php if (in_array($type, $imageTypes, true)): ?>
											<a class="text-decoration-none" href="<?= $itemPath ?>" target="_blank">
												<img src="<?= $itemPath ?>" width="200">
											</a>

											<a class="text-decoration-none ms-3" href="<?= $itemPath ?>" download>
												<?= $name ?>
											</a>
										<?php elseif (in_array($type, $videoTypes, true)): ?>
											<video controls preload="metadata" width="200">
												<source src="<?= $itemPath ?>" type="video/mp4">
												Twoja przeglądarka nie obsługuje odtwarzania wideo.
											</video>

											<a class="text-decoration-none ms-3" href="<?= $itemPath ?>" download>
												<?= $name ?>
											</a>
										<?php elseif (in_array($type, $audioTypes, true)): ?>
											<audio controls preload="metadata" width="200">
												<source src="<?= $itemPath ?>" type="audio/mpeg">
												Twoja przeglądarka nie obsługuje odtwarzania audio.
											</audio>

											<a class="text-decoration-none ms-3" href="<?= $itemPath ?>" download>
												<?= $name ?>
											</a>
										<?php elseif (in_array($type, $documentTypes, true)): ?>
											<a class="text-decoration-none" href="<?= $itemPath ?>" target="_blank">
												<?= $name ?>
											</a>
										<?php else: ?>
											<a class="text-decoration-none" href="<?= $itemPath ?>" download>
												<?= $name ?>
											</a>
										<?php endif; ?>
									<?php endif; ?>
								</div>
							</td>
							<td class="align-middle">
									<?php if ($type === 'Katalog'): ?>
										<form method="post" action="delete_directory.php">
											<button type="submit" class="btn btn-danger" name="directory_name" value="<?= $name ?>"> <i class="bi bi-trash"></i> </button>
										</form>
									<?php else: ?>
										<form method="post" action="delete_file.php?name=<?= rawurlencode($dirName) ?>">
											<button type="submit" class="btn btn-danger" name="file_name" value="<?= $name ?>"> <i class="bi bi-trash"></i> </button>
										</form>
									<?php endif; ?>
							</td>
							<!-- <td class="align-middle"><?= $type ?></td> -->
						</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</section>
	</main>
	<?php require_once 'footer.php'; ?>
</body>
</html>
