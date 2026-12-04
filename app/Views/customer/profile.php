<?= $this->extend('layouts/base') ?>
<?= $this->section('content') ?>
<section class="section reveal">
    <div class="section-head">
        <div>
            <span class="eyebrow">account center</span>
            <h1>Profil</h1>
            <p>Kelola identitas akun dan ubah password dari satu tempat.</p>
        </div>
    </div>

    <div class="summary-grid">
        <form class="panel form-card reveal" method="post" action="<?= site_url('profile') ?>">
            <?= csrf_field() ?>
            <span class="kicker">data utama</span>
            <div class="form-grid section">
                <label class="field"><span>Nama</span><input name="name" value="<?= esc($u['name']) ?>" required></label>
                <label class="field"><span>Telepon</span><input name="phone" value="<?= esc($u['phone']) ?>" required></label>
            </div>
            <button class="btn-primary">Simpan perubahan</button>
        </form>

        <form class="panel form-card reveal" method="post" action="<?= site_url('profile/password') ?>">
            <?= csrf_field() ?>
            <span class="kicker">security</span>
            <div class="form-grid section">
                <label class="field"><span>Password lama</span><input type="password" name="old" required></label>
                <label class="field"><span>Password baru</span><input type="password" name="password" required></label>
                <label class="field"><span>Konfirmasi</span><input type="password" name="confirm" required></label>
            </div>
            <button class="btn-primary">Ubah password</button>
        </form>
    </div>
</section>
<?= $this->endSection() ?>
