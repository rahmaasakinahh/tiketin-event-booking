<?= $this->extend('layouts/base') ?>
<?= $this->section('content') ?>
<section class="section reveal">
    <div class="section-head">
        <div>
            <span class="eyebrow">checkout zone</span>
            <h1>Checkout: <?= esc($e['event_name']) ?></h1>
            <p>Pastikan detail pemesan dan nama peserta sudah benar sebelum booking dibuat.</p>
        </div>
    </div>

    <form method="post" action="<?= site_url('customer/bookings') ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="event_id" value="<?= $e['id'] ?>">

        <div class="summary-grid">
            <div class="panel form-card reveal">
                <span class="kicker">ringkasan pesanan</span>
                <div class="order-lines">
                    <?php foreach ($lines as $l): ?>
                        <input type="hidden" name="qty[<?= $l['id'] ?>]" value="<?= $l['qty'] ?>">
                        <div class="line-item">
                            <span><?= esc($l['ticket_name']) ?> × <?= $l['qty'] ?></span>
                            <strong><?= rupiah($l['price'] * $l['qty']) ?></strong>
                        </div>
                    <?php endforeach ?>
                </div>
                <div class="total-box section">
                    <div class="line-item"><span>Subtotal</span><strong><?= rupiah($total) ?></strong></div>
                    <div class="line-item"><span>Biaya layanan</span><strong><?= rupiah($fee) ?></strong></div>
                    <div class="line-item"><span>Total</span><strong><?= rupiah($total + $fee) ?></strong></div>
                </div>
            </div>

            <div class="panel form-card reveal">
                <span class="kicker">data pemesan</span>
                <div class="form-grid">
                    <label class="field"><span>Nama pemesan</span><input name="customer_name" value="<?= esc($u['name']) ?>" required></label>
                    <label class="field"><span>Email</span><input type="email" name="customer_email" value="<?= esc($u['email']) ?>" required></label>
                    <label class="field"><span>Telepon</span><input name="customer_phone" value="<?= esc($u['phone']) ?>" required></label>
                </div>
            </div>
        </div>

        <div class="panel form-card section reveal">
            <span class="kicker">data peserta</span>
            <div class="form-grid two">
                <?php $i = 0; foreach ($lines as $l): for ($j = 0; $j < $l['qty']; $j++): ?>
                    <label class="field">
                        <span>Peserta <?= ++$i ?> · <?= esc($l['ticket_name']) ?></span>
                        <input name="attendees[]" required maxlength="100">
                    </label>
                <?php endfor; endforeach ?>
            </div>

            <label class="field section">
                <span>
                    <input type="checkbox" name="terms" value="1" required>
                    Saya menyetujui ketentuan transaksi demo.
                </span>
            </label>

            <div class="inline-actions">
                <button class="btn-primary" type="submit">Buat booking</button>
                <a class="btn-secondary" href="<?= site_url('events/' . $e['slug']) ?>">Kembali ke detail event</a>
            </div>
        </div>
    </form>
</section>
<?= $this->endSection() ?>
