<?php
/**
 * Catalogue PDF Generator
 * Core functions for generating the product catalogue PDF and QR code.
 * Include this file wherever PDF generation is needed.
 */

require_once __DIR__ . '/fpdf.php';

// Resolve project root relative to this file (includes/ → project root)
if (!defined('CATALOGUE_ROOT')) {
    define('CATALOGUE_ROOT', dirname(__DIR__));
}

if (!function_exists('catalogue_getLocalImagePath')) {

    /**
     * Returns a valid local filesystem path for a product image.
     * Downloads and caches remote URLs. Falls back to default image.
     */
    function catalogue_getLocalImagePath($url) {
        $default = CATALOGUE_ROOT . '/assets/img/product_mug.png';
        if (empty($url)) return $default;

        $url = trim($url);

        // Local path (relative to project root)
        if (strpos($url, 'assets/') === 0 || strpos($url, 'uploads/') === 0) {
            $full = CATALOGUE_ROOT . '/' . ltrim($url, '/');
            return file_exists($full) ? $full : $default;
        }

        // Remote URL – use cache
        if (strpos($url, 'http://') === 0 || strpos($url, 'https://') === 0) {
            $ext = strtolower(pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION));
            if (empty($ext) || !in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                $ext = 'jpg';
            }
            $cache_dir  = CATALOGUE_ROOT . '/assets/img/cache';
            $cache_path = $cache_dir . '/' . md5($url) . '.' . $ext;

            if (file_exists($cache_path) && filesize($cache_path) > 0) {
                return $cache_path;
            }

            $ctx = stream_context_create([
                'http' => [
                    'header'  => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64)\r\n",
                    'timeout' => 15,
                ]
            ]);
            $data = @file_get_contents($url, false, $ctx);
            if ($data) {
                file_put_contents($cache_path, $data);
                return $cache_path;
            }
        }

        return $default;
    }

    /**
     * Returns the FPDF-compatible image type string (JPEG/PNG/GIF) for a file.
     */
    function catalogue_getImageType($path) {
        if (!file_exists($path)) return '';
        $info = @getimagesize($path);
        if (!$info || !isset($info[2])) return '';
        switch ($info[2]) {
            case IMAGETYPE_GIF:  return 'GIF';
            case IMAGETYPE_JPEG: return 'JPEG';
            case IMAGETYPE_PNG:  return 'PNG';
        }
        return '';
    }

} // end function_exists guard

if (!class_exists('CataloguePDF')) {

    class CataloguePDF extends FPDF {

        public $shopName     = 'RATNA GRAPHIX';
        public $shopTagline  = 'Official Product Catalogue';

        // ------------------------------------------------------------------
        // Page 1 only: branding header with company name + divider
        // ------------------------------------------------------------------
        function Header() {
            if ($this->PageNo() !== 1) return;

            // Company name
            $this->SetFont('Arial', 'B', 20);
            $this->SetTextColor(108, 99, 255);
            $this->Cell(0, 11, $this->shopName, 0, 1, 'C');

            // Tagline
            $this->SetFont('Arial', '', 9);
            $this->SetTextColor(110, 110, 110);
            $this->Cell(0, 5, $this->shopTagline, 0, 1, 'C');

            $this->Ln(2);

            // Decorative divider (purple line)
            $this->SetDrawColor(108, 99, 255);
            $this->SetLineWidth(0.5);
            $this->Line(10, $this->GetY(), 200, $this->GetY());

            $this->Ln(5);
        }

        // ------------------------------------------------------------------
        // Every page: footer with date, GST note, page number
        // ------------------------------------------------------------------
        function Footer() {
            $this->SetY(-13);

            // Thin separator line
            $this->SetDrawColor(210, 210, 210);
            $this->SetLineWidth(0.3);
            $this->Line(10, $this->GetY(), 200, $this->GetY());
            $this->Ln(1.5);

            $this->SetFont('Arial', 'I', 7);
            $this->SetTextColor(130, 130, 130);

            // Left: generation date
            $this->SetX(10);
            $this->Cell(50, 4, 'Generated: ' . date('d M Y'), 0, 0, 'L');

            // Centre: GST notice (iconv to strip ₹ which is outside Latin-1)
            $notice = iconv('UTF-8', 'ISO-8859-1//TRANSLIT',
                'Prices are inclusive of GST. Prices are subject to change without prior notice.');
            $this->SetX(60);
            $this->Cell(100, 4, $notice, 0, 0, 'C');

            // Right: page number
            $this->SetX(10);
            $this->Cell(190, 4, 'Page ' . $this->PageNo() . ' of {nb}', 0, 0, 'R');
        }
    }

} // end class_exists guard

/**
 * Generates the catalogue PDF + QR code and saves both to disk.
 *
 * @param  PDO    $pdo       Active database connection
 * @param  string $base_url  Full URL base (e.g. "http://localhost:8000") for QR code link
 * @return bool              TRUE if PDF was written successfully
 */
function generateCataloguePDF($pdo, $base_url = '') {
    set_time_limit(300);
    ini_set('memory_limit', '256M');

    $root = CATALOGUE_ROOT;

    // Ensure required directories exist
    foreach ([$root . '/catalogues', $root . '/qrcodes', $root . '/assets/img/cache'] as $dir) {
        if (!file_exists($dir)) {
            mkdir($dir, 0777, true);
        }
    }

    // Fetch shop name from settings (graceful fallback)
    $shop_name = 'RATNA GRAPHIX';
    try {
        $s = $pdo->query("SELECT value FROM settings WHERE `key` = 'website_name' LIMIT 1");
        $row = $s ? $s->fetchColumn() : false;
        if ($row) $shop_name = strtoupper($row);
    } catch (Exception $e) {}

    // Fetch all products ordered by category then ID
    $stmt = $pdo->query("
        SELECT p.*, c.name AS category_name
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        ORDER BY c.id ASC, p.id ASC
    ");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // -----------------------------------------------------------------------
    // PDF initialisation
    // -----------------------------------------------------------------------
    $pdf = new CataloguePDF('P', 'mm', 'A4');
    $pdf->shopName = $shop_name;
    $pdf->AliasNbPages();
    $pdf->SetMargins(10, 15, 10);        // left 10, top 15, right 10
    $pdf->SetAutoPageBreak(true, 15);    // 15 mm bottom safety margin
    $pdf->AddPage();

    // -----------------------------------------------------------------------
    // Grid constants (all values in mm)
    // -----------------------------------------------------------------------
    $cols        = 5;
    $col_width   = 35;      // each card width
    $col_gap     = 3.75;    // gap between columns: (190 - 5×35) / 4 = 3.75
    $card_height = 55;      // total card height
    $img_height  = 34;      // image area height inside card
    $row_gap     = 3;       // vertical gap between rows
    $margin_left = 10;
    $footer_h    = 15;      // reserved for footer
    $page_h      = 297;

    $usable_bottom = $page_h - $footer_h;
    $start_y       = $pdf->GetY();  // Y after header on page 1
    $col_idx       = 0;
    $row_idx       = 0;

    // -----------------------------------------------------------------------
    // Draw each product card
    // -----------------------------------------------------------------------
    foreach ($products as $p) {

        $x = $margin_left + $col_idx * ($col_width + $col_gap);
        $y = $start_y     + $row_idx * ($card_height + $row_gap);

        // ---- Page overflow: start new page ----
        if ($y + $card_height > $usable_bottom) {
            $pdf->AddPage();
            $start_y = 10;   // minimal top margin on continuation pages
            $col_idx = 0;
            $row_idx = 0;
            $x = $margin_left;
            $y = $start_y;
        }

        // ---- Card background + border ----
        $pdf->SetFillColor(255, 255, 255);
        $pdf->SetDrawColor(225, 225, 225);
        $pdf->SetLineWidth(0.25);
        $pdf->Rect($x, $y, $col_width, $card_height, 'DF');

        // ---- Product image ----
        $img_path = catalogue_getLocalImagePath($p['image_url']);
        $img_type = catalogue_getImageType($img_path);
        if ($img_type) {
            try {
                $pdf->Image(
                    $img_path,
                    $x + 0.5,               // slight inset from left card edge
                    $y + 0.5,               // slight inset from top card edge
                    $col_width - 1,         // fill card width minus inset
                    $img_height,            // fixed image height
                    $img_type
                );
            } catch (Exception $e) {
                // Image failed (corrupt / wrong type) – skip silently
            }
        }

        // ---- Product name ----
        $name_y = $y + $img_height + 2.5;
        $pdf->SetFont('Arial', '', 7);
        $pdf->SetTextColor(45, 45, 45);
        $pdf->SetXY($x + 1, $name_y);

        $title  = iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $p['title']);
        $max_w  = $col_width - 2;

        // Truncate to fit card width
        if ($pdf->GetStringWidth($title) > $max_w) {
            while (strlen($title) > 0 && $pdf->GetStringWidth($title . '...') > $max_w) {
                $title = substr($title, 0, -1);
            }
            $title .= '...';
        }
        $pdf->Cell($max_w, 4, $title, 0, 1, 'C');

        // ---- Product price (red, bold) ----
        $pdf->SetFont('Arial', 'B', 8.5);
        $pdf->SetTextColor(192, 41, 43);   // deep red matching reference image
        $pdf->SetXY($x + 1, $name_y + 5);
        $pdf->Cell($max_w, 5, 'Rs. ' . number_format((float)$p['price'], 0), 0, 1, 'C');

        // ---- Advance column/row ----
        $col_idx++;
        if ($col_idx >= $cols) {
            $col_idx = 0;
            $row_idx++;
        }
    }

    // -----------------------------------------------------------------------
    // Save PDF to disk
    // -----------------------------------------------------------------------
    $pdf_path = $root . '/catalogues/catalogue.pdf';
    $pdf->Output('F', $pdf_path);

    // -----------------------------------------------------------------------
    // Generate + cache QR code image (points to the served PDF URL)
    // -----------------------------------------------------------------------
    if (!empty($base_url)) {
        $pdf_url  = rtrim($base_url, '/') . '/catalogues/catalogue.pdf';
        $qr_url   = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($pdf_url);
        $qr_path  = $root . '/qrcodes/catalogue_qr.png';
        $qr_data  = @file_get_contents($qr_url);
        if ($qr_data) {
            file_put_contents($qr_path, $qr_data);
        }
    }

    return file_exists($pdf_path) && filesize($pdf_path) > 0;
}
