<?php
/**
 * Hero Banner Slideshow Component
 * Supports multiple banners
 * @var array $banners
 */
?>

<style>
/* Slideshow container */
.hero-slider {
    position: relative;
    width: 100%;
    height: 600px; /* 🔥 You can change height here */
    overflow: hidden;
}

/* Each slide */
.hero-slide {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-size: cover;
    background-position: center;
    opacity: 0;
    transition: opacity 1s ease-in-out;
}

/* Active slide visible */
.hero-slide.active {
    opacity: 1;
}

/* Content inside */
.hero-content {
    position: absolute;
    left: 60px;
    top: 50%;
    transform: translateY(-50%);
    color: #fff;
    max-width: 500px;
}

.hero-title {
    font-size: 52px;
    font-weight: bold;
}

.hero-subtitle {
    font-size: 18px;
    margin-top: 12px;
}

.hero-btn {
    display: inline-block;
    margin-top: 20px;
    padding: 12px 28px;
    font-size: 16px;
    background: #000;
    color: #fff;
    text-decoration: none;
    border-radius: 6px;
}

@media(max-width: 768px) {
    .hero-content {
        left: 20px;
        max-width: 90%;
    }
    .hero-title {
        font-size: 32px;
    }
}
</style>


<!-- Slider Wrapper -->
<div class="hero-slider">

    <?php foreach ($banners as $i => $banner): ?>
        <div class="hero-slide <?php echo $i === 0 ? 'active' : ''; ?>"
             style="background-image: url('/uploads/banners/<?php echo $banner['image'] ?: 'default.png'; ?>');">
             
            <div class="hero-content">
                <h1 class="hero-title"><?php echo htmlspecialchars($banner['title']); ?></h1>

                <?php if (!empty($banner['subtitle'])): ?>
                    <p class="hero-subtitle"><?php echo htmlspecialchars($banner['subtitle']); ?></p>
                <?php endif; ?>

                <?php if (!empty($banner['link'])): ?>
                    <a href="<?php echo htmlspecialchars($banner['link']); ?>" class="hero-btn">
                        <?php echo htmlspecialchars($banner['link_text'] ?? 'Shop Now'); ?>
                    </a>
                <?php endif; ?>
            </div>

        </div>
    <?php endforeach; ?>

</div>


<script>
// Simple autoplay slideshow
let slides = document.querySelectorAll(".hero-slide");
let index = 0;

setInterval(() => {
    slides[index].classList.remove("active");
    index = (index + 1) % slides.length;
    slides[index].classList.add("active");
}, 4000); // 4 seconds
</script>


