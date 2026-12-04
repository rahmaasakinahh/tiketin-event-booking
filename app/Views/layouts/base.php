<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'TIKETIN') ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/ticketin.css') ?>">
</head>
<body>
<div class="app-shell">
    <div class="bg-grid"></div>
    <div class="bg-noise"></div>
    <div class="bg-glow"></div>

    <header class="site-header">
        <div class="container header-row">
            <a class="brand" href="<?= site_url('/') ?>">
                <span class="brand-mark"></span>
                <span class="brand-copy">
                    <strong>TIKETIN</strong>
                    <span>live ticket experience</span>
                </span>
            </a>

            <button class="nav-toggle" type="button" data-nav-toggle aria-expanded="false">Menu</button>

            <nav class="nav-main" data-nav>
                <a href="<?= site_url('/') ?>">Beranda</a>
                <a href="<?= site_url('events') ?>">Jelajahi event</a>
                <?php if (session('uid')): ?>
                    <a href="<?= site_url(current_role() === 'customer' ? 'customer/dashboard' : 'manage') ?>">Dashboard</a>
                    <?php if (current_role() === 'customer'): ?>
                        <a href="<?= site_url('customer/bookings') ?>">Pesanan</a>
                        <a href="<?= site_url('customer/tickets') ?>">Tiket saya</a>
                    <?php endif ?>
                    <a href="<?= site_url('profile') ?>">Profil</a>
                    <form method="post" action="<?= site_url('logout') ?>">
                        <?= csrf_field() ?>
                        <button type="submit">Keluar</button>
                    </form>
                <?php else: ?>
                    <a href="<?= site_url('login') ?>">Masuk</a>
                    <a class="nav-cta" href="<?= site_url('register') ?>">Daftar sekarang</a>
                <?php endif ?>
            </nav>
        </div>
    </header>

    <main class="site-main">
        <div class="container">


            <div class="alerts">
                <?php foreach (['success', 'error'] as $k): ?>
                    <?php if (session()->getFlashdata($k)): ?>
                        <p class="notice"><?= esc(session()->getFlashdata($k)) ?></p>
                    <?php endif ?>
                <?php endforeach ?>

                <?php foreach ((array) session()->getFlashdata('errors') as $error): ?>
                    <p class="notice"><?= esc($error) ?></p>
                <?php endforeach ?>
            </div>

            <?= $this->renderSection('content') ?>
        </div>
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-card row-between">
                <div>
                    <strong>TIKETIN</strong>
                    <p class="small">Temukan acara. Pesan tiket. Rasakan pengalaman live.</p>
                </div>
                <span class="small">TIKETIN · Live ticket experience</span>
            </div>
        </div>
    </footer>
</div>
<script src="<?= base_url('assets/ticketin.js') ?>"></script>
</body>
</html>
