<?php
/**
 * Admin-triggered catalogue PDF + QR regeneration endpoint.
 * Called directly from the Admin → Catalogue panel, or via
 * the @file_get_contents() trigger inside add/edit/delete product flows.
 *
 * For the public "Download Catalogue" button use download_catalogue.php instead.
 */

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/includes/catalogue_generator.php';

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
$host     = $_SERVER['HTTP_HOST'] ?? 'localhost:8000';
$base_url = $protocol . $host;

$ok = generateCataloguePDF($pdo, $base_url);

if (php_sapi_name() === 'cli') {
    echo $ok
        ? "Catalogue PDF saved to /catalogues/catalogue.pdf\nQR Code saved to /qrcodes/catalogue_qr.png\n"
        : "PDF generation failed.\n";
} else {
    if (!session_id()) session_start();
    $_SESSION['success_msg'] = $ok
        ? 'Catalogue PDF and QR Code regenerated successfully!'
        : 'PDF generation encountered an error. Check server logs.';
    header('Location: admin/catalogue.php');
    exit;
}
