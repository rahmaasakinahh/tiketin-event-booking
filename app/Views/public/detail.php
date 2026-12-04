<?= $this->extend('layouts/base') ?>
<?= $this->section('content') ?>
<section class="section reveal">
    <div class="event-detail">
        <div class="poster-frame reveal">
            <img src="<?= esc(poster_url($e)) ?>" alt="<?= esc($e['event_name']) ?>">
        </div>

        <div class="panel detail-shell reveal">
            <span class="eyebrow"><?= esc($e['category_name']) ?></span>
            <h1><?= esc($e['event_name']) ?></h1>
            <p class="lead"><?= esc($e['description']) ?></p>

            <div class="chip-row">
                <span class="chip"><?= daylabel($e['event_date']) ?></span>
                <span class="chip"><?= esc($e['venue']) ?></span>
                <span class="chip"><?= esc($e['city']) ?></span>
                <span class="chip">mulai <?= rupiah($e['min_price']) ?></span>
            </div>

            <hr class="sep">

            <form action="<?= site_url('customer/checkout') ?>" method="get" data-ticket-select>
                <input type="hidden" name="event" value="<?= $e['id'] ?>">

                <div class="ticket-list">
                    <?php foreach ($tiers as $t): ?>
                        <article class="ticket-tier reveal">
                            <div>
                                <h3><?= esc($t['ticket_name']) ?></h3>
                                <p class="small"><?= rupiah($t['price']) ?> · tersedia <?= available($t) ?> tiket</p>
                                <small><?= ticket_open($t) ? 'Tiket aktif dan siap dibeli.' : 'Penjualan tiket belum dibuka atau sudah habis.' ?></small>
                            </div>
                            <div class="ticket-qty">
                                <label class="field">
                                    <span class="fieldset-title">Jumlah</span>
                                    <input type="number" data-ticket-price="<?= (int)$t['price'] ?>" name="qty[<?= $t['id'] ?>]" min="0" max="<?= ticket_open($t) ? min(available($t), $t['max_per_order']) : 0 ?>" value="0" <?= ticket_open($t) ? '' : 'disabled' ?>>
                                </label>
                            </div>
                        </article>
                    <?php endforeach ?>
                </div>

                <div class="total-box section"><span>Subtotal tiket (belum termasuk biaya layanan)</span><strong data-ticket-total>Rp0</strong></div><div class="inline-actions section">
                    <button class="btn-primary" type="submit">Lanjut ke checkout</button>
                    <a class="btn-secondary" href="<?= site_url('events') ?>">Kembali ke katalog</a>
                </div>
            </form>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
