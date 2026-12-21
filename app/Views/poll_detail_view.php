<!DOCTYPE html>
<html lang="cnr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($poll['title']) ?> - TvojGlas</title>

    <link rel="icon"
        href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='20' fill='%23176bce'/%3E%3Cpath d='M25 52 L43 70 L77 32' fill='none' stroke='white' stroke-width='10' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E">

    <!-- Header, cards, badges and progress bars are shared with the home page. -->
    <link rel="stylesheet" href="<?= base_url('assets/css/home_view_style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/poll_detail_view_style.css') ?>">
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

            <?php if ($isAdmin): ?>
                <a href="<?= base_url('students') ?>" class="nav-link">
                    Studenti
                </a>
            <?php endif ?>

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

        <article class="poll-detail">
            <?php if (session('success')): ?>
                <div class="alert alert-success"><?= esc(session('success')) ?></div>
            <?php endif ?>

            <?php if (session('error')): ?>
                <div class="alert alert-error"><?= esc(session('error')) ?></div>
            <?php endif ?>

            <div class="poll-detail-top">
                <?php if ($poll['status'] === 'active'): ?>
                    <span class="poll-status active">AKTIVNO</span>
                <?php else: ?>
                    <span class="poll-status closed">ZATVORENO</span>
                <?php endif ?>

                <?php if ($isAdmin && $poll['status'] === 'active'): ?>
                    <form method="post" action="<?= base_url('polls/' . $poll['id'] . '/close') ?>"
                        onsubmit="return confirm('Da li sigurno želiš da zatvoriš ovo glasanje? Nakon zatvaranja glasanje više nije moguće.');">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn-danger">Zatvori glasanje</button>
                    </form>
                <?php endif ?>

                <?php if ($isAdmin && $poll['status'] === 'closed'): ?>
                    <!-- Only closed polls can be deleted (also checked in PollsController::delete()). -->
                    <form method="post" action="<?= base_url('polls/' . $poll['id'] . '/delete') ?>"
                        onsubmit="return confirm('Da li sigurno želiš da obrišeš ovo glasanje? Biće trajno obrisane i sve opcije i svi glasovi. Ova radnja se ne može poništiti.');">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn-danger">Obriši glasanje</button>
                    </form>
                <?php endif ?>
            </div>

            <h1><?= esc($poll['title']) ?></h1>

            <p class="poll-full-description"><?= esc($poll['description']) ?></p>

            <p class="total-votes">Ukupno glasalo: <strong><?= $poll['totalVotes'] ?></strong> studenata</p>

            <?php if ($canVote): ?>
                <!-- VOTING -->
                <section class="detail-block">
                    <h2>Izaberi jednu opciju</h2>

                    <form class="vote-form" method="post" action="<?= base_url('polls/' . $poll['id'] . '/vote') ?>">
                        <?= csrf_field() ?>

                        <!-- Radio buttons with the same name allow only one choice. -->
                        <?php foreach ($poll['options'] as $option): ?>
                            <label class="vote-option">
                                <input type="radio" name="optionId" value="<?= $option['id'] ?>" required>
                                <span class="vote-check" aria-hidden="true"></span>
                                <span class="vote-label"><?= esc($option['optionText']) ?></span>
                            </label>
                        <?php endforeach ?>

                        <button type="submit" class="btn-primary btn-vote">Glasaj</button>
                    </form>
                </section>
            <?php elseif ($poll['status'] === 'closed'): ?>
                <div class="notice">
                    <strong>Glasanje je završeno.</strong>
                    Glasanje više nije moguće, a konačni rezultati su prikazani ispod.
                </div>
            <?php elseif ($votedOptionId !== null): ?>
                <div class="notice">
                    <strong>Već ste glasali u ovom glasanju.</strong>
                    Tvoj izbor je označen u rezultatima ispod.
                </div>
            <?php endif ?>

            <!-- RESULTS -->
            <section class="detail-block">
                <h2><?= $poll['status'] === 'active' ? 'Trenutni rezultati' : 'Konačni rezultati' ?></h2>

                <ul class="results">
                    <?php foreach ($poll['options'] as $option): ?>
                        <li class="result<?= $option['isLeading'] ? ' leading' : '' ?>">
                            <div class="result-label">
                                <span>
                                    <?= esc($option['optionText']) ?>
                                    <?php if ($option['isLeading'] && $poll['status'] === 'closed'): ?>
                                        <span class="winner-badge">Pobjednik</span>
                                    <?php endif ?>
                                    <?php if ($votedOptionId === (int) $option['id']): ?>
                                        <span class="your-vote-badge">Tvoj glas</span>
                                    <?php endif ?>
                                </span>
                                <span class="result-numbers"><?= $option['votes'] ?> glasova</span>
                            </div>
                            <div class="progress">
                                <div class="progress-fill" style="width: <?= $option['percent'] ?>%;"></div>
                            </div>
                        </li>
                    <?php endforeach ?>
                </ul>
            </section>
        </article>

    </main>

    <footer>
        <strong>TvojGlas</strong> — Jer svaki glas zaslužuje da se čuje.
    </footer>

</body>

</html>
