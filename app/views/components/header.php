<?php
require_once APP_PATH . '/models/Cart.php';
$user = Auth::user();
$cartCount = 0;
if (Auth::check()) {
    $cartModel = new Cart();
    $cartCount = $cartModel->getCount(Auth::id());
} else {
    $cartModel = new Cart();
    $cartCount = $cartModel->getCount(null, session_id());
}
?>
<header class="header">
    <div class="container">
        <div class="header-content">
            <a href="/pages/home.php" class="logo">
                <span class="logo-icon">APNA</span>
                <span>MENS</span>
            </a>
            
            <nav class="nav" id="main-nav">
                <a href="/pages/home.php" class="nav-link">Home</a>
                <a href="/pages/shop.php" class="nav-link">Shop</a>
                <a href="/pages/about.php" class="nav-link">About</a>
                <a href="/pages/contact.php" class="nav-link">Contact</a>
            </nav>
            
            <div class="navbar-actions">
                <div class="navbar-search">
                    <span class="navbar-search-icon material-symbols-outlined">search</span>
                    <input type="text" class="navbar-search-input" placeholder="Search products...">
                    <div class="search-results"></div>
                </div>
                
                <?php if (Auth::check()): ?>
                    <a href="/pages/wishlist.php" class="navbar-icon-btn" title="Wishlist">
                        <span class="material-symbols-outlined">favorite</span>
                    </a>
                    
                    <a href="/pages/cart.php" class="navbar-icon-btn" title="Cart">
                        <span class="material-symbols-outlined">shopping_cart</span>
                        <?php if ($cartCount > 0): ?>
                            <span class="navbar-icon-badge cart-count"><?php echo $cartCount; ?></span>
                        <?php endif; ?>
                    </a>
                    
                    <div class="navbar-user-dropdown">
                        <button class="navbar-icon-btn" title="Account" id="user-menu-toggle" type="button">
                            <span class="material-symbols-outlined">account_circle</span>
                        </button>
                        <div class="user-dropdown-menu" id="user-dropdown-menu">
                            <div class="user-dropdown-header">
                                <div class="user-dropdown-name"><?php echo htmlspecialchars($user['name']); ?></div>
                                <div class="user-dropdown-email"><?php echo htmlspecialchars($user['email']); ?></div>
                                <div class="user-dropdown-role">
                                    <span class="role-badge role-<?php echo $user['role']; ?>"><?php echo ucfirst($user['role']); ?></span>
                                </div>
                            </div>
                            <div class="user-dropdown-divider"></div>
                            <a href="/pages/user-profile.php" class="user-dropdown-item">
                                <span class="material-symbols-outlined">person</span>
                                <span>My Profile</span>
                            </a>
                            <a href="/pages/user-orders.php" class="user-dropdown-item">
                                <span class="material-symbols-outlined">shopping_bag</span>
                                <span>My Orders</span>
                            </a>
                            <a href="/pages/wishlist.php" class="user-dropdown-item">
                                <span class="material-symbols-outlined">favorite</span>
                                <span>Wishlist</span>
                            </a>
                            <?php if ($user['role'] === 'admin'): ?>
                                <a href="/admin/dashboard.php" class="user-dropdown-item">
                                    <span class="material-symbols-outlined">admin_panel_settings</span>
                                    <span>Admin Panel</span>
                                </a>
                            <?php elseif ($user['role'] === 'vendor'): ?>
                                <a href="/vendor/dashboard.php" class="user-dropdown-item">
                                    <span class="material-symbols-outlined">store</span>
                                    <span>Vendor Panel</span>
                                </a>
                            <?php endif; ?>
                            <div class="user-dropdown-divider"></div>
                            <button class="user-dropdown-item" id="logout-btn" style="width: 100%; text-align: left; border: none; background: none; color: inherit; cursor: pointer;">
                                <span class="material-symbols-outlined">logout</span>
                                <span>Logout</span>
                            </button>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="/pages/cart.php" class="navbar-icon-btn" title="Cart">
                        <span class="material-symbols-outlined">shopping_cart</span>
                        <?php if ($cartCount > 0): ?>
                            <span class="navbar-icon-badge cart-count"><?php echo $cartCount; ?></span>
                        <?php endif; ?>
                    </a>
                    
                    <a href="/pages/login.php" class="btn btn-outline btn-sm">Login</a>
                <?php endif; ?>
                
                <button class="menu-toggle" aria-label="Toggle menu" aria-expanded="false">
                    <span class="material-symbols-outlined">menu</span>
                </button>
            </div>
        </div>
    </div>
</header>

