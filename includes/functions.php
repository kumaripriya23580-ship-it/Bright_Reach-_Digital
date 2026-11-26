<?php
declare(strict_types=1);
if (session_status() === PHP_SESSION_NONE) { session_start(); }

function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function services(): array {
    return [
        ['icon'=>'⌕','name'=>'Search Engine Optimization','description'=>'Build long-term visibility and attract high-intent visitors with technical, on-page and content SEO.'],
        ['icon'=>'◎','name'=>'Social Media Marketing','description'=>'Create engaging social campaigns that grow communities and build brand relationships.'],
        ['icon'=>'↗','name'=>'Paid Advertising','description'=>'Reach the right customers with carefully managed search and social ad campaigns.'],
        ['icon'=>'✦','name'=>'Content Marketing','description'=>'Tell your story through useful, memorable content that earns attention and trust.'],
        ['icon'=>'✉','name'=>'Email Marketing','description'=>'Nurture leads and strengthen customer relationships with relevant email journeys.'],
        ['icon'=>'▣','name'=>'Web Design & Development','description'=>'Give your audience a fast, accessible and conversion-focused online experience.']
    ];
}
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) { $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); }
    return $_SESSION['csrf_token'];
}
function verify_csrf(): void {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(419); exit('Your form session expired. Please go back and try again.');
    }
}
function is_admin(): bool { return !empty($_SESSION['admin_id']); }
function require_admin(): void {
    if (!is_admin()) { header('Location: login.php'); exit; }
}
