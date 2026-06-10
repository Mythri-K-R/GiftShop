<?php
include 'header.php';

// Toggle block/unblock customer
if (isset($_GET['toggle_block'], $_GET['phone'])) {
    $phone = trim($_GET['phone']);
    // Upsert into customers table
    $s = $pdo->prepare("SELECT id, is_blocked FROM customers WHERE phone = ?");
    $s->execute([$phone]);
    $row = $s->fetch(PDO::FETCH_ASSOC);
    if ($row) {
        $new = $row['is_blocked'] ? 0 : 1;
        $pdo->prepare("UPDATE customers SET is_blocked = ? WHERE phone = ?")->execute([$new, $phone]);
        $_SESSION['success_msg'] = $new ? "Customer blocked." : "Customer unblocked.";
    } else {
        // First time — insert as blocked
        $pdo->prepare("INSERT INTO customers (phone, is_blocked) VALUES (?, 1)")->execute([$phone]);
        $_SESSION['success_msg'] = "Customer blocked.";
    }
    header("Location: users.php");
    exit;
}

// Delete customer record
if (isset($_GET['delete_customer'])) {
    $id = intval($_GET['delete_customer']);
    $pdo->prepare("DELETE FROM customers WHERE id = ?")->execute([$id]);
    $_SESSION['success_msg'] = "Customer record removed.";
    header("Location: users.php");
    exit;
}

// Aggregate customers from enquiries (unique phones + counts)
$enq_data = $pdo->query("
    SELECT customer_phone AS phone,
           COUNT(*) AS enquiry_count,
           GROUP_CONCAT(product_name, ', ') AS products,
           MAX(created_at) AS last_seen
    FROM enquiries
    GROUP BY customer_phone
    ORDER BY enquiry_count DESC
")->fetchAll(PDO::FETCH_ASSOC);

// Fetch blocked phones from customers table
$blocked_stmt = $pdo->query("SELECT phone, is_blocked, notes FROM customers");
$blocked_map  = [];
foreach ($blocked_stmt->fetchAll(PDO::FETCH_ASSOC) as $c) {
    $blocked_map[$c['phone']] = $c;
}

$total_customers = count($enq_data);
$blocked_count   = count(array_filter($blocked_map, fn($c) => $c['is_blocked']));
?>

<!-- Stats -->
<div class="admin-stats-grid" style="grid-template-columns: repeat(3, 1fr); margin-bottom:1.5rem;">
    <div class="admin-stat-card">
        <div class="admin-stat-info"><h3>Total Customers</h3><div class="num"><?= $total_customers ?></div></div>
        <div class="admin-stat-icon"><i class="fas fa-users"></i></div>
    </div>
    <div class="admin-stat-card secondary">
        <div class="admin-stat-info"><h3>Blocked</h3><div class="num"><?= $blocked_count ?></div></div>
        <div class="admin-stat-icon"><i class="fas fa-ban"></i></div>
    </div>
    <div class="admin-stat-card success">
        <div class="admin-stat-info"><h3>Total Enquiries</h3>
            <div class="num"><?= array_sum(array_column($enq_data, 'enquiry_count')) ?></div>
        </div>
        <div class="admin-stat-icon" style="color:var(--admin-success); background:rgba(46,204,113,0.1);"><i class="fab fa-whatsapp"></i></div>
    </div>
</div>

<!-- Customer Table -->
<div class="admin-card">
    <div class="admin-card-header">
        <h2><i class="fas fa-users"></i> Customer List</h2>
        <span style="font-size:0.85rem; color:var(--admin-text-muted);">Based on WhatsApp enquiries</span>
    </div>
    <?php if (empty($enq_data)): ?>
        <p style="color:var(--admin-text-muted);">No customer enquiries yet.</p>
    <?php else: ?>
    <div class="admin-table-container">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Phone Number</th>
                    <th>Enquiries</th>
                    <th>Products Enquired</th>
                    <th>Last Seen</th>
                    <th>Status</th>
                    <th style="text-align:center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($enq_data as $i => $c):
                    $info      = $blocked_map[$c['phone']] ?? null;
                    $is_blocked= $info && $info['is_blocked'];
                    $products_preview = implode(', ', array_slice(explode(', ', $c['products']), 0, 2));
                    if (str_word_count($c['products']) > str_word_count($products_preview)) $products_preview .= '…';
                ?>
                <tr style="<?= $is_blocked ? 'opacity:0.55;' : '' ?>">
                    <td style="color:var(--admin-text-muted);"><?= $i + 1 ?></td>
                    <td>
                        <div style="display:flex; align-items:center; gap:8px;">
                            <div style="width:34px;height:34px;border-radius:50%;background:rgba(138,112,255,0.15);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <i class="fas fa-user" style="color:var(--admin-primary);font-size:0.85rem;"></i>
                            </div>
                            <div>
                                <div style="font-weight:600;"><?= htmlspecialchars($c['phone']) ?></div>
                                <?php if ($info && !empty($info['notes'])): ?>
                                <div style="font-size:0.72rem; color:var(--admin-text-muted);"><?= htmlspecialchars($info['notes']) ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="admin-badge admin-badge-info"><?= $c['enquiry_count'] ?></span>
                    </td>
                    <td style="font-size:0.83rem; color:var(--admin-text-muted); max-width:220px;">
                        <?= htmlspecialchars($products_preview) ?>
                    </td>
                    <td style="font-size:0.82rem; color:var(--admin-text-muted);"><?= date('d M Y', strtotime($c['last_seen'])) ?></td>
                    <td>
                        <?php if ($is_blocked): ?>
                            <span class="admin-badge admin-badge-danger"><i class="fas fa-ban"></i> Blocked</span>
                        <?php else: ?>
                            <span class="admin-badge admin-badge-success"><i class="fas fa-check"></i> Active</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div style="display:flex; gap:6px; justify-content:center;">
                            <a href="https://wa.me/<?= urlencode(preg_replace('/[^0-9]/', '', $c['phone'])) ?>"
                               target="_blank"
                               class="admin-icon-btn" style="background:rgba(37,211,102,0.15); color:#25d366;" title="Chat on WhatsApp">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                            <a href="users.php?toggle_block=1&phone=<?= urlencode($c['phone']) ?>"
                               class="admin-icon-btn <?= $is_blocked ? 'admin-icon-btn-edit' : 'admin-icon-btn-delete' ?>"
                               title="<?= $is_blocked ? 'Unblock Customer' : 'Block Customer' ?>"
                               onclick="return confirm('<?= $is_blocked ? 'Unblock' : 'Block' ?> this customer?');">
                                <i class="fas fa-<?= $is_blocked ? 'lock-open' : 'ban' ?>"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const alertBanner = document.getElementById('admin-flash-alert');
    if (alertBanner) {
        setTimeout(() => {
            alertBanner.style.transition = 'opacity 0.6s ease';
            alertBanner.style.opacity = '0';
            setTimeout(() => alertBanner.remove(), 600);
        }, 4000);
    }
});
</script>
</body>
</html>
