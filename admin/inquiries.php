<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
require __DIR__ . '/../config/database.php';
$statuses = ['New','Contacted','In Progress','Converted','Rejected'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $action = $_POST['action'] ?? '';
    if ($id && $action === 'status' && in_array($_POST['status'] ?? '', $statuses, true)) {
        $stmt = $pdo->prepare('UPDATE inquiries SET status=:status WHERE id=:id');
        $stmt->execute([':status'=>$_POST['status'], ':id'=>$id]);
    } elseif ($id && $action === 'delete') {
        $stmt = $pdo->prepare('DELETE FROM inquiries WHERE id=:id');
        $stmt->execute([':id'=>$id]);
    }
    header('Location: inquiries.php'); exit;
}
$q = trim($_GET['q'] ?? '');
if ($q !== '') {
    $stmt = $pdo->prepare('SELECT * FROM inquiries WHERE full_name LIKE :q OR email LIKE :q OR company_name LIKE :q ORDER BY created_at DESC');
    $stmt->execute([':q'=>'%'.$q.'%']); $leads = $stmt->fetchAll();
} else {
    $leads = $pdo->query('SELECT * FROM inquiries ORDER BY created_at DESC')->fetchAll();
}
$pageTitle = 'Manage Enquiries | BrightReach Digital';
include __DIR__ . '/../includes/header.php';
?>
<section class="section admin-section"><div class="container">
<div class="admin-top"><div><span class="eyebrow">LEAD MANAGEMENT</span><h1>Client enquiries</h1><p>Search, review and update the status of incoming leads.</p></div><a class="btn btn-ghost" href="dashboard.php">← Dashboard</a></div>
<form class="search-form" method="get"><input name="q" value="<?= e($q) ?>" placeholder="Search name, email or company"><button class="btn" type="submit">Search</button><?php if ($q): ?><a href="inquiries.php">Clear</a><?php endif; ?></form>
<div class="table-card"><div class="table-scroll"><table><thead><tr><th>Client details</th><th>Service</th><th>Message</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($leads as $lead): ?><tr><td><strong><?= e($lead['full_name']) ?></strong><small><?= e($lead['email']) ?></small><small><?= e($lead['phone']) ?></small><small><?= e($lead['company_name']) ?></small></td><td><?= e($lead['service']) ?><small><?= e($lead['budget']) ?></small></td><td class="message-cell"><?= e($lead['message']) ?></td><td><span class="status status-<?= strtolower(str_replace(' ','-', $lead['status'])) ?>"><?= e($lead['status']) ?></span></td><td><form class="inline-form" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$lead['id'] ?>"><input type="hidden" name="action" value="status"><select name="status"><?php foreach ($statuses as $status): ?><option <?= $lead['status']===$status?'selected':'' ?>><?= e($status) ?></option><?php endforeach; ?></select><button class="small-btn" type="submit">Save</button></form><form method="post" onsubmit="return confirm('Delete this enquiry?')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$lead['id'] ?>"><input type="hidden" name="action" value="delete"><button class="text-danger" type="submit">Delete</button></form></td></tr><?php endforeach; ?>
<?php if (!$leads): ?><tr><td colspan="5" class="empty-state">No matching enquiries found.</td></tr><?php endif; ?>
</tbody></table></div></div>
</div></section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
