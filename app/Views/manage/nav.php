<nav class="control-nav" aria-label="Panel pengelola">
<a href="<?= site_url('manage') ?>">Control room</a>
<?php if(in_array(current_role(),['admin','organizer'],true)): ?>
<a href="<?= site_url('manage/events') ?>">Acara & tiket</a><a href="<?= site_url('manage/bookings') ?>">Booking</a><a href="<?= site_url('manage/payments') ?>">Pembayaran</a><a href="<?= site_url('manage/reports') ?>">Laporan</a>
<?php endif ?>
<?php if(current_role()==='admin'): ?>
<a href="<?= site_url('manage/categories') ?>">Kategori</a><a href="<?= site_url('manage/users') ?>">Pengguna</a><a href="<?= site_url('manage/assignments') ?>">Penugasan</a><a href="<?= site_url('manage/payment-logs') ?>">Webhook</a><a href="<?= site_url('manage/activity') ?>">Audit</a><a href="<?= site_url('manage/settings') ?>">Pengaturan</a>
<?php endif ?><a href="<?= site_url('manage/checkin') ?>">Check-in</a><a href="<?= site_url('profile') ?>">Profil</a>
</nav>
