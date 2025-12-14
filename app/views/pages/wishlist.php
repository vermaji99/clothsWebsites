<?php
/**
 * Wishlist Page
 * Note: This file is rendered through View::render() which handles the layout
 */
?>

<section class="section">
    <div class="container">
        <h1 class="reveal">My Wishlist</h1>
        
        <?php if (empty($items)): ?>
            <div class="card u-text-center u-p-xl u-mt-xl">
                <p class="u-text-muted u-mb-lg">Your wishlist is empty</p>
                <a href="/pages/shop.php" class="btn btn-primary">Browse Products</a>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-4 reveal">
                <?php foreach ($items as $item): ?>
                    <?php View::partial('product-card', ['product' => $item]); ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>


