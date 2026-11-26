<?php
$pageTitle = 'Services | BrightReach Digital';
include __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><span class="eyebrow">OUR SERVICES</span><h1>Digital solutions for <span>real-world goals.</span></h1><p>Choose the right mix of strategy, creative and technology to move your business forward.</p></div></section>
<section class="section"><div class="container"><div class="card-grid">
<?php foreach (services() as $service): ?>
<article class="service-card"><div class="service-icon"><?= e($service['icon']) ?></div><h3><?= e($service['name']) ?></h3><p><?= e($service['description']) ?></p><a href="contact.php?service=<?= urlencode($service['name']) ?>">Enquire about this service →</a></article>
<?php endforeach; ?>
</div></div></section>
<section class="cta-band"><div class="container cta-inner"><div><span class="eyebrow">NOT SURE WHERE TO START?</span><h2>Tell us what you want to achieve.</h2></div><a class="btn btn-light" href="contact.php">Talk to our team →</a></div></section>
<?php include __DIR__ . '/includes/footer.php'; ?>
