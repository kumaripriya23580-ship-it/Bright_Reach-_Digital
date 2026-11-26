<?php
$pageTitle = 'Portfolio | BrightReach Digital';
include __DIR__ . '/includes/header.php';
$projects = [
 ['tag'=>'SEO & CONTENT','title'=>'Organic visibility refresh','desc'=>'A sample campaign concept focused on technical improvements, useful content and search intent.','metric'=>'Illustrative goal: stronger organic discovery','class'=>'project-purple'],
 ['tag'=>'SOCIAL MEDIA','title'=>'Community-first launch','desc'=>'A sample social content direction built around consistent storytelling and audience interaction.','metric'=>'Illustrative goal: higher engagement','class'=>'project-orange'],
 ['tag'=>'PAID MEDIA','title'=>'Performance campaign plan','desc'=>'A sample paid campaign framework using audience testing, creative variations and conversion tracking.','metric'=>'Illustrative goal: improved lead quality','class'=>'project-blue']
];
?>
<section class="page-hero"><div class="container"><span class="eyebrow">SELECTED WORK</span><h1>Ideas turned into <span>digital experiences.</span></h1><p>Explore concept projects that demonstrate the kinds of challenges our team can help solve.</p></div></section>
<section class="section"><div class="container portfolio-grid">
<?php foreach ($projects as $project): ?>
<article class="project-card"><div class="project-art <?= e($project['class']) ?>"><span class="project-window"><i></i><i></i><i></i><b><?= e($project['tag']) ?></b><strong><?= e($project['title']) ?></strong></span></div><div class="project-copy"><span class="eyebrow"><?= e($project['tag']) ?></span><h3><?= e($project['title']) ?></h3><p><?= e($project['desc']) ?></p><small><?= e($project['metric']) ?></small></div></article>
<?php endforeach; ?>
</div><p class="note container">Note: These are illustrative portfolio concepts for the internship demonstration, not claims of completed client work or measured results.</p></section>
<?php include __DIR__ . '/includes/footer.php'; ?>
