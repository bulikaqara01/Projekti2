<?php
require_once __DIR__ . '/../app/functions.php';

if (!in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1'], true)) {
    exit('Forbidden');
}

$email    = 'admin@oldmoney.test';
$password = 'Admin12345!';

try {
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $s = db()->prepare("SELECT id FROM admins WHERE email = ?");
    $s->execute([$email]);

    if ($s->fetch()) {
        $q = db()->prepare("UPDATE admins SET password_hash = ? WHERE email = ?");
        $q->execute([$hash, $email]);
    } else {
        $q = db()->prepare("INSERT INTO admins (email, password_hash) VALUES (?, ?)");
        $q->execute([$email, $hash]);
    }

    $c = db()->prepare("SELECT password_hash FROM admins WHERE email = ?");
    $c->execute([$email]);
    $saved = (string) $c->fetchColumn();

    if (password_verify($password, $saved)) {
        echo 'OK! Email: ' . $email . ' | Password: ' . $password;
    } else {
        echo 'Gabim: hash-i i ruajtur ka ' . strlen($saved) . ' karaktere.';
    }
} catch (Throwable $e) {
    echo 'Error: ' . htmlspecialchars($e->getMessa