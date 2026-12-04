<?= $this->extend('layouts/base') ?>
<?= $this->section('content') ?>
<section class="section reveal">
    <div class="section-head">
        <div>
            <span class="eyebrow">my bookings</span>
            <h1>Pesanan saya</h1>
            <p>Semua booking yang kamu buat tampil di sini, lengkap dengan status pembayaran dan link lanjut proses.</p>
        </div>
    </div>

    <?php if(!$rows): ?><div class="panel">Belum ada pesanan. <a class="text-link" href="<?= site_url('events') ?>">Cari event</a></div><?php endif ?><div class="booking-list">
        <?php foreach ($rows as $b): ?>
            <article class="panel mini-card reveal">
                <div class="row-between">
                    <div>
                        <span class="ticket-code"><?= esc($b['booking_code']) ?></span>
                        <h3><a href="<?= site_url('customer/bookings/' . $b['booking_code']) ?>"><?= esc($b['event_name']) ?></a></h3>
                        <p class="text-muted"><?= rupiah($b['total_amount']) ?></p>
                    </div>
                    <span class="status-pill <?= esc($b['status']) ?>"><?= esc(status_text($b['status'])) ?></span>
                </div>
            </article>
        <?php endforeach ?>
    </div>
</section>
<?= $this->endSection() ?>
