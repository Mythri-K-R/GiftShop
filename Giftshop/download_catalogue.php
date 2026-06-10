<?php
/**
 * Public catalogue download endpoint.
 * Regenerates the PDF from the latest product data, then streams it
 * directly to the browser as a downloadable file.
 *
 * Linked from the "Download PDF Catalogue" button on catalogue.php.
 * Also scannable via the QR code (QR still points to the static
 * catalogues/catalogue.pdf URL so it opens instantly on scan).
 */

set_time_limit(300);
ini_set('memory_limit', '256M');

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/includes/catalogue_generator.php';

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
$host     = $_SERVER['HTTP_HOST'] ?? 'localhost:8000';
$base_url = $protocol . $host;

// Regenerate the catalogue from live database
generateCataloguePDF($pdo, $base_url);

$pdf_path = __DIR__ . '/catalogues/catalogue.pdf';

if (!file_exists($pdf_path) || filesize($pdf_path) === 0) {
    http_response_code(500);
    echo 'Catalogue PDF could not be generated. Please try again or contact the administrator.';
    exit;
}

// Derive a clean filename using the shop name stored in settings
$shop_name = 'Ratna_Graphix';
try {
    $s = $pdo->query("SELECT value FROM settings WHERE `key` = 'website_name' LIMIT 1");
    $row = $s ? $s->fetchColumn() : false;
    if ($row) {
        $shop_name = preg_replace('/[^A-Za-z0-9_\-]/', '_', trim($row));
    }
} catch (Exception $e) {}

$filename = $shop_name . '_Catalogue_' . date('Y') . '.pdf';

// Stream PDF as attachment (triggers browser Save-As dialog)
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . filesize($pdf_path));
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

readfile($pdf_path);
exit;
