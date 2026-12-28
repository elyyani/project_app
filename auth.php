<?php
/**
 * auth.php
 * Customer Session & Authentication Helper - FutsalHub Arena
 */

declare(strict_types=1);

function startCustomerSession(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}

function getLoggedInCustomer(): ?array {
    startCustomerSession();
    if (!empty($_SESSION['customer_id']) && !empty($_SESSION['customer_name'])) {
        return [
            'id'           => (int)$_SESSION['customer_id'],
            'name'         => (string)$_SESSION['customer_name'],
            'phone_number' => (string)($_SESSION['customer_phone'] ?? ''),
        ];
    }
    return null;
}

function setCustomerSession(array $customer): void {
    startCustomerSession();
    session_regenerate_id(true);
    $_SESSION['customer_id']    = (int)$customer['id'];
    $_SESSION['customer_name']  = (string)$customer['name'];
    $_SESSION['customer_phone'] = (string)$customer['phone_number'];
}

function logoutCustomer(): void {
    startCustomerSession();
    unset($_SESSION['customer_id'], $_SESSION['customer_name'], $_SESSION['customer_phone']);
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_regenerate_id(true);
    }
}

function sanitizeLocalRedirect(?string $target, string $fallback = 'index.php#bookingFlowSection'): string {
    $target = trim((string)$target);
    if ($target === '') {
        return $fallback;
    }
    // Tolak URL eksternal atau protocol-relative agar aman dari open redirect
    if (preg_match('/^(https?:|\/\/|javascript:|data:)/i', $target) || str_contains($target, "\n") || str_contains($target, "\r")) {
        return $fallback;
    }
    if (!preg_match('/^[a-zA-Z0-9_\-\.\/\?#=&%]+$/', $target)) {
        return $fallback;
    }
    return $target;
}
