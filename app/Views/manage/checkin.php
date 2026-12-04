<?= $this->extend('layouts/base') ?><?= $this->section('content') ?>
<?= $this->include('manage/nav') ?>
<section class="control-heading"><span class="kicker">TIKETIN / Gate operations</span><h1>Gate control<span class="live-dot"></span></h1><p class="text-muted">Validasi akses masuk dan pantau kedatangan peserta.</p></section>
<?php if(!$event): ?>
<div class="events-grid"><?php foreach($events as $e): ?><article class="panel"><img class="gate-poster" src="<?= esc(poster_url($e)) ?>" alt=""><p class="kicker"><?= esc($e['city']) ?> / <?= daylabel($e['event_date']) ?></p><h3><?= esc($e['event_name']) ?></h3><a class="btn-primary" href="<?= site_url('manage/checkin/'.$e['id']) ?>">Buka gate</a></article><?php endforeach ?></div>
<?php if(!$events): ?><p class="panel">Belum ada acara terbit dalam lingkup aksesmu.</p><?php endif ?>
<?php else: ?>
<div class="row-between"><div><h2><?= esc($event['event_name']) ?></h2><p class="small"><?= daylabel($event['event_date']) ?> · <?= esc($event['venue']) ?></p></div><a class="btn-secondary" href="<?= site_url('manage/checkin') ?>">Ganti acara</a></div>
<div class="control-stats"><?php foreach($stats as $label=>$v): ?><div class="stat-box"><span><?= esc($label) ?></span><strong><?= (int)$v ?></strong></div><?php endforeach ?></div>
<?php $r=session()->getFlashdata('scan_result'); ?>
<?php if($r): ?><div class="scan-result <?= $r['result']==='accepted'?'accepted':'rejected' ?>" role="status"><span class="kicker">Hasil validasi</span><h2><?= esc($r['message']) ?></h2><?php if($r['attendee']): ?><p><?= esc($r['attendee']) ?></p><?php endif ?></div><?php endif ?>
<div class="summary-grid section">
<section class="panel"><div class="row-between"><h2>Scan pass</h2><span class="status-pill <?= $open?'valid':'expired' ?>"><?= $open?'Gate open':'Gate closed' ?></span></div>
<?php if($open): ?><div id="gate-camera" class="gate-camera"><div class="scan-target"><i></i><span>QR / ACCESS</span></div><video id="gate-video" playsinline muted hidden></video><div id="qr-reader" hidden></div></div>
<div class="inline-actions section"><button type="button" class="btn-secondary" id="camera-start">Aktifkan kamera</button><button type="button" class="btn-secondary" id="camera-stop" hidden>Matikan kamera</button></div><p id="camera-message" class="small" aria-live="polite">Gunakan kamera atau masukkan kode tiket di bawah.</p>
<form id="gate-form" method="post" action="<?= site_url('manage/checkin/'.$event['id']) ?>"><?= csrf_field() ?><label class="field"><span>Kode tiket / token QR</span><input id="gate-code" name="code" maxlength="128" required autocomplete="off" placeholder="ETK-…"></label><button class="btn-primary" type="submit">Validasi & check-in</button></form>
<p class="small">Kamera membutuhkan izin browser. Kode manual tetap dapat digunakan tanpa kamera.</p>
<script src="<?= base_url('assets/checkin.js') ?>" defer></script>
<?php else: ?><p class="notice">Gate belum dibuka. Admin dapat mengatur jam pembukaan pada Pengaturan; hanya acara terbit dapat menerima check-in.</p><?php endif ?></section>
<section class="panel"><h2>Riwayat scan</h2><p class="small">50 pemindaian terakhir untuk acara ini.</p><div class="table-scroll"><table class="control-table"><thead><tr><th>Waktu</th><th>Peserta</th><th>Petugas</th><th>Hasil</th></tr></thead><tbody><?php foreach($history as $h): ?><tr><td><?= stamp($h['checkin_time']) ?></td><td><?= esc($h['attendee']??'—') ?></td><td><?= esc($h['officer']) ?></td><td><span class="status-pill <?= $h['status']==='accepted'?'valid':'invalid' ?>"><?= esc(status_text($h['status'])) ?></span></td></tr><?php endforeach ?><?php if(!$history): ?><tr><td colspan="4">Belum ada pemindaian.</td></tr><?php endif ?></tbody></table></div></section></div>
<?php endif ?>
<?= $this->endSection() ?>
