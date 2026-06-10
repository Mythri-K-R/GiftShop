<?php
include 'header.php';

// Check PDF file metadata
$pdf_path = __DIR__ . '/../catalogues/catalogue.pdf';
$pdf_exists = file_exists($pdf_path);
$pdf_time = $pdf_exists ? filemtime($pdf_path) : 0;
$pdf_size = $pdf_exists ? filesize($pdf_path) : 0;

$qr_path = __DIR__ . '/../qrcodes/catalogue_qr.png';
$qr_exists = file_exists($qr_path);

// Convert file size to readable format
function formatSizeUnits($bytes) {
    if ($bytes >= 1048576) {
        $bytes = number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        $bytes = number_format($bytes / 1024, 2) . ' KB';
    } elseif ($bytes > 1) {
        $bytes = $bytes . ' bytes';
    } elseif ($bytes == 1) {
        $bytes = $bytes . ' byte';
    } else {
        $bytes = '0 bytes';
    }
    return $bytes;
}
?>

<div style="display: flex; gap: 2.5rem; flex-wrap: wrap;">
    <!-- Left panel: PDF Details -->
    <div style="flex: 1.5; min-width: 320px;" class="admin-card">
        <div class="admin-card-header">
            <h2><i class="fas fa-file-pdf"></i> Catalogue PDF Details</h2>
        </div>
        <div style="padding: 1rem 0;">
            <table class="admin-table" style="border: none; margin-bottom: 2rem;">
                <tbody>
                    <tr>
                        <td style="font-weight: 600; border-bottom: 1px solid var(--admin-border); width: 180px;">Status</td>
                        <td style="border-bottom: 1px solid var(--admin-border);">
                            <?php if ($pdf_exists): ?>
                                <span class="admin-badge admin-badge-success">Available</span>
                            <?php else: ?>
                                <span class="admin-badge admin-badge-danger">Not Compiled Yet</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600; border-bottom: 1px solid var(--admin-border);">Build Version Date</td>
                        <td style="border-bottom: 1px solid var(--admin-border); color: var(--admin-text-muted);">
                            <?= $pdf_exists ? date('F d, Y - g:i a', $pdf_time) : 'N/A' ?>
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600; border-bottom: 1px solid var(--admin-border);">File Size</td>
                        <td style="border-bottom: 1px solid var(--admin-border); color: var(--admin-text-muted);">
                            <?= $pdf_exists ? formatSizeUnits($pdf_size) : 'N/A' ?>
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600; border-bottom: none;">A4 Grid Structure</td>
                        <td style="border-bottom: none; color: var(--admin-text-muted);">
                            5 Columns Portrait grid format with GST and pricing tags.
                        </td>
                    </tr>
                </tbody>
            </table>

            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <a href="../generate_pdf.php" class="admin-btn"><i class="fas fa-sync-alt"></i> Regenerate Catalogue PDF & QR</a>
                <?php if ($pdf_exists): ?>
                    <a href="../catalogues/catalogue.pdf" download class="admin-btn admin-btn-secondary"><i class="fas fa-download"></i> Download Latest PDF</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Right panel: QR Code details -->
    <div style="flex: 1; min-width: 260px;" class="admin-card">
        <div class="admin-card-header">
            <h2><i class="fas fa-qrcode"></i> Catalogue QR Code</h2>
        </div>
        <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 1.5rem 0;">
            <div style="background: white; padding: 10px; border-radius: 12px; border: 1px solid var(--admin-border); display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem; width: 170px; height: 170px;">
                <?php if ($qr_exists): ?>
                    <img src="../qrcodes/catalogue_qr.png" alt="QR Code Preview" style="width: 150px; height: 150px; border-radius: 8px;">
                <?php else: ?>
                    <!-- Dynamic live load if cache file missing -->
                    <?php 
                    $pdf_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost:8000') . '/catalogues/catalogue.pdf';
                    ?>
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=<?= urlencode($pdf_link) ?>" alt="QR Code" style="width: 150px; height: 150px; border-radius: 8px;">
                <?php endif; ?>
            </div>
            
            <p style="font-size: 0.85rem; color: var(--admin-text-muted); text-align: center; margin-bottom: 1.5rem;">This QR code links directly to your dynamic PDF catalogue on your server: <br><strong style="color: var(--admin-primary); word-break: break-all;"><?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost:8000') . '/catalogues/catalogue.pdf' ?></strong></p>

            <?php if ($qr_exists): ?>
                <a href="../qrcodes/catalogue_qr.png" download="Ratna_Graphix_Catalogue_QR.png" class="admin-btn admin-btn-secondary" style="width: 100%;"><i class="fas fa-file-download"></i> Download QR Image File</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
// Close layout tags from header.php
?>
    </main>
</div>
</body>
</html>
