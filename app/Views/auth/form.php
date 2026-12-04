<?= $this->extend('layouts/base') ?>
<?= $this->section('content') ?>
<div class="auth-wrap reveal">
    <section class="panel auth-card">
        <span class="eyebrow"><?= $mode === 'register' ? 'join the crowd' : 'secure access' ?></span>
        <h1><?= esc($title) ?></h1>
        <p class="text-muted">Kelola akun dan akses tiketmu dengan aman.</p>

        <?php $action = match ($mode) {
            'login' => 'auth/login',
            'register' => 'auth/register',
            'forgot' => 'forgot',
            'reset' => 'reset/' . $token,
        }; ?>

        <form class="form-grid" method="post" action="<?= site_url($action) ?>">
            <?= csrf_field() ?>
            <?php if ($mode === 'register'): ?>
                <div class="form-grid two">
                    <label class="field">
                        <span>Nama</span>
                        <input name="name" value="<?= old('name') ?>" required>
                    </label>
                    <label class="field">
                        <span>Telepon</span>
                        <input name="phone" value="<?= old('phone') ?>" required>
                    </label>
                </div>
            <?php endif ?>

            <?php if ($mode !== 'reset'): ?>
                <label class="field">
                    <span>Email</span>
                    <input type="email" name="email" value="<?= old('email') ?>" required>
                </label>
            <?php endif ?>

            <?php if ($mode !== 'forgot'): ?>
                <label class="field">
                    <span>Password</span>
                    <input type="password" name="password" required>
                </label>
            <?php endif ?>

            <?php if (in_array($mode, ['register', 'reset'], true)): ?>
                <label class="field">
                    <span>Konfirmasi password</span>
                    <input type="password" name="confirm" required>
                </label>
            <?php endif ?>

            <button class="btn-primary" type="submit"><?= esc($title) ?></button>
        </form>

        <div class="inline-actions section">
            <?php if ($mode !== 'forgot'): ?>
                <a class="btn-secondary" href="<?= site_url('forgot') ?>">Lupa password</a>
            <?php endif ?>
            <?php if ($mode === 'login'): ?>
                <a class="btn-secondary" href="<?= site_url('register') ?>">Belum punya akun</a>
            <?php endif ?>
        </div>
    </section>
</div>
<?= $this->endSection() ?>
