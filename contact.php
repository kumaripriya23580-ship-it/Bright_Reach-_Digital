<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Contact Us | BrightReach Digital';
$serviceOptions = array_column(services(), 'name');
$selectedService = $_GET['service'] ?? '';
$errors = [];
$success = isset($_GET['sent']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $company = trim($_POST['company_name'] ?? '');
    $service = trim($_POST['service'] ?? '');
    $budget = trim($_POST['budget'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if ($name === '' || mb_strlen($name) > 100) $errors[] = 'Please enter your name (up to 100 characters).';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) $errors[] = 'Please enter a valid email address.';
    if ($phone !== '' && !preg_match('/^[0-9+() .-]{7,20}$/', $phone)) $errors[] = 'Please enter a valid phone number.';
    if (!in_array($service, $serviceOptions, true)) $errors[] = 'Please select a valid service.';
    if ($message === '' || mb_strlen($message) > 5000) $errors[] = 'Please enter your project message (up to 5000 characters).';
    if (!$errors) {
        require __DIR__ . '/config/database.php';
        $stmt = $pdo->prepare('INSERT INTO inquiries (full_name,email,phone,company_name,service,budget,message) VALUES (:name,:email,:phone,:company,:service,:budget,:message)');
        $stmt->execute([':name'=>$name, ':email'=>$email, ':phone'=>$phone, ':company'=>$company, ':service'=>$service, ':budget'=>$budget, ':message'=>$message]);
        header('Location: contact.php?sent=1'); exit;
    }
}
include __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><span class="eyebrow">LET'S TALK</span><h1>Your next chapter starts <span>with a conversation.</span></h1><p>Tell us a little about your goals. Our team will use your details to understand your enquiry.</p></div></section>
<section class="section"><div class="container contact-layout">
  <div class="contact-info"><span class="eyebrow">GET IN TOUCH</span><h2>Let's build something meaningful.</h2><p>Complete the form and your enquiry will be saved to our demo client database for the agency team to review.</p><div class="contact-detail"><b>✉</b><span><strong>Email</strong><small>hello@example.com (demo address)</small></span></div><div class="contact-detail"><b>◷</b><span><strong>Business hours</strong><small>Monday to Friday · 9:00–18:00</small></span></div><div class="contact-detail"><b>⌖</b><span><strong>Location</strong><small>Available for remote projects</small></span></div></div>
  <form class="inquiry-form" method="post" action="contact.php" novalidate>
    <h3>Send an enquiry</h3>
    <?php if ($success): ?><div class="alert success">Thank you! Your enquiry has been submitted successfully.</div><?php endif; ?>
    <?php if ($errors): ?><div class="alert error"><?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?></div><?php endif; ?>
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <div class="form-row"><label>Full name *<input required maxlength="100" name="full_name" value="<?= e($_POST['full_name'] ?? '') ?>" placeholder="Your name"></label><label>Email address *<input required type="email" maxlength="150" name="email" value="<?= e($_POST['email'] ?? '') ?>" placeholder="you@example.com"></label></div>
    <div class="form-row"><label>Phone number<input name="phone" maxlength="20" value="<?= e($_POST['phone'] ?? '') ?>" placeholder="+91 98765 43210"></label><label>Company name<input name="company_name" maxlength="150" value="<?= e($_POST['company_name'] ?? '') ?>" placeholder="Your company"></label></div>
    <div class="form-row"><label>Service required *<select required name="service"><option value="">Choose a service</option><?php foreach ($serviceOptions as $option): ?><option value="<?= e($option) ?>" <?= (($selectedService ?: ($_POST['service'] ?? '')) === $option)?'selected':'' ?>><?= e($option) ?></option><?php endforeach; ?></select></label><label>Estimated budget<select name="budget"><option value="">Select budget</option><?php foreach (['Below ₹10,000','₹10,000–₹25,000','₹25,000–₹50,000','₹50,000–₹1,00,000','Above ₹1,00,000','Not decided'] as $b): ?><option <?= (($_POST['budget'] ?? '')===$b)?'selected':'' ?>><?= e($b) ?></option><?php endforeach; ?></select></label></div>
    <label>Tell us about your project *<textarea required maxlength="5000" rows="5" name="message" placeholder="What are you looking to achieve?"><?= e($_POST['message'] ?? '') ?></textarea></label>
    <button class="btn" type="submit">Submit enquiry <span>→</span></button><small class="form-hint">* Required fields. Your information is stored in the project database.</small>
  </form>
</div></section>
<?php include __DIR__ . '/includes/footer.php'; ?>
