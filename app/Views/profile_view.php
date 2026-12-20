<!DOCTYPE html>
<html lang="cnr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moj profil - TvojGlas</title>

    <link rel="icon"
        href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='20' fill='%23176bce'/%3E%3Cpath d='M25 52 L43 70 L77 32' fill='none' stroke='white' stroke-width='10' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E">

    <link rel="stylesheet" href="<?= base_url('assets/css/profile_view_style.css') ?>">
</head>

<body>

    <header>
        <div class="logo">
            <a href="<?= base_url('/') ?>">
                <span class="tvoj">Tvoj</span><span class="glas">Glas</span>
            </a>
        </div>

        <nav class="nav-buttons">
            <a href="<?= base_url('home') ?>" class="nav-link">
                Početna
            </a>

            <a href="<?= base_url('profile') ?>" class="nav-link active" aria-current="page">
                Profil
            </a>

            <?php if (session()->get('role') === 'admin'): ?>
                <a href="<?= base_url('students') ?>" class="nav-link">
                    Studenti
                </a>
            <?php endif ?>

            <form action="<?= base_url('logout') ?>" method="post">
                <?= csrf_field() ?>
                <button type="submit" class="nav-logout">
                    Odjavi se
                </button>
            </form>
        </nav>
    </header>

    <main>
        <section class="profile-card">
            <h1>Moj profil</h1>

            <dl class="profile-details">
                <div class="profile-row">
                    <dt>Korisničko ime</dt>
                    <dd><?= esc($user['username']) ?></dd>
                </div>

                <div class="profile-row">
                    <dt>Ime i prezime</dt>
                    <dd><?= esc($user['fullName']) ?></dd>
                </div>

                <div class="profile-row">
                    <dt>Uloga</dt>
                    <dd><span class="role-badge<?= $user['role'] === 'admin' ? ' role-admin' : '' ?>"><?= esc($user['roleName']) ?></span></dd>
                </div>
            </dl>
        </section>
    </main>

    <footer>
        <strong>TvojGlas</strong> — Jer svaki glas zaslužuje da se čuje.
    </footer>

</body>

</html>
