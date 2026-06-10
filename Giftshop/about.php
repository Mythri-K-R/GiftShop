<?php
session_start();
?>
<?php include 'components/header.php'; ?>

<style>
/* About Section Hover and Glassmorphism */
.about-card {
    max-width: 800px;
    margin: 0 auto;
    text-align: center;
    background: var(--glass-bg);
    backdrop-filter: blur(20px);
    padding: 4rem;
    border-radius: 20px;
    border: 1px solid var(--glass-border);
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    color: var(--text-color);
    transition: transform 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275), box-shadow 0.5s ease;
    position: relative;
    overflow: hidden;
}

.about-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; width: 100%; height: 100%;
    background: linear-gradient(135deg, rgba(255,255,255,0.6) 0%, rgba(255,255,255,0) 100%);
    opacity: 0;
    transition: opacity 0.5s ease;
    pointer-events: none;
}

.about-card:hover {
    transform: translateY(-15px) scale(1.02);
    box-shadow: 0 25px 50px rgba(108, 99, 255, 0.2);
}

.about-card:hover::before {
    opacity: 1;
}

.about-text {
    font-size: 1.2rem;
    line-height: 1.8;
    margin-bottom: 2rem;
    color: var(--dark);
    position: relative;
    z-index: 1;
}
</style>

<section class="section reveal" style="min-height: 70vh; display: flex; align-items: center;">
    <div class="about-card animate-fade-in">
        <h1 class="section-title" style="margin-bottom: 2rem;">About Ratna Graphix</h1>
        <p class="about-text">
            Welcome to <strong>Ratna Graphix</strong>, your ultimate destination for high-quality, customized gifts. 
            We believe that every gift should tell a unique story. That's why we specialize in creating personalized 
            photo frames and custom ceramic mugs that capture your most cherished memories.
        </p>
        <p class="about-text" style="margin-bottom: 0;">
            Our mission is to combine premium craftsmanship with beautiful design aesthetics to deliver products 
            that bring joy and warmth to your loved ones. Whether it's a birthday, anniversary, or just because, 
            Ratna Graphix is here to make your moments unforgettable.
        </p>
    </div>
</section>

<?php include 'components/footer.php'; ?>
