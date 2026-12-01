<?php
/**
 * Desky — χειρισμός φόρμας επικοινωνίας.
 * Στέλνει το μήνυμα με email και επιστρέφει στη σελίδα επικοινωνίας (EL ή EN).
 */

// Πού θα έρχονται τα μηνύματα της φόρμας
const TO_EMAIL   = 'info@desky.gr';
// Αποστολέας: πρέπει να είναι διεύθυνση του domain, αλλιώς τα email πάνε στα spam
const FROM_EMAIL = 'no-reply@desky.gr';

$lang     = (($_POST['lang'] ?? 'el') === 'en') ? 'en' : 'el';
$backPage = $lang === 'en' ? 'en/contact.html' : 'contact.html';

function back(string $page, string $query): void
{
    header('Location: ' . $page . '?' . $query . '#main', true, 303);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    back($backPage, '');
}

// Honeypot: τα bots συμπληρώνουν το κρυφό πεδίο, οι άνθρωποι όχι
if (!empty($_POST['website'])) {
    back($backPage, 'sent=1');
}

$clean = fn(string $key, int $max) => mb_substr(trim((string)($_POST[$key] ?? '')), 0, $max);

$name    = $clean('name', 120);
$company = $clean('company', 160);
$email   = $clean('email', 160);
$phone   = $clean('phone', 40);
$service = $clean('service', 80);
$message = $clean('message', 5000);
$consent = !empty($_POST['consent']);

if ($name === '' || $message === '' || !$consent || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    back($backPage, 'error=1');
}

// Αποτροπή header injection
$name = str_replace(["\r", "\n"], ' ', $name);

$subject = 'Νέο αίτημα από το desky.gr: ' . $name;
$body = "Νέο μήνυμα από τη φόρμα επικοινωνίας (" . strtoupper($lang) . ")\n\n"
      . "Ονοματεπώνυμο: $name\n"
      . "Επιχείρηση:    $company\n"
      . "Email:         $email\n"
      . "Τηλέφωνο:      $phone\n"
      . "Ενδιαφέρον:    $service\n\n"
      . "Μήνυμα:\n$message\n";

$headers = [
    'From: Desky <' . FROM_EMAIL . '>',
    'Reply-To: ' . $email,
    'Content-Type: text/plain; charset=UTF-8',
];

$sent = mail(
    TO_EMAIL,
    '=?UTF-8?B?' . base64_encode($subject) . '?=',
    $body,
    implode("\r\n", $headers)
);

back($backPage, $sent ? 'sent=1' : 'error=1');
