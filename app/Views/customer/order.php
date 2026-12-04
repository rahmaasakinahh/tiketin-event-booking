<?= $this->extend('layouts/base') ?>
<?= $this->section('content') ?>
<section class="section reveal">
    <div class="section-head">
        <div>
            <span class="eyebrow">booking details</span>
            <h1><?= esc($b['booking_code']) ?></h1>
            <p><?= esc($b['event_name']) ?></p>
        </div>
        <span class="status-pill <?= esc($b['status']) ?>"><?= esc(status_text($b['status'])) ?></span>
    </div>

    <div class="summary-grid">
        <div class="panel list-card reveal">
            <span class="kicker">item pesanan</span>
            <div class="order-lines">
                <?php foreach ($items as $i): ?>
                    <div class="line-item">
                        <span><?= esc($i['ticket_name']) ?> × <?= $i['quantity'] ?></span>
                        <strong><?= rupiah($i['subtotal']) ?></strong>
                    </div>
                <?php endforeach ?>
            </div>
            <div class="total-box section"><strong>Total <?= rupiah($b['total_amount']) ?></strong></div>

            <?php if ($b['status'] === 'pending'): ?>
                <div class="section">
                    <div class="timer-box">Batas bayar <span class="countdown"><?= stamp($b['expired_at']) ?></span></div>
                </div>

                <div class="stack-actions section">
                    <form method="post" action="<?= site_url('customer/bookings/' . $b['booking_code'] . '/payment') ?>">
                        <?= csrf_field() ?>
                        <div class="field">
                            <label for="method">Metode pembayaran</label>
                            <select id="method" name="method">
                                <?php foreach (['VA BCA', 'VA Mandiri', 'QRIS', 'E-Wallet', 'Transfer Bank'] as $m): ?>
                                    <option><?= esc($m) ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                        <button class="btn-primary">Bayar (demo)</button>
                    </form>

                    <form method="post" action="<?= site_url('customer/bookings/' . $b['booking_code'] . '/cancel') ?>">
                        <?= csrf_field() ?>
                        <button class="btn-danger">Batalkan booking</button>
                    </form>
                </div>
            <?php endif ?>
        </div>

        <div class="panel list-card reveal">
            <span class="kicker">pembayaran & tiket</span>
            <div class="list-stack">
                <?php foreach ($payments as $p): ?>
                    <div class="mini-card">
                        <div class="row-between">
                            <div>
                                <strong><?= esc($p['payment_method']) ?></strong>
                                <p class="small">Referensi: <?= esc($p['payment_reference']) ?></p>
                            </div>
                            <span class="status-pill <?= esc($p['payment_status']) ?>"><?= esc(status_text($p['payment_status'])) ?></span>
                        </div>
                        <?php if ($p['payment_status'] === 'pending' && $b['status'] === 'pending'): ?>
                            <div class="section"><a class="btn-secondary" href="<?= site_url('customer/pay/' . $p['payment_reference']) ?>">Lanjut bayar</a></div>
                        <?php endif ?>
                    </div>
                <?php endforeach ?>

                <?php if ($b['status'] === 'paid'): ?>
                    <a class="btn-secondary" href="<?= site_url('customer/bookings/' . $b['booking_code'] . '/receipt') ?>">Unduh bukti transaksi PDF</a>
                <?php endif ?>

                <?php foreach ($tickets as $t): ?>
                    <article class="mini-card">
                        <div class="row-between">
                            <div>
                                <strong><?= esc($t['attendee_name']) ?></strong>
                                <p class="small"><?= esc($t['ticket_code']) ?></p>
                            </div>
                            <a class="btn-secondary" href="<?= site_url('customer/tickets/' . $t['ticket_code']) ?>">Lihat tiket</a>
                        </div>
                    </article>
                <?php endforeach ?>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
