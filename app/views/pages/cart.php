<?php
/**
 * Cart Page
 * Note: This file is rendered through View::render() which handles the layout
 */
?>

<section class="section">
    <div class="container">
        <h1 class="reveal">Shopping Cart</h1>
        
        <?php if (empty($items)): ?>
            <div class="card u-text-center u-p-xl u-mt-xl">
                <p class="u-text-muted u-mb-lg">Your cart is empty</p>
                <a href="/pages/shop.php" class="btn btn-primary">Continue Shopping</a>
            </div>
        <?php else: ?>
            <div class="grid" style="grid-template-columns: 2fr 1fr; gap: 2rem;">
                <div class="reveal">
                    <?php foreach ($items as $item): ?>
                        <div class="card cart-item u-mb-md" data-price="<?php echo $item['price']; ?>">
                            <div class="u-flex u-items-center u-gap-md">
                                <img src="<?php echo htmlspecialchars($item['image'] ?? '/assets/images/placeholder.jpg'); ?>" 
                                     alt="<?php echo htmlspecialchars($item['name']); ?>" 
                                     style="width: 100px; height: 100px; object-fit: cover; border-radius: var(--radius-md);">
                                
                                <div class="u-flex-1">
                                    <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                                    <p class="u-text-muted">SKU: <?php echo htmlspecialchars($item['sku']); ?></p>
                                    <p class="u-text-primary u-text-lg u-font-bold">₹<?php echo number_format($item['price'], 2); ?></p>
                                </div>
                                
                                <div class="u-flex u-items-center u-gap-sm">
                                    <button class="cart-qty-btn" data-cart-id="<?php echo $item['id']; ?>" data-action="decrease">-</button>
                                    <input type="number" class="cart-qty-input" value="<?php echo $item['quantity']; ?>" 
                                           data-cart-id="<?php echo $item['id']; ?>" min="1" style="width: 60px; text-align: center;">
                                    <button class="cart-qty-btn" data-cart-id="<?php echo $item['id']; ?>" data-action="increase">+</button>
                                </div>
                                
                                <button class="cart-remove btn btn-ghost" data-cart-id="<?php echo $item['id']; ?>">
                                    <span class="material-symbols-outlined">delete</span>
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="reveal reveal-delay-1">
                    <div class="card">
                        <h3 class="card-title">Order Summary</h3>
                        <div class="card-body">
                            <div class="u-flex u-justify-between u-mb-sm">
                                <span>Subtotal</span>
                                <span>₹<?php echo number_format($subtotal, 2); ?></span>
                            </div>
                            <div class="u-flex u-justify-between u-mb-sm">
                                <span>Tax (18%)</span>
                                <span>₹<?php echo number_format($tax, 2); ?></span>
                            </div>
                            <div class="u-flex u-justify-between u-mb-sm">
                                <span>Shipping</span>
                                <span><?php echo $shipping > 0 ? '₹' . number_format($shipping, 2) : 'Free'; ?></span>
                            </div>
                            <hr class="u-mb-md">
                            <div class="u-flex u-justify-between u-font-bold u-text-lg">
                                <span>Total</span>
                                <span class="cart-total">₹<?php echo number_format($total, 2); ?></span>
                            </div>
                        </div>
                        <div class="card-footer">
                            <a href="/pages/checkout.php" class="btn btn-primary btn-block">Proceed to Checkout</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>


