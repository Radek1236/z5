<?php
    session_start();
    $error = $_SESSION['error'] ?? '';
    unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Logowanie</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css">
</head>
<body class="bg-light">

<div class="container vh-100 d-flex justify-content-center align-items-center">
    <div class="card shadow-sm p-4" style="width: 100%; max-width: 380px;">

        <h3 class="text-center mb-4">Logowanie</h3>

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger py-2">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form method="post" action="signin.php">
            <div class="mb-3">
                <input type="text" class="form-control" id="user" name="user" maxlength="20" placeholder="Login" required>
            </div>

            <div class="mb-3">
                <input type="password" class="form-control" id="pass" name="pass" maxlength="20" placeholder="Hasło" required>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">
                    Zaloguj się 
                </button>
                <a href="register.php" class="btn btn-outline-secondary">
                    Zarejestruj się
                </a>
            </div>
        </form>

    </div>
</div>

</body>
</html>
