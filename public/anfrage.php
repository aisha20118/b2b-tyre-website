<?php
// Nimmt alle Website-Formulare entgegen (Angebot, Rückruf, Nachricht, Landingpage)
// und schickt sie als E-Mail an info@deinreifenprofi.de. Läuft auf NameHero (PHP + mail()).

declare(strict_types=1);

const TO        = 'info@deinreifenprofi.de';
const FROM      = 'website@deinreifenprofi.de'; // Absender muss zur eigenen Domain gehören
const MAX_FOTO  = 8 * 1024 * 1024;

function back(string $query): void {
    header('Location: /danke/' . $query, true, 303);
    exit;
}

function clean(string $key, int $max = 500): string {
    $v = trim((string)($_POST[$key] ?? ''));
    $v = str_replace(["\r", "\0"], '', $v);
    return mb_substr($v, 0, $max);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /', true, 303);
    exit;
}

$typ = clean('typ', 20);
$types = [
    'angebot'     => 'Angebotsanfrage',
    'landingpage' => 'Angebotsanfrage (Landingpage)',
    'rueckruf'    => 'Rückruf-Wunsch',
    'nachricht'   => 'Nachricht',
];
if (!isset($types[$typ])) back('?fehler=1');

// Spam-Schutz: verstecktes Feld muss leer sein, Formular nicht schneller als 3 Sek. ausgefüllt
$t = (int)clean('t', 20);
if (clean('website') !== '' || ($t > 0 && (microtime(true) * 1000 - $t) < 3000)) back('?typ=' . $typ);

$fields = [
    'menge'       => 'Menge (ca.)',
    'menge_genau' => 'Genaue Stückzahl',
    'art'         => 'Reifenart',
    'zustand'     => 'Zustand',
    'service'     => 'Service',
    'plz'         => 'PLZ',
    'zufahrt'     => 'Zufahrt LKW',
    'verladung'   => 'Stapler / Rampe',
    'zeitraum'    => 'Wunschzeitraum',
    'name'        => 'Name / Firma',
    'telefon'     => 'Telefon / Kontakt',
    'email'       => 'E-Mail',
    'kontaktweg'  => 'Kontakt per',
    'zeitfenster' => 'Zeitfenster',
    'nachricht'   => 'Nachricht',
];

$lines = [];
foreach ($fields as $key => $label) {
    $v = clean($key, $key === 'nachricht' ? 5000 : 200);
    if ($v !== '') $lines[] = str_pad($label . ':', 20) . $v;
}

if (clean('telefon') === '') back('?fehler=1');

$name = clean('name', 100);
$subject = $types[$typ] . ' – ' . ($name !== '' ? $name : clean('telefon', 50));
if (clean('menge_genau') !== '' || clean('menge') !== '') {
    $subject .= ' – ' . (clean('menge_genau') ?: 'ca. ' . clean('menge')) . ' Reifen';
}

$body = $types[$typ] . " über deinreifenprofi.de\n"
      . str_repeat('-', 40) . "\n"
      . implode("\n", $lines) . "\n"
      . str_repeat('-', 40) . "\n"
      . 'Eingegangen: ' . date('d.m.Y H:i') . " Uhr\n";

$encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
$headers = [
    'From: =?UTF-8?B?' . base64_encode('Website Dein Reifen Profi') . '?= <' . FROM . '>',
    'MIME-Version: 1.0',
];

// Wurde eine E-Mail-Adresse als Kontakt angegeben, direkt darauf antworten können
$contact = clean('email', 200) ?: clean('telefon', 200);
if (filter_var($contact, FILTER_VALIDATE_EMAIL)) $headers[] = 'Reply-To: ' . $contact;

$foto = $_FILES['foto'] ?? null;
$hasFoto = $foto && $foto['error'] === UPLOAD_ERR_OK && $foto['size'] > 0 && $foto['size'] <= MAX_FOTO;
$mime = $hasFoto ? (new finfo(FILEINFO_MIME_TYPE))->file($foto['tmp_name']) : '';
if ($hasFoto && !str_starts_with((string)$mime, 'image/')) $hasFoto = false;

if ($hasFoto) {
    $boundary = 'drp_' . bin2hex(random_bytes(12));
    $headers[] = 'Content-Type: multipart/mixed; boundary="' . $boundary . '"';
    $filename = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($foto['name'])) ?: 'foto.jpg';
    $message = "--$boundary\r\n"
             . "Content-Type: text/plain; charset=UTF-8\r\n"
             . "Content-Transfer-Encoding: 8bit\r\n\r\n"
             . $body . "\r\n"
             . "--$boundary\r\n"
             . "Content-Type: $mime; name=\"$filename\"\r\n"
             . "Content-Transfer-Encoding: base64\r\n"
             . "Content-Disposition: attachment; filename=\"$filename\"\r\n\r\n"
             . chunk_split(base64_encode((string)file_get_contents($foto['tmp_name'])))
             . "--$boundary--";
} else {
    $headers[] = 'Content-Type: text/plain; charset=UTF-8';
    $headers[] = 'Content-Transfer-Encoding: 8bit';
    $message = $body;
}

$ok = mail(TO, $encodedSubject, $message, implode("\r\n", $headers), '-f' . FROM);

back($ok ? '?typ=' . $typ : '?fehler=1');
