<?php
/**
 * Product Detail Page
 * Note: This file is rendered through View::render() which handles the layout
 */
$primaryImage = !empty($images) && isset($images[0]['image_path']) ? $images[0]['image_path'] : '/assets/images/placeholder.jpg';
?>

<section class="section">
    <div class="container">
        <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 3rem;">
            <div class="reveal">
                <div class="product-slider">
                    <img src="<?php echo htmlspecialchars($primaryImage); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="width: 100%; border-radius: var(--radius-lg);">
                </div>
            </div>
            
            <div class="reveal reveal-delay-1">
                <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                <div class="u-flex u-items-center u-gap-md u-mb-lg">
                    <span class="u-text-primary u-text-2xl u-font-bold">₹<?php echo number_format($product['price'], 2); ?></span>
                    <?php if ($product['compare_price']): ?>
                        <span class="u-text-muted u-line-through">₹<?php echo number_format($product['compare_price'], 2); ?></span>
                    <?php endif; ?>
                </div>
                
                <div class="u-mb-lg">
                    <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                </div>
                
                <div class="u-mb-lg">
                    <label class="form-label">Quantity</label>
                    <div class="u-flex u-items-center u-gap-sm">
                        <button class="btn btn-secondary" onclick="decreaseQty()">-</button>
                        <input type="number" id="quantity" value="1" min="1" max="<?php echo $product['stock_quantity']; ?>" class="form-input" style="width: 80px; text-align: center;">
                        <button class="btn btn-secondary" onclick="increaseQty()">+</button>
                    </div>
                </div>
                
                <div class="u-flex u-gap-md u-mb-lg">
                    <button class="btn btn-primary btn-lg add-to-cart" data-product-id="<?php echo $product['id']; ?>" style="flex: 1;">
                        <span class="material-symbols-outlined">shopping_cart</span>
                        Add to Cart
                    </button>
                    <button class="btn btn-outline btn-lg buy-now" data-product-id="<?php echo $product['id']; ?>" style="flex: 1;">
                        Buy Now
                    </button>
                    <button class="btn btn-outline btn-lg wishlist-toggle" data-product-id="<?php echo $product['id']; ?>" title="Add to wishlist">
                        <span class="material-symbols-outlined">favorite</span>
                    </button>
                </div>
                
                <div class="card">
                    <div class="card-body">
                        <p><strong>SKU:</strong> <?php echo htmlspecialchars($product['sku']); ?></p>
                        <p><strong>Stock:</strong> <?php echo $product['stock_quantity'] > 0 ? 'In Stock' : 'Out of Stock'; ?></p>
                    </div>
                </div>
            </div>
        </div>
        
        <?php if (!empty($relatedProducts)): ?>
            <div class="u-mt-4xl">
                <h2 class="u-mb-xl">Related Products</h2>
                <div class="grid grid-cols-4 reveal">
                    <?php foreach ($relatedProducts as $related): ?>
                        <?php View::partial('product-card', ['product' => $related]); ?>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<script>
function increaseQty() {
    const input = document.getElementById('quantity');
    const max = parseInt(input.max);
    if (parseInt(input.value) < max) {
        input.value = parseInt(input.value) + 1;
    }
}

function decreaseQty() {
    const input = document.getElementById('quantity');
    if (parseInt(input.value) > 1) {
        input.value = parseInt(input.value) - 1;
    }
}
</script>


