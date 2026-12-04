<?= $this->extend('layouts/base') ?>
<?= $this->section('content') ?>

<section class="hero reveal" aria-label="TIKETIN live experience">
  <div class="hero-shell final-hero">
    <div class="hero-grid">
      <div class="hero-copy">
        <span class="eyebrow"><span class="live-dot"></span> YOUR NEXT LIVE EXPERIENCE</span>
        <h1>GOOD NIGHTS.<br><em>LOUDER</em><br>MEMORIES.</h1>
        <p>Dari intimate gigs sampai festival besar. Temukan acara favoritmu, amankan tiket, dan jadi bagian dari keramaian.</p>
        <form class="hero-search" action="<?= site_url('events') ?>" method="get"><input name="q" aria-label="Cari event" placeholder="Cari konser, festival, atau venue..."><button class="btn-primary">Cari event <span aria-hidden="true">↗</span></button></form>
        <div class="hero-actions"><a class="btn-secondary" href="#featured-events">Lihat event pilihan ↓</a></div>
      </div>
      <div class="hero-visual"><div class="spotlight-card">
        <?php $hero = $events[0] ?? null; if ($hero): ?>
          <div class="chip-row"><span class="chip">ON THE RADAR</span><span class="chip"><?= esc($hero['city']) ?></span></div>
          <a class="spotlight-poster" href="<?= site_url('events/'.$hero['slug']) ?>"><img src="<?= esc(poster_url($hero)) ?>" alt="<?= esc($hero['event_name']) ?>"></a>
          <a class="hero-ticket" href="<?= site_url('events/'.$hero['slug']) ?>"><span class="tiny">FEATURED / 01</span><h3><?= esc($hero['event_name']) ?></h3><p><?= daylabel($hero['event_date']) ?> · <?= esc($hero['venue']) ?></p><div class="equalizer" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span><span></span></div></a>
        <?php endif ?>
      </div></div>
    </div>
    <div class="marquee" aria-hidden="true"><div class="marquee-track"><?php for($i=0;$i<2;$i++): ?><span>FEEL THE BASS</span><span>LIVE MUSIC</span><span>NO BAD NIGHTS</span><span>FESTIVAL SEASON</span><span>MEET YOU AT THE FRONT ROW</span><?php endfor ?></div></div>
  </div>
</section>
<section class="section reveal"><div class="section-head"><div><span class="kicker">01 / Find your scene</span><h2>What's your scene?</h2></div></div><div class="category-strip"><?php foreach($categories as $i=>$c): ?><a class="scene-link" href="<?= site_url('events').'?category='.(int)$c['id'] ?>"><small>0<?= $i+1 ?> /</small><strong><?= esc($c['category_name']) ?></strong><span aria-hidden="true">↗</span></a><?php endforeach ?></div></section>
<section class="section reveal" id="featured-events">
    <div class="section-head">
        <div>
            <span class="eyebrow">featured events</span>
            <h2>On the radar.</h2>
            <p>Acara pilihan yang bisa kamu jelajahi sekarang.</p>
        </div>
        <a class="btn-secondary" href="<?= site_url('events') ?>">Lihat semua event</a>
    </div>

    <div class="carousel-toolbar"><button type="button" class="btn-secondary" data-carousel-prev aria-label="Event sebelumnya">←</button><button type="button" class="btn-secondary" data-carousel-next aria-label="Event berikutnya">→</button></div><div class="events-grid event-carousel" data-carousel tabindex="0" aria-label="Event pilihan">
        <?php foreach ($events as $e): ?>
            <article class="card event-card reveal">
                <a class="event-card__poster" href="<?= site_url('events/' . $e['slug']) ?>">
                    <span class="event-card__badge"><?= esc($e['category_name']) ?></span>
                    <img src="<?= esc(poster_url($e)) ?>" alt="<?= esc($e['event_name']) ?>">
                </a>
                <div class="event-card__body">
                    <div>
                        <h3><a href="<?= site_url('events/' . $e['slug']) ?>"><?= esc($e['event_name']) ?></a></h3>
                        <div class="event-meta">
                            <span><?= daylabel($e['event_date']) ?></span>
                            <span><?= esc($e['city']) ?></span>
                        </div>
                    </div>
                    <div class="price-row">
                        <strong><?= rupiah($e['min_price']) ?></strong>
                        <a class="btn-secondary" href="<?= site_url('events/' . $e['slug']) ?>">Detail</a>
                    </div>
                </div>
            </article>
        <?php endforeach ?>
    </div>
</section>
<?= $this->endSection() ?>
