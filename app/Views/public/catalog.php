<?= $this->extend('layouts/base') ?>
<?= $this->section('content') ?>
<section class="section reveal">
    <div class="section-head">
        <div>
            <span class="eyebrow">discover events</span>
            <h1>Jelajahi semua event</h1>
            <p>Gunakan filter untuk menemukan acara berdasarkan kategori, kota, harga, dan tanggal.</p>
        </div>
    </div>

    <div class="filter-layout">
        <aside class="panel filter-form reveal">
            <form method="get">
                <div class="field">
                    <label for="q">Cari event</label>
                    <input id="q" name="q" value="<?= esc($q) ?>" placeholder="Nama event, venue, atau keyword">
                </div>

                <div class="field">
                    <label for="category">Kategori</label>
                    <select id="category" name="category">
                        <option value="0">Semua kategori</option>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= $cat == $c['id'] ? 'selected' : '' ?>><?= esc($c['category_name']) ?></option>
                        <?php endforeach ?>
                    </select>
                </div>

                <div class="field">
                    <label for="city">Kota</label>
                    <input id="city" name="city" value="<?= esc($city) ?>" placeholder="Contoh: Surabaya">
                </div>

                <div class="field">
                    <label for="price">Harga maksimum</label>
                    <input id="price" type="number" min="0" name="price" value="<?= esc((string) ($price ?? '')) ?>" placeholder="0 untuk event gratis">
                </div>

                <div class="field">
                    <label for="date">Mulai tanggal</label>
                    <input id="date" type="date" name="date" value="<?= esc((string) ($date ?? '')) ?>">
                </div>

                <div class="inline-actions">
                    <button class="btn-primary" type="submit">Terapkan filter</button>
                    <a class="btn-secondary" href="<?= site_url('events') ?>">Reset</a>
                </div>
            </form>
        </aside>

        <div>
            <?php if(!$events): ?><div class="panel"><h2>Belum ada event yang cocok.</h2><p>Coba ubah pencarian atau filter.</p><a class="btn-secondary" href="<?= site_url('events') ?>">Lihat semua event</a></div><?php endif ?><div class="events-grid catalog-grid">
                <?php foreach ($events as $e): ?>
                    <article class="card event-card reveal">
                        <a class="event-card__poster" href="<?= site_url('events/' . $e['slug']) ?>">
                            <span class="event-card__badge"><?= esc($e['category_name']) ?></span>
                            <img src="<?= esc(poster_url($e)) ?>" alt="<?= esc($e['event_name']) ?>">
                        </a>
                        <div class="event-card__body">
                            <div>
                                <h3><a href="<?= site_url('events/' . $e['slug']) ?>"><?= esc($e['event_name']) ?></a></h3>
                                <div class="meta-list">
                                    <span><?= daylabel($e['event_date']) ?></span>
                                    <span><?= esc($e['venue']) ?></span>
                                    <span><?= esc($e['city']) ?></span>
                                </div>
                            </div>
                            <div class="price-row">
                                <strong><?= rupiah($e['min_price']) ?></strong>
                                <a class="btn-secondary" href="<?= site_url('events/' . $e['slug']) ?>">Pesan tiket</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach ?>
            </div>

            <div class="section">
                <?= $pager->links() ?>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
