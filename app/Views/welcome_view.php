<!DOCTYPE html>
<html lang="cnr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TvojGlas</title>

    <link rel="icon"
        href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='20' fill='%23176bce'/%3E%3Cpath d='M25 52 L43 70 L77 32' fill='none' stroke='white' stroke-width='10' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E">

    <link rel="stylesheet" href="<?= base_url('assets/css/welcome_view_style.css') ?>">
</head>

<body>

    <header>
        <div class="logo">
            <a href="<?= base_url('/') ?>">
                <span class="tvoj">Tvoj</span><span class="glas">Glas</span>
            </a>
        </div>

        <nav class="nav-buttons">
            <?php if (session()->get('isLoggedIn')): ?>
                <a href="<?= base_url('home') ?>" class="nav-register">
                    Početna
                </a>

                <?php if (session()->get('role') === 'admin'): ?>
                    <a href="<?= base_url('students') ?>" class="nav-login">
                        Studenti
                    </a>
                <?php endif; ?>

                <a href="<?= base_url('profile') ?>" class="nav-login">
                    Profil
                </a>

                <form action="<?= base_url('logout') ?>" method="post">
                    <?= csrf_field() ?>
                    <button type="submit" class="nav-login">
                        Odjavi se
                    </button>
                </form>
            <?php else: ?>
                <a href="<?= base_url('login') ?>" class="nav-login">
                    Uloguj se
                </a>

                <a href="<?= base_url('register') ?>" class="nav-register">
                    Kreiraj nalog
                </a>
            <?php endif; ?>
        </nav>
    </header>

    <main>
        <div class="content">

            <div class="tag">SVAKI GLAS JE VAŽAN</div>

            <h1>
                Tvoje mišljenje.<br>
                <span>Tvoj glas.</span>
            </h1>

            <p class="description">
                TvojGlas je platforma koja studentima omogućava da
                izraze svoje mišljenje i učestvuju u glasanju o
                različitim pitanjima i temama vezanim za njihov
                fakultet. Svaki student ima priliku da svojim glasom
                doprinese donošenju zajedničkih odluka.
            </p>

            <div class="main-buttons">
                <?php if (session()->get('isLoggedIn')): ?>
                    <a href="<?= base_url('home') ?>" class="btn-primary">
                        Početna
                    </a>

                    <form action="<?= base_url('logout') ?>" method="post">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn-secondary">
                            Odjavi se
                        </button>
                    </form>
                <?php else: ?>
                    <a href="<?= base_url('register') ?>" class="btn-primary">
                        Kreiraj nalog
                    </a>

                    <a href="<?= base_url('login') ?>" class="btn-secondary">
                        Uloguj se
                    </a>
                <?php endif; ?>
            </div>

            <div class="decoration"></div>

        </div>
    </main>

    <footer>
        <strong>TvojGlas</strong> — Jer svaki glas zaslužuje da se čuje.
    </footer>

</body>

</html>