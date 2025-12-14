<?php
/**
 * Home Page
 * Rendered using View::render()
 */
?>

<!-- ===================== HERO SECTION ===================== -->
<section class="section" style="padding: 0; margin: 0;">
    <?php if (!empty($banners) && count($banners) > 0): ?>
        <?php View::partial('banner-hero', ['banners' => $banners]); ?>
    <?php else: ?>
        <div class="hero" 
             style=" display: flex; align-items: center; justify-content: center;">
            <div class="hero-content u-text-center">
                <h1 class="hero-title reveal">Welcome to APNA-MENS</h1>
                <p class="hero-subtitle reveal reveal-delay-1">
                    Premium menswear for the modern gentleman
                </p>
                <div class="hero-cta reveal reveal-delay-2">
                    <a href="/pages/shop.php" class="btn btn-primary btn-lg">Shop Now</a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</section>


<!-- ===================== FEATURED PRODUCTS ===================== -->
<?php if (!empty($featuredProducts)): ?>
<section class="section" style="padding: 60px 0;">
    <div class="container">

        <!-- Section Header -->
        <div class="section-title reveal" style="margin-bottom: 40px; text-align:center;">
            <h2 style="font-size: 32px; font-weight: bold;">Featured Products</h2>
            <p style="color: #666; margin-top: 8px;">Discover our handpicked selection</p>
        </div>

        <!-- Product Grid -->
        <div class="grid grid-cols-4 reveal" style="gap: 24px;">
            <?php 
            foreach ($featuredProducts as $product): 
                $product['image'] = $product['image'] ?? '/assets/images/placeholder.jpg';
            ?>
                <?php View::partial('product-card', ['product' => $product]); ?>
            <?php endforeach; ?>
        </div>

        <!-- CTA -->
        <div class="u-text-center u-mt-xl" style="margin-top: 40px;">
            <a href="/pages/shop.php" class="btn btn-outline btn-lg">View All Products</a>
        </div>

    </div>
</section>
<?php endif; ?>


<!-- ===================== CATEGORY SECTION ===================== -->
<?php if (!empty($categories)): ?>
<section class="section" style="padding: 60px 0; background: #540303ff;">
    <div class="container">

        <!-- Section Header -->
        <div class="section-title reveal" style="margin-bottom: 40px; text-align:center;">
            <h2 style="font-size: 32px; font-weight: bold;">Shop by Category</h2>
            <p style="color: #666;">Browse our collections</p>
        </div>

        <!-- Category Grid -->
        <div class="grid grid-cols-5 reveal" style="gap: 20px;">
            <?php foreach ($categories as $category): ?>
                <a href="/pages/shop.php?category=<?php echo $category['id']; ?>" 
                   class="card hover-lift"
                   style="padding: 25px; text-align:center; border-radius:8px;">

                    <div class="card-body">
                        <h3 class="card-title" 
                            style="font-size: 18px; font-weight: 600;">
                            <?php echo htmlspecialchars($category['name']); ?>
                        </h3>
                    </div>

                </a>
            <?php endforeach; ?>
        </div>

    </div>
</section>
<?php endif; ?>
