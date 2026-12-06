<?php
	declare(strict_types=1);
	session_start();
    if (empty($_SESSION['loggedin'])) {
        header('Location: index.php');
        exit;
    }
?>
<header>
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css">
	<div class="container">
		<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top mt-0 mb-0 ms-0 me-0 pt-0 pb-0 ps-0 pe-0">
			<div class="container-fluid">
				<div class="collapse navbar-collapse" id="main_nav">
					<ul class="navbar-nav">
						<li>
							<a class="nav-link" href="panel.php"> Dysk </a>
						</li>
					</ul>
				</div>

				<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#main_nav" aria-expanded="false" aria-label="Toggle navigation">
					<span class="navbar-toggler-icon"></span>
				</button>

				<span class="text-white navbar-text me-3">
					Zalogowany jako:
					<?= htmlspecialchars($_SESSION['username'] ?? '', ENT_QUOTES, 'UTF-8') ?>
				</span>

				<form method="post" action="logout.php">
					<button type="submit" class="btn btn-secondary"> Wyloguj się <i class="fa fa-sign-out"></i> </button>
				</form>
			</div>
		</nav>
	</div>
</header>