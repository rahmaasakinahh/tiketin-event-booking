<?= $this->extend('layouts/base') ?>
<?= $this->section('content') ?>
<section class="section reveal">
    <div class="section-head">
        <div>
            <span class="eyebrow">my tickets</span>
            <h1>Tiket saya</h1>
            <p>Setiap tiket punya QR code unik dan hanya bisa digunakan satu kali saat check-in.</p>
        </div>
    </div>

    <?php if(!$rows): ?><div class="panel">Belum ada tiket. <a class="text-link" href="<?= site_url('events') ?>">Jelajahi event</a></div><?php endif ?><div class="ticket-listing">
        <?php foreach ($rows as $t): ?>
            <article class="panel mini-card reveal">
                <div class="row-between">
                    <div>
                        <h3><a href="<?= site_url('customer/tickets/' . $t['ticket_code']) ?>"><?= esc($t['event_name']) ?></a></h3>
                        <p class="small"><?= esc($t['attendee_name']) ?></p>
                    </div>
                    <span class="status-pill <?= esc($t['status']) ?>"><?= esc(status_text($t['status'])) ?></span>
                </div>
            </article>
        <?php endforeach ?>
    </div>
</section>
<?= $this->endSection() ?>
