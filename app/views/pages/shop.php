<?php
/**
 * Shop Page
 * Note: This file is rendered through View::render() which handles the layout
 */
?>

<section class="section">
    <div class="container">
        <div class="u-mb-xl">
            <h1 class="reveal">Shop</h1>
            <?php if ($search): ?>
                <p class="u-text-muted reveal">Search results for: "<?php echo htmlspecialchars($search); ?>"</p>
            <?php endif; ?>
        </div>
        
        <div class="grid" style="grid-template-columns: 250px 1fr; gap: 2rem;">
            <!-- Sidebar -->
            <aside class="reveal">
                <div class="card">
                    <h3 class="card-title">Categories</h3>
                    <ul>
                        <li><a href="/pages/shop.php" class="nav-link <?php echo !$currentCategory ? 'active' : ''; ?>">All</a></li>
                        <?php foreach ($categories as $cat): ?>
                            <li><a href="/pages/shop.php?category=<?php echo $cat['id']; ?>" class="nav-link <?php echo $currentCategory == $cat['id'] ? 'active' : ''; ?>"><?php echo htmlspecialchars($cat['name']); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </aside>
            
            <!-- Products Grid -->
            <div>
                <?php if (empty($products)): ?>
                    <div class="card u-text-center u-p-xl">
                        <p class="u-text-muted">No products found</p>
                    </div>
                <?php else: ?>
                    <div class="grid grid-cols-4 reveal">
                        <?php 
                        foreach ($products as $product): 
                            // Ensure product has required fields
                            $product['image'] = $product['image'] ?? '/assets/images/placeholder.jpg';
                        ?>
                            <?php View::partial('product-card', ['product' => $product]); ?>
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if ($total > $perPage): ?>
                        <div class="u-text-center u-mt-xl">
                            <?php
                            $totalPages = ceil($total / $perPage);
                            for ($i = 1; $i <= $totalPages; $i++):
                            ?>
                                <a href="?page=<?php echo $i; ?><?php echo $currentCategory ? '&category=' . $currentCategory : ''; ?>" 
                                   class="btn btn-ghost <?php echo $page == $i ? 'active' : ''; ?>">
                                    <?php echo $i; ?>
                                </a>
                            <?php endfor; ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>


