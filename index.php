<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Grow Your Brand | BrightReach Digital';
include __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="container hero-grid">
    <div>
      <span class="eyebrow">DIGITAL GROWTH, MADE SIMPLE</span>
      <h1>Turn your ideas into <span>measurable growth.</span></h1>
      <p class="lead">We help ambitious businesses reach the right audience through smart strategy, creative content and performance-driven digital marketing.</p>
      <div class="hero-actions">
        <a class="btn" href="contact.php">Get a free consultation</a>
        <a class="btn btn-ghost" href="services.php">Explore services</a>
      </div>
      <div class="trust-row"><strong>Strategy</strong><i></i><strong>Creativity</strong><i></i><strong>Performance</strong></div>
    </div>
    <div class="hero-art">
      <div class="metric-card metric-one"><small>Campaign reach</small><b>248K+</b><span class="positive">↗ 32.8%</span></div>
      <div class="chart-card">
        <div class="chart-head"><span>Growth overview</span><b>+48.6%</b></div>
        <div class="bars"><i style="height:35%"></i><i style="height:48%"></i><i style="height:42%"></i><i style="height:66%"></i><i style="height:58%"></i><i style="height:83%"></i><i style="height:100%"></i></div>
        <div class="chart-labels"><span>Jan</span><span>Feb</span><span>Mar</span><span>Apr</span><span>May</span><span>Jun</span><span>Jul</span></div>
      </div>
      <div class="metric-card metric-two"><small>Qualified leads</small><b>1,840</b><span class="positive">↗ 18.2%</span></div>
      <div class="orb"></div>
    </div>
  </div>
</section>
<section class="section">
  <div class="container">
    <div class="section-heading"><span class="eyebrow">WHAT WE DO</span><h2>Everything you need to <span>grow online.</span></h2><p>Focused digital solutions designed around your business goals.</p></div>
    <div class="card-grid">
      <?php foreach (services() as $service): ?>
      <article class="service-card"><div class="service-icon"><?= e($service['icon']) ?></div><h3><?= e($service['name']) ?></h3><p><?= e($service['description']) ?></p><a href="services.php">Learn more →</a></article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<section class="section soft">
  <div class="container split">
    <div><span class="eyebrow">WHY BRIGHTREACH</span><h2>Good marketing is more than being seen.</h2><p class="lead">It is about connecting with the right people, earning trust and turning attention into action.</p><a class="btn" href="about.php">Meet the agency</a></div>
    <div class="benefit-list">
      <div><b>01</b><span><strong>Clear strategy</strong><small>Every campaign starts with goals, research and a plan.</small></span></div>
      <div><b>02</b><span><strong>Creative execution</strong><small>Distinctive content and experiences that make brands memorable.</small></span></div>
      <div><b>03</b><span><strong>Transparent reporting</strong><small>Understand what is working with meaningful performance insights.</small></span></div>
    </div>
  </div>
</section>
<section class="cta-band"><div class="container cta-inner"><div><span class="eyebrow">READY WHEN YOU ARE</span><h2>Let's make your next move your best one.</h2></div><a class="btn btn-light" href="contact.php">Start a conversation →</a></div></section>
<?php include __DIR__ . '/includes/footer.php'; ?>
