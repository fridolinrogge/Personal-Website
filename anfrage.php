<?php
// Kaufanfragen der Herren-Kollektion per E-Mail weiterleiten
header('Content-Type: application/json; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo '{"ok":false}'; exit; }
if (!empty($_POST['website'])) { echo '{"ok":true}'; exit; } // Spam-Falle
$email   = trim($_POST['email'] ?? '');
$grund   = trim($_POST['grund'] ?? '');
$produkt = trim($_POST['produkt'] ?? '');
$groesse = trim($_POST['groesse'] ?? '');
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($grund) < 10 || mb_strlen($grund) > 3000) {
  http_response_code(400); echo '{"ok":false}'; exit;
}
$produkt = preg_replace('/[\r\n]+/', ' ', mb_substr($produkt, 0, 80));
$groesse = preg_replace('/[\r\n]+/', ' ', mb_substr($groesse, 0, 20));
$an      = 'info@fridolinrogge.de';
$betreff = '=?UTF-8?B?' . base64_encode('Neue Anfrage: ' . $produkt . ($groesse ? " ($groesse)" : '')) . '?=';
$text    = "Neue Kaufanfrage über die Website\n\nProdukt: $produkt\nGröße: " . ($groesse ?: '–') . "\nE-Mail: $email\n\nGrund:\n$grund\n";
$host    = preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
$kopf    = "From: Website <noreply@$host>\r\nReply-To: $email\r\nContent-Type: text/plain; charset=UTF-8\r\n";
$ok = @mail($an, $betreff, $text, $kopf);
http_response_code($ok ? 200 : 500);
echo json_encode(['ok' => (bool)$ok]);
