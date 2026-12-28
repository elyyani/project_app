<?php
/**
 * logout.php
 * Mengakhiri sesi login customer dan mengembalikan ke halaman beranda.
 */

declare(strict_types=1);

require_once __DIR__ . '/auth.php';

logoutCustomer();

$redirect = sanitizeLocalRedirect($_GET['redirect'] ?? 'index.php', 'index.php');
header('Location: ' . $redirect, true, 302);
exit;
