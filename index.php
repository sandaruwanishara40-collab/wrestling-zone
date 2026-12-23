<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Home';
$videos = get_videos($pdo, null, 8);
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="hero-copy">
    <p class="eyebrow">THE WORLD OF WRESTLING</p>
    <h1>EVERY MATCH.<br><span>EVERY MOMENT.</span></h1>
    <p>Discover wrestling videos, follow match updates and build your own collection.</p>
    <a class="btn" href="videos.php">Explore videos</a>
  </div>
  <div class="hero-stamp">WZ</div>
</section>
<section class="section">
  <div class="section-head"><div><p class="eyebrow">YOUR NEXT WATCH</p><h2>Featured videos</h2></div><a class="text-link" href="videos.php">View all →</a></div>
  <div class="video-grid">
    <?php foreach ($videos as $video): ?>
      <?php include __DIR__ . '/includes/video_card.php'; ?>
    <?php endforeach; ?>
  </div>
</section>
<section class="section split-panel">
  <div><p class="eyebrow">FOLLOW THE ACTION</p><h2>Live match centre</h2><p>Read sample match updates and follow upcoming events. Connect a licensed data provider or publish verified updates through the admin panel.</p><a class="btn btn-outline" href="live.php">Open match centre</a></div>
  <div class="feature-box"><span class="live-dot"></span><strong>Match updates</strong><p>Text updates and results from the Wrestling Zone admin.</p></div>
</section>
<section class="section">
  <div class="section-head"><div><p class="eyebrow">OFFICIAL SOURCES</p><h2>Watch with official partners</h2></div></div>
  <div class="source-row"><div><h3>WWE</h3><p>Visit WWE for official news, video clips and viewing options.</p></div><a class="btn btn-outline" href="https://www.wwe.com/" target="_blank" rel="noopener noreferrer">WWE official site ↗</a></div>
  <div class="source-row"><div><h3>WWE on YouTube</h3><p>Find official highlights and videos published by WWE.</p></div><a class="btn btn-outline" href="https://www.youtube.com/@WWE" target="_blank" rel="noopener noreferrer">Official channel ↗</a></div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
