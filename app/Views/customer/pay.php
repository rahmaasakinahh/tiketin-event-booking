<?= $this->extend('layouts/base') ?>
<?= $this->section('content') ?>
<section class="section reveal">
    <div class="panel reveal">
        <div class="section-head">
            <div>
                <span class="eyebrow">demo payment</span>
                <h1>TIKETIN Pay — Simulasi</h1>
                <p>Jangan melakukan transfer sungguhan. Halaman ini hanya untuk kebutuhan latihan lokal.</p>
            </div>
        </div>

        <div class="summary-grid">
            <div class="list-card">
                <div class="mini-card">
                    <p><strong><?= esc($p['payment_method']) ?></strong></p>
                    <p class="small">Nominal: <?= rupiah($p['amount']) ?></p>
                    <p class="small">Referensi: <?= esc($p['payment_reference']) ?></p>
                </div>
                <div class="section timer-box">Batas bayar <span id="timer" class="countdown" data-end="<?= strtotime($p['expired_at']) ?>"></span></div>
                <div class="section"><a class="btn-secondary" href="<?= site_url('customer/bookings/' . $p['booking_code']) ?>">Kembali ke pesanan</a></div>
            </div>

            <div class="list-card">
                <?php if ($qr): ?>
                    <div class="qr-box"><img width="170" src="<?= esc($qr) ?>" alt="QR demo bukan untuk pembayaran"></div>
                <?php endif ?>

                <?php if ($p['payment_status'] === 'pending' && $p['booking_status'] === 'pending' && ENVIRONMENT !== 'production' && filter_var(env('payment.demo', false), FILTER_VALIDATE_BOOLEAN)): ?>
                    <div class="inline-actions section">
                        <form method="post" action="<?= site_url('customer/pay/' . $p['payment_reference'] . '/simulate') ?>">
                            <?= csrf_field() ?>
                            <button class="btn-primary" name="status" value="paid">Simulasi berhasil</button>
                            <button class="btn-danger" name="status" value="failed">Simulasi gagal</button>
                        </form>
                    </div>
                <?php endif ?>
            </div>
        </div>
    </div>
</section>
<script>
const el=document.getElementById('timer');
function tick(){let s=Math.max(0,Number(el.dataset.end)-Math.floor(Date.now()/1000));el.textContent=Math.floor(s/60)+':'+String(s%60).padStart(2,'0');}
tick();setInterval(tick,1000);
</script>
<?= $this->endSection() ?>
