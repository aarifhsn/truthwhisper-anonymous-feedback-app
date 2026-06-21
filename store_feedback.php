<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

$slug = trim((string) ($_POST['u'] ?? ''));
$message = (string) ($_POST['feedback'] ?? '');
$honeypot = (string) ($_POST['website'] ?? '');
$backToForm = 'feedback.php?u=' . urlencode($slug);

if (!csrf_verify($_POST['csrf_token'] ?? null)) {
    redirect($backToForm . '&error=' . urlencode('Your session expired. Please try again.'));
}

$feedback = new Feedback();
$ip = $_SERVER['REMOTE_ADDR'] ?? null;
$result = $feedback->submit($slug, $message, $ip, $honeypot);

switch ($result) {
    case 'ok':
        redirect('feedback-success.php');
    case 'rate_limited':
        redirect($backToForm . '&error=' . urlencode('Please wait a moment before sending again.'));
    case 'no_recipient':
        redirect('feedback.php?u=' . urlencode($slug));
    case 'invalid':
    default:
        redirect($backToForm . '&error=' . urlencode('Please enter a message (up to ' . Feedback::maxLength() . ' characters).'));
}
