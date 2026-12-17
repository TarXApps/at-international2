<?php
// Chatbot lead handler for A.T International. Emails the visitor's details to the address below.
header('Content-Type: application/json; charset=utf-8');
$to = 'info@atinternational.online';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['ok'=>false]); exit; }
if (!empty($_POST['website'])) { echo json_encode(['ok'=>true]); exit; } // honeypot

$clean = function ($v) { return trim(str_replace(["\r", "\n"], ' ', strip_tags((string)$v))); };
$name  = mb_substr($clean($_POST['name']  ?? ''), 0, 80);
$email = mb_substr($clean($_POST['email'] ?? ''), 0, 120);
$topic = mb_substr($clean($_POST['topic'] ?? ''), 0, 120);
$msg   = mb_substr(trim(strip_tags((string)($_POST['message'] ?? ''))), 0, 2000);

if ($name === '' || $msg === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
  http_response_code(422); echo json_encode(['ok'=>false]); exit;
}

// simple rate limit: one message per visitor every 30 seconds
$f = sys_get_temp_dir() . '/atchat_' . md5($_SERVER['REMOTE_ADDR'] ?? 'x');
if (is_file($f) && time() - filemtime($f) < 30) { http_response_code(429); echo json_encode(['ok'=>false]); exit; }
@touch($f);

$subject = 'Chatbot enquiry from ' . $name;
$body = "Name: $name\nEmail: $email\nInterested in: " . ($topic ?: '-') . "\n\n$msg\n\n(Sent from the chatbot on atinternational.online)\n";
$headers = "From: A.T International <no-reply@atinternational.online>\r\nReply-To: $email\r\nContent-Type: text/plain; charset=utf-8\r\n";

$sent = mail($to, $subject, $body, $headers);
if (!$sent) http_response_code(500);
echo json_encode(['ok'=>$sent]);
