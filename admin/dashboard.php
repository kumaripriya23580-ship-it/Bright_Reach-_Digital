<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
require __DIR__ . '/../config/database.php';
$total = (int)$pdo->query('SELECT COUNT(*) FROM inquiries')->fetchColumn();
$newCount = (int)$pdo->query("SELECT COUNT(*) FROM inquiries WHERE status='New'")->fetchColumn();
$converted = (int)$pdo->query("SELECT COUNT(*) FROM inquiries WHERE status='Converted'")->fetchColumn();
$latest = $pdo->query('SELECT id, full_name, email, service, status, created_at FROM inquiries ORDER BY created_at DESC LIMIT 6')->fetchAll();
$pageTitle = 'Dashboard | BrightReach Digital';
include __DIR__ . '/../includes/header.php';
?>
<section class="section admin-section"><div class="container">
<div class="admin-top"><div><span class="eyebrow">OVERVIEW</span><h1>Good work starts with a clear view.</h1><p>Signed in as <?= e($_SESSION['admin_username'] ?? 'Admin') ?>.</p></div><a class="btn btn-ghost" href="logout.php">Log out</a></div>
<div class="stats-grid"><div class="stat-card"><small>Total enquiries</small><strong><?= $total ?></strong><span>All time</span></div><div class="stat-card"><small>New enquiries</small><strong><?= $newCount ?></strong><span>Awaiting review</span></div><div class="stat-card"><small>Converted leads</small><strong><?= $converted ?></strong><span>Marked converted</span></div></div>
<div class="table-card"><div class="table-heading"><div><h2>Recent enquiries</h2><p>Latest messages received through the website.</p></div><a class="btn" href="inquiries.php">Manage all leads →</a></div>
<?php if (!$latest): ?><div class="empty-state">No enquiries yet. Submit a test enquiry from the Contact page.</div><?php else: ?>
<div class="table-scroll"><table><thead><tr><th>Client</th><th>Service</th><th>Status</th><th>Received</th></tr></thead><tbody>
<?php foreach ($latest as $lead): ?><tr><td><strong><?= e($lead['full_name']) ?></strong><small><?= e($lead['email']) ?></small></td><td><?= e($lead['service']) ?></td><td><span class="status status-<?= strtolower(str_replace(' ','-', $lead['status'])) ?>"><?= e($lead['status']) ?></span></td><td><?= e(date('d M Y', strtotime($lead['created_at']))) ?></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?></div>
</div></section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
