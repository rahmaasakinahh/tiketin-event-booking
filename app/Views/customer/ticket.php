<?= $this->extend('layouts/base') ?>
<?= $this->section('content') ?>
<section class="section reveal">
    <div class="panel qr-ticket reveal">
        <div>
            <span class="eyebrow">e-ticket</span>
            <h1><?= esc($t['event_name']) ?></h1>
            <p class="lead"><?= esc($t['attendee_name']) ?> · <?= esc($t['ticket_name']) ?></p>
            <div class="chip-row">
                <span class="chip"><?= esc($t['ticket_code']) ?></span>
                <span class="chip"><?= esc(status_text($t['status'])) ?></span>
                <span class="chip"><?= daylabel($t['event_date']) ?></span>
                <span class="chip"><?= esc($t['venue']) ?></span>
            </div>
            <div class="section">
                <a class="btn-primary" href="<?= site_url('customer/tickets/' . $t['ticket_code'] . '/pdf') ?>">Unduh e-ticket PDF</a>
            </div>
        </div>

        <div class="qr-box">
            <img width="220" src="<?= esc($qr) ?>" alt="QR tiket">
        </div>
    </div>
</section>
<?= $this->endSection() ?>
