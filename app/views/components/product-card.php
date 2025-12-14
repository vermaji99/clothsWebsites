<?php
/**
 * Product Card Component
 * @var array $product
 */
$image = $product['image'] ?? '/assets/images/placeholder.jpg';
$price = number_format($product['price'], 2);
$comparePrice = $product['compare_price'] ? number_format($product['compare_price'], 2) : null;
$discount = $comparePrice ? round((($product['compare_price'] - $product['price']) / $product['compare_price']) * 100) : 0;
?>
<div class="product-card reveal">
    <div class="product-card-image">
        <?php if ($discount > 0): ?>
            <span class="product-card-badge">-<?php echo $discount; ?>%</span>
        <?php endif; ?>
        
        <img src="<?php echo htmlspecialchars($image); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
        
        <div class="product-card-actions">
            <button class="product-card-action-btn wishlist-toggle" data-product-id="<?php echo $product['id']; ?>" title="Add to wishlist">
                <span class="material-symbols-outlined">favorite</span>
            </button>
            <button class="product-card-action-btn add-to-cart" data-product-id="<?php echo $product['id']; ?>" title="Add to cart">
                <span class="material-symbols-outlined">shopping_cart</span>
            </button>
        </div>
    </div>
    
    <div class="product-card-info">
        <h3 class="product-card-title">
            <a href="/pages/product.php?id=<?php echo $product['id']; ?>">
                <?php echo htmlspecialchars($product['name']); ?>
            </a>
        </h3>
        
        <div class="product-card-price">
            <span class="product-card-price-current">₹<?php echo $price; ?></span>
            <?php if ($comparePrice): ?>
                <span class="product-card-price-old">₹<?php echo $comparePrice; ?></span>
            <?php endif; ?>
        </div>
        
        <div class="product-card-buttons">
            <button class="btn btn-primary btn-sm add-to-cart" data-product-id="<?php echo $product['id']; ?>" style="flex: 1;">
                <span class="material-symbols-outlined" style="font-size: 18px;">shopping_cart</span>
                Add to Cart
            </button>
            <button class="btn btn-outline btn-sm buy-now" data-product-id="<?php echo $product['id']; ?>" style="flex: 1;">
                Buy Now
            </button>
        </div>
    </div>
</div>

