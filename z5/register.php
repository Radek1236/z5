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
    <title>Rejestracja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="twoj_css.css">
</head>

<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-sm-10 col-md-6 col-lg-4">

                <div class="text-center mb-4">
                    <h2>Rejestracja</h2>
                </div>

                <?php if ($error !== ''): ?>
                    <div class="alert alert-danger">
                        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <form method="post" action="add.php" enctype="multipart/form-data" class="needs-validation" novalidate>

                            <div class="text-center mb-4">
                                <div id="avatarBox" class="mb-3">
                                    <i id="avatarIcon" class="fa fa-user-circle avatar-default"></i>
                                    <img id="avatarImg" class="rounded-circle avatar-preview d-none" alt="Podgląd avatara">
                                </div>
                                <label for="avatar" class="btn btn-outline-secondary btn-sm">
                                    <i class="fa fa-camera"></i> Wybierz avatar
                                </label>
                                <input type="file" id="avatar" name="avatar" accept="image/jpeg,image/png,image/gif,image/webp" class="d-none">
                                <div class="form-text">Opcjonalnie. JPG, PNG, GIF lub WEBP, maks. 2 MB.</div>
                            </div>

                            <hr class="my-4">

                            <div class="row g-3">
                                <div class="col-12">
                                    <input type="text" class="form-control" id="user" name="user" maxlength="20" placeholder="Login" required>
                                    <div class="invalid-feedback">Podaj login</div>
                                </div>

                                <div class="col-12">
                                    <input type="password" class="form-control" id="pass" name="pass" maxlength="20" placeholder="Hasło" required>
                                    <div class="invalid-feedback">Podaj hasło</div>
                                </div>

                                <div class="col-12">
                                    <input type="password" class="form-control" id="pass_rep" name="pass_rep" maxlength="20" placeholder="Powtórz hasło" required>
                                    <div class="invalid-feedback">Powtórz hasło</div>
                                </div>
                            </div>

                            <hr class="my-4">

                            <button class="w-100 btn btn-success btn-lg" type="submit">
                                <i class="fa fa-user-plus"></i> Zarejestruj
                            </button>
                        </form>

                        <div class="text-center mt-3">
                            <a class="text-decoration-none" href="index.php">Masz już konto? Zaloguj się</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        (function() {
            'use strict';
            const form = document.querySelector('.needs-validation');
            form.addEventListener('submit', function(event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        })();

        const avatarInput = document.getElementById('avatar');
        const avatarImg = document.getElementById('avatarImg');
        const avatarIcon = document.getElementById('avatarIcon');

        avatarInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                avatarImg.src = URL.createObjectURL(file);
                avatarImg.classList.remove('d-none');
                avatarIcon.classList.add('d-none');
            } else {
                avatarImg.src = '';
                avatarImg.classList.add('d-none');
                avatarIcon.classList.remove('d-none');
            }
        });
    </script>
</body>
</html>