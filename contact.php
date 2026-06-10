<?php
require_once 'includes/init.php';
$pageTitle = 'Contact Us';
$pageDesc  = 'Get in touch with Ratna Graphix. We\'re here to help with custom orders.';
$shopName    = getSetting('shop_name','Ratna Graphix');
$shopPhone   = getSetting('shop_phone','');
$shopEmail   = getSetting('shop_email','');
$shopAddress = getSetting('shop_address','');
$waNumber    = getSetting('shop_whatsapp','919876543210');

$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $name    = sanitizeInput($_POST['name'] ?? '');
    $email   = sanitizeInput($_POST['email'] ?? '');
    $phone   = sanitizeInput($_POST['phone'] ?? '');
    $subject = sanitizeInput($_POST['subject'] ?? '');
    $message = sanitizeInput($_POST['message'] ?? '');

    if (!$name || !$message) {
        $error = 'Please fill in your name and message.';
    } else {
        try {
            dbInsert("INSERT INTO inquiries (name, email, phone, subject, message, ip_address) VALUES (?,?,?,?,?,?)", [
                $name, $email, $phone, $subject, $message, $_SERVER['REMOTE_ADDR'] ?? ''
            ]);
            $success = 'Thank you! Your message has been received. We\'ll get back to you shortly.';
        } catch (Exception $e) {
            $error = 'Something went wrong. Please try WhatsApp for quick response.';
        }
    }
}
?>
<?php include 'components/header.php'; ?>

<div class="page-hero">
  <div class="container">
    <h1><i class="bi bi-envelope-heart"></i> Contact Us</h1>
    <p>We'd love to hear from you — reach out via WhatsApp, email, or the form below</p>
  </div>
</div>

<div class="breadcrumb-section">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php"><i class="bi bi-house"></i> Home</a></li>
        <li class="breadcrumb-item active">Contact</li>
      </ol>
    </nav>
  </div>
</div>

<section class="section">
  <div class="container">
    <div class="row g-5">
      <!-- Contact Info -->
      <div class="col-lg-4">
        <h3 style="font-weight:800;color:var(--dark);margin-bottom:1.5rem">Get In Touch</h3>

        <!-- Quick Contact Cards -->
        <div class="d-flex flex-column gap-3 mb-4">
          <a href="https://wa.me/<?= e($waNumber) ?>"
             target="_blank"
             style="background:linear-gradient(135deg,#25D366,#128C7E);color:#fff;border-radius:var(--radius);padding:1.25rem;display:flex;align-items:center;gap:1rem;text-decoration:none">
            <i class="bi bi-whatsapp" style="font-size:1.8rem;flex-shrink:0"></i>
            <div>
              <div style="font-weight:700;font-size:.92rem">WhatsApp (Fastest)</div>
              <div style="opacity:.85;font-size:.82rem">Chat for instant response</div>
            </div>
          </a>

          <?php if ($shopPhone): ?>
          <a href="tel:<?= e($shopPhone) ?>"
             style="background:var(--light-bg);color:var(--dark);border-radius:var(--radius);padding:1.25rem;display:flex;align-items:center;gap:1rem;text-decoration:none;border:1px solid var(--border)">
            <i class="bi bi-telephone-fill" style="font-size:1.8rem;color:var(--purple);flex-shrink:0"></i>
            <div>
              <div style="font-weight:700;font-size:.92rem">Call Us</div>
              <div style="color:var(--muted);font-size:.82rem"><?= e($shopPhone) ?></div>
            </div>
          </a>
          <?php endif; ?>

          <?php if ($shopEmail): ?>
          <a href="mailto:<?= e($shopEmail) ?>"
             style="background:var(--light-bg);color:var(--dark);border-radius:var(--radius);padding:1.25rem;display:flex;align-items:center;gap:1rem;text-decoration:none;border:1px solid var(--border)">
            <i class="bi bi-envelope-fill" style="font-size:1.8rem;color:var(--pink);flex-shrink:0"></i>
            <div>
              <div style="font-weight:700;font-size:.92rem">Email Us</div>
              <div style="color:var(--muted);font-size:.82rem"><?= e($shopEmail) ?></div>
            </div>
          </a>
          <?php endif; ?>
        </div>

        <?php if ($shopAddress): ?>
        <div style="background:var(--light-bg);border-radius:var(--radius);padding:1.25rem;border:1px solid var(--border)">
          <div style="display:flex;align-items:flex-start;gap:.75rem">
            <i class="bi bi-geo-alt-fill" style="color:var(--pink);font-size:1.3rem;flex-shrink:0;margin-top:.1rem"></i>
            <div>
              <div style="font-weight:700;font-size:.9rem;color:var(--dark);margin-bottom:.3rem">Visit Our Store</div>
              <div style="color:var(--muted);font-size:.85rem;line-height:1.6"><?= nl2br(e($shopAddress)) ?></div>
            </div>
          </div>
        </div>

        <!-- Map placeholder -->
        <div style="border-radius:var(--radius);overflow:hidden;margin-top:1rem;border:1px solid var(--border)">
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d248849.886539092!2d77.49085!3d12.9715987!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bae1670c9b44e6d%3A0xf8dfc3e8517e4fe0!2sBengaluru%2C%20Karnataka!5e0!3m2!1sen!2sin!4v1699999999999!5m2!1sen!2sin"
            width="100%" height="180" style="border:0;display:block" allowfullscreen loading="lazy">
          </iframe>
        </div>
        <?php endif; ?>
      </div>

      <!-- Contact Form -->
      <div class="col-lg-8">
        <div style="background:#fff;border-radius:var(--radius-lg);padding:2rem;border:1px solid var(--border);box-shadow:var(--shadow-sm)">
          <h3 style="font-weight:800;color:var(--dark);margin-bottom:.5rem">Send Us a Message</h3>
          <p style="color:var(--muted);font-size:.88rem;margin-bottom:2rem">We typically respond within a few hours.</p>

          <?php if ($success): ?>
          <div class="alert alert-success d-flex align-items-center gap-2" style="border-radius:var(--radius-sm)">
            <i class="bi bi-check-circle-fill"></i> <?= e($success) ?>
          </div>
          <?php endif; ?>
          <?php if ($error): ?>
          <div class="alert alert-danger d-flex align-items-center gap-2" style="border-radius:var(--radius-sm)">
            <i class="bi bi-exclamation-circle-fill"></i> <?= e($error) ?>
          </div>
          <?php endif; ?>

          <form method="post" action="contact.php">
            <?= csrfField() ?>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" placeholder="Your full name" required value="<?= e($_POST['name']??'') ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">Phone Number</label>
                <input type="tel" name="phone" class="form-control" placeholder="Your phone" value="<?= e($_POST['phone']??'') ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="your@email.com" value="<?= e($_POST['email']??'') ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">Subject</label>
                <select name="subject" class="form-select">
                  <option value="">Select a subject</option>
                  <option <?= ($_POST['subject']??'')==='Product Enquiry'?'selected':'' ?>>Product Enquiry</option>
                  <option <?= ($_POST['subject']??'')==='Custom Order'?'selected':'' ?>>Custom Order</option>
                  <option <?= ($_POST['subject']??'')==='Bulk Order'?'selected':'' ?>>Bulk Order</option>
                  <option <?= ($_POST['subject']??'')==='Corporate Gifting'?'selected':'' ?>>Corporate Gifting</option>
                  <option <?= ($_POST['subject']??'')==='Other'?'selected':'' ?>>Other</option>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label">Message <span class="text-danger">*</span></label>
                <textarea name="message" class="form-control" rows="5" placeholder="Tell us what you need..." required><?= e($_POST['message']??'') ?></textarea>
              </div>
              <div class="col-12">
                <div class="d-flex gap-3 flex-wrap">
                  <button type="submit" class="btn-grad" style="padding:.7rem 2rem;border-radius:50px">
                    <i class="bi bi-send-fill"></i> Send Message
                  </button>
                  <a href="https://wa.me/<?= e($waNumber) ?>" target="_blank" class="btn-wa" style="padding:.7rem 2rem">
                    <i class="bi bi-whatsapp"></i> WhatsApp Instead
                  </a>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include 'components/footer.php'; ?>
