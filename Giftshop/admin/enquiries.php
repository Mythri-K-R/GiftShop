<?php
include 'header.php';

// Handle Mark as Seen Action
if (isset($_GET['seen'])) {
    $id = intval($_GET['seen']);
    try {
        $stmt = $pdo->prepare("UPDATE enquiries SET status = 'Seen' WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['success_msg'] = "Enquiry marked as Seen!";
    } catch (PDOException $e) {
        $_SESSION['error_msg'] = "Failed to update enquiry: " . $e->getMessage();
    }
    header("Location: enquiries.php");
    exit;
}

// Handle Delete Action
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    try {
        $stmt = $pdo->prepare("DELETE FROM enquiries WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['success_msg'] = "Enquiry Deleted Successfully!";
    } catch (PDOException $e) {
        $_SESSION['error_msg'] = "Failed to delete enquiry: " . $e->getMessage();
    }
    header("Location: enquiries.php");
    exit;
}

// Fetch all enquiries
$stmt = $pdo->query("SELECT * FROM enquiries ORDER BY created_at DESC");
$enquiries = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="admin-card">
    <div class="admin-card-header">
        <h2><i class="fab fa-whatsapp"></i> Customer WhatsApp Enquiries</h2>
    </div>
    
    <div class="admin-table-container">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Product Name</th>
                    <th>Customer Message</th>
                    <th>Customer Phone</th>
                    <th>Status</th>
                    <th style="text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($enquiries)): ?>
                    <tr>
                        <td colspan="6" style="text-align: center; color: var(--admin-text-muted); padding: 3rem;">No customer enquiries logged yet. Click WhatsApp buttons on products to test logging.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($enquiries as $enq): ?>
                        <tr>
                            <td style="color: var(--admin-text-muted);"><?= date('M d, Y - g:i a', strtotime($enq['created_at'])) ?></td>
                            <td style="font-weight: 600; color: #fff;"><?= htmlspecialchars($enq['product_name']) ?></td>
                            <td style="font-size: 0.9rem; color: var(--admin-text-muted); max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="<?= htmlspecialchars($enq['customer_message'] ?? '') ?>">
                                <?= htmlspecialchars($enq['customer_message'] ?? '-') ?>
                            </td>
                            <td style="font-family: monospace;"><?= htmlspecialchars($enq['customer_phone'] ?: 'N/A') ?></td>
                            <td>
                                <?php if ($enq['status'] === 'Pending'): ?>
                                    <span class="admin-badge admin-badge-danger">Pending</span>
                                <?php else: ?>
                                    <span class="admin-badge admin-badge-success">Seen</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div style="display: flex; gap: 8px; justify-content: center;">
                                    <?php if ($enq['status'] === 'Pending'): ?>
                                        <a href="enquiries.php?seen=<?= $enq['id'] ?>" class="admin-btn admin-btn-secondary" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;" title="Mark as Seen">
                                            <i class="fas fa-check"></i> Mark Seen
                                        </a>
                                    <?php endif; ?>
                                    <a href="enquiries.php?delete=<?= $enq['id'] ?>" class="admin-icon-btn admin-icon-btn-delete" title="Delete Log" onclick="return confirm('Are you sure you want to delete this enquiry log?');">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
// Close layout tags from header.php
?>
    </main>
</div>
</body>
</html>
