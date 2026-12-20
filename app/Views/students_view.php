<!DOCTYPE html>
<html lang="cnr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Studenti - TvojGlas</title>

    <link rel="icon"
        href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='20' fill='%23176bce'/%3E%3Cpath d='M25 52 L43 70 L77 32' fill='none' stroke='white' stroke-width='10' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E">

    <link rel="stylesheet" href="<?= base_url('assets/css/students_view_style.css') ?>">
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

            <a href="<?= base_url('profile') ?>" class="nav-link">
                Profil
            </a>

            <!-- This page is admin-only (AdminFilter), so the link is always shown here. -->
            <a href="<?= base_url('students') ?>" class="nav-link active" aria-current="page">
                Studenti
            </a>

            <form action="<?= base_url('logout') ?>" method="post">
                <?= csrf_field() ?>
                <button type="submit" class="nav-logout">
                    Odjavi se
                </button>
            </form>
        </nav>
    </header>

    <main>
        <section class="students-card">
            <h1>Studenti</h1>

            <?php if (session('verifySuccess')): ?>
                <div class="alert alert-success"><?= esc(session('verifySuccess')) ?></div>
            <?php endif ?>

            <!-- <details> opens and closes the form without JavaScript; it stays open after an error. -->
            <details class="verify-box" <?= session('verifyError') ? 'open' : '' ?>>
                <summary class="btn-verify">Verifikuj korisnika</summary>

                <form class="verify-form" method="post" action="<?= base_url('students/verify') ?>" novalidate>
                    <?= csrf_field() ?>

                    <?php if (session('verifyError')): ?>
                        <div class="alert alert-error"><?= esc(session('verifyError')) ?></div>
                    <?php endif ?>

                    <label for="username">Korisničko ime</label>

                    <div class="verify-row">
                        <input type="text" id="username" name="username" autocomplete="off"
                            value="<?= esc(session('verifyUsername') ?? '') ?>"
                            class="<?= session('verifyError') ? 'is-invalid' : '' ?>">

                        <button type="submit" class="btn-confirm">Potvrdi</button>
                    </div>
                </form>
            </details>

            <?php
            // Filter value in the URL => button text.
            $filters = [
                'all'        => 'Svi',
                'verified'   => 'Verifikovani',
                'unverified' => 'Neverifikovani',
            ];
            ?>

            <nav class="filter" aria-label="Filter po statusu">
                <?php foreach ($filters as $value => $label): ?>
                    <a href="<?= $value === 'all' ? base_url('students') : base_url('students?status=' . $value) ?>"
                        class="filter-link<?= $status === $value ? ' active' : '' ?>"
                        <?= $status === $value ? 'aria-current="page"' : '' ?>>
                        <?= $label ?>
                    </a>
                <?php endforeach ?>
            </nav>

            <?php if (empty($students)): ?>
                <p class="empty-message">Nema studenata za izabrani filter.</p>
            <?php else: ?>
                <table class="students-table">
                    <thead>
                        <tr>
                            <th>Korisničko ime</th>
                            <th>Ime i prezime</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($students as $student): ?>
                            <tr>
                                <!-- data-label is shown as the column name on small screens. -->
                                <td data-label="Korisničko ime"><?= esc($student['username']) ?></td>
                                <td data-label="Ime i prezime"><?= esc($student['fullName']) ?></td>
                                <td data-label="Status">
                                    <?php if ((int) $student['isVerified'] === 1): ?>
                                        <span class="status-badge verified">Verifikovan</span>
                                    <?php else: ?>
                                        <span class="status-badge unverified">Nije verifikovan</span>
                                    <?php endif ?>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            <?php endif ?>
        </section>
    </main>

    <footer>
        <strong>TvojGlas</strong> — Jer svaki glas zaslužuje da se čuje.
    </footer>

</body>

</html>
