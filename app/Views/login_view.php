<!DOCTYPE html>
<html lang="cnr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Uloguj se | TvojGlas</title>

    <link rel="icon"
        href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='20' fill='%23176bce'/%3E%3Cpath d='M25 52 L43 70 L77 32' fill='none' stroke='white' stroke-width='10' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E">

    <link rel="stylesheet" href="<?= base_url('assets/css/register_view_style.css') ?>">
</head>

<body>

    <header>
        <div class="logo">
            <a href="<?= base_url('/') ?>">
                <span class="tvoj">Tvoj</span><span class="glas">Glas</span>
            </a>
        </div>

        <nav class="nav-buttons">
            <a href="<?= base_url('login') ?>" class="nav-login">
                Uloguj se
            </a>

            <a href="<?= base_url('register') ?>" class="nav-register">
                Kreiraj nalog
            </a>
        </nav>
    </header>

    <main>
        <div class="register-card">

            <h1>Uloguj se</h1>

            <?php
            $errors = session('errors') ?? [];
            $old    = session('old') ?? [];
            ?>

            <?php if (session('error')): ?>
                <div class="alert alert-error"><?= esc(session('error')) ?></div>
            <?php endif ?>

            <form class="register-form" method="post" action="<?= base_url('login') ?>" novalidate>
                <?= csrf_field() ?>

                <div class="form-group">
                    <label for="username">Korisničko ime</label>
                    <input type="text" id="username" name="username" autocomplete="username"
                        value="<?= esc($old['username'] ?? '') ?>"
                        class="<?= isset($errors['username']) ? 'is-invalid' : '' ?>">
                    <?php if (isset($errors['username'])): ?>
                        <p class="field-error"><?= esc($errors['username']) ?></p>
                    <?php endif ?>
                </div>

                <div class="form-group">
                    <label for="password">Lozinka</label>
                    <input type="password" id="password" name="password" autocomplete="current-password"
                        class="<?= isset($errors['password']) ? 'is-invalid' : '' ?>">
                    <?php if (isset($errors['password'])): ?>
                        <p class="field-error"><?= esc($errors['password']) ?></p>
                    <?php endif ?>
                </div>

                <button type="submit" class="btn-primary">Uloguj se</button>
            </form>

            <p class="login-text">
                Nemaš nalog? <a href="<?= base_url('register') ?>">Kreiraj nalog</a>
            </p>

        </div>
    </main>

    <footer>
        <strong>TvojGlas</strong> — Jer svaki glas zaslužuje da se čuje.
    </footer>

</body>

</html>