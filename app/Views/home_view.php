<!DOCTYPE html>
<html lang="cnr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Početna - TvojGlas</title>

    <link rel="icon"
        href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='20' fill='%23176bce'/%3E%3Cpath d='M25 52 L43 70 L77 32' fill='none' stroke='white' stroke-width='10' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E">

    <link rel="stylesheet" href="<?= base_url('assets/css/home_view_style.css') ?>">
</head>

<body>

    <header>
        <div class="logo">
            <a href="<?= base_url('/') ?>">
                <span class="tvoj">Tvoj</span><span class="glas">Glas</span>
            </a>
        </div>

        <nav class="nav-buttons">
            <a href="<?= base_url('home') ?>" class="nav-link active" aria-current="page">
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

    <main class="page">

        <!-- HERO -->
        <section class="hero">
            <div class="hero-text">
                <div class="tag">SVAKI GLAS JE VAŽAN</div>

                <h1>
                    Zdravo, <?= esc(session()->get('fullName')) ?>!<br>
                    <span>Zajedno odlučujemo.</span>
                </h1>

                <p>
                    Tvoje mišljenje oblikuje fakultet na kojem studiraš. Pregledaj
                    aktivna glasanja, iskaži svoj stav i prati rezultate odluka
                    koje smo zajedno donijeli.
                </p>
            </div>

            <!-- Decorative illustration: a ballot box surrounded by students. -->
            <svg class="hero-image" viewBox="0 0 240 200" aria-hidden="true">
                <circle cx="120" cy="100" r="92" fill="#f4f8ff" />

                <!-- students -->
                <circle cx="52" cy="78" r="13" fill="#55b8ff" />
                <path d="M30 128 a22 22 0 0 1 44 0 z" fill="#55b8ff" />
                <circle cx="188" cy="78" r="13" fill="#55b8ff" />
                <path d="M166 128 a22 22 0 0 1 44 0 z" fill="#55b8ff" />

                <!-- ballot -->
                <rect x="94" y="30" width="52" height="64" rx="6" fill="#ffffff" stroke="#1769c2" stroke-width="4" />
                <path d="M106 62 l10 10 l18 -20" fill="none" stroke="#1769c2" stroke-width="6"
                    stroke-linecap="round" stroke-linejoin="round" />

                <!-- ballot box -->
                <rect x="70" y="88" width="100" height="74" rx="10" fill="#123b82" />
                <rect x="96" y="96" width="48" height="6" rx="3" fill="#0b1f4d" />
                <text x="120" y="138" text-anchor="middle" font-family="Arial, Helvetica, sans-serif"
                    font-size="18" font-weight="800" fill="#ffffff">GLAS</text>
            </svg>
        </section>

        <?php if (session('success')): ?>
            <div class="alert alert-success"><?= esc(session('success')) ?></div>
        <?php endif ?>

        <!-- ADMIN OVERVIEW -->
        <?php if ($isAdmin): ?>
            <section class="admin-bar">
                <dl class="stats">
                    <div class="stat">
                        <dt>Ukupno glasanja</dt>
                        <dd><?= count($activePolls) + count($closedPolls) ?></dd>
                    </div>
                    <div class="stat">
                        <dt>Aktivna</dt>
                        <dd><?= count($activePolls) ?></dd>
                    </div>
                    <div class="stat">
                        <dt>Zatvorena</dt>
                        <dd><?= count($closedPolls) ?></dd>
                    </div>
                </dl>

                <a href="<?= base_url('polls/create') ?>" class="btn-primary btn-create">
                    + Kreiraj glasanje
                </a>
            </section>
        <?php endif ?>

        <?php
        // Section heading => polls in that section (active first, closed after).
        $sections = [
            'Aktivna glasanja'   => $activePolls,
            'Zatvorena glasanja' => $closedPolls,
        ];
        ?>

        <?php foreach ($sections as $heading => $polls): ?>
            <section class="poll-section">
                <h2><?= $heading ?> <span class="count"><?= count($polls) ?></span></h2>

                <?php if (empty($polls)): ?>
                    <p class="empty-message">Trenutno nema glasanja u ovoj kategoriji.</p>
                <?php else: ?>
                    <div class="poll-grid">
                        <?php foreach ($polls as $poll): ?>
                            <!-- The wrapper holds the card link and, for admins, the delete form
                                 (a form cannot be placed inside a link). -->
                            <div class="poll-card-wrap">
                                <!-- The whole card is a link to the poll's detail page. -->
                                <a href="<?= base_url('polls/' . $poll['id']) ?>" class="poll-card">
                                    <?php if ($poll['status'] === 'active'): ?>
                                        <span class="poll-status active">AKTIVNO</span>
                                    <?php else: ?>
                                        <span class="poll-status closed">ZATVORENO</span>
                                    <?php endif ?>
    
                                    <h3><?= esc($poll['title']) ?></h3>
    
                                    <p class="poll-description"><?= esc($poll['description']) ?></p>
    
                                    <ul class="results">
                                        <?php foreach ($poll['options'] as $option): ?>
                                            <li class="result<?= $option['isLeading'] ? ' leading' : '' ?>">
                                                <div class="result-label">
                                                    <span><?= esc($option['optionText']) ?></span>
                                                    <span class="result-numbers"><?= $option['votes'] ?> glasova</span>
                                                </div>
                                                <div class="progress">
                                                    <div class="progress-fill" style="width: <?= $option['percent'] ?>%;"></div>
                                                </div>
                                            </li>
                                        <?php endforeach ?>
                                    </ul>
    
                                    <div class="poll-footer">
                                        <span class="total-votes">Ukupno glasalo: <strong><?= $poll['totalVotes'] ?></strong> studenata</span>
                                        <span class="btn-secondary btn-small">Pogledaj glasanje</span>
                                    </div>
                                </a>
    
                                <?php if ($isAdmin && $poll['status'] === 'closed'): ?>
                                    <!-- Only closed polls can be deleted (also checked in PollsController::delete()). -->
                                    <form class="card-delete-form" method="post"
                                        action="<?= base_url('polls/' . $poll['id'] . '/delete') ?>"
                                        onsubmit="return confirm('Da li sigurno želiš da obrišeš ovo glasanje? Biće trajno obrisane i sve opcije i svi glasovi. Ova radnja se ne može poništiti.');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn-delete-icon" title="Obriši glasanje" aria-label="Obriši glasanje">
                                            <!-- Trash can icon -->
                                            <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M3 6h18" />
                                                <path d="M8 6V4h8v2" />
                                                <path d="M19 6l-1 14H6L5 6" />
                                                <path d="M10 11v6M14 11v6" />
                                            </svg>
                                        </button>
                                    </form>
                                <?php endif ?>
                            </div>
                        <?php endforeach ?>
                    </div>
                <?php endif ?>
            </section>
        <?php endforeach ?>

    </main>

    <footer>
        <strong>TvojGlas</strong> — Jer svaki glas zaslužuje da se čuje.
    </footer>

</body>

</html>
