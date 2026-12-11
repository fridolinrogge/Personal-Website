<?php
// Kontaktformular und Newsletter-Anmeldungen per E-Mail an Fridolin weiterleiten
header('Content-Type: application/json; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo '{"ok":false}'; exit; }
if (!empty($_POST['website'])) { echo '{"ok":true}'; exit; } // Spam-Falle
$typ   = ($_POST['typ'] ?? '') === 'newsletter' ? 'newsletter' : 'kontakt';
$email = trim($_POST['email'] ?? '');
$name  = preg_replace('/[\r\n]+/', ' ', mb_substr(trim($_POST['name'] ?? ''), 0, 100));
$msg   = trim($_POST['nachricht'] ?? '');
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { http_response_code(400); echo '{"ok":false}'; exit; }
if ($typ === 'kontakt' && (mb_strlen($msg) < 2 || mb_strlen($msg) > 5000)) { http_response_code(400); echo '{"ok":false}'; exit; }
$an   = 'info@fridolinrogge.de';
$host = preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
if ($typ === 'newsletter') {
  $betreff = 'Neue Newsletter-Anmeldung';
  $text = "Neue Newsletter-Anmeldung über die Website\n\nE-Mail: $email\n";
} else {
  $betreff = 'Neue Kontaktanfrage' . ($name ? " von $name" : '');
  $text = "Neue Nachricht über das Kontaktformular\n\nName: " . ($name ?: '–') . "\nE-Mail: $email\n\nNachricht:\n$msg\n";
}
$kopf = "From: Website <noreply@$host>\r\nReply-To: $email\r\nContent-Type: text/plain; charset=UTF-8\r\n";
$ok = @mail($an, '=?UTF-8?B?' . base64_encode($betreff) . '?=', $text, $kopf);
http_response_code($ok ? 200 : 500);
echo json_encode(['ok' => (bool)$ok]);
