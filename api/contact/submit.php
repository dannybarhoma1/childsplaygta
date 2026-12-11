<?php
/** POST /api/contact/submit.php — Contact form. */
require dirname(__DIR__, 2) . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

$fail = function (array $errors, string $message, int $code = 422) {
    if (is_ajax()) {
        json_out(['ok' => false, 'errors' => $errors, 'message' => $message], $code);
    }
    $_SESSION['contact_errors'] = $errors ?: ['_' => $message];
    $_SESSION['contact_old'] = $_POST;
    redirect('/contact');
};

if (!csrf_valid()) {
    $fail([], 'Your session expired. Please refresh the page and try again.', 419);
}
$ts = (int) ($_POST['ts'] ?? 0);
if (post_str('website') !== '' || ($ts > 0 && time() - $ts < 3)) {
    is_ajax() ? json_out(['ok' => true]) : redirect('/contact?sent=1');
}
if (!db_available()) {
    $fail([], 'We couldn’t send your message right now. Please try again shortly.', 503);
}
if (!rate_limit('contact', 5, 3600)) {
    $fail([], 'Too many messages from this connection. Please try again later.', 429);
}

$name = post_str('name', 120);
$email = mb_strtolower(post_str('email', 190));
$phone = post_str('phone', 40);
$subject = post_str('subject', 150);
$message = post_str('message', 3000);

$errors = [];
if ($name === '') $errors['name'] = 'Please enter your name.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Please enter a valid email address.';
if (mb_strlen($message) < 5) $errors['message'] = 'Please enter a message.';
if ($errors) {
    $fail($errors, 'Please check the highlighted fields.');
}

q('INSERT INTO contact_messages (name, email, phone, subject, message, ip_hash) VALUES (?,?,?,?,?,?)',
    [$name, $email, $phone ?: null, $subject ?: null, $message, ip_hash()]);
$id = (int) db()->lastInsertId();

$admin = setting('admin_notify_email');
if ($admin !== '') {
    send_mail($admin, 'Website message: ' . ($subject ?: $name),
        "From: {$name} <{$email}>\nPhone: " . ($phone ?: '—') . "\nSubject: " . ($subject ?: '—') . "\n\n{$message}\n\nView: " . base_url() . "/admin/messages#m{$id}",
        $email);
}

is_ajax() ? json_out(['ok' => true]) : redirect('/contact?sent=1');
