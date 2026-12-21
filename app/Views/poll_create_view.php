<!DOCTYPE html>
<html lang="cnr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kreiraj glasanje - TvojGlas</title>

    <link rel="icon"
        href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='20' fill='%23176bce'/%3E%3Cpath d='M25 52 L43 70 L77 32' fill='none' stroke='white' stroke-width='10' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E">

    <!-- Header, buttons, the card, the back link and messages are shared with the poll pages. -->
    <link rel="stylesheet" href="<?= base_url('assets/css/home_view_style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/poll_detail_view_style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/poll_create_view_style.css') ?>">
</head>

<body>

    <header>
        <div class="logo">
            <a href="<?= base_url('/') ?>">
                <span class="tvoj">Tvoj</span><span class="glas">Glas</span>
            </a>
        </div>

        <nav class="nav-buttons">
            <a href="<?= base_url('home') ?>" class="nav-link active">
                Početna
            </a>

            <!-- This page is admin-only (AdminFilter), so the link is always shown here. -->
            <a href="<?= base_url('students') ?>" class="nav-link">
                Studenti
            </a>

            <a href="<?= base_url('profile') ?>" class="nav-link">
                Profil
            </a>

            <form action="<?= base_url('logout') ?>" method="post">
                <?= csrf_field() ?>
                <button type="submit" class="nav-logout">
                    Odjavi se
                </button>
            </form>
        </nav>
    </header>

    <main class="page page-narrow">

        <a href="<?= base_url('home') ?>" class="back-link">← Nazad na sva glasanja</a>

        <section class="poll-detail">
            <h1>Kreiraj glasanje</h1>

            <?php
            $errors = session('errors') ?? [];
            $old    = session('old') ?? [];

            // At least two option fields; after an error, the entered options are shown again.
            $options = $old['options'] ?? [];

            while (count($options) < 2) {
                $options[] = '';
            }
            ?>

            <?php if (session('error')): ?>
                <div class="alert alert-error"><?= esc(session('error')) ?></div>
            <?php endif ?>

            <form class="create-form" method="post" action="<?= base_url('polls') ?>" novalidate>
                <?= csrf_field() ?>

                <div class="form-group">
                    <label for="title">Naslov</label>
                    <input type="text" id="title" name="title" maxlength="255"
                        value="<?= esc($old['title'] ?? '') ?>"
                        class="<?= isset($errors['title']) ? 'is-invalid' : '' ?>">
                    <?php if (isset($errors['title'])): ?>
                        <p class="field-error"><?= esc($errors['title']) ?></p>
                    <?php endif ?>
                </div>

                <div class="form-group">
                    <label for="description">Opis</label>
                    <textarea id="description" name="description" rows="5" maxlength="2000"
                        class="<?= isset($errors['description']) ? 'is-invalid' : '' ?>"><?= esc($old['description'] ?? '') ?></textarea>
                    <?php if (isset($errors['description'])): ?>
                        <p class="field-error"><?= esc($errors['description']) ?></p>
                    <?php endif ?>
                </div>

                <div class="form-group">
                    <label>Opcije <span class="label-hint">(najmanje 2, najviše <?= $maxOptions ?>)</span></label>

                    <div id="option-list" class="option-list" data-max-options="<?= $maxOptions ?>">
                        <?php foreach ($options as $i => $option): ?>
                            <div class="option-row">
                                <input type="text" name="options[]" maxlength="255" aria-label="Opcija"
                                    placeholder="Opcija <?= $i + 1 ?>" value="<?= esc($option) ?>"
                                    class="<?= isset($errors['options']) ? 'is-invalid' : '' ?>">
                                <button type="button" class="btn-remove-option" aria-label="Ukloni opciju">×</button>
                            </div>
                        <?php endforeach ?>
                    </div>

                    <?php if (isset($errors['options'])): ?>
                        <p class="field-error"><?= esc($errors['options']) ?></p>
                    <?php endif ?>

                    <button type="button" id="add-option" class="btn-secondary btn-small btn-add-option">
                        + Dodaj opciju
                    </button>
                </div>

                <button type="submit" class="btn-primary btn-vote">Kreiraj glasanje</button>
            </form>
        </section>

    </main>

    <footer>
        <strong>TvojGlas</strong> — Jer svaki glas zaslužuje da se čuje.
    </footer>

    <script src="<?= base_url('assets/js/poll_create_view.js') ?>"></script>

</body>

</html>
