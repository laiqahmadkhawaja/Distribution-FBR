<?php
/**
 * DMS - Lightweight Session Keep-Alive Ping
 * Refreshes session file modification time (bypassing session.lazy_write skips)
 * and alerts open ERP forms immediately if the server session expired.
 */

define('DMS_RUNNING', true);
require_once __DIR__ . '/../../config/config.php';
require_once INCLUDES_PATH . '/auth.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

if (!is_logged_in()) {
    http_response_code(401);
    echo json_encode([
        'success'       => false,
        'authenticated' => false,
        'message'       => 'Your login session has expired. Please sign in again.'
    ]);
    exit;
}

// Mutate a timestamp inside $_SESSION so PHP's session.lazy_write always writes/touches the session file
$_SESSION['_last_active_at'] = time();

echo json_encode([
    'success'       => true,
    'authenticated' => true,
    'ts'            => time()
]);
exit;
