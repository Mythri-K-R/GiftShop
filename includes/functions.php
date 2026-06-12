<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/constants.php';

// ── Slugify ──────────────────────────────────────────────
function slugify(string $text): string {
    $text = preg_replace('/[^a-z0-9\s-]/i', '', strtolower(trim($text)));
    $text = preg_replace('/[\s-]+/', '-', $text);
    return trim($text, '-');
}

// ── CSRF ─────────────────────────────────────────────────
function csrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
function csrfField(): string {
    return '<input type="hidden" name="csrf_token" value="' . csrfToken() . '">';
}
function verifyCsrf(): void {
    if (($_POST['csrf_token'] ?? '') !== ($_SESSION['csrf_token'] ?? '')) {
        http_response_code(403);
        die('CSRF token mismatch.');
    }
}

// ── XSS / Sanitize ───────────────────────────────────────
function e(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function sanitizeInput(string $val): string {
    return trim(strip_tags($val));
}

// ── Currency ─────────────────────────────────────────────
function formatPrice(float $amount): string {
    return '₹' . number_format($amount, 0);
}
function formatDiscount(float $original, float $sale): string {
    if ($original <= 0) return '';
    $pct = round((($original - $sale) / $original) * 100);
    return $pct . '% OFF';
}

// ── Product helpers ──────────────────────────────────────
function getProducts(array $filters = [], int $limit = PRODUCTS_PER_PAGE, int $offset = 0): array {
    $where = ['p.is_active = 1', 'c.is_active = 1'];
    $params = [];

    if (!empty($filters['parent_category_id']) && _hasParentId()) {
        $subIds = array_column(
            dbRows("SELECT id FROM categories WHERE parent_id = ? AND is_active = 1", [(int)$filters['parent_category_id']]),
            'id'
        );
        if ($subIds) {
            $where[] = 'p.category_id IN (' . implode(',', array_fill(0, count($subIds), '?')) . ')';
            $params  = array_merge($params, $subIds);
        } else {
            $where[] = '1=0';
        }
    } elseif (!empty($filters['category_id'])) {
        $where[] = 'p.category_id = ?';
        $params[] = (int) $filters['category_id'];
    } elseif (!empty($filters['parent_category_id'])) {
        // Migration not run yet — treat parent_category_id as category_id fallback
        $where[] = 'p.category_id = ?';
        $params[] = (int) $filters['parent_category_id'];
    }
    if (!empty($filters['category_slug'])) {
        $where[] = 'c.slug = ?';
        $params[] = $filters['category_slug'];
    }
    if (!empty($filters['q'])) {
        $where[] = '(p.name LIKE ? OR p.code LIKE ? OR p.tags LIKE ? OR c.name LIKE ?)';
        $q = '%' . $filters['q'] . '%';
        $params[] = $q; $params[] = $q; $params[] = $q; $params[] = $q;
    }
    if (!empty($filters['trending']))    { $where[] = 'p.is_trending = 1'; }
    if (!empty($filters['best_seller'])) { $where[] = 'p.is_best_seller = 1'; }
    if (!empty($filters['featured']))    { $where[] = 'p.is_featured = 1'; }
    if (!empty($filters['new_arrival'])) { $where[] = 'p.is_new_arrival = 1'; }
    if (!empty($filters['festival']))    { $where[] = 'p.is_festival = 1'; }
    if (!empty($filters['corporate']))   { $where[] = 'p.is_corporate = 1'; }
    if (!empty($filters['customizable'])){ $where[] = 'p.is_customizable = 1'; }
    if (isset($filters['in_stock']))     { $where[] = 'p.stock_qty > 0'; }
    if (!empty($filters['min_price']))   { $where[] = 'p.price >= ?'; $params[] = (float) $filters['min_price']; }
    if (!empty($filters['max_price']))   { $where[] = 'p.price <= ?'; $params[] = (float) $filters['max_price']; }

    $orderBy = match($filters['sort'] ?? 'latest') {
        'price_asc'   => 'p.price ASC',
        'price_desc'  => 'p.price DESC',
        'popular'     => 'p.view_count DESC',
        'oldest'      => 'p.created_at ASC',
        default       => 'p.created_at DESC',
    };

    $sql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug, c.color AS category_color
            FROM products p
            JOIN categories c ON p.category_id = c.id
            WHERE " . implode(' AND ', $where) . "
            ORDER BY $orderBy
            LIMIT ? OFFSET ?";
    $params[] = $limit;
    $params[] = $offset;

    return dbRows($sql, $params);
}

function countProducts(array $filters = []): int {
    $where = ['p.is_active = 1', 'c.is_active = 1'];
    $params = [];

    if (!empty($filters['parent_category_id']) && _hasParentId()) {
        $subIds = array_column(
            dbRows("SELECT id FROM categories WHERE parent_id = ? AND is_active = 1", [(int)$filters['parent_category_id']]),
            'id'
        );
        if ($subIds) {
            $where[] = 'p.category_id IN (' . implode(',', array_fill(0, count($subIds), '?')) . ')';
            $params  = array_merge($params, $subIds);
        } else {
            $where[] = '1=0';
        }
    } elseif (!empty($filters['category_id'])) {
        $where[] = 'p.category_id = ?'; $params[] = (int) $filters['category_id'];
    } elseif (!empty($filters['parent_category_id'])) {
        $where[] = 'p.category_id = ?'; $params[] = (int) $filters['parent_category_id'];
    }
    if (!empty($filters['category_slug'])) { $where[] = 'c.slug = ?'; $params[] = $filters['category_slug']; }
    if (!empty($filters['q'])) {
        $where[] = '(p.name LIKE ? OR p.code LIKE ? OR p.tags LIKE ? OR c.name LIKE ?)';
        $q = '%' . $filters['q'] . '%';
        $params[] = $q; $params[] = $q; $params[] = $q; $params[] = $q;
    }
    if (!empty($filters['trending']))    { $where[] = 'p.is_trending = 1'; }
    if (!empty($filters['best_seller'])) { $where[] = 'p.is_best_seller = 1'; }
    if (!empty($filters['featured']))    { $where[] = 'p.is_featured = 1'; }
    if (!empty($filters['new_arrival'])) { $where[] = 'p.is_new_arrival = 1'; }
    if (!empty($filters['festival']))    { $where[] = 'p.is_festival = 1'; }
    if (!empty($filters['corporate']))   { $where[] = 'p.is_corporate = 1'; }
    if (!empty($filters['min_price']))   { $where[] = 'p.price >= ?'; $params[] = (float) $filters['min_price']; }
    if (!empty($filters['max_price']))   { $where[] = 'p.price <= ?'; $params[] = (float) $filters['max_price']; }

    $sql = "SELECT COUNT(*) FROM products p JOIN categories c ON p.category_id = c.id WHERE " . implode(' AND ', $where);
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return (int) $stmt->fetchColumn();
}

function getProduct(int $id): ?array {
    return dbRow("SELECT p.*, c.name AS category_name, c.slug AS category_slug, c.color AS category_color
                  FROM products p JOIN categories c ON p.category_id = c.id
                  WHERE p.id = ? AND p.is_active = 1", [$id]);
}
function getProductBySlug(string $slug): ?array {
    return dbRow("SELECT p.*, c.name AS category_name, c.slug AS category_slug, c.color AS category_color
                  FROM products p JOIN categories c ON p.category_id = c.id
                  WHERE p.slug = ? AND p.is_active = 1", [$slug]);
}
function getProductImages(int $productId): array {
    return dbRows("SELECT * FROM product_images WHERE product_id = ? ORDER BY sort_order ASC", [$productId]);
}
function incrementProductView(int $productId): void {
    dbExec("UPDATE products SET view_count = view_count + 1 WHERE id = ?", [$productId]);
    dbInsert("INSERT INTO product_views (product_id, session_id, ip_address) VALUES (?,?,?)", [
        $productId, session_id(), $_SERVER['REMOTE_ADDR'] ?? ''
    ]);
}

// ── Category helpers ─────────────────────────────────────
function _hasParentId(): bool {
    static $result = null;
    if ($result === null) {
        try {
            db()->query("SELECT parent_id FROM categories LIMIT 1");
            $result = true;
        } catch (\Throwable $e) {
            $result = false;
        }
    }
    return $result;
}

function getCategories(bool $withCount = false): array {
    if (!_hasParentId()) {
        // Migration not run yet — return all categories with basic count
        if ($withCount) {
            return dbRows("SELECT c.*, COUNT(p.id) AS product_count
                           FROM categories c
                           LEFT JOIN products p ON p.category_id = c.id AND p.is_active = 1
                           WHERE c.is_active = 1 GROUP BY c.id ORDER BY c.display_order ASC");
        }
        return dbRows("SELECT * FROM categories WHERE is_active = 1 ORDER BY display_order ASC");
    }
    // Post-migration: return top-level parent categories only
    if ($withCount) {
        return dbRows("SELECT c.*,
                          (SELECT COUNT(p.id) FROM products p
                           JOIN categories sc ON p.category_id = sc.id
                           WHERE (sc.parent_id = c.id OR p.category_id = c.id)
                           AND p.is_active = 1) AS product_count
                       FROM categories c
                       WHERE c.is_active = 1 AND c.parent_id IS NULL
                       ORDER BY c.display_order ASC");
    }
    return dbRows("SELECT * FROM categories WHERE is_active = 1 AND parent_id IS NULL ORDER BY display_order ASC");
}
function getCategoryChildren(int $parentId, bool $withCount = false): array {
    if (!_hasParentId()) return [];
    if ($withCount) {
        return dbRows("SELECT c.*, COUNT(p.id) AS product_count
                       FROM categories c
                       LEFT JOIN products p ON p.category_id = c.id AND p.is_active = 1
                       WHERE c.parent_id = ? AND c.is_active = 1
                       GROUP BY c.id ORDER BY c.display_order ASC", [$parentId]);
    }
    return dbRows("SELECT * FROM categories WHERE parent_id = ? AND is_active = 1 ORDER BY display_order ASC", [$parentId]);
}
function getAllCategories(): array {
    if (!_hasParentId()) {
        return dbRows("SELECT * FROM categories WHERE is_active = 1 ORDER BY display_order ASC");
    }
    return dbRows("SELECT * FROM categories WHERE is_active = 1 ORDER BY parent_id ASC, display_order ASC");
}
function getCategory(int $id): ?array {
    return dbRow("SELECT * FROM categories WHERE id = ? AND is_active = 1", [$id]);
}
function getCategoryBySlug(string $slug): ?array {
    return dbRow("SELECT * FROM categories WHERE slug = ? AND is_active = 1", [$slug]);
}

// ── Banner helpers ───────────────────────────────────────
function getActiveBanners(): array {
    $today = date('Y-m-d');
    return dbRows("SELECT * FROM banners WHERE is_active = 1
                   AND (start_date IS NULL OR start_date <= ?)
                   AND (end_date IS NULL OR end_date >= ?)
                   ORDER BY display_order ASC", [$today, $today]);
}

// ── Review helpers ───────────────────────────────────────
function getReviews(int $limit = 10): array {
    return dbRows("SELECT * FROM reviews WHERE is_active = 1 ORDER BY sort_order ASC LIMIT ?", [$limit]);
}

// ── Image helpers ────────────────────────────────────────
function productImage(array $product): string {
    if (!empty($product['thumbnail'])) return $product['thumbnail'];
    return 'https://placehold.co/400x400/f3e8ff/7c3aed?text=' . urlencode($product['name'] ?? 'Product');
}
function categoryImage(array $cat): string {
    if (!empty($cat['image'])) return $cat['image'];
    return 'https://placehold.co/400x400/fce7f3/ff4da6?text=' . urlencode($cat['name'] ?? 'Category');
}

// ── Pagination ───────────────────────────────────────────
function paginate(int $total, int $perPage, int $current, string $urlPattern): string {
    $pages = (int) ceil($total / $perPage);
    if ($pages <= 1) return '';
    $html = '<nav class="pagination-nav"><ul class="pagination justify-content-center flex-wrap gap-1">';
    if ($current > 1) {
        $html .= '<li class="page-item"><a class="page-link" href="' . sprintf($urlPattern, $current - 1) . '">‹</a></li>';
    }
    $start = max(1, $current - 2);
    $end   = min($pages, $current + 2);
    if ($start > 1) { $html .= '<li class="page-item"><a class="page-link" href="' . sprintf($urlPattern, 1) . '">1</a></li>'; if ($start > 2) $html .= '<li class="page-item disabled"><span class="page-link">…</span></li>'; }
    for ($i = $start; $i <= $end; $i++) {
        $active = $i === $current ? ' active' : '';
        $html .= '<li class="page-item' . $active . '"><a class="page-link" href="' . sprintf($urlPattern, $i) . '">' . $i . '</a></li>';
    }
    if ($end < $pages) { if ($end < $pages - 1) $html .= '<li class="page-item disabled"><span class="page-link">…</span></li>'; $html .= '<li class="page-item"><a class="page-link" href="' . sprintf($urlPattern, $pages) . '">' . $pages . '</a></li>'; }
    if ($current < $pages) {
        $html .= '<li class="page-item"><a class="page-link" href="' . sprintf($urlPattern, $current + 1) . '">›</a></li>';
    }
    $html .= '</ul></nav>';
    return $html;
}

// ── Image upload ──────────────────────────────────────────
function uploadImage(array $file, string $dir, string $prefix = 'img'): string|false {
    if ($file['error'] !== UPLOAD_ERR_OK) return false;
    if ($file['size'] > MAX_UPLOAD_SIZE) return false;
    if (!in_array($file['type'], ALLOWED_IMAGE_TYPES)) return false;

    $ext = match($file['type']) {
        'image/jpeg' => 'jpg', 'image/png' => 'png',
        'image/webp' => 'webp', 'image/gif' => 'gif', default => 'jpg'
    };
    $filename = $prefix . '_' . uniqid() . '.' . $ext;
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    if (move_uploaded_file($file['tmp_name'], $dir . $filename)) {
        return $filename;
    }
    return false;
}

// ── Redirect ──────────────────────────────────────────────
function redirect(string $url): never {
    header('Location: ' . $url);
    exit;
}

// ── Flash messages ────────────────────────────────────────
function flash(string $key, string $message = ''): string {
    if ($message !== '') {
        $_SESSION['flash'][$key] = $message;
        return '';
    }
    $msg = $_SESSION['flash'][$key] ?? '';
    unset($_SESSION['flash'][$key]);
    return $msg;
}

// ── Active nav ────────────────────────────────────────────
function navActive(string $page): string {
    $current = basename($_SERVER['PHP_SELF'], '.php');
    return $current === $page ? 'active' : '';
}

// ── Build WhatsApp URL ────────────────────────────────────
function whatsAppUrl(string $message): string {
    $phone = getSetting('shop_whatsapp', '919876543210');
    return 'https://wa.me/' . $phone . '?text=' . rawurlencode($message);
}

// ── QR code URL (Google Charts) ──────────────────────────
function qrUrl(string $data, int $size = 200): string {
    return 'https://api.qrserver.com/v1/create-qr-code/?size=' . $size . 'x' . $size . '&data=' . urlencode($data);
}
