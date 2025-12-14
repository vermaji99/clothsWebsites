<?php
/**
 * Signup Page
 * Note: This file is rendered through View::render() which handles the layout
 */
?>

<section class="section">
    <div class="container">
        <div class="u-flex u-items-center u-justify-center" style="min-height: 60vh;">
            <div class="card" style="max-width: 400px; width: 100%;">
                <div class="card-header">
                    <h2 class="card-title u-text-center">Create Account</h2>
                </div>
                
                <form id="signup-form" class="card-body">
                    <input type="hidden" name="csrf_token" value="<?php echo Session::get('csrf_token'); ?>">
                    
                    <div class="form-group">
                        <label class="form-label" for="name">Full Name</label>
                        <input type="text" id="name" name="name" class="form-input" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="email">Email</label>
                        <input type="email" id="email" name="email" class="form-input" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="phone">Phone</label>
                        <input type="tel" id="phone" name="phone" class="form-input">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="password">Password</label>
                        <input type="password" id="password" name="password" class="form-input" required minlength="8">
                        <div class="form-help">Must be at least 8 characters</div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="password_confirm">Confirm Password</label>
                        <input type="password" id="password_confirm" name="password_confirm" class="form-input" required minlength="8">
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary btn-block">Sign Up</button>
                    </div>
                    
                    <div class="u-text-center u-mt-md">
                        <p class="u-text-muted">Already have an account? <a href="/pages/login.php">Login</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

